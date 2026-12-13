<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminPostController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GemController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PostInteractionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminContactController;
use App\Http\Controllers\AdminNewsletterController; 
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminOrderController;


// 1. Halaman Publik & Katalog Lelang
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [GemController::class, 'index'])->name('gems.index');
Route::get('/lelang/{slug}', [GemController::class, 'show'])->name('gems.show');

Route::post('/newsletter', [NewsletterController::class, 'subscribe'])
    ->middleware(['honeypot', 'throttle:newsletter'])
    ->name('newsletter.subscribe');

Route::get('/kontak', [ContactController::class, 'index'])->name('kontak');
Route::get('/info-batu', [PostController::class, 'index'])->name('posts.index');
Route::get('/info-batu/{post}', [PostController::class, 'show'])->name('posts.show');

// 2. Autentikasi Pengguna (Khusus Guest)
Route::middleware('guest')->group(function () {
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware(['honeypot', 'throttle:auth']);

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware(['honeypot', 'throttle:auth']);

    // Verifikasi OTP WhatsApp
    Route::get('/verifikasi-otp', [AuthController::class, 'showOtpForm'])->name('otp.notice');
    Route::post('/verifikasi-otp', [AuthController::class, 'verifyOtp'])
        ->middleware('throttle:auth')
        ->name('otp.verify');
    Route::post('/kirim-ulang-otp', [AuthController::class, 'resendOtp'])
        ->middleware('throttle:6,1')
        ->name('otp.resend');

    
    Route::get('/lupa-sandi', [PasswordResetController::class, 'showRequestForm'])->name('password.request');
    Route::post('/lupa-sandi', [PasswordResetController::class, 'requestHelp'])
    ->middleware(['honeypot', 'throttle:auth'])
    ->name('password.help');
});

// 3. Rute Member Terautentikasi (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::put('/akun/profil', [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::put('/akun/sandi', [AccountController::class, 'updatePassword'])->name('account.password.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/akun', [AccountController::class, 'index'])->name('account.index');

    Route::post('/lelang/{id}/bid', [GemController::class, 'placeBid'])
        ->middleware('throttle:bidding')
        ->name('gems.bid');

    Route::post('/lelang/{id}/buy-now', [GemController::class, 'buyNow'])
        ->middleware('throttle:bidding')
        ->name('gems.buynow');

    Route::post('/info-batu/{post}/like', [PostInteractionController::class, 'toggleLike'])
        ->middleware('throttle:30,1')
        ->name('posts.like');

    Route::post('/info-batu/{post}/komentar', [PostInteractionController::class, 'storeComment'])
        ->middleware('throttle:5,1')
        ->name('posts.comment');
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

        Route::get('/kontak', [AdminContactController::class, 'edit'])->name('admin.contact.edit');
        Route::put('/kontak', [AdminContactController::class, 'update'])->name('admin.contact.update');

        Route::get('/newsletter', [AdminNewsletterController::class, 'index'])->name('admin.newsletter.index');
        Route::get('/newsletter/export', [AdminNewsletterController::class, 'export'])->name('admin.newsletter.export');
        Route::delete('/newsletter/{id}', [AdminNewsletterController::class, 'destroy'])->name('admin.newsletter.destroy');

        Route::get('/users', [AdminUserController::class, 'index'])->name('admin.users.index');
        Route::post('/users/{id}/reset-password', [AdminUserController::class, 'resetPassword'])->name('admin.users.reset-password');

        Route::post('/users/{id}/toggle-block', [AdminUserController::class, 'toggleBlock'])->name('admin.users.toggle-block');

        Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('admin.orders.index');
        Route::post('/pesanan/{id}/shipping', [AdminOrderController::class, 'updateShipping'])->name('admin.orders.shipping');
    });