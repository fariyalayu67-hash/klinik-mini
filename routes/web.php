<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ResetPasswordController;

// Home - Redirect ke Login User
Route::get('/', function () {
    return redirect()->route('auth.login-user');
});

// Test Routes
Route::get('/test-routes', function () {
    return view('test_routes');
});

Route::get('/test-simple-links', function () {
    return view('test_simple_links');
});

// Auth Routes - Guest Only
Route::middleware('guest')->group(function () {
    // Login User
    Route::get('/login', [AuthController::class, 'showLoginUser'])->name('auth.login-user');
    Route::post('/login', [AuthController::class, 'loginUser'])->name('auth.login-user.post');

    // Login Admin
    Route::get('/admin/login', [AuthController::class, 'showLoginAdmin'])->name('auth.login-admin');
    Route::post('/admin/login', [AuthController::class, 'loginAdmin'])->name('auth.login-admin.post');

    // Register User
    Route::get('/register', [AuthController::class, 'showRegisterUser'])->name('auth.register-user');
    Route::post('/register', [AuthController::class, 'registerUser'])->name('auth.register-user.post');

    // Register Admin
    Route::get('/admin/register', [AuthController::class, 'showRegisterAdmin'])->name('auth.register-admin');
    Route::post('/admin/register', [AuthController::class, 'registerAdmin'])->name('auth.register-admin.post');

    // Forgot Password - User
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

    // Forgot Password - Admin
    Route::get('/admin/forgot-password', [AuthController::class, 'showForgotPasswordAdmin'])->name('password.request.admin');
    Route::post('/admin/forgot-password', [AuthController::class, 'sendResetLinkAdmin'])->name('password.email.admin');
    Route::get('/admin/reset-password/{token}', [AuthController::class, 'showResetPasswordAdmin'])->name('password.reset.admin');
    Route::post('/admin/reset-password', [AuthController::class, 'resetPasswordAdmin'])->name('password.update.admin');
});

// User Routes
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/antrian/create', [UserController::class, 'createAntrian'])->name('user.antrian.create');
    Route::post('/antrian', [UserController::class, 'storeAntrian'])->name('user.antrian.store');
    Route::patch('/antrian/{antrian}/cancel', [UserController::class, 'cancelAntrian'])->name('user.antrian.cancel');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Poli Management
    Route::resource('/admin/poli', \App\Http\Controllers\Admin\PoliController::class, ['as' => 'admin']);

    // Dokter Management
    Route::resource('/admin/dokter', \App\Http\Controllers\Admin\DokterController::class, ['as' => 'admin']);

    // Antrian Management
    Route::get('/admin/antrian', [\App\Http\Controllers\Admin\AntrianController::class, 'index'])->name('admin.antrian.index');
    Route::post('/admin/antrian/{antrian}/call-next', [\App\Http\Controllers\Admin\AntrianController::class, 'callNext'])->name('admin.antrian.call-next');
    Route::patch('/admin/antrian/{antrian}/status', [\App\Http\Controllers\Admin\AntrianController::class, 'updateStatus'])->name('admin.antrian.update-status');

    Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');
});

Route::get('/home', function () {
    return view('auth.login_user');
})->middleware('auth')->name('home');
