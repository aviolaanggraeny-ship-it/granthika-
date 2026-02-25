<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController, BookController, FavoritController, PeminjamanController,
    RiwayatController, ProfilController, DashboardController,
    NotificationController, AdminDashboardController, PetugasDashboardController,
    UserController, ExportController, UlasanController
};

/*
|--------------------------------------------------------------------------
| 1. PUBLIC & LANDING PAGE
|--------------------------------------------------------------------------
*/
Route::get('/', function () { return view('user.landing'); });
Route::get('/buku/detail/{id}', [BookController::class, 'detail'])->name('buku.detail');

/*
|--------------------------------------------------------------------------
| 2. AUTHENTICATION (UNIFIED)
|--------------------------------------------------------------------------
*/
Route::middleware('guest:web,admin,petugas')->group(function () {
    // User Auth
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    // Admin Auth
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    
    // Petugas Auth
    Route::get('/petugas/login', [AuthController::class, 'showPetugasLogin'])->name('petugas.login');
    
    // Unified Login Post (Satu rute untuk semua)
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
    Route::post('/petugas/login', [AuthController::class, 'login'])->name('petugas.login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| 3. UNIVERSAL & MODERASI
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:web,admin,petugas'])->group(function () {
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil/update', [ProfilController::class, 'update'])->name('profil.update');
    Route::post('/ulasan/store/{id}', [UlasanController::class, 'store'])->name('ulasan.store');
    Route::get('/peminjaman/cetak-detail/{id}', [PeminjamanController::class, 'cetakDetail'])->name('peminjaman.cetak_detail');

});

Route::middleware(['auth:admin,petugas'])->group(function () {
    Route::delete('/ulasan/hapus/{id}', [UlasanController::class, 'destroy'])->name('ulasan.delete');
});

/*
|--------------------------------------------------------------------------
| 4. USER ROUTES (WEB GUARD)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:web')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/koleksi', [BookController::class, 'index'])->name('koleksi');
    Route::get('/notif', [NotificationController::class, 'index'])->name('notif');

    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman');
    Route::get('/peminjaman/detail/{id}', [PeminjamanController::class, 'show'])->name('peminjaman.detail');
    Route::post('/pinjam/simpan', [PeminjamanController::class, 'simpan'])->name('pinjam.simpan');
    Route::post('/peminjaman/kembalikan/{id}', [RiwayatController::class, 'kembalikan'])->name('peminjaman.kembalikan');

    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat');
    Route::get('/ulasan/create/{book_id}', [UlasanController::class, 'create'])->name('ulasan.create');

    Route::post('/favorit/tambah', [FavoritController::class, 'store'])->name('favorit.store');
    Route::get('/favorit', [FavoritController::class, 'index'])->name('favorit');
    Route::delete('/favorit/{id}', [FavoritController::class, 'destroy'])->name('favorit.destroy');
    Route::get('/favorit/check/{bookTitle}', [FavoritController::class, 'checkStatus'])->name('favorit.check');
});

/*
|--------------------------------------------------------------------------
| 5. ADMIN ROUTES (ADMIN GUARD)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/notif', [NotificationController::class, 'notif'])->name('notif'); 

    Route::get('/koleksi', [BookController::class, 'adminIndex'])->name('koleksi.index');
    Route::get('/koleksi/search', [BookController::class, 'adminIndex'])->name('koleksi.search');
    Route::get('/koleksi/tambah', [BookController::class, 'create'])->name('koleksi.create');
    Route::post('/koleksi/simpan', [BookController::class, 'store'])->name('koleksi.store');
    Route::get('/koleksi/{id}/edit', [BookController::class, 'edit'])->name('koleksi.edit');
    Route::put('/koleksi/{id}/update', [BookController::class, 'update'])->name('koleksi.update');
    Route::delete('/koleksi/{id}/hapus', [BookController::class, 'destroy'])->name('koleksi.destroy');

    Route::get('/kategori', [BookController::class, 'kategoriIndex'])->name('kategori.index');
    Route::post('/kategori/simpan', [BookController::class, 'kategoriStore'])->name('kategori.store');
    Route::get('/kategori/tambah', [BookController::class, 'kategoriCreate'])->name('kategori.create');
    Route::get('/kategori/{nama}/edit', [BookController::class, 'kategoriEdit'])->name('kategori.edit');
    Route::put('/kategori/{nama}/update', [BookController::class, 'kategoriUpdate'])->name('kategori.update');
    Route::delete('/kategori/hapus/{nama}', [BookController::class, 'kategoriDestroy'])->name('kategori.destroy');

    Route::get('/pengguna', [UserController::class, 'index'])->name('pengguna.index');
    Route::get('/pengguna/tambah', [UserController::class, 'create'])->name('pengguna.create');
    Route::post('/pengguna/simpan', [UserController::class, 'store'])->name('pengguna.store');
    Route::get('/pengguna/{id}/edit', [UserController::class, 'edit'])->name('pengguna.edit');
    Route::put('/pengguna/{id}/update', [UserController::class, 'update'])->name('pengguna.update');
    Route::delete('/pengguna/{id}/hapus', [UserController::class, 'destroy'])->name('pengguna.destroy');
    Route::get('/anggota', [UserController::class, 'anggotaIndex'])->name('anggota.index');

    Route::get('/peminjaman-buku', [PeminjamanController::class, 'adminIndex'])->name('peminjaman.index');
    Route::get('/peminjaman/detail/{id}', [PeminjamanController::class, 'adminShow'])->name('peminjaman.show'); 
    Route::post('/peminjaman-buku/{id}/konfirmasi', [PeminjamanController::class, 'konfirmasi'])->name('peminjaman.konfirmasi');
    Route::post('/peminjaman-buku/{id}/tolak', [PeminjamanController::class, 'tolak'])->name('peminjaman.tolak');
    Route::post('/peminjaman-buku/{id}/konfirmasi-final', [PeminjamanController::class, 'konfirmasiSelesai'])->name('peminjaman.konfirmasiSelesai');

    Route::get('/export/buku', [ExportController::class, 'bukuPdf'])->name('koleksi.export.pdf');
    Route::get('/export/pengguna', [ExportController::class, 'penggunaPdf'])->name('pengguna.export.pdf');
    Route::get('/export/peminjaman', [ExportController::class, 'peminjamanPdf'])->name('peminjaman.export.pdf');
});

/*
|--------------------------------------------------------------------------
| 6. PETUGAS ROUTES (PETUGAS GUARD)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:petugas')->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', [PetugasDashboardController::class, 'index'])->name('dashboard');
    Route::get('/notif', [PeminjamanController::class, 'notif'])->name('notif');

    Route::get('/peminjaman', [PeminjamanController::class, 'petugasIndex'])->name('peminjaman.index');
    Route::get('/peminjaman/{id}/detail', [PeminjamanController::class, 'petugasShow'])->name('peminjaman.show');

    Route::get('/koleksi', [BookController::class, 'adminIndex'])->name('koleksi.index');
    Route::get('/koleksi/tambah', [BookController::class, 'create'])->name('koleksi.create');
    Route::post('/koleksi/simpan', [BookController::class, 'store'])->name('koleksi.store');
    Route::get('/koleksi/{id}/edit', [BookController::class, 'edit'])->name('koleksi.edit');
    Route::put('/koleksi/{id}/update', [BookController::class, 'update'])->name('koleksi.update');
    Route::delete('/koleksi/{id}/hapus', [BookController::class, 'destroy'])->name('koleksi.destroy');
    Route::get('/koleksi/search', [BookController::class, 'adminIndex'])->name('koleksi.search');

    Route::get('/kategori', [BookController::class, 'kategoriIndex'])->name('kategori.index');
    Route::post('/kategori/simpan', [BookController::class, 'kategoriStore'])->name('kategori.store');
    Route::get('/kategori/tambah', [BookController::class, 'kategoriCreate'])->name('kategori.create');

    Route::get('/pengguna', [UserController::class, 'index'])->name('pengguna.index');

    Route::post('/peminjaman-buku/{id}/konfirmasi', [PeminjamanController::class, 'konfirmasi'])->name('peminjaman.konfirmasi');
    Route::post('/peminjaman-buku/{id}/tolak', [PeminjamanController::class, 'tolak'])->name('peminjaman.tolak');
    Route::post('/peminjaman-buku/{id}/konfirmasi-final', [PeminjamanController::class, 'konfirmasiSelesai'])->name('peminjaman.konfirmasiSelesai');

    Route::get('/export/buku', [ExportController::class, 'bukuPdf'])->name('koleksi.export.pdf');
    Route::get('/export/pengguna', [ExportController::class, 'penggunaPdf'])->name('pengguna.export.pdf');
    Route::get('/export/peminjaman', [ExportController::class, 'peminjamanPdf'])->name('peminjaman.export.pdf');
});