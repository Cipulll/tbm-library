<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\RackController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public Routes (Katalog Publik)
Route::get('/', [CatalogController::class, 'index'])->name('home');
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/katalog/{book}', [CatalogController::class, 'show'])->name('catalog.show');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Guarded Routes (Petugas & Admin)
Route::middleware(['auth.petugas'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Master Buku
    Route::resource('books', BookController::class);
    Route::post('/books/copies/{copy}/status', [BookController::class, 'updateCopyStatus'])->name('books.copies.status');
    Route::get('/books/{book}/print-qr', [BookController::class, 'printQr'])->name('books.print-qr');
    Route::post('/books/print-qr-mass', [BookController::class, 'printQrMass'])->name('books.print-qr-mass');
    Route::get('/books/{book}/download-qr', [BookController::class, 'downloadQr'])->name('books.download-qr');
    Route::get('/books/{book}/print-barcode', [BookController::class, 'printBarcode'])->name('books.print-barcode');
        Route::get('/books/{book}/print-barcode-copy', [BookController::class, 'printBarcode'])->name('books.copy.print-barcode');
    Route::get('/print/barcode-menu', [BookController::class, 'barcodeMenu'])->name('books.print-barcode-menu');
    Route::post('/print/barcode-action', [BookController::class, 'barcodeAction'])->name('books.print-barcode-action');

    // Master Anggota
    Route::resource('members', MemberController::class);
    Route::get('/members/{member}/print-card', [MemberController::class, 'printCard'])->name('members.print-card');
    Route::get('/members/{member}/download-qr', [MemberController::class, 'downloadQr'])->name('members.download-qr');

    // Master Genre & Rak
    Route::resource('genres', GenreController::class)->except(['show']);
    Route::resource('racks', RackController::class)->except(['show']);

    // Peminjaman
    Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
    Route::get('/borrowings/create', [BorrowingController::class, 'create'])->name('borrowings.create');
    Route::get('/borrowings/books/{book}/copies', [BorrowingController::class, 'getBookCopies'])->name('borrowings.books.copies');
    Route::post('/borrowings/scan', [BorrowingController::class, 'scan'])->name('borrowings.scan');
    Route::post('/borrowings', [BorrowingController::class, 'store'])->name('borrowings.store');

    // Pengembalian
    Route::get('/returns', [ReturnController::class, 'index'])->name('returns.index');
    Route::get('/returns/create', [ReturnController::class, 'create'])->name('returns.create');
    Route::get('/returns/borrowings/{id}', [ReturnController::class, 'getBorrowingDetail'])->name('returns.borrowings.show');
    Route::post('/returns/scan', [ReturnController::class, 'scan'])->name('returns.scan');
    Route::post('/returns', [ReturnController::class, 'store'])->name('returns.store');

    // Laporan
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

    // Import Excel
    Route::post('/import/books', [ImportController::class, 'importBooks'])->name('import.books');
    Route::post('/import/members', [ImportController::class, 'importMembers'])->name('import.members');

    // Admin Only Routes
    Route::middleware(['role:admin'])->group(function () {

        // Kelola Petugas
        Route::resource('users', UserController::class)->except(['show']);

        // Pengaturan Sistem
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

        // Backup Database
        Route::get('/backup', [BackupController::class, 'index'])->name('backup.index');
        Route::post('/backup/run', [BackupController::class, 'run'])->name('backup.run');
        Route::get('/backup/download/{file}', [BackupController::class, 'download'])->name('backup.download');
        Route::post('/backup/restore', [BackupController::class, 'restore'])->name('backup.restore');
        Route::delete('/backup/{file}', [BackupController::class, 'destroy'])->name('backup.destroy');

        // Log Aktivitas
        Route::get('/logs', [LogController::class, 'index'])->name('logs.index');
        Route::post('/logs/clear', [LogController::class, 'clear'])->name('logs.clear');
        Route::delete('/logs/{log}', [LogController::class, 'destroy'])->name('logs.destroy');
    });
});

// Temporary one-time setup route: runs migrations and seeders.
// Protected by the SETUP_TOKEN environment variable; removed after setup.
Route::get('/setup-baleaksara/{token}', function (string $token) {
    $expected = (string) env('SETUP_TOKEN', '');
    abort_unless($expected !== '' && hash_equals($expected, $token), 404);

    \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
    $output = \Illuminate\Support\Facades\Artisan::output();
    \Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);
    $output .= \Illuminate\Support\Facades\Artisan::output();

    return response($output, 200)->header('Content-Type', 'text/plain');
});

// Temporary diagnostic route (removed after setup).
Route::get('/setup-baleaksara/{token}/diag', function (string $token) {
    $expected = (string) env('SETUP_TOKEN', '');
    abort_unless($expected !== '' && hash_equals($expected, $token), 404);

    try {
        $user = \App\Models\User::where('username', 'admin')->first();
        auth()->login($user);
        $response = app(\App\Http\Controllers\DashboardController::class)->index(request());
        $html = $response->render();
        return response('OK rendered '.strlen($html).' bytes', 200)->header('Content-Type', 'text/plain');
    } catch (\Throwable $e) {
        return response(
            get_class($e).': '.$e->getMessage()."\n".$e->getFile().':'.$e->getLine(),
            200
        )->header('Content-Type', 'text/plain');
    }
});
