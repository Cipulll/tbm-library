<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use HasFactory, SoftDeletes;

    protected $hidden = ['cover_data'];

    protected $fillable = [
        'kode_buku',
        'isbn',
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'genre_id',
        'rack_id',
        'bahasa',
        'jumlah_halaman',
        'jumlah_eksemplar',
        'stok_tersedia',
        'cover_buku',
        'cover_data',
        'deskripsi',
    ];

    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    public function rack()
    {
        return $this->belongsTo(Rack::class);
    }

    public function copies()
    {
        return $this->hasMany(BookCopy::class);
    }

    public function updateStock()
    {
        $total = $this->copies()->count();
        $available = $this->copies()->where('status', 'Tersedia')->count();
        $this->update([
            'jumlah_eksemplar' => $total,
            'stok_tersedia' => $available,
        ]);
    }
}
