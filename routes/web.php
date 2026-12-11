<?php

use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

// Route dasar GET & POST dengan nama route
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [HomeController::class, 'tentang'])->name('tentang');
Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak');
Route::post('/kontak', [HomeController::class, 'kirimKontak'])->name('kontak.kirim');

Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
Route::get('/kelas/{slug}', [KelasController::class, 'show'])->name('kelas.show');
Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel.index');
Route::get('/artikel/{slug}', [ArtikelController::class, 'show'])->name('artikel.show');

// Parameter wajib
Route::get('/salam/{nama}', [HomeController::class, 'salam'])->name('salam');
// Parameter opsional dengan nilai default di controller
Route::get('/sapa/{nama?}', [HomeController::class, 'sapa'])->name('sapa');
// Parameter dengan batasan angka
Route::get('/kuadrat/{angka}', function (int $angka) {
    return "Kuadrat dari $angka adalah ".($angka ** 2);
})->whereNumber('angka')->name('kuadrat');

// Route group dengan prefix dan nama route
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/laporan', [HomeController::class, 'laporan'])->name('laporan');
});

// Resource controller
Route::resource('produk', ProdukController::class);
