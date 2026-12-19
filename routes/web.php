<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelaporController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SuperAdminOtpController;
use Illuminate\Support\Facades\Route;

// ================= AREA PUBLIK =================
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/cek-rekening', [PublicController::class, 'checkAccount'])->name('public.check');
Route::get('/daftar-penipuan', [PublicController::class, 'scamList'])->name('public.scams');
Route::get('/edukasi', [PublicController::class, 'education'])->name('public.education');
Route::get('/edukasi/{slug}', [PublicController::class, 'educationDetail'])->name('public.education.detail');
Route::get('/syarat-ketentuan', [PublicController::class, 'terms'])->name('public.terms');

// ================= AUTENTIKASI =================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:20,1')->name('login.post');
Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:15,1')->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ================= OTP SUPER ADMIN =================
Route::middleware(['auth', 'role:super_admin'])->prefix('superadmin/otp')->name('superadmin.otp.')->group(function () {
    Route::get('/', [SuperAdminOtpController::class, 'showForm'])->name('form');
    Route::post('/verifikasi', [SuperAdminOtpController::class, 'verify'])->name('verify');
    Route::post('/kirim-ulang', [SuperAdminOtpController::class, 'resend'])->name('resend');
});

// ================= AREA PELAPOR =================
Route::middleware(['auth', 'role:pelapor,admin,super_admin'])->prefix('pelapor')->name('pelapor.')->group(function () {
    Route::get('/dashboard', [PelaporController::class, 'dashboard'])->name('dashboard');
    Route::get('/laporan/buat', [PelaporController::class, 'create'])->name('reports.create');
    Route::post('/laporan', [PelaporController::class, 'store'])->name('reports.store');
    Route::get('/laporan/{report}', [PelaporController::class, 'show'])->name('reports.show');
    Route::get('/laporan/{report}/edit', [PelaporController::class, 'edit'])->name('reports.edit');
    Route::put('/laporan/{report}', [PelaporController::class, 'update'])->name('reports.update');
    Route::delete('/laporan/{report}', [PelaporController::class, 'destroy'])->name('reports.destroy');
});

// ================= AREA ADMIN & SUPER ADMIN =================
Route::middleware(['auth', 'role:admin,super_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Verifikasi Laporan
    Route::get('/laporan', [AdminController::class, 'reports'])->name('reports.index');
    Route::get('/laporan/{report}', [AdminController::class, 'showReport'])->name('reports.show');
    Route::post('/laporan/{report}/verifikasi', [AdminController::class, 'verifyReport'])->name('reports.verify');
    Route::delete('/laporan/{report}', [AdminController::class, 'deleteReport'])->name('reports.destroy');

    // Kelola Kategori
    Route::get('/kategori', [AdminController::class, 'categories'])->name('categories.index');
    Route::post('/kategori', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/kategori/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/kategori/{category}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');

    // Kelola Edukasi & Tips
    Route::get('/edukasi', [AdminController::class, 'educations'])->name('educations.index');
    Route::post('/edukasi', [AdminController::class, 'storeEducation'])->name('educations.store');
    Route::put('/edukasi/{education}', [AdminController::class, 'updateEducation'])->name('educations.update');
    Route::delete('/edukasi/{education}', [AdminController::class, 'destroyEducation'])->name('educations.destroy');

    // Blacklist & Ekspor
    Route::get('/blacklist', [AdminController::class, 'blacklist'])->name('blacklist.index');
    Route::get('/blacklist/ekspor-csv', [AdminController::class, 'exportBlacklistCsv'])->name('blacklist.export');

    // Khusus Super Admin: Kelola Pengguna, Sesi Login & Activity Log
    Route::middleware(['role:super_admin'])->group(function () {
        Route::get('/pengguna', [AdminController::class, 'users'])->name('users.index');
        Route::post('/pengguna', [AdminController::class, 'storeUser'])->name('users.store');
        Route::put('/pengguna/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::post('/pengguna/{user}/blokir', [AdminController::class, 'toggleBlockUser'])->name('users.toggle-block');
        Route::post('/pengguna/{user}/unlock', [AdminController::class, 'unlockUser'])->name('users.unlock');
        Route::delete('/pengguna/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
        Route::post('/sesi/{sessionId}/cabut', [AdminController::class, 'revokeSession'])->name('sessions.revoke');
        Route::get('/activity-logs', [AdminController::class, 'activityLogs'])->name('activity-logs.index');
    });
});
Route::get('/captcha/refresh', function () {
    return response()->json([
        'question' => \App\Services\CaptchaService::generateQuestion(),
        'challenge_id' => 'WSP-' . strtoupper(bin2hex(random_bytes(2))),
    ]);
})->name('captcha.refresh');
