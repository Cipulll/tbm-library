<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('returns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('borrowing_id')->constrained('borrowings')->onDelete('cascade');
            $table->foreignId('book_copy_id')->constrained('book_copies')->onDelete('restrict');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Officer who processed
            $table->date('tanggal_kembali');
            $table->enum('kondisi_buku', ['Baik', 'Rusak', 'Hilang']);
            $table->decimal('denda', 10, 2)->default(0.00);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('returns');
    }
};
