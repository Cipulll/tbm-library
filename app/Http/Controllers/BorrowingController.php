<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBorrowingRequest;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Borrowing;
use App\Models\Member;
use App\Models\Setting;
use App\Models\User;
use App\Services\BorrowingService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today()->toDateString();
        $outstanding = fn ($query) => $query->where('status', 'Dipinjam');

        Borrowing::whereHas('details', $outstanding)
            ->where('status', 'Dipinjam')
            ->whereDate('tanggal_jatuh_tempo', '<', $today)
            ->update(['status' => 'Terlambat']);

        Borrowing::whereHas('details', $outstanding)
            ->where('status', 'Terlambat')
            ->whereDate('tanggal_jatuh_tempo', '>=', $today)
            ->update(['status' => 'Dipinjam']);

        $query = Borrowing::with(['member', 'user', 'details.bookCopy.book']);

        // Filter: Search keyword
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('member', function ($mq) use ($search) {
                    $mq->where('nama', 'like', "%{$search}%")
                        ->orWhere('nomor_anggota', 'like', "%{$search}%");
                })->orWhereHas('details.bookCopy.book', function ($bq) use ($search) {
                    $bq->where('judul', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%");
                })->orWhereHas('details.bookCopy', function ($cq) use ($search) {
                    $cq->where('kode_buku_copy', 'like', "%{$search}%")
                        ->orWhere('nomor_inventaris', 'like', "%{$search}%");
                });
            });
        }

        // Filter: Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter: Member
        if ($request->filled('member_id')) {
            $query->where('member_id', $request->member_id);
        }

        // Filter: Petugas (User)
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter: Month & Year
        if ($request->filled('month')) {
            $query->whereMonth('tanggal_pinjam', $request->month);
        }
        if ($request->filled('year')) {
            $query->whereYear('tanggal_pinjam', $request->year);
        }

        // Filter: Date Range
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_pinjam', [$request->start_date, $request->end_date]);
        }

        $borrowings = $query->latest()->paginate(10)->withQueryString();
        $members = Member::all();
        $officers = User::all();

        return view('borrowings.index', compact('borrowings', 'members', 'officers'));
    }

    public function create()
    {
        $members = Member::where('status', 'Aktif')->orderBy('nama')->get();
        $loanPeriodDays = (int) Setting::getVal('lama_pinjam_hari', '7');
        // Load only books that have at least one copy available
        $books = Book::whereHas('copies', function ($q) {
            $q->where('status', 'Tersedia');
        })->orderBy('judul')->get();

        return view('borrowings.create', compact('members', 'books', 'loanPeriodDays'));
    }

    /**
     * AJAX endpoint to fetch available copies for a specific book.
     */
    public function getAvailableCopies($bookId)
    {
        $copies = BookCopy::where('book_id', $bookId)
            ->where('status', 'Tersedia')
            ->get();

        return response()->json([
            'success' => true,
            'copies' => $copies,
        ]);
    }

    public function store(StoreBorrowingRequest $request, BorrowingService $borrowingService)
    {
        try {
            $borrowingService->createBorrowing($request->validated());

            return redirect()->route('borrowings.index')->with('success', 'Transaksi peminjaman berhasil dicatat.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * AJAX scan lookup for members and book copies.
     */
    public function scan(Request $request)
    {
        $code = $request->input('code');

        if (! $code) {
            return response()->json(['success' => false, 'message' => 'Kode scan kosong.'], 400);
        }

        // 1. Check if the code matches a Member number
        if (str_starts_with($code, 'MBR-') || Member::where('nomor_anggota', $code)->exists()) {
            $member = Member::where('nomor_anggota', $code)->first();
            if (! $member) {
                return response()->json(['success' => false, 'message' => 'Anggota tidak ditemukan.'], 404);
            }
            if ($member->status !== 'Aktif') {
                return response()->json(['success' => false, 'message' => "Anggota {$member->nama} nonaktif tidak dapat meminjam."], 422);
            }

            return response()->json([
                'success' => true,
                'type' => 'member',
                'member' => [
                    'id' => $member->id,
                    'nama' => $member->nama,
                    'nomor_anggota' => $member->nomor_anggota,
                    'kelas' => $member->kelas,
                ],
            ]);
        }

        // 2. Check if the code is a BookCopy (kode_buku_copy or nomor_inventaris)
        $copy = BookCopy::with('book')
            ->where('kode_buku_copy', $code)
            ->orWhere('nomor_inventaris', $code)
            ->first();

        // 3. If copy not found, check if it's a Book code (kode_buku) - automatically take the first available copy!
        if (! $copy) {
            $book = Book::where('kode_buku', $code)->first();
            if ($book) {
                $copy = BookCopy::with('book')
                    ->where('book_id', $book->id)
                    ->where('status', 'Tersedia')
                    ->first();

                if (! $copy) {
                    $anyCopy = BookCopy::where('book_id', $book->id)->exists();
                    if ($anyCopy) {
                        return response()->json(['success' => false, 'message' => "Seluruh eksemplar dari buku '{$book->judul}' sedang tidak tersedia."], 422);
                    } else {
                        return response()->json(['success' => false, 'message' => "Buku '{$book->judul}' tidak memiliki eksemplar fisik."], 422);
                    }
                }
            }
        }

        if (! $copy) {
            return response()->json(['success' => false, 'message' => 'Buku atau anggota tidak ditemukan.'], 404);
        }

        // Validate Copy status
        if ($copy->status === 'Tersedia') {
            return response()->json([
                'success' => true,
                'type' => 'book',
                'copy' => [
                    'id' => $copy->id,
                    'kode_buku_copy' => $copy->kode_buku_copy,
                    'nomor_inventaris' => $copy->nomor_inventaris,
                    'judul' => $copy->book->judul,
                    'penulis' => $copy->book->penulis,
                ],
            ]);
        }

        $errorMsg = match ($copy->status) {
            'Dipinjam' => 'Buku sedang dipinjam oleh anggota lain.',
            'Rusak' => 'Buku rusak tidak bisa dipinjam.',
            'Hilang' => 'Buku hilang tidak bisa dipinjam.',
            'Perbaikan' => 'Buku yang sedang diperbaiki tidak bisa dipinjam.',
            default => "Buku tidak tersedia (Status: {$copy->status})."
        };

        return response()->json(['success' => false, 'message' => $errorMsg], 422);
    }
}
