<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GemController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AdminPostController;
use App\Http\Controllers\PostInteractionController;
use App\Http\Controllers\ContactController;

// 1. Halaman Publik & Katalog Lelang
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [GemController::class, 'index'])->name('gems.index');
Route::get('/lelang/{slug}', [GemController::class, 'show'])->name('gems.show');

Route::post('/newsletter', [NewsletterController::class, 'subscribe'])
    ->middleware(['honeypot', 'throttle:newsletter'])
    ->name('newsletter.subscribe');

// 2. Autentikasi Pengguna (Khusus Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware(['honeypot', 'throttle:auth']);

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware(['honeypot', 'throttle:auth']);
});

// 3. Rute Member Terautentikasi (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/akun', [AccountController::class, 'index'])->name('account.index');

    Route::post('/lelang/{id}/bid', [GemController::class, 'placeBid'])
        ->middleware('throttle:bidding')
        ->name('gems.bid');

    Route::post('/lelang/{id}/buy-now', [GemController::class, 'buyNow'])
        ->middleware('throttle:bidding')
        ->name('gems.buynow');
});

// 4. Control Panel Khusus Admin (Wajib Login Sebagai Admin)
Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.index');
        Route::post('/tambah-batu', [AdminController::class, 'store'])->name('admin.store');

        Route::get('/gem/{id}/edit', [AdminController::class, 'edit'])->name('admin.gem.edit');
        Route::put('/gem/{id}', [AdminController::class, 'update'])->name('admin.gem.update');
        Route::post('/gem/{id}/close', [AdminController::class, 'closeAuction'])->name('admin.gem.close');
        Route::post('/gem/{id}/extend', [AdminController::class, 'extendAuction'])->name('admin.gem.extend');

        Route::delete('/hapus-batu/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');
        Route::get('/info-batu', [AdminPostController::class, 'index'])->name('admin.posts.index');
        Route::get('/info-batu/buat', [AdminPostController::class, 'create'])->name('admin.posts.create');
        Route::post('/info-batu', [AdminPostController::class, 'store'])->name('admin.posts.store');
        Route::get('/info-batu/{post:id}/edit', [AdminPostController::class, 'edit'])->name('admin.posts.edit');
        Route::put('/info-batu/{post:id}', [AdminPostController::class, 'update'])->name('admin.posts.update');
        Route::delete('/info-batu/{post:id}', [AdminPostController::class, 'destroy'])->name('admin.posts.destroy');
        Route::delete('/info-batu/komentar/{comment}', [PostInteractionController::class, 'destroyComment'])->name('admin.posts.comment.destroy');

    });
    
    Route::get('/info-batu', [PostController::class, 'index'])->name('posts.index');
    Route::get('/info-batu/{post}', [PostController::class, 'show'])->name('posts.show');

    Route::middleware('auth')->group(function () {
    Route::post('/info-batu/{post}/like', [PostInteractionController::class, 'toggleLike'])
        ->middleware('throttle:30,1')->name('posts.like');
    Route::post('/info-batu/{post}/komentar', [PostInteractionController::class, 'storeComment'])
        ->middleware('throttle:5,1')->name('posts.comment');
});

Route::get('/kontak', [ContactController::class, 'index'])->name('kontak');
Route::get('/info-batu', [PostController::class, 'index'])->name('posts.index');
Route::get('/info-batu/{post}', [PostController::class, 'show'])->name('posts.show');

