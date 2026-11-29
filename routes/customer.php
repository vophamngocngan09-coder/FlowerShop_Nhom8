<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Tài khoản người mua (FR-08, FR-09, FR-11; UI-04)
Route::middleware('guest')->group(function (): void {
    Route::get('/dang-ky', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/dang-ky', [AuthController::class, 'register'])->name('register.store');

    Route::get('/dang-nhap', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/dang-nhap', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/dang-xuat', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Hồ sơ cá nhân (FR-10)
Route::middleware('auth')->group(function (): void {
    Route::get('/tai-khoan', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/tai-khoan', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/tai-khoan/mat-khau', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// Giỏ hàng (FR-12, FR-13; UI-05)
Route::get('/gio-hang', [CartController::class, 'index'])->name('cart.index');
Route::post('/gio-hang', [CartController::class, 'store'])->name('cart.store');
Route::patch('/gio-hang/{flowerId}', [CartController::class, 'update'])
    ->whereNumber('flowerId')
    ->name('cart.update');
Route::delete('/gio-hang/{flowerId}', [CartController::class, 'destroy'])
    ->whereNumber('flowerId')
    ->name('cart.destroy');
Route::delete('/gio-hang', [CartController::class, 'clear'])->name('cart.clear');

// Đặt hàng & theo dõi/hủy đơn của người mua (FR-14 đến FR-20; UI-06 đến UI-08)
Route::middleware(['auth', 'buyer'])->group(function (): void {
    Route::get('/dat-hang', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/dat-hang', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/don-hang', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/don-hang/{order}', [OrderController::class, 'show'])
        ->whereNumber('order')
        ->name('orders.show');
    Route::post('/don-hang/{order}/huy', [OrderController::class, 'cancel'])
        ->whereNumber('order')
        ->name('orders.cancel');
});
