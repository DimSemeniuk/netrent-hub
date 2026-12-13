<?php

use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/equipment', [EquipmentController::class, 'index'])->name('equipment.index');
Route::get('/equipment/{equipmentItem:slug}', [EquipmentController::class, 'show'])->name('equipment.show');

// Тимчасові заглушки маршрутів (замінимо на Етапах 3–5)
Route::view('/login', 'home')->name('login');
Route::view('/register', 'home')->name('register');
Route::post('/logout', fn () => redirect()->route('home'))->name('logout');
Route::view('/profile', 'home')->name('profile.index');
Route::view('/admin', 'home')->name('admin.dashboard');
Route::post('/equipment/{equipmentItem:slug}/request', fn () => back())->name('requests.store');
Route::patch('/equipment/{equipmentItem:slug}/request/cancel', fn () => back())->name('requests.cancel');