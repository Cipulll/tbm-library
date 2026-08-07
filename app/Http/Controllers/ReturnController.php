<?php

namespace App\Http\Controllers;

use App\Models\BookCopy;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\BookReturn;
use App\Models\Setting;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use App\Http\Requests\StoreReturnRequest;
use App\Services\ReturnService;
use Carbon\Carbon;

class ReturnController extends Controller
{
    public function index(Request $request)
    {
        $query = BookReturn::with(['borrowing.member', 'bookCopy.book', 'user']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('borrowing.member', function ($mq) use ($search) {
                    $mq->where('nama', 'like', "%{$search}%")
                       ->orWhere('nomor_anggota', 'like', "%{$search}%");
                })->orWhereHas('bookCopy.book', function ($bq) use ($search) {
                    $bq->where('judul', 'like', "%{$search}%");
                })->orWhereHas('bookCopy', function ($cq) use ($search) {
                    $cq->where('kode_buku_copy', 'like', "%{$search}%")
                       ->orWhere('nomor_inventaris', 'like', "%{$search}%");
                });
            });
        }

        $returns = $query->latest()->paginate(10)->withQueryString();

        return view('returns.index', compact('returns'));
    }

    public function create()
    {
        $activeBorrowings = Borrowing::whereIn('status', ['Dipinjam', 'Terlambat'])
            ->with(['member', 'details' => function ($q) {
                $q->where('status', 'Dipinjam');
            }, 'details.bookCopy.book'])
            ->latest()
            ->get();

        return view('returns.create', compact('activeBorrowings'));
    }

    /**
     * AJAX endpoint to fetch active borrowing details and calculate fine.
     */
    public function getBorrowingDetails($id)
    {
        $borrowing = Borrowing::with(['member', 'details' => function ($q) {
            $q->where('status', 'Dipinjam');
        }, 'details.bookCopy.book'])->findOrFail($id);

        $dendaAktif = Setting::getVal('denda_aktif', '1') === '1';
        $dendaPerHari = (int)Setting::getVal('denda_nominal', '2000');
        $dueDate = Carbon::parse($borrowing->tanggal_jatuh_tempo);
        $today = Carbon::today();

        $overdueDays = 0;
        $totalDenda = 0;

        if ($today->greaterThan($dueDate)) {
            $overdueDays = $today->diffInDays($dueDate);
            if ($dendaAktif) {
                $totalDenda = $overdueDays * $dendaPerHari;
            }
        }

        return response()->json([
            'success' => true,
            'borrowing' => [
                'id' => $borrowing->id,
                'tanggal_pinjam' => Carbon::parse($borrowing->tanggal_pinjam)->format('d M Y'),
                'tanggal_jatuh_tempo' => Carbon::parse($borrowing->tanggal_jatuh_tempo)->format('d M Y'),
                'raw_jatuh_tempo' => $borrowing->tanggal_jatuh_tempo,
                'status' => $borrowing->status,
                'catatan' => $borrowing->catatan,
            ],
            'member' => $borrowing->member,
            'details' => $borrowing->details,
            'overdue_days' => $overdueDays,
            'fine_amount' => $totalDenda,
            'denda_aktif' => $dendaAktif,
            'denda_per_hari' => $dendaPerHari
        ]);
    }

    /**
     * AJAX Scan handler to locate active loan details.
     */
    public function scan(Request $request)
    {
        $code = $request->input('code');

        if (!$code) {
            return response()->json(['success' => false, 'message' => 'Kode scan kosong.'], 400);
        }

        // Find Book Copy
        $copy = BookCopy::with('book')
            ->where('kode_buku_copy', $code)
            ->orWhere('nomor_inventaris', $code)
            ->first();

        if (!$copy) {
            return response()->json(['success' => false, 'message' => 'Eksemplar buku tidak ditemukan.'], 404);
        }

        // Find Active Borrowing Detail
        $detail = BorrowingDetail::where('book_copy_id', $copy->id)
            ->where('status', 'Dipinjam')
            ->first();

        if (!$detail) {
            return response()->json([
                'success' => false,
                'message' => "Buku copy {$copy->kode_buku_copy} tidak sedang dipinjam (Status saat ini: {$copy->status})."
            ], 422);
        }

        $borrowing = Borrowing::with('member')->find($detail->borrowing_id);

        // Calculate fine
        $dendaAktif = Setting::getVal('denda_aktif', '1') === '1';
        $dendaPerHari = (int)Setting::getVal('denda_nominal', '2000');
        $dueDate = Carbon::parse($borrowing->tanggal_jatuh_tempo);
        $today = Carbon::today();
        
        $overdueDays = 0;
        $denda = 0;

        if ($today->greaterThan($dueDate)) {
            $overdueDays = $today->diffInDays($dueDate);
            if ($dendaAktif) {
                $denda = $overdueDays * $dendaPerHari;
            }
        }

        return response()->json([
            'success' => true,
            'copy' => [
                'id' => $copy->id,
                'kode_buku_copy' => $copy->kode_buku_copy,
                'nomor_inventaris' => $copy->nomor_inventaris,
                'judul' => $copy->book->judul,
                'penulis' => $copy->book->penulis,
            ],
            'borrowing' => [
                'id' => $borrowing->id,
                'tanggal_pinjam' => Carbon::parse($borrowing->tanggal_pinjam)->format('d M Y'),
                'tanggal_jatuh_tempo' => Carbon::parse($borrowing->tanggal_jatuh_tempo)->format('d M Y'),
                'raw_jatuh_tempo' => $borrowing->tanggal_jatuh_tempo,
            ],
            'member' => [
                'nama' => $borrowing->member->nama,
                'nomor_anggota' => $borrowing->member->nomor_anggota,
                'kelas' => $borrowing->member->kelas,
            ],
            'detail_id' => $detail->id,
            'overdue_days' => $overdueDays,
            'denda' => $denda,
        ]);
    }

    public function store(StoreReturnRequest $request, ReturnService $returnService)
    {
        try {
            $returnService->createReturn($request->validated());
            return redirect()->route('returns.index')->with('success', 'Buku berhasil dikembalikan.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }
}
