<?php

use App\Http\Controllers\Admin\AkunController;
use App\Http\Controllers\Admin\EskulController;
use App\Http\Controllers\Admin\FasilitasController;
use App\Http\Controllers\Admin\KegiatanController;
use App\Http\Controllers\Admin\KontakController;
use App\Http\Controllers\Admin\PengajarController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', [SiteController::class, 'home'])->name('home');

// Profil
Route::get('/profil', [SiteController::class, 'profil'])->name('profil');
Route::get('/profil/sambutan', [SiteController::class, 'sambutan'])->name('profil.sambutan');
Route::get('/profil/kenapa-as-syifa', [SiteController::class, 'kenapa'])->name('profil.kenapa');
Route::get('/profil/testimoni', [SiteController::class, 'testimoni'])->name('profil.testimoni');
Route::get('/profil/sejarah', [SiteController::class, 'sejarah'])->name('profil.sejarah');
Route::get('/profil/visi-misi', [SiteController::class, 'visiMisi'])->name('profil.visimisi');
Route::get('/profil/guru', [SiteController::class, 'guru'])->name('profil.guru');

// Program
Route::redirect('/program', '/program/kelas');
Route::get('/program/kelas', [SiteController::class, 'kelas'])->name('program.kelas');
Route::get('/program/metode', [SiteController::class, 'metode'])->name('program.metode');
Route::get('/program/ekstrakurikuler', [SiteController::class, 'eskul'])->name('program.eskul');
Route::redirect('/program/guru', '/profil/guru'); // alamat lama

Route::get('/kontak', [SiteController::class, 'kontak'])->name('kontak');
Route::get('/fasilitas', [SiteController::class, 'fasilitas'])->name('fasilitas');
Route::get('/galeri', [SiteController::class, 'galeri'])->name('galeri');
Route::get('/galeri/{kegiatan}', [SiteController::class, 'kegiatan'])->whereNumber('kegiatan')->name('galeri.show');

// Cadangan bila symlink public/storage belum dibuat (php artisan storage:link):
// foto unggahan admin tetap tampil. Jika symlink ada, web server melayani file langsung dan route ini tidak terpakai.
Route::get('/storage/{path}', function (string $path) {
    abort_if(str_contains($path, '..') || str_starts_with(basename($path), '.'), 404);
    abort_unless(Storage::disk('public')->exists($path), 404);

    // Simpan di cache browser 7 hari (nama file unik, jadi foto baru tetap langsung tampil)
    return Storage::disk('public')->response($path, null, ['Cache-Control' => 'public, max-age=604800']);
})->where('path', '.*')->name('storage.fallback');

// Login (hanya untuk yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
});

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Area Admin: harus login (include Login) dan role admin
Route::middleware(['auth', 'admin', 'admin.sesi'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/kegiatan');

    // Penanda sesi masih aktif (dipanggil admin.js tiap menit selama halaman admin terbuka)
    Route::get('ping', fn () => response()->noContent())->name('ping');

    // Halaman pengelolaan (tambah / ubah / hapus dalam satu halaman: tabel di kiri, form di kanan)
    Route::resource('profil', ProfilController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('fasilitas', FasilitasController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('program', ProgramController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('eskul', EskulController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('pengajar', PengajarController::class)->only(['store', 'update', 'destroy']);
    Route::resource('kegiatan', KegiatanController::class)->only(['index', 'store', 'update', 'destroy']);

    // Kontak & lokasi: hanya bisa diubah (tidak ditambah / dihapus)
    Route::get('kontak', [KontakController::class, 'index'])->name('kontak.index');
    Route::put('kontak/{id}', [KontakController::class, 'update'])->name('kontak.update');

    // Akun Saya: form-nya berupa popup layar penuh di layout admin, jadi hanya perlu rute simpan
    Route::put('akun', [AkunController::class, 'update'])->name('akun.update');
});
