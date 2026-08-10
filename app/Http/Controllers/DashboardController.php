<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        // Dashboard hanya menampilkan informasi perkenalan TBM & Yayasan MUN.
        // Tidak ada query berat; semua statistik tersedia di halaman Laporan.
        return view('dashboard');
    }
}
