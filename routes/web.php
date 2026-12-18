<?php

use App\Http\Controllers\Admin\BloodRequestController as AdminBloodRequestController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DonorController as AdminDonorController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BloodRequestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Publik
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Rute Tamu (Guest)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

/*
|--------------------------------------------------------------------------
| Rute Terautentikasi (Auth)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Resource CRUD permintaan darah (index, create, store, show, edit, update, destroy)
    Route::resource('blood-requests', BloodRequestController::class);

    // "Permintaan Saya" dan ubah status permintaan
    Route::get('/permintaan-saya', [BloodRequestController::class, 'myRequests'])->name('blood-requests.my');
    Route::patch('/blood-requests/{bloodRequest}/status', [BloodRequestController::class, 'updateStatus'])
        ->name('blood-requests.status');

    // Profil pendonor milik pengguna yang login
    Route::resource('donors', DonorController::class)->except(['show']);
});

/*
|--------------------------------------------------------------------------
| Rute Administrator (Auth + Admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('blood-requests', AdminBloodRequestController::class);
        Route::patch('/blood-requests/{bloodRequest}/status', [AdminBloodRequestController::class, 'updateStatus'])
            ->name('blood-requests.status');

        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        Route::get('/donors', [AdminDonorController::class, 'index'])->name('donors.index');
        Route::get('/donors/{donor}/edit', [AdminDonorController::class, 'edit'])->name('donors.edit');
        Route::put('/donors/{donor}', [AdminDonorController::class, 'update'])->name('donors.update');
        Route::delete('/donors/{donor}', [AdminDonorController::class, 'destroy'])->name('donors.destroy');
    });
