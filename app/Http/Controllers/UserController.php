<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('role')->latest()->get();
        $roles = Role::all();

        return view('users.index', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username|max:255',
            'password' => 'required|string|min:6',
            'role_id' => 'required|exists:roles,id',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'role_id.required' => 'Role wajib dipilih.',
        ]);

        $user = User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
        ]);

        ActivityLog::log('Tambah Petugas', "Menambahkan petugas baru: {$user->nama} ({$user->username})");

        return redirect()->route('users.index')->with('success', 'Petugas berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:6',
            'role_id' => 'required|exists:roles,id',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'password.min' => 'Password minimal 6 karakter.',
            'role_id.required' => 'Role wajib dipilih.',
        ]);

        // Jangan sampai admin satu-satunya diturunkan perannya (kehilangan akses admin).
        $newRole = Role::find($request->role_id);
        if ($user->isAdmin() && $newRole?->slug !== 'admin'
            && User::whereHas('role', fn ($q) => $q->where('slug', 'admin'))->count() <= 1) {
            return redirect()->route('users.index')->with('error', 'Tidak dapat mengubah peran admin utama satu-satunya.');
        }

        $data = [
            'nama' => $request->nama,
            'username' => $request->username,
            'role_id' => $request->role_id,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        ActivityLog::log('Edit Petugas', "Mengubah data petugas: {$user->nama} ({$user->username})");

        return redirect()->route('users.index')->with('success', 'Petugas berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Prevents deleting admin accounts or yourself
        if ($user->isAdmin() && User::whereHas('role', function ($q) {
            $q->where('slug', 'admin');
        })->count() <= 1) {
            return redirect()->route('users.index')->with('error', 'Tidak dapat menghapus admin utama satu-satunya.');
        }

        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')->with('error', 'Tidak dapat menghapus akun Anda sendiri.');
        }

        $nama = $user->nama;
        $username = $user->username;

        $user->delete();

        ActivityLog::log('Hapus Petugas', "Menghapus petugas: {$nama} ({$username})");

        return redirect()->route('users.index')->with('success', 'Petugas berhasil dihapus.');
    }
}
