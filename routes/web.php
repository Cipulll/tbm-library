<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\ImportExportController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\RackController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public landing page and book catalog
Route::get('/', [CatalogController::class, 'home'])->name('home');
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/katalog/{book}', [CatalogController::class, 'show'])->name('catalog.show');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Guarded Routes (Admin & Petugas)
Route::middleware(['auth.petugas'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Master Buku
    Route::resource('books', BookController::class);
    Route::post('/books/copies/{id}/status', [BookController::class, 'updateCopyStatus'])->name('books.copy.status');
    Route::get('/books/copies/{id}/print-qr', [BookController::class, 'printQrCode'])->name('books.copy.print-qr');
    Route::post('/books/copies/print-qr-mass', [BookController::class, 'printQrCodeMass'])->name('books.copy.print-qr-mass');
    Route::get('/books/copies/{id}/download-qr', [BookController::class, 'downloadQrCode'])->name('books.copy.download-qr');
    Route::get('/books/copies/{id}/print-barcode', [BookController::class, 'printBarcode'])->name('books.copy.print-barcode');
    Route::get('/books/print/barcode-menu', [BookController::class, 'printBarcodeMenu'])->name('books.print-barcode-menu');
    Route::post('/books/print/barcode-action', [BookController::class, 'printBarcodeAction'])->name('books.print-barcode-action');

    // Master Anggota
    Route::resource('members', MemberController::class);
    Route::get('/members/{id}/print-card', [MemberController::class, 'printCard'])->name('members.print-card');
    Route::get('/members/{id}/download-qr', [MemberController::class, 'downloadQrCode'])->name('members.download-qr');

    // Master Genre & Rak
    Route::resource('genres', GenreController::class)->except(['create', 'show', 'edit']);
    Route::resource('racks', RackController::class)->except(['create', 'show', 'edit']);

    // Peminjaman
    Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
    Route::get('/borrowings/create', [BorrowingController::class, 'create'])->name('borrowings.create');
    Route::get('/borrowings/books/{id}/copies', [BorrowingController::class, 'getAvailableCopies'])->name('borrowings.copies');
    Route::post('/borrowings/scan', [BorrowingController::class, 'scan'])->name('borrowings.scan');
    Route::post('/borrowings', [BorrowingController::class, 'store'])->name('borrowings.store');

    // Pengembalian
    Route::get('/returns', [ReturnController::class, 'index'])->name('returns.index');
    Route::get('/returns/create', [ReturnController::class, 'create'])->name('returns.create');
    Route::get('/returns/borrowings/{id}', [ReturnController::class, 'getBorrowingDetails'])->name('returns.borrowing-details');
    Route::post('/returns/scan', [ReturnController::class, 'scan'])->name('returns.scan');
    Route::post('/returns', [ReturnController::class, 'store'])->name('returns.store');

    // Laporan
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

    // Import Excel
    Route::post('/import/books', [ImportExportController::class, 'importBooks'])->name('import.books');
    Route::post('/import/members', [ImportExportController::class, 'importMembers'])->name('import.members');

    // Admin Only Routes
    Route::middleware(['role:admin'])->group(function () {

        // Kelola Petugas
        Route::resource('users', UserController::class)->except(['create', 'show', 'edit']);

        // Settings
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

        // Backup & Restore
        Route::get('/backup', [BackupController::class, 'index'])->name('backup.index');
        Route::post('/backup/run', [BackupController::class, 'dbBackup'])->name('backup.run');
        Route::get('/backup/download/{filename}', [BackupController::class, 'download'])->name('backup.download');
        Route::post('/backup/restore', [BackupController::class, 'restore'])->name('backup.restore');
        Route::delete('/backup/{filename}', [BackupController::class, 'destroy'])->name('backup.destroy');

        // Activity Logs
        Route::get('/logs', [ActivityLogController::class, 'index'])->name('logs.index');
        Route::delete('/logs/clear', [ActivityLogController::class, 'clear'])->name('logs.clear');
        Route::delete('/logs/{id}', [ActivityLogController::class, 'destroy'])->name('logs.destroy');
    });
});
