<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\UlasanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Route::get('/login', function () {
    return redirect('/');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/books', function () {
    return view('books');
})->name('books')->middleware('auth');

Route::get('/dashboardadmin', [App\Http\Controllers\DashboardAdminController::class, 'index'])->name('dashboardadmin')->middleware(['auth', 'role:admin']);

Route::get('/dashboardadmin', [App\Http\Controllers\DashboardAdminController::class, 'index'])->name('dashboardadmin')->middleware(['auth', 'role:admin']);
Route::get('/dashboardadmin2', function () {
    return view('dashboardadmin2');
})->name('dashboardadmin2')->middleware(['auth', 'role:admin']);
Route::get('/dashboardadmin3', function () {
    return view('dashboardadmin3');
})->name('dashboardadmin3')->middleware(['auth', 'role:admin']);

Route::middleware(['auth','role:admin'])->group(function () {
    Route::post('/petugas', [App\Http\Controllers\PetugasController::class, 'store'])->name('petugas.store');
    Route::delete('/petugas/{id}', [App\Http\Controllers\PetugasController::class, 'destroy'])->name('petugas.destroy');
    // Admin: delete user
    Route::delete('/user/{id}', [App\Http\Controllers\UserController::class, 'destroy'])->name('user.destroy');
    // Admin: show all ulasan
    Route::get('/admin/ulasan', [UlasanController::class, 'index'])->name('ulasan.index');
});

Route::get('/dashboardadmin4', [PeminjamanController::class, 'adminIndex'])->name('dashboardadmin4')->middleware(['auth', 'role:admin']);

Route::get('/dashboardpetugas', function () {
    $buku = \App\Models\Buku::with('kategoris')->get();
    $kategoris = \App\Models\KategoriBuku::all();
    return view('dashboardpetugas', compact('buku', 'kategoris'));
})->name('dashboardpetugas')->middleware(['auth', 'role:petugas']);

Route::get('/dashboardpetugas2', function () {
    $peminjaman = \App\Models\Peminjaman::with(['user','buku'])->orderBy('PeminjamanID','desc')->get();
    return view('dashboardpetugas2', compact('peminjaman'));
})->name('dashboardpetugas2')->middleware(['auth', 'role:petugas']);

use App\Http\Controllers\BukuController;

Route::get('/books', [BukuController::class, 'index'])->name('books');
Route::get('/books/{id}', [BukuController::class, 'show'])->name('detailbooks');

Route::middleware(['auth','role:admin,petugas'])->group(function () {
    Route::get('/books/create', [BukuController::class, 'create'])->name('books.create');
    Route::post('/books', [BukuController::class, 'store'])->name('books.store');
    // Edit / Update / Destroy
    Route::get('/books/{id}/edit', [BukuController::class, 'edit'])->name('books.edit');
    Route::get('/books/{id}/edit2', [BukuController::class, 'edit2'])->name('books.edit2');
    Route::put('/books/{id}', [BukuController::class, 'update'])->name('books.update');
    Route::delete('/books/{id}', [BukuController::class, 'destroy'])->name('books.destroy');
});


use App\Http\Controllers\KategoriBukuController;

Route::middleware(['auth','role:admin,petugas'])->group(function () {
    Route::post('/kategoribuku', [KategoriBukuController::class, 'store'])->name('kategoribuku.store');
});

Route::get('/read/{filename}', function ($filename) {
    return view('read', ['filename' => $filename]);
});

Route::middleware(['auth'])->group(function () {
    // Admin Profile
    Route::get('/profile', function () {
        return view('profiladmin');
    })->name('profile')->middleware('role:admin');

    // Petugas Profile
    Route::get('/profile-petugas', function () {
        return view('profilpetugas');
    })->name('profile.petugas')->middleware('role:petugas');

    Route::get('/profile/edit', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/upload-foto', [App\Http\Controllers\ProfileController::class, 'uploadFoto'])->name('profile.uploadFoto');

    Route::get('/peminjaman/riwayat', [PeminjamanController::class, 'riwayat'])->name('peminjaman.riwayat');
    Route::get('/peminjaman/create/{bukuId}', [PeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::post('/peminjaman/kembalikan/{id}', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');

    // Ulasan routes
    Route::post('/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');
    Route::put('/ulasan/{id}', [UlasanController::class, 'update'])->name('ulasan.update');
    Route::delete('/ulasan/{id}', [UlasanController::class, 'destroy'])->name('ulasan.destroy');
});

Route::middleware(['auth','role:admin,petugas'])->group(function () {
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::post('/peminjaman/confirm/{id}', [PeminjamanController::class, 'confirm'])->name('peminjaman.confirm');
    Route::post('/peminjaman/confirm-return/{id}', [PeminjamanController::class, 'confirmReturn'])->name('peminjaman.confirmReturn');
    Route::post('/peminjaman/reject/{id}', [PeminjamanController::class, 'reject'])->name('peminjaman.reject');
    Route::post('/peminjaman/cancel/{id}', [PeminjamanController::class, 'cancel'])->name('peminjaman.cancel');
    Route::post('/peminjaman/scan', [PeminjamanController::class, 'scan'])->name('peminjaman.scan');
    Route::get('/peminjaman/scan', [PeminjamanController::class, 'scanQrPage'])->name('peminjaman.scan');
    Route::get('/admin/peminjaman', [PeminjamanController::class, 'adminIndex'])->name('admin.peminjaman');
    Route::post('/peminjaman/get-by-code', [PeminjamanController::class, 'getPeminjamanByCode'])->name('peminjaman.getByCode');
    Route::get('/peminjaman/export-pdf', [PeminjamanController::class, 'exportPdf'])->name('peminjaman.exportPdf');
});

// Koleksi Pribadi Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/koleksi', [App\Http\Controllers\KoleksiPribadiController::class, 'index'])->name('koleksi.index');
    Route::post('/koleksi', [App\Http\Controllers\KoleksiPribadiController::class, 'store'])->name('koleksi.store');
    Route::delete('/koleksi/{id}', [App\Http\Controllers\KoleksiPribadiController::class, 'destroy'])->name('koleksi.destroy');
    Route::delete('/koleksi-buku/{bukuId}', [App\Http\Controllers\KoleksiPribadiController::class, 'destroyByBuku'])->name('koleksi.destroyByBuku');
    Route::get('/koleksi/check/{bukuId}', [App\Http\Controllers\KoleksiPribadiController::class, 'isInCollection'])->name('koleksi.check');
});

