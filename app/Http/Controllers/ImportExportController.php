<?php

namespace App\Http\Controllers;

use App\Imports\BooksImport;
use App\Imports\MembersImport;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ImportExportController extends Controller
{
    public function importBooks(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:2048',
        ], [
            'file_excel.required' => 'File Excel wajib diunggah.',
            'file_excel.mimes' => 'Format file harus .xlsx, .xls atau .csv.',
            'file_excel.max' => 'Ukuran file maksimal 2 MB.',
        ]);

        $import = new BooksImport;
        try {
            Excel::import($import, $request->file('file_excel'));
        } catch (\Throwable $e) {
            return back()->with('error', 'Import buku gagal. Pastikan isi file Excel sesuai format template, lalu coba lagi.');
        }

        ActivityLog::log('Import Buku', "Mengimpor {$import->getImportedCount()} buku dari Excel");

        return back()->with('success', "Berhasil mengimpor {$import->getImportedCount()} buku.");
    }

    public function importMembers(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:2048',
        ], [
            'file_excel.required' => 'File Excel wajib diunggah.',
            'file_excel.mimes' => 'Format file harus .xlsx, .xls atau .csv.',
            'file_excel.max' => 'Ukuran file maksimal 2 MB.',
        ]);

        $import = new MembersImport;
        try {
            Excel::import($import, $request->file('file_excel'));
        } catch (\Throwable $e) {
            return back()->with('error', 'Import anggota gagal. Pastikan isi file Excel sesuai format template, lalu coba lagi.');
        }

        ActivityLog::log('Import Anggota', "Mengimpor {$import->getImportedCount()} anggota dari Excel");

        return back()->with('success', "Berhasil mengimpor {$import->getImportedCount()} anggota.");
    }
}
