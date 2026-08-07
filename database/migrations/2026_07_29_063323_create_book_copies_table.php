<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_copies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->onDelete('cascade');
            $table->string('nomor_eksemplar'); // e.g., '01', '02'
            $table->string('kode_buku_copy')->unique(); // e.g., BK-2026-000001-01
            $table->string('nomor_inventaris')->unique(); // e.g., INV-2026-000001
            $table->enum('status', ['Tersedia', 'Dipinjam', 'Rusak', 'Hilang', 'Perbaikan'])->default('Tersedia')->index();
            $table->string('barcode_path')->nullable();
            $table->string('qr_code_path')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_copies');
    }
};
