<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\MaterialRequestController;
use App\Http\Controllers\WantedPostController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\AppreciationController;
use App\Http\Controllers\User\ProfileController;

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

    // Profil Pengguna
    Route::get('/user/profile', [ProfileController::class, 'index'])
        ->name('user.profile');

    Route::put('/user/profile', [ProfileController::class, 'update'])
        ->name('user.profile.update');

    // PROFILE
    Route::get('/profile', [UserDashboardController::class, 'profile'])
        ->name('profile');

    // Dashboard User
    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');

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

    // MATERIAL REQUESTS
    Route::get('/requests/create/{material}', [MaterialRequestController::class, 'create'])
        ->name('requests.create');

    Route::post('/requests/{material}', [MaterialRequestController::class, 'store'])
        ->name('requests.store');

    Route::get('/requests/incoming', [MaterialRequestController::class, 'incoming'])
        ->name('requests.incoming');

    Route::get('/requests/history', [MaterialRequestController::class, 'history'])
        ->name('requests.history');

    Route::patch('/requests/{request}/approve', [MaterialRequestController::class, 'approve'])
        ->name('requests.approve');

    Route::patch('/requests/{request}/reject', [MaterialRequestController::class, 'reject'])
        ->name('requests.reject');

    Route::patch('/requests/{request}/cancel', [MaterialRequestController::class, 'cancel'])
        ->name('requests.cancel');

    Route::patch('/requests/{request}/complete', [MaterialRequestController::class, 'complete'])
        ->name('requests.complete');

    Route::patch('/requests/{request}/confirm-received', [MaterialRequestController::class, 'confirmReceived'])
        ->name('requests.confirmReceived');

    // ========================================
    // WANTED POSTS - CRUD + DETAIL
    // ========================================
    Route::resource('wanted-posts', WantedPostController::class)
        ->names('wanted-posts');

    // ========================================
    // APPRECIATION - LEADERBOARD & BADGES
    // ========================================
    Route::get('/leaderboard', [AppreciationController::class, 'leaderboard'])
        ->name('appreciation.leaderboard');

    Route::get('/my-badges', [AppreciationController::class, 'badges'])
        ->name('appreciation.badges');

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

