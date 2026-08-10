<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CleanDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed Settings
        Setting::setVal('denda_aktif', '1');
        Setting::setVal('denda_nominal', '2000');

        // 2. Seed Roles
        $adminRole = Role::create([
            'nama' => 'Administrator',
            'slug' => 'admin',
        ]);

        $petugasRole = Role::create([
            'nama' => 'Petugas Perpustakaan',
            'slug' => 'petugas',
        ]);

        // 3. Seed Users
        User::create([
            'nama' => 'Admin Utama',
            'username' => 'admin',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
        ]);

        User::create([
            'nama' => 'Petugas Satu',
            'username' => 'petugas',
            'password' => Hash::make('password'),
            'role_id' => $petugasRole->id,
        ]);
    }
}
