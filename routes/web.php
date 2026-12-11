<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\WantedPostController;
use App\Http\Controllers\Admin\UserController;

// ========================================
// HALAMAN UTAMA
// ========================================
Route::get('/', function () {
    return view('welcome');
});

// ========================================
// AUTENTIKASI
// ========================================
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

});

// ========================================
// HALAMAN YANG MEMBUTUHKAN LOGIN
// ========================================
Route::middleware('auth')->group(function () {

    // Dashboard User
    Route::get('/user/dashboard', function () {
        return view('user.dashboard');
    })->name('user.dashboard');

    // ========================================
    // MATERIAL MANAGEMENT - CRUD + DETAIL
    // ========================================
    Route::resource('materials', MaterialController::class)
        ->only([
            'index',
            'show',
            'create',
            'store',
            'edit',
            'update',
            'destroy'
        ])
        ->names('materials');

    // ========================================
    // WANTED POSTS - CRUD + DETAIL
    // ========================================
    Route::resource('wanted-posts', WantedPostController::class)
        ->names('wanted-posts');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});

// ========================================
// HALAMAN KHUSUS ADMIN
// ========================================
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // CRUD Kategori
        Route::resource('categories', CategoryController::class)
            ->except(['show']);

        // Manajemen Pengguna
        Route::resource('users', UserController::class)
            ->only([
                'index',
                'edit',
                'update',
                'destroy'
            ]);

    });

