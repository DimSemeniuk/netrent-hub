<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RentalRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/equipment', [EquipmentController::class, 'index'])->name('equipment.index');
Route::get('/equipment/{equipmentItem:slug}', [EquipmentController::class, 'show'])->name('equipment.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/equipment/{equipmentItem:slug}/request', [RentalRequestController::class, 'store'])->name('requests.store');
    Route::patch('/equipment/{equipmentItem:slug}/request/cancel', [RentalRequestController::class, 'cancel'])->name('requests.cancel');
});

// Временная заглушка админки (заменим на Этапе 5)
Route::view('/admin', 'home')->middleware(['auth', 'admin'])->name('admin.dashboard');