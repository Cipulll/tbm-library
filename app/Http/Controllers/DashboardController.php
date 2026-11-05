<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        Borrowing::whereHas('details', fn ($query) => $query->where('status', 'Dipinjam'))
            ->where('status', 'Dipinjam')
            ->whereDate('tanggal_jatuh_tempo', '<', $today->toDateString())
            ->update(['status' => 'Terlambat']);

        $dueReminders = BorrowingDetail::query()
            ->join('borrowings', 'borrowings.id', '=', 'borrowing_details.borrowing_id')
            ->where('borrowing_details.status', 'Dipinjam')
            ->whereNull('borrowings.deleted_at')
            ->whereDate('borrowings.tanggal_jatuh_tempo', '<=', $today->copy()->addDays(2)->toDateString())
            ->orderBy('borrowings.tanggal_jatuh_tempo')
            ->select('borrowing_details.*')
            ->with(['borrowing.member', 'bookCopy.book'])
            ->limit(10)
            ->get();

        return view('dashboard', compact('dueReminders'));
    }
}
