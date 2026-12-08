<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cars/{car}', [HomeController::class, 'show'])->name('cars.show');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'not-blocked'])->group(function () {
    Route::get('/my-bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/cars/{car}/book', [BookingController::class, 'store'])->name('bookings.store');
    Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
});

Route::middleware(['auth', 'not-blocked', 'role:manager,admin'])->group(function () {
    Route::get('/manager', [CarController::class, 'index'])->name('manager.index');
    Route::post('/manager/cars', [CarController::class, 'store'])->name('manager.cars.store');
    Route::get('/manager/cars/{car}/edit', [CarController::class, 'edit'])->name('manager.cars.edit');
    Route::put('/manager/cars/{car}', [CarController::class, 'update'])->name('manager.cars.update');
    Route::patch('/manager/bookings/{booking}/status', [CarController::class, 'updateBookingStatus'])->name('manager.bookings.status');
});

Route::middleware(['auth', 'not-blocked', 'role:admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin');
    Route::delete('/admin/cars/{car}', [AdminController::class, 'deleteCar'])->name('admin.cars.delete');
    Route::patch('/admin/users/{user}/role', [AdminController::class, 'updateRole'])->name('admin.users.role');
    Route::patch('/admin/users/{user}/block', [AdminController::class, 'updateBlock'])->name('admin.users.block');
});
