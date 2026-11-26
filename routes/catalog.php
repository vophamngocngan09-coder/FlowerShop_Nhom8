<?php

use App\Http\Controllers\CatalogController;
use Illuminate\Support\Facades\Route;

/*
 * Tích hợp vào routes/web.php hiện có. Route / phải thay thế hoặc gộp với
 * route trang chủ đang có; không để hai route cùng xử lý URL gốc.
 */
Route::get('/', [CatalogController::class, 'home'])->name('catalog.home');
Route::get('/hoa', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/danh-muc/{category}', [CatalogController::class, 'category'])
    ->whereNumber('category')
    ->name('catalog.category');
Route::get('/hoa/{flowerId}', [CatalogController::class, 'show'])
    ->whereNumber('flowerId')
    ->name('catalog.show');
