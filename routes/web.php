<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;

Route::get('/test-session', function (\Illuminate\Http\Request $request) {
    $request->session()->put('test', 'berhasil');
    return response()->json([
        'session_id' => $request->session()->getId(),
        'driver' => config('session.driver')
    ]);
});
Route::get('/test-cookie', function () {
    $file = null;
    $line = null;
    $sent = headers_sent($file, $line);

    return response()->json([
        'headers_sent' => $sent,
        'output_file' => $file,
        'output_line' => $line,
    ])->withCookie(cookie('manual_test', 'works', 120));
});
Route::get('/', [PageController::class, 'home']);
Route::get('/tentang', [PageController::class, 'tentang']);
Route::get('/berita', [PageController::class, 'berita'])->name('berita');
Route::get('/berita/{slug}', [PageController::class, 'detailBerita'])->name('berita.detail');
Route::get('/galeri', [PageController::class, 'galeri']);
Route::get('/kontak', [PageController::class, 'kontak']);
Route::post('/kontak', [PageController::class, 'kirimPesan'])->name('kontak.kirim');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('berita', \App\Http\Controllers\Admin\BeritaController::class);
    Route::resource('galeri', \App\Http\Controllers\Admin\GaleriController::class);

    Route::get('/halaman', [\App\Http\Controllers\Admin\HalamanController::class, 'index'])->name('halaman.index');
    Route::put('/halaman/{id}', [\App\Http\Controllers\Admin\HalamanController::class, 'update'])->name('halaman.update');

    Route::get('/pesan', [\App\Http\Controllers\Admin\PesanController::class, 'index'])->name('pesan.index');
    Route::get('/pesan/{id}', [\App\Http\Controllers\Admin\PesanController::class, 'show'])->name('pesan.show');
    Route::delete('/pesan/{id}', [\App\Http\Controllers\Admin\PesanController::class, 'destroy'])->name('pesan.destroy');
});
