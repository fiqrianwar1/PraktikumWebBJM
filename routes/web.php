<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\TransaksiController;

// 1. Route Halaman Utama (Tampilkan Form Login)
Route::get('/', function () {
    return view('login');
})->name('login.form'); // Opsional, kasih nama biar rapi

// 2. Route Proses Login (WAJIB DIBERI NAMA 'login')
// Karena di form action kita panggil {{ route('login') }}
Route::post('/login', [LoginController::class, 'login'])->name('login');

//ini route admin
Route::get('/admin', [AdminController::class, 'admin']);

//routing crud Barang
Route::get('/admin/barang', [AdminController::class, 'barang']); //ini untuk menampilkan data
Route::get('/admin/barang/tambah', [AdminController::class, 'tambah_barang']); //ini untuk menampilkan form tambah
Route::get('/admin/barang/edit/{id}', [AdminController::class, 'edit_barang']); //ini untuk menampilkan form edit
Route::get('/admin/barang/delete/{id}', [AdminController::class, 'delete_barang']); //ini untuk menghapus data
Route::post('/admin/barang/simpan', [AdminController::class, 'simpan_barang']); //ini untuk menyimpan data
Route::post('/admin/barang/update/{id}', [AdminController::class, 'update_barang']); //ini untuk mengupdate data

Route::get('/admin/laporan', [LaporanController::class, 'index']); //ini untuk menampilkan halaman laporan
Route::get('/admin/laporan/barang', [LaporanController::class, 'cetak_barang']); //ini untuk cetak barang

// --- Transaksi Barang Masuk ---
Route::get('/admin/masuk', [TransaksiController::class, 'index_masuk']);         // Halaman List Riwayat
Route::get('/admin/masuk/tambah', [TransaksiController::class, 'create_masuk']); // Halaman Form Tambah
Route::post('/admin/masuk/simpan', [TransaksiController::class, 'store_masuk']); // Aksi Simpan

// --- Transaksi Barang Keluar ---
Route::get('/admin/keluar', [TransaksiController::class, 'index_keluar']);         // Halaman List Riwayat
Route::get('/admin/keluar/tambah', [TransaksiController::class, 'create_keluar']); // Halaman Form Tambah
Route::post('/admin/keluar/simpan', [TransaksiController::class, 'store_keluar']); // Aksi Simpan

Route::get('/kasir', function () {
    return view('layouts.master');
});

// Tambahkan di routes/web.php paling bawah
Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');