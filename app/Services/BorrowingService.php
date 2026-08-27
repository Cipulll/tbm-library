<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\BookCopy;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BorrowingService
{
    /**
     * Store a new borrowing transaction.
     */
    public function createBorrowing(array $data): Borrowing
    {
        return DB::transaction(function () use ($data) {
            $member = Member::findOrFail($data['member_id']);

            // Validate active member status
            if ($member->status !== 'Aktif') {
                throw new \Exception("Anggota '{$member->nama}' berstatus Nonaktif dan tidak dapat melakukan peminjaman.");
            }

            // Determine initial status based on due date
            $status = Carbon::parse($data['tanggal_jatuh_tempo'])->isPast() ? 'Terlambat' : 'Dipinjam';

            // Create Borrowing Header
            $borrowing = Borrowing::create([
                'member_id' => $data['member_id'],
                'user_id' => auth()->id(),
                'tanggal_pinjam' => $data['tanggal_pinjam'],
                'tanggal_jatuh_tempo' => $data['tanggal_jatuh_tempo'],
                'status' => $status,
                'catatan' => $data['catatan'] ?? null,
            ]);

            // Retrieve and update book copies
            $copies = BookCopy::with('book')
                ->whereIn('id', $data['copy_ids'])
                ->lockForUpdate()
                ->get();

            if ($copies->count() !== count($data['copy_ids'])) {
                throw new \Exception('Satu atau lebih eksemplar buku tidak ditemukan.');
            }

            foreach ($copies as $copy) {
                // Double check availability (concurrency safety)
                if ($copy->status !== 'Tersedia') {
                    $reason = match ($copy->status) {
                        'Dipinjam' => 'sedang dipinjam oleh anggota lain',
                        'Rusak' => 'rusak',
                        'Hilang' => 'hilang',
                        'Perbaikan' => 'dalam perbaikan',
                        default => 'tidak tersedia'
                    };
                    throw new \Exception("Eksemplar buku {$copy->kode_buku_copy} ({$copy->book->judul}) tidak dapat dipinjam karena {$reason}.");
                }

                // Create borrowing detail record
                BorrowingDetail::create([
                    'borrowing_id' => $borrowing->id,
                    'book_copy_id' => $copy->id,
                    'status' => 'Dipinjam',
                ]);

                // Update physical copy status to Dipinjam
                $copy->update(['status' => 'Dipinjam']);
                $copy->book->updateStock();
            }

            // Log activity
            ActivityLog::log('Transaksi Peminjaman', "Meminjamkan {$copies->count()} buku ke anggota {$member->nama} ({$member->nomor_anggota})");

            return $borrowing;
        });
    }
}
