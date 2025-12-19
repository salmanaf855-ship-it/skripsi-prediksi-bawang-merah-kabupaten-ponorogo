<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DatasetController;
use App\Http\Controllers\Admin\PrediksiController;
use App\Http\Controllers\Admin\RegresiController;
use App\Http\Controllers\Users\UsersController;

// ===============================
// Public User Routes (No Authentication Required)
// ===============================
Route::get('/', [UsersController::class, 'index'])->name('user.index');
Route::get('/prediksi', [UsersController::class, 'prediksi'])->name('user.prediksi');
Route::post('/prediksi', [UsersController::class, 'prosesPrediksi'])->name('user.prediksi.proses');



// ===============================
// Auth Routes for Admin
// ===============================
Route::prefix('admin')->name('admin.')->group(function () {
    // Register
    Route::get('register', [AdminAuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AdminAuthController::class, 'register'])->name('register.post');

    // Login
    Route::get('login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login'])->name('login.post');
});

Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

// ===============================
// Protected Admin Routes
// ===============================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard & Logout
    Route::get('dashboard', [AdminAuthController::class, 'dashboard'])->name('dashboard');
    Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

    // ============================
    // Dataset Routes (CRUD + Import)
    // ============================
    Route::prefix('datasets')->name('datasets.')->group(function () {
        Route::get('/', [DatasetController::class, 'index'])->name('index');
        Route::get('create', [DatasetController::class, 'create'])->name('create');
        Route::post('/', [DatasetController::class, 'store'])->name('store');
        Route::get('{id}/edit', [DatasetController::class, 'edit'])->name('edit');
        Route::put('{id}', [DatasetController::class, 'update'])->name('update');
        Route::delete('{id}', [DatasetController::class, 'destroy'])->name('destroy');

        Route::get('import', [DatasetController::class, 'importForm'])->name('importForm');
        Route::post('import', [DatasetController::class, 'import'])->name('import');

        // Route untuk hapus semua - gunakan POST method saja untuk keamanan
        Route::post('delete-all', [DatasetController::class, 'destroyAll'])->name('destroyAll');
    });

    // ============================
    // Regresi Route
    // ============================
    Route::get('regresi', [RegresiController::class, 'index'])->name('regresi.index');

    // ============================
    // Pengujian Sistem
    // ============================
    Route::get('pengujian-sistem', [PrediksiController::class, 'pengujian'])->name('pengujian');

    // ============================
    // Prediksi Routes
    // ============================
    Route::prefix('prediksi')->name('prediksi.')->group(function () {
        Route::get('/', [PrediksiController::class, 'index'])->name('index');
        Route::post('/', [PrediksiController::class, 'proses'])->name('proses');
        Route::get('{id}/edit', [PrediksiController::class, 'edit'])->name('edit');
        Route::put('{id}', [PrediksiController::class, 'update'])->name('update');
        Route::delete('{id}', [PrediksiController::class, 'destroy'])->name('delete');
    });

    // ============================
    // User Management (Resource)
    // ============================
    Route::resource('users', AdminController::class)->names('users');
});
