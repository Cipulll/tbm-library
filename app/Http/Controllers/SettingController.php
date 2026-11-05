<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $dendaAktif = Setting::getVal('denda_aktif', '1');
        $dendaNominal = Setting::getVal('denda_nominal', '2000');
        $maksBukuPinjam = Setting::getVal('maks_buku_pinjam', '3');
        $lamaPinjamHari = Setting::getVal('lama_pinjam_hari', '7');

        return view('settings.index', compact('dendaAktif', 'dendaNominal', 'maksBukuPinjam', 'lamaPinjamHari'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'denda_aktif' => 'required|in:0,1',
            'denda_nominal' => 'required|numeric|min:0',
            'maks_buku_pinjam' => 'required|integer|min:1|max:50',
            'lama_pinjam_hari' => 'required|integer|min:1|max:90',
        ], [
            'denda_nominal.required' => 'Nominal denda wajib diisi.',
            'denda_nominal.numeric' => 'Nominal denda harus berupa angka.',
            'denda_nominal.min' => 'Nominal denda minimal Rp 0.',
        ]);

        Setting::setVal('denda_aktif', $request->denda_aktif);
        Setting::setVal('denda_nominal', $request->denda_nominal);
        Setting::setVal('maks_buku_pinjam', $request->maks_buku_pinjam);
        Setting::setVal('lama_pinjam_hari', $request->lama_pinjam_hari);

        ActivityLog::log('Ubah Pengaturan', "Mengubah kebijakan peminjaman (maks. {$request->maks_buku_pinjam} buku, {$request->lama_pinjam_hari} hari) dan pengaturan denda.");

        return redirect()->route('settings.index')->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
