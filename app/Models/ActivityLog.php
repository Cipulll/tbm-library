<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'username',
        'role',
        'aktivitas',
        'deskripsi',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Helper to log activities.
     */
    public static function log($aktivitas, $deskripsi = null)
    {
        if (auth()->check()) {
            $user = auth()->user();
            self::create([
                'user_id' => $user->id,
                'username' => $user->username,
                'role' => $user->role ? $user->role->nama : 'User',
                'aktivitas' => $aktivitas,
                'deskripsi' => $deskripsi,
            ]);
        }
    }
}
