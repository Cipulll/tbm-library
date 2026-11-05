<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nomor_anggota', 'like', "%{$search}%")
                    ->orWhere('kelas', 'like', "%{$search}%")
                    ->orWhere('nomor_hp', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $members = $query->latest()->paginate(10)->withQueryString();

        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'kelas' => 'nullable|string|max:100',
            'nomor_hp' => 'required|string|max:50',
            'alamat' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'email' => 'nullable|email|max:255',
        ], [
            'nama.required' => 'Nama anggota wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib diisi.',
            'nomor_hp.required' => 'Nomor HP wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'foto.image' => 'Foto harus berupa gambar.',
            'foto.mimes' => 'Format foto hanya JPG, PNG, WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Auto-generate nomor anggota
        $latestMember = Member::withTrashed()->orderBy('id', 'desc')->first();
        $nextNum = $latestMember ? ((int) substr($latestMember->nomor_anggota, 9)) + 1 : 1;
        $nomorAnggota = 'MBR-'.date('Y').'-'.str_pad($nextNum, 6, '0', STR_PAD_LEFT);

        // Upload foto
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $uploadDirectory = public_path('uploads/members');
            File::ensureDirectoryExists($uploadDirectory);
            $fileName = $file->hashName();
            $file->move($uploadDirectory, $fileName);
            $fotoPath = 'uploads/members/'.$fileName;
        }

        $member = Member::create([
            'nomor_anggota' => $nomorAnggota,
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'kelas' => $request->kelas,
            'nomor_hp' => $request->nomor_hp,
            'alamat' => $request->alamat,
            'foto' => $fotoPath,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'email' => $request->email,
            'status' => 'Aktif',
        ]);

        ActivityLog::log('Tambah Anggota', "Menambahkan anggota baru: {$member->nama} ({$member->nomor_anggota})");

        return redirect()->route('members.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function show($id)
    {
        $member = Member::findOrFail($id);
        $totalPinjam = $member->totalBorrowedBooks();
        $totalTerlambat = $member->totalOverdueCount();
        $riwayatPeminjaman = $member->borrowings()
            ->with(['details.bookCopy.book', 'user', 'returns'])
            ->latest()
            ->get();
        $totalDenda = $riwayatPeminjaman->flatMap(fn ($borrowing) => $borrowing->returns)->sum('denda');

        return view('members.show', compact('member', 'totalPinjam', 'totalTerlambat', 'totalDenda', 'riwayatPeminjaman'));
    }

    public function edit($id)
    {
        $member = Member::findOrFail($id);

        return view('members.edit', compact('member'));
    }

    public function update(Request $request, $id)
    {
        $member = Member::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'kelas' => 'nullable|string|max:100',
            'nomor_hp' => 'required|string|max:50',
            'alamat' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'email' => 'nullable|email|max:255',
            'status' => 'required|in:Aktif,Nonaktif',
        ], [
            'nama.required' => 'Nama anggota wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib diisi.',
            'nomor_hp.required' => 'Nomor HP wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'foto.image' => 'Foto harus berupa gambar.',
            'foto.mimes' => 'Format foto hanya JPG, PNG, WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $fotoPath = $member->foto;
        if ($request->hasFile('foto')) {
            // Delete old photo
            if ($fotoPath && file_exists(public_path($fotoPath))) {
                @unlink(public_path($fotoPath));
            }
            $file = $request->file('foto');
            $uploadDirectory = public_path('uploads/members');
            File::ensureDirectoryExists($uploadDirectory);
            $fileName = $file->hashName();
            $file->move($uploadDirectory, $fileName);
            $fotoPath = 'uploads/members/'.$fileName;
        }

        $member->update([
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'kelas' => $request->kelas,
            'nomor_hp' => $request->nomor_hp,
            'alamat' => $request->alamat,
            'foto' => $fotoPath,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'email' => $request->email,
            'status' => $request->status,
        ]);

        ActivityLog::log('Edit Anggota', "Mengubah data anggota: {$member->nama} ({$member->nomor_anggota})");

        return redirect()->route('members.index')->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $member = Member::findOrFail($id);
        $nama = $member->nama;
        $nomor = $member->nomor_anggota;

        $member->delete();

        ActivityLog::log('Hapus Anggota', "Menghapus anggota: {$nama} ({$nomor})");

        return redirect()->route('members.index')->with('success', 'Anggota berhasil dihapus.');
    }

    public function printCard($id)
    {
        $member = Member::findOrFail($id);
        $qrContent = json_encode([
            'id' => $member->id,
            'nomor_anggota' => $member->nomor_anggota,
            'nama' => $member->nama,
        ]);

        return view('members.print_card', compact('member', 'qrContent'));
    }

    public function downloadQrCode($id)
    {
        $member = Member::findOrFail($id);
        $qrContent = json_encode([
            'id' => $member->id,
            'nomor_anggota' => $member->nomor_anggota,
            'nama' => $member->nama,
        ]);

        $qrCode = QrCode::format('png')
            ->size(300)
            ->margin(1)
            ->generate($qrContent);

        return response($qrCode)
            ->header('Content-type', 'image/png')
            ->header('Content-Disposition', 'attachment; filename="QR_MEMBER_'.$member->nomor_anggota.'.png"');
    }
}
