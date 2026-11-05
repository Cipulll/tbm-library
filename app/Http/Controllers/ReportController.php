<?php

namespace App\Http\Controllers;

use App\Exports\GenericExport;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\BookReturn;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Genre;
use App\Models\Member;
use App\Models\Rack;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index()
    {
        $members = Member::orderBy('nama')->get();
        $genres = Genre::orderBy('nama_genre')->get();
        $racks = Rack::orderBy('nama_rak')->get();

        return view('reports.index', compact('members', 'genres', 'racks'));
    }

    public function export(Request $request)
    {
        $request->validate([
            'type' => 'required|in:books,books_available,books_borrowed,books_damaged,books_lost,members,borrowings,returns,overdue,fines,monthly_stats',
            'format' => 'required|in:pdf,excel',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'genre_id' => 'nullable|exists:genres,id',
            'rack_id' => 'nullable|exists:racks,id',
            'status' => 'nullable|string',
            'member_id' => 'nullable|exists:members,id',
        ]);

        $type = $request->type;
        $format = $request->format;
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $reportData = $this->getReportData($type, $startDate, $endDate, $request);
        $title = $reportData['title'];
        $items = $reportData['items'];
        $orientation = $reportData['orientation'];

        $data = [
            'title' => $title,
            'items' => $items,
            'type' => $type,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'date_generated' => Carbon::now()->format('d M Y H:i'),
        ];

        $viewName = "reports.exports.{$type}";
        $filename = str_replace(' ', '_', strtolower($title)).'_'.date('Ymd_His');

        if ($format === 'pdf') {
            $pdf = Pdf::loadView($viewName, $data)->setPaper('a4', $orientation);

            return $pdf->download("{$filename}.pdf");
        } else {
            return Excel::download(new GenericExport($viewName, $data), "{$filename}.xlsx");
        }
    }

    private function getReportData($type, $startDate = null, $endDate = null, ?Request $request = null)
    {
        $title = '';
        $items = [];
        $orientation = 'portrait'; // default PDF page layout

        $today = Carbon::today()->format('Y-m-d');

        $genreId = $request ? $request->genre_id : null;
        $rackId = $request ? $request->rack_id : null;
        $status = $request ? $request->status : null;
        $memberId = $request ? $request->member_id : null;

        switch ($type) {
            case 'books':
                $title = 'Laporan Data Buku';
                $query = Book::with(['genre', 'rack'])
                    ->withCount('copies')
                    ->withCount(['copies as available_copies' => fn ($copies) => $copies->where('status', 'Tersedia')]);
                if ($genreId) {
                    $query->where('genre_id', $genreId);
                }
                if ($rackId) {
                    $query->where('rack_id', $rackId);
                }
                if ($status) {
                    $query->whereHas('copies', function ($q) use ($status) {
                        $q->where('status', $status);
                    });
                }
                $items = $query->latest()->get();
                $orientation = 'landscape';
                break;

            case 'books_available':
                $title = 'Laporan Buku Tersedia';
                $query = BookCopy::with('book.genre')->where('status', 'Tersedia');
                if ($genreId) {
                    $query->whereHas('book', function ($q) use ($genreId) {
                        $q->where('genre_id', $genreId);
                    });
                }
                if ($rackId) {
                    $query->whereHas('book', function ($q) use ($rackId) {
                        $q->where('rack_id', $rackId);
                    });
                }
                $items = $query->get();
                break;

            case 'books_borrowed':
                $title = 'Laporan Buku Sedang Dipinjam';
                $query = BorrowingDetail::with(['borrowing.member', 'bookCopy.book'])
                    ->where('status', 'Dipinjam');
                if ($genreId) {
                    $query->whereHas('bookCopy.book', function ($q) use ($genreId) {
                        $q->where('genre_id', $genreId);
                    });
                }
                if ($rackId) {
                    $query->whereHas('bookCopy.book', function ($q) use ($rackId) {
                        $q->where('rack_id', $rackId);
                    });
                }
                if ($memberId) {
                    $query->whereHas('borrowing', function ($q) use ($memberId) {
                        $q->where('member_id', $memberId);
                    });
                }
                $items = $query->get();
                $orientation = 'landscape';
                break;

            case 'books_damaged':
                $title = 'Laporan Buku Kondisi Rusak';
                $query = BookCopy::with('book.genre')->where('status', 'Rusak');
                if ($genreId) {
                    $query->whereHas('book', function ($q) use ($genreId) {
                        $q->where('genre_id', $genreId);
                    });
                }
                if ($rackId) {
                    $query->whereHas('book', function ($q) use ($rackId) {
                        $q->where('rack_id', $rackId);
                    });
                }
                $items = $query->get();
                break;

            case 'books_lost':
                $title = 'Laporan Buku Status Hilang';
                $query = BookCopy::with('book.genre')->where('status', 'Hilang');
                if ($genreId) {
                    $query->whereHas('book', function ($q) use ($genreId) {
                        $q->where('genre_id', $genreId);
                    });
                }
                if ($rackId) {
                    $query->whereHas('book', function ($q) use ($rackId) {
                        $q->where('rack_id', $rackId);
                    });
                }
                $items = $query->get();
                break;

            case 'members':
                $title = 'Laporan Data Anggota';
                $query = Member::query();
                if ($status) {
                    $query->where('status', $status);
                }
                $items = $query->latest()->get();
                $orientation = 'landscape';
                break;

            case 'borrowings':
                $title = 'Laporan Transaksi Peminjaman';
                $query = BorrowingDetail::with(['borrowing.member', 'bookCopy.book']);
                if ($startDate && $endDate) {
                    $query->whereHas('borrowing', function ($q) use ($startDate, $endDate) {
                        $q->whereBetween('tanggal_pinjam', [$startDate, $endDate]);
                    });
                }
                if ($memberId) {
                    $query->whereHas('borrowing', function ($q) use ($memberId) {
                        $q->where('member_id', $memberId);
                    });
                }
                if ($genreId) {
                    $query->whereHas('bookCopy.book', function ($q) use ($genreId) {
                        $q->where('genre_id', $genreId);
                    });
                }
                if ($rackId) {
                    $query->whereHas('bookCopy.book', function ($q) use ($rackId) {
                        $q->where('rack_id', $rackId);
                    });
                }
                if ($status) {
                    $query->where('status', $status);
                }
                $items = $query->latest()->get();
                $orientation = 'landscape';
                break;

            case 'returns':
                $title = 'Laporan Transaksi Pengembalian';
                $query = BookReturn::with(['borrowing.member', 'bookCopy.book', 'user']);
                if ($startDate && $endDate) {
                    $query->whereBetween('tanggal_kembali', [$startDate, $endDate]);
                }
                if ($memberId) {
                    $query->whereHas('borrowing', function ($q) use ($memberId) {
                        $q->where('member_id', $memberId);
                    });
                }
                if ($genreId) {
                    $query->whereHas('bookCopy.book', function ($q) use ($genreId) {
                        $q->where('genre_id', $genreId);
                    });
                }
                if ($rackId) {
                    $query->whereHas('bookCopy.book', function ($q) use ($rackId) {
                        $q->where('rack_id', $rackId);
                    });
                }
                if ($status) {
                    $query->where('kondisi_buku', $status);
                }
                $items = $query->latest()->get();
                $orientation = 'landscape';
                break;

            case 'overdue':
                $title = 'Laporan Buku Terlambat Kembali';
                $query = BorrowingDetail::with(['borrowing.member', 'bookCopy.book'])
                    ->where('status', 'Dipinjam')
                    ->whereHas('borrowing', function ($q) use ($today) {
                        $q->where('tanggal_jatuh_tempo', '<', $today);
                    });
                if ($memberId) {
                    $query->whereHas('borrowing', function ($q) use ($memberId) {
                        $q->where('member_id', $memberId);
                    });
                }
                if ($genreId) {
                    $query->whereHas('bookCopy.book', function ($q) use ($genreId) {
                        $q->where('genre_id', $genreId);
                    });
                }
                if ($rackId) {
                    $query->whereHas('bookCopy.book', function ($q) use ($rackId) {
                        $q->where('rack_id', $rackId);
                    });
                }
                $items = $query->get();
                $orientation = 'landscape';
                break;

            case 'fines':
                $title = 'Laporan Denda Sirkulasi';
                $query = BookReturn::with(['borrowing.member', 'bookCopy.book', 'user'])->where('denda', '>', 0);
                if ($startDate && $endDate) {
                    $query->whereBetween('tanggal_kembali', [$startDate, $endDate]);
                }
                if ($memberId) {
                    $query->whereHas('borrowing', function ($q) use ($memberId) {
                        $q->where('member_id', $memberId);
                    });
                }
                if ($genreId) {
                    $query->whereHas('bookCopy.book', function ($q) use ($genreId) {
                        $q->where('genre_id', $genreId);
                    });
                }
                if ($rackId) {
                    $query->whereHas('bookCopy.book', function ($q) use ($rackId) {
                        $q->where('rack_id', $rackId);
                    });
                }
                $items = $query->latest()->get();
                $orientation = 'landscape';
                break;

            case 'monthly_stats':
                $title = 'Laporan Statistik Bulanan';
                $year = date('Y');
                $months = [
                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
                    7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
                ];

                $borrowStats = Borrowing::whereYear('tanggal_pinjam', $year)
                    ->get()
                    ->groupBy(function ($val) {
                        return (int) Carbon::parse($val->tanggal_pinjam)->format('n');
                    })
                    ->map(function ($group) {
                        return $group->count();
                    })
                    ->toArray();

                $returnStats = BookReturn::whereYear('tanggal_kembali', $year)
                    ->get()
                    ->groupBy(function ($val) {
                        return (int) Carbon::parse($val->tanggal_kembali)->format('n');
                    })
                    ->map(function ($group) {
                        return $group->count();
                    })
                    ->toArray();

                $items = [];
                foreach ($months as $num => $name) {
                    $items[] = (object) [
                        'bulan' => $name,
                        'total_pinjam' => $borrowStats[$num] ?? 0,
                        'total_kembali' => $returnStats[$num] ?? 0,
                    ];
                }
                break;
        }

        return [
            'title' => $title,
            'items' => $items,
            'orientation' => $orientation,
        ];
    }
}
