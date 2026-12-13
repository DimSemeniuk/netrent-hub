<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\HomeController;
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

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::view('/profile', 'home')->middleware('auth')->name('profile.index');
Route::view('/admin', 'home')->middleware(['auth', 'admin'])->name('admin.dashboard');
Route::post('/equipment/{equipmentItem:slug}/request', fn () => back())->middleware('auth')->name('requests.store');
Route::patch('/equipment/{equipmentItem:slug}/request/cancel', fn () => back())->middleware('auth')->name('requests.cancel');