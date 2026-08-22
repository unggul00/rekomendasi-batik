<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BatikController;
use App\Http\Controllers\AuthController;

// ── BERANDA (PUBLIK, TIDAK PERLU LOGIN) ──
Route::get('/', function () {
    return view('beranda');
})->name('beranda');

Route::get('/tentang-kami', function () {
    return view('tentang');
})->name('tentang');

// ── LOGIN & REGISTER USER BIASA ──
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'proses'])->name('login.proses');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.proses');

// ── LOGIN ADMIN (terpisah) ──
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'prosesAdmin'])->name('admin.login.proses');

// ── LOGOUT (dipakai keduanya) ──
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── USER (KATALOG & DETAIL) — WAJIB LOGIN ──
Route::get('/katalog', [BatikController::class, 'index'])->name('batik.katalog')->middleware('auth');
Route::get('/detail/{id}', [BatikController::class, 'show'])->name('batik.detail')->middleware('auth');
Route::post('/detail/{id}/komentar', [BatikController::class, 'storeKomentar'])->name('komentar.store')->middleware('auth');


// ── ADMIN (DILINDUNGI: HANYA USER DENGAN ROLE ADMIN) ──
Route::middleware('auth')->group(function () {
    
    // Group khusus pengecekan Admin menggunakan Route Group Middleware
    Route::group(['middleware' => function ($request, $next) {
        if (!auth()->user()->isAdmin()) {
            return redirect()->route('batik.katalog')->with('error', 'Anda tidak memiliki akses admin.');
        }
        return $next($request);
    }], function () {

        // Manajemen Batik
        Route::prefix('admin/batik')->name('admin.batik.')->group(function () {
            Route::get('/tambah', [BatikController::class, 'create'])->name('tambah');
            Route::post('/store', [BatikController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [BatikController::class, 'edit'])->name('edit');
            Route::put('/{id}', [BatikController::class, 'update'])->name('update');
            Route::delete('/{id}', [BatikController::class, 'destroy'])->name('destroy');
        });

        // Dashboard & Komentar Admin
        Route::get('/admin/dashboard', [BatikController::class, 'adminIndex'])->name('admin.dashboard');
        Route::get('/admin/komentar', [BatikController::class, 'adminKomentar'])->name('admin.komentar');
        Route::delete('/admin/komentar/{id}', [BatikController::class, 'destroyKomentar'])->name('admin.komentar.destroy');
        
    });

});


// ── SERVE GAMBAR PRODUK ──
Route::get('/storage/produk/{filename}', function ($filename) {
    $path = storage_path('app/public/produk/' . $filename);
    if (!file_exists($path)) abort(404);
    return response()->file($path);
});