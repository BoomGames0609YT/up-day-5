<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

// Главная страница - редирект на вход
Route::get('/', fn() => redirect()->route('login'));

// Аутентификация
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Защищенные роуты для пользователей
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [BookingController::class, 'dashboard'])->name('dashboard');
    Route::get('/bookings/create', [BookingController::class, 'showCreate'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'create'])->name('bookings.store');
    Route::post('/bookings/{id}/review', [BookingController::class, 'addReview'])->name('reviews.store');
});

// Админ-панель (только для админов)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/bookings/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.updateStatus');
});