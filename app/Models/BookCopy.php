<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BookCopy extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'book_id',
        'nomor_eksemplar',
        'kode_buku_copy',
        'nomor_inventaris',
        'status',
        'kondisi',
        'barcode_path',
        'qr_code_path',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function borrowingDetails()
    {
        return $this->hasMany(BorrowingDetail::class);
    }

    public function returns()
    {
        return $this->hasMany(BookReturn::class);
    }
}
