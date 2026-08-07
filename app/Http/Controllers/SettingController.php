<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $dendaAktif = Setting::getVal('denda_aktif', '1');
        $dendaNominal = Setting::getVal('denda_nominal', '2000');

        return view('settings.index', compact('dendaAktif', 'dendaNominal'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'denda_aktif' => 'required|in:0,1',
            'denda_nominal' => 'required|numeric|min:0',
        ], [
            'denda_nominal.required' => 'Nominal denda wajib diisi.',
            'denda_nominal.numeric' => 'Nominal denda harus berupa angka.',
            'denda_nominal.min' => 'Nominal denda minimal Rp 0.',
        ]);

        Setting::setVal('denda_aktif', $request->denda_aktif);
        Setting::setVal('denda_nominal', $request->denda_nominal);

        ActivityLog::log('Ubah Pengaturan', "Mengubah pengaturan denda. Status Aktif: {$request->denda_aktif}, Nominal: Rp " . number_format($request->denda_nominal, 0, ',', '.'));

        return redirect()->route('settings.index')->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
