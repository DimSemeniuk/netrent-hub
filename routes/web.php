<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EquipmentController as AdminEquipmentController;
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

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/requests', [AdminDashboardController::class, 'requests'])->name('requests.index');

        Route::get('/equipment/create', [AdminEquipmentController::class, 'create'])->name('equipment.create');
        Route::post('/equipment', [AdminEquipmentController::class, 'store'])->name('equipment.store');
        Route::get('/equipment/{equipmentItem}/edit', [AdminEquipmentController::class, 'edit'])->name('equipment.edit');
        Route::put('/equipment/{equipmentItem}', [AdminEquipmentController::class, 'update'])->name('equipment.update');
        Route::delete('/equipment/{equipmentItem}', [AdminEquipmentController::class, 'destroy'])->name('equipment.destroy');
    });