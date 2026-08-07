<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nomor_anggota',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'kelas',
        'nomor_hp',
        'email',
        'alamat',
        'foto',
        'status',
    ];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function activeBorrowingDetails()
    {
        return $this->hasManyThrough(BorrowingDetail::class, Borrowing::class)
            ->where('borrowing_details.status', 'Dipinjam');
    }

    public function totalBorrowedBooks()
    {
        return $this->activeBorrowingDetails()->count();
    }

    public function totalOverdueCount()
    {
        return $this->activeBorrowingDetails()
            ->whereHas('borrowing', function ($q) {
                $q->where('tanggal_jatuh_tempo', '<', now()->format('Y-m-d'));
            })
            ->count();
    }

}
