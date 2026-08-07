<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    public function index()
    {
        $genres = Genre::latest()->get();
        return view('genres.index', compact('genres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_genre' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'warna_label' => 'required|string|max:50',
        ], [
            'nama_genre.required' => 'Nama genre wajib diisi.',
            'warna_label.required' => 'Warna label wajib diisi.',
        ]);

        $genre = Genre::create($request->all());

        ActivityLog::log('Tambah Genre', "Menambahkan genre baru: {$genre->nama_genre}");

        return redirect()->route('genres.index')->with('success', 'Genre berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $genre = Genre::findOrFail($id);

        $request->validate([
            'nama_genre' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'warna_label' => 'required|string|max:50',
        ], [
            'nama_genre.required' => 'Nama genre wajib diisi.',
            'warna_label.required' => 'Warna label wajib diisi.',
        ]);

        $genre->update($request->all());

        ActivityLog::log('Edit Genre', "Mengubah data genre: {$genre->nama_genre}");

        return redirect()->route('genres.index')->with('success', 'Genre berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $genre = Genre::findOrFail($id);
        $nama = $genre->nama_genre;
        
        $genre->delete();

        ActivityLog::log('Hapus Genre', "Menghapus genre: {$nama}");

        return redirect()->route('genres.index')->with('success', 'Genre berhasil dihapus.');
    }
}
