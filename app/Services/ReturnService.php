<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\BookCopy;
use App\Models\BookReturn;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReturnService
{
    /**
     * Store return transactions.
     */
    public function createReturn(array $data): ?BookReturn
    {
        return DB::transaction(function () use ($data) {
            $borrowing = Borrowing::findOrFail($data['borrowing_id']);
            $tanggalKembali = $data['tanggal_kembali'];
            $lastReturn = null;

            // Iterate over items that were selected for return
            foreach ($data['items'] as $item) {
                // If it's not checked as returned, skip it
                if (! isset($item['returned']) || $item['returned'] !== '1') {
                    continue;
                }

                $copy = BookCopy::findOrFail($item['book_copy_id']);
                $detail = BorrowingDetail::findOrFail($item['detail_id']);

                if ($detail->borrowing_id !== $borrowing->id || $detail->book_copy_id !== $copy->id || $detail->status !== 'Dipinjam' || $copy->status !== 'Dipinjam') {
                    throw new \InvalidArgumentException('Data pengembalian tidak sesuai dengan peminjaman aktif.');
                }

                // Map condition to copy status
                $kondisiInput = $item['kondisi_buku'];
                $statusBuku = 'Tersedia';
                if (in_array($kondisiInput, ['Rusak Ringan', 'Rusak Berat'])) {
                    $statusBuku = 'Rusak';
                } elseif ($kondisiInput === 'Hilang') {
                    $statusBuku = 'Hilang';
                }

                // 1. Create Return Record
                $lastReturn = BookReturn::create([
                    'borrowing_id' => $borrowing->id,
                    'book_copy_id' => $copy->id,
                    'user_id' => auth()->id(),
                    'tanggal_kembali' => $tanggalKembali,
                    'kondisi_buku' => $kondisiInput,
                    'denda' => $item['denda'],
                    'catatan' => $item['catatan'] ?? null,
                ]);

                // 2. Update Borrowing Detail status
                $detail->update(['status' => 'Kembali']);

                // 3. Update Book Copy Status, condition, and recalculate stock
                $copy->update([
                    'status' => $statusBuku,
                    'kondisi' => $kondisiInput,
                ]);
                $copy->book->updateStock();

                // Log activity for this item
                ActivityLog::log('Transaksi Pengembalian', "Menerima pengembalian buku {$copy->kode_buku_copy} dari anggota {$borrowing->member->nama} dengan kondisi {$kondisiInput} (Denda: Rp ".number_format($item['denda'], 0, ',', '.').')');
            }

            // 4. Update Borrowing Header Status
            // Check if all copies in this borrowing header have been returned
            $totalItems = BorrowingDetail::where('borrowing_id', $borrowing->id)->count();
            $returnedItems = BorrowingDetail::where('borrowing_id', $borrowing->id)
                ->where('status', 'Kembali')
                ->count();

            if ($totalItems === $returnedItems) {
                $borrowing->update(['status' => 'Selesai']);
            } else {
                // Check if outstanding items are overdue
                $anyOverdue = BorrowingDetail::where('borrowing_id', $borrowing->id)
                    ->where('status', 'Dipinjam')
                    ->whereHas('borrowing', function ($q) {
                        $q->where('tanggal_jatuh_tempo', '<', Carbon::today()->format('Y-m-d'));
                    })->exists();

                if ($anyOverdue) {
                    $borrowing->update(['status' => 'Terlambat']);
                } else {
                    $borrowing->update(['status' => 'Dipinjam']);
                }
            }

            return $lastReturn;
        });
    }
}
