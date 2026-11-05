<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Setting::setVal('denda_aktif', '1');
        Setting::setVal('denda_nominal', '2000');
        Setting::setVal('maks_buku_pinjam', '3');
        Setting::setVal('lama_pinjam_hari', '7');

        $adminRole = Role::firstOrCreate(
            ['slug' => 'admin'],
            ['nama' => 'Administrator']
        );
        Role::firstOrCreate(
            ['slug' => 'petugas'],
            ['nama' => 'Petugas Perpustakaan']
        );

        $isProduction = app()->environment('production');
        $adminUsername = env('ADMIN_USERNAME', $isProduction ? null : 'admin');
        $adminPassword = env('ADMIN_PASSWORD', $isProduction ? null : 'password');

        if (! $adminUsername || ! $adminPassword) {
            throw new RuntimeException(
                'Set ADMIN_USERNAME and ADMIN_PASSWORD in .env before seeding an administrator in production.'
            );
        }

        User::updateOrCreate(
            ['username' => $adminUsername],
            [
                'nama' => env('ADMIN_NAME', 'Administrator'),
                'password' => $adminPassword,
                'role_id' => $adminRole->id,
            ]
        );
    }
}