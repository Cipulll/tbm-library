<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReturnRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'borrowing_id' => 'required|exists:borrowings,id',
            'tanggal_kembali' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.returned' => 'nullable|string',
            'items.*.book_copy_id' => 'required|exists:book_copies,id',
            'items.*.detail_id' => 'required|exists:borrowing_details,id',
            'items.*.kondisi_buku' => 'required|in:Baik,Rusak,Hilang,Sangat Baik,Rusak Ringan,Rusak Berat',
            'items.*.denda' => 'required|numeric|min:0',
            'items.*.catatan' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'borrowing_id.required' => 'ID peminjaman wajib diisi.',
            'borrowing_id.exists' => 'Data peminjaman tidak valid.',
            'tanggal_kembali.required' => 'Tanggal kembali wajib diisi.',
            'items.required' => 'Daftar buku yang dikembalikan wajib disertakan.',
            'items.array' => 'Daftar buku tidak valid.',
        ];
    }
}
