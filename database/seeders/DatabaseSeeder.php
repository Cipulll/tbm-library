<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Setting::setVal('denda_aktif', '1');
        Setting::setVal('denda_nominal', '2000');

        $adminRole = Role::firstOrCreate(
            ['slug' => 'admin'],
            ['nama' => 'Administrator']
        );
        Role::firstOrCreate(
            ['slug' => 'petugas'],
            ['nama' => 'Petugas Perpustakaan']
        );

        $adminUsername = env('ADMIN_USERNAME');
        $adminPassword = env('ADMIN_PASSWORD');
        if ($adminUsername && $adminPassword) {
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
}
