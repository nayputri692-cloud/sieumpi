<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UmkmController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\EventController;

// ==========================================
// RUTE PUBLIK
// ==========================================
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/stand/{id}', [LandingController::class, 'show'])->name('stand.detail');
Route::get('/produk/{id}', [LandingController::class, 'showProduk'])->name('produk.detail');

Route::get('/login', [AuthController::class, 'login'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->name('register.umkm')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ==========================================
// RUTE KHUSUS (WAJIB LOGIN)
// ==========================================
Route::middleware(['auth'])->group(function () {
    
    // --- ADMIN ---
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/stand', function () { return view('admin.stand'); })->name('admin.stand');
    
    // RUTE EVENT
    Route::get('/admin/event', [EventController::class, 'index'])->name('admin.event');
    Route::post('/admin/event', [EventController::class, 'store'])->name('admin.event.store');
    
    // RUTE UMKM ADMIN
    Route::get('/admin/umkm/create', [AdminController::class, 'create'])->name('admin.umkm.create');
    Route::post('/admin/umkm', [AdminController::class, 'store'])->name('admin.umkm.store');
    Route::post('/admin/umkm/{id}/approve', [AdminController::class, 'approve'])->name('admin.umkm.approve');
    Route::get('/admin/umkm/{id}/edit', [AdminController::class, 'edit'])->name('admin.umkm.edit');
    Route::put('/admin/umkm/{id}', [AdminController::class, 'update'])->name('admin.umkm.update');
    Route::delete('/admin/umkm/{id}', [AdminController::class, 'destroy'])->name('admin.umkm.destroy');

    // --- UMKM ---
    Route::get('/umkm/dashboard', [UmkmController::class, 'dashboard'])->name('umkm.dashboard');
    Route::get('/umkm/profil', [UmkmController::class, 'editProfil'])->name('umkm.profil');
    Route::put('/umkm/profil', [UmkmController::class, 'updateProfil'])->name('umkm.profil.update');
    
    Route::post('/umkm/produk', [ProdukController::class, 'store'])->name('umkm.produk.store');
    Route::get('/umkm/produk/{id}/edit', [ProdukController::class, 'edit'])->name('umkm.produk.edit');
    Route::put('/umkm/produk/{id}', [ProdukController::class, 'update'])->name('umkm.produk.update');
    Route::delete('/umkm/produk/{id}', [ProdukController::class, 'destroy'])->name('umkm.produk.destroy');
});