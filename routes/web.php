<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductClientController;

// ======================================
// HALAMAN UTAMA
// ======================================

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// ======================================
// DASHBOARD
// ======================================

Route::get('/dashboard', function () {
    return view('dashboard');
})
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ======================================
// PRODUK
// ======================================

// Semua pengunjung boleh melihat katalog dan detail produk.

Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/products/{id}', [ProductController::class, 'show'])
    ->whereNumber('id')
    ->name('products.show');

// Hanya Admin yang boleh mengelola produk.

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/products/create', [ProductController::class, 'create'])
        ->name('products.create');

    Route::post('/products', [ProductController::class, 'store'])
        ->name('products.store');

    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])
        ->whereNumber('id')
        ->name('products.edit');

    Route::put('/products/{id}', [ProductController::class, 'update'])
        ->whereNumber('id')
        ->name('products.update');

    Route::delete('/products/{id}', [ProductController::class, 'destroy'])
        ->whereNumber('id')
        ->name('products.destroy');
});

// ======================================
// MAHASISWA
// ======================================

// Pengguna yang sudah login dapat melihat daftar mahasiswa.

Route::middleware('auth')->group(function () {

    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
        ->name('mahasiswa.index');

    // Hanya Admin yang boleh mengelola mahasiswa.

    Route::middleware('role:admin')->group(function () {

        Route::get('/mahasiswa/create', [MahasiswaController::class, 'create'])
            ->name('mahasiswa.create');

        Route::post('/mahasiswa', [MahasiswaController::class, 'store'])
            ->name('mahasiswa.store');

        Route::get('/mahasiswa/{mahasiswa}/edit', [MahasiswaController::class, 'edit'])
            ->name('mahasiswa.edit');

        Route::put('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'update'])
            ->name('mahasiswa.update');

        Route::delete('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'destroy'])
            ->name('mahasiswa.destroy');
    });

    // ======================================
    // PROFIL PENGGUNA
    // ======================================

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// ======================================
// WEB CLIENT REST API
// ======================================

// Mengonsumsi REST API melalui Http Client Laravel.

Route::prefix('client/products')
    ->name('client.products.')
    ->group(function () {

        Route::get('/', [ProductClientController::class, 'index'])
            ->name('index');

        Route::get('/create', [ProductClientController::class, 'create'])
            ->name('create');

        Route::post('/', [ProductClientController::class, 'store'])
            ->name('store');

        Route::get('/{id}/edit', [ProductClientController::class, 'edit'])
            ->whereNumber('id')
            ->name('edit');

        Route::put('/{id}', [ProductClientController::class, 'update'])
            ->whereNumber('id')
            ->name('update');

        Route::delete('/{id}', [ProductClientController::class, 'destroy'])
            ->whereNumber('id')
            ->name('destroy');
    });

// ======================================
// PRAKTIK DEBUGGING
// ======================================

// Praktik dd()
Route::get('/debug/dd', function () {
    $nama = 'Gholib';
    $nilai = 100;

    dd($nama, $nilai);
});

// Praktik dump()
Route::get('/debug/dump', function () {
    $nama = 'Gholib';
    $nilai = 100;

    dump($nama, $nilai);

    return 'Proses dump selesai';
});

// ======================================
// PRAKTIK LOGGING
// ======================================

Route::get('/debug/log', function () {

    Log::info('Praktik INFO berhasil');

    Log::warning('Praktik WARNING berhasil');

    Log::error('Praktik ERROR berhasil');

    Log::debug('Praktik DEBUG berhasil', [
        'nama' => 'Gholib'
    ]);

    return 'Logging berhasil dijalankan';
});

// ======================================
// PRAKTIK EXCEPTION HANDLING
// ======================================

Route::get('/debug/exception', function () {

    try {
        throw new \Exception('Contoh error untuk praktik');
    } catch (\Exception $e) {

        Log::error($e->getMessage());

        return 'Exception berhasil ditangani';
    }
});

Route::get('/cek', function () {
    return 'Environment: ' . app()->environment()
        . ' | Database: ' . DB::connection()->getDatabaseName();
});

// ======================================
// AUTHENTICATION
// ======================================

require __DIR__.'/auth.php';
