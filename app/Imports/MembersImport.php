<?php

namespace App\Imports;

use App\Models\Member;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MembersImport implements ToModel, WithHeadingRow
{
    protected $importedCount = 0;

    public function model(array $row)
    {
        if (empty($row['nama'])) {
            return null;
        }

        // Auto-generate nomor anggota
        $latestMember = Member::withTrashed()->orderBy('id', 'desc')->first();
        $nextNum = $latestMember ? ((int)substr($latestMember->nomor_anggota, 9)) + 1 : 1;
        $nomorAnggota = 'MBR-' . date('Y') . '-' . str_pad($nextNum, 6, '0', STR_PAD_LEFT);

        $jenisKelamin = 'Laki-laki';
        if (isset($row['jenis_kelamin'])) {
            $jk = strtolower($row['jenis_kelamin']);
            if (str_contains($jk, 'p') || str_contains($jk, 'wew') || str_contains($jk, 'fem') || str_contains($jk, 'perempuan')) {
                $jenisKelamin = 'Perempuan';
            }
        }

        $member = Member::create([
            'nomor_anggota' => $nomorAnggota,
            'nama' => $row['nama'],
            'jenis_kelamin' => $jenisKelamin,
            'kelas' => $row['kelas'] ?? null,
            'nomor_hp' => $row['nomor_hp'] ?? '-',
            'alamat' => $row['alamat'] ?? '-',
            'foto' => null,
            'tempat_lahir' => $row['tempat_lahir'] ?? null,
            'tanggal_lahir' => isset($row['tanggal_lahir']) ? date('Y-m-d', strtotime($row['tanggal_lahir'])) : null,
            'email' => $row['email'] ?? null,
            'status' => 'Aktif',
        ]);

        $this->importedCount++;
        return $member;
    }

    public function getImportedCount()
    {
        return $this->importedCount;
    }
}
