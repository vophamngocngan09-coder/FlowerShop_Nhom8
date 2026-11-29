<?php

use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminFlowerController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminUserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        // Dashboard (FR-28; UI-11)
        Route::get('/', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // Quản lý danh mục (FR-30; UI-14)
        Route::get('/categories', [AdminCategoryController::class, 'index'])
            ->name('categories.index');
        Route::get('/categories/create', [AdminCategoryController::class, 'create'])
            ->name('categories.create');
        Route::post('/categories', [AdminCategoryController::class, 'store'])
            ->name('categories.store');
        Route::get('/categories/{category}/edit', [AdminCategoryController::class, 'edit'])
            ->whereNumber('category')
            ->name('categories.edit');
        Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])
            ->whereNumber('category')
            ->name('categories.update');
        Route::patch('/categories/{category}/toggle-status', [AdminCategoryController::class, 'toggleStatus'])
            ->whereNumber('category')
            ->name('categories.toggle-status');
        Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])
            ->whereNumber('category')
            ->name('categories.destroy');

        // Quản lý sản phẩm & tồn kho (FR-29, FR-31; UI-12, UI-13)
        Route::get('/flowers', [AdminFlowerController::class, 'index'])
            ->name('flowers.index');
        Route::get('/flowers/create', [AdminFlowerController::class, 'create'])
            ->name('flowers.create');
        Route::post('/flowers', [AdminFlowerController::class, 'store'])
            ->name('flowers.store');
        Route::get('/flowers/{flower}', [AdminFlowerController::class, 'show'])
            ->whereNumber('flower')
            ->name('flowers.show');
        Route::get('/flowers/{flower}/edit', [AdminFlowerController::class, 'edit'])
            ->whereNumber('flower')
            ->name('flowers.edit');
        Route::put('/flowers/{flower}', [AdminFlowerController::class, 'update'])
            ->whereNumber('flower')
            ->name('flowers.update');
        Route::patch('/flowers/{flower}/toggle-status', [AdminFlowerController::class, 'toggleStatus'])
            ->whereNumber('flower')
            ->name('flowers.toggle-status');
        Route::patch('/flowers/{flower}/stock', [AdminFlowerController::class, 'updateStock'])
            ->whereNumber('flower')
            ->name('flowers.stock');
        Route::delete('/flowers/{flower}', [AdminFlowerController::class, 'destroy'])
            ->whereNumber('flower')
            ->name('flowers.destroy');

        // Quản lý tài khoản, nhân viên & phân quyền (FR-32, FR-33, FR-34; UI-15)
        Route::get('/users', [AdminUserController::class, 'index'])
            ->name('users.index');
        Route::get('/users/create', [AdminUserController::class, 'create'])
            ->name('users.create');
        Route::post('/users', [AdminUserController::class, 'store'])
            ->name('users.store');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])
            ->whereNumber('user')
            ->name('users.edit');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])
            ->whereNumber('user')
            ->name('users.update');
        Route::patch('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])
            ->whereNumber('user')
            ->name('users.toggle-status');

        // Tra cứu & hỗ trợ xử lý đơn hàng toàn hệ thống (FR-35; UI-16)
        Route::get('/orders', [AdminOrderController::class, 'index'])
            ->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])
            ->whereNumber('order')
            ->name('orders.show');
        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
            ->whereNumber('order')
            ->name('orders.status');
        Route::patch('/orders/{order}/cancel', [AdminOrderController::class, 'cancel'])
            ->whereNumber('order')
            ->name('orders.cancel');
    });
