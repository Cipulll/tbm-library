<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Modifikasi tabel members
        Schema::table('members', function (Blueprint $table) {
            $table->string('tempat_lahir')->nullable()->after('nama');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->string('email')->nullable()->after('nomor_hp');
            $table->string('kelas')->nullable()->change();
        });

        // 2. Modifikasi tabel book_copies
        Schema::table('book_copies', function (Blueprint $table) {
            $table->string('kondisi')->default('Sangat Baik')->after('status');
        });

        // 3. Modifikasi tabel returns
        Schema::table('returns', function (Blueprint $table) {
            $table->string('kondisi_buku')->change();
        });

        // 4. Modifikasi tabel borrowings
        Schema::table('borrowings', function (Blueprint $table) {
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });

        Schema::table('returns', function (Blueprint $table) {
            $table->enum('kondisi_buku', ['Baik', 'Rusak', 'Hilang'])->change();
        });

        Schema::table('book_copies', function (Blueprint $table) {
            $table->dropColumn('kondisi');
        });

        Schema::table('members', function (Blueprint $table) {
            $table->string('kelas')->nullable(false)->change();
            $table->dropColumn(['tempat_lahir', 'tanggal_lahir', 'email']);
        });
    }
};
