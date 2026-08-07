<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rack extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['kode_rak', 'nama_rak', 'lokasi', 'keterangan'];

    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
