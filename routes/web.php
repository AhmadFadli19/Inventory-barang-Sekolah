<?php 

use App\Http\Controllers\BarangAtkController;
use App\Http\Controllers\BarangTetapController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LoginController;

    // Rute login tidak memerlukan middleware
    Route::get('/', [LoginController::class, 'index'])->name('login');
    Route::post('/login/proses', [LoginController::class, 'login_proses'])->name('auth-login-proses');
    Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

    // Grup rute dengan middleware 'user'
    Route::middleware(['user'])->group(function () {

    // Rute kategori
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::get('/kategori/show_kategori', [KategoriController::class, 'show_kategori'])->name('kategori.show_kategori');
    Route::get('/kategori/show_kode', [KategoriController::class, 'show_kode'])->name('kategori.show_kode');
    Route::get('/kategori/show_ruangan', [KategoriController::class, 'show_ruangan'])->name('kategori.show_ruangan');
    Route::post('/kategori/submit_kategori', [KategoriController::class, 'submit_kategori'])->name('kategori.submit_kategori');
    Route::post('/kategori/submit_kode', [KategoriController::class, 'submit_kode'])->name('kategori.submit_kode');
    Route::post('/kategori/submit_ruangan', [KategoriController::class, 'submit_ruangan'])->name('kategori.submit_ruangan');
    Route::get('kategori/edit_kategori{id}', [KategoriController::class, 'edit_kategori'])->name('kategori.edit_kategori');
    Route::get('kategori/edit_kode{id}', [KategoriController::class, 'edit_kode'])->name('kategori.edit_kode');
    Route::get('kategori/edit_ruangan{id}', [KategoriController::class, 'edit_ruangan'])->name('kategori.edit_ruangan');
    Route::post('kategori/update_kategori{id}', [KategoriController::class, 'update_kategori'])->name('kategori.update_kategori');
    Route::post('kategori/update_kode{id}', [KategoriController::class, 'update_kode'])->name('kategori.update_kode');
    Route::post('kategori/update_ruangan{id}', [KategoriController::class, 'update_ruangan'])->name('kategori.update_ruangan');
    Route::get('kategori/delete_kategori{id}', [KategoriController::class, 'delete_kategori'])->name('kategori.delete_kategori');
    Route::get('kategori/delete_kode{id}', [KategoriController::class, 'delete_kode'])->name('kategori.delete_kode');
    Route::get('kategori/delete_ruangan{id}', [KategoriController::class, 'delete_ruangan'])->name('kategori.delete_ruangan');

    // Rute barang tetap
    Route::get('searchTetap', [BarangTetapController::class, 'search']);
    Route::get('/barangtetap', [BarangTetapController::class, 'index'])->name('barangtetap.index');
    Route::get('/barangtetap/show', [BarangTetapController::class, 'show'])->name('barangtetap.show');
    Route::get('/barangtetap/create', [BarangTetapController::class, 'create'])->name('barangtetap.create');
    Route::post('/barangtetap/submit', [BarangTetapController::class, 'submit'])->name('barangtetap.submit');
    Route::get('barangtetap/edit{id}', [BarangTetapController::class, 'edit'])->name('barangtetap.edit');
    Route::post('barangtetap/update{id}', [BarangTetapController::class, 'update'])->name('barangtetap.update');
    Route::get('barangtetap/delete{id}', [BarangTetapController::class, 'delete'])->name('barangtetap.delete');
    Route::post('/barangtetap/printSelected', [BarangTetapController::class, 'printSelected'])->name('barangtetap.printSelected');
    Route::get('/barangtetap/print/{id}', [BarangTetapController::class, 'printSingle'])->name('barangtetap.printSingle');
    Route::get('/barangtetap/print-all', [BarangTetapController::class, 'print_all'])->name('barangtetap.print-all');

    // Rute barang ATK
    Route::get('searchAtk', [BarangAtkController::class, 'search']);
    Route::get('searchDashboard', [BarangAtkController::class, 'searchDashboard']);
    Route::get('/barangatk', [BarangAtkController::class, 'index'])->name('barangatk.index');
    Route::get('/barangatk/show', [BarangAtkController::class, 'show'])->name('barangatk.show');
    Route::post('/barangatk/submit', [BarangAtkController::class, 'submit'])->name('barangatk.submit');
    Route::get('barangatk/edit{id}', [BarangAtkController::class, 'edit'])->name('barangatk.edit');
    Route::post('barangatk/update{id}', [BarangAtkController::class, 'update'])->name('barangatk.update');
    Route::get('barangatk/delete{id}', [BarangAtkController::class, 'delete'])->name('barangatk.delete');
    Route::get('dashboard', [BarangAtkController::class, 'dashboard'])->name('dashboard.index');
    Route::post('/history/delete-by-date', [BarangAtkController::class, 'deleteByDate'])->name('history.deleteByDate');
    Route::post('/barangatk/pakai/{id}', [BarangAtkController::class, 'pakaiBarang'])->name('barangatk.pakai');
    Route::post('/barangatk/printSelected', [BarangAtkController::class, 'printSelected'])->name('barangatk.printSelected');
    Route::get('/barangatk/print/{id}', [BarangAtkController::class, 'printSingle'])->name('barangatk.printSingle');
    Route::get('/barangatk/print-all', [BarangAtkController::class, 'print_all'])->name('barangatk.print-all');

});
