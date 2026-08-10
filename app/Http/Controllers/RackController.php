<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Rack;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RackController extends Controller
{
    public function index()
    {
        $racks = Rack::latest()->get();

        return view('racks.index', compact('racks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_rak' => 'required|string|unique:racks,kode_rak|max:255',
            'nama_rak' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ], [
            'kode_rak.required' => 'Kode rak wajib diisi.',
            'kode_rak.unique' => 'Kode rak sudah digunakan.',
            'nama_rak.required' => 'Nama rak wajib diisi.',
            'lokasi.required' => 'Lokasi rak wajib diisi.',
        ]);

        $rack = Rack::create($request->all());

        ActivityLog::log('Tambah Rak', "Menambahkan rak baru: {$rack->nama_rak} ({$rack->kode_rak})");

        return redirect()->route('racks.index')->with('success', 'Rak berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $rack = Rack::findOrFail($id);

        $request->validate([
            'kode_rak' => [
                'required',
                'string',
                'max:255',
                Rule::unique('racks')->ignore($rack->id),
            ],
            'nama_rak' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ], [
            'kode_rak.required' => 'Kode rak wajib diisi.',
            'kode_rak.unique' => 'Kode rak sudah digunakan.',
            'nama_rak.required' => 'Nama rak wajib diisi.',
            'lokasi.required' => 'Lokasi rak wajib diisi.',
        ]);

        $rack->update($request->all());

        ActivityLog::log('Edit Rak', "Mengubah data rak: {$rack->nama_rak} ({$rack->kode_rak})");

        return redirect()->route('racks.index')->with('success', 'Rak berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $rack = Rack::findOrFail($id);
        $nama = $rack->nama_rak;
        $kode = $rack->kode_rak;

        $rack->delete();

        ActivityLog::log('Hapus Rak', "Menghapus rak: {$nama} ({$kode})");

        return redirect()->route('racks.index')->with('success', 'Rak berhasil dihapus.');
    }
}
