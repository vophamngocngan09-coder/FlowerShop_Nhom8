<?php

use App\Http\Controllers\EmployeeOrderController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'employee'])
    ->prefix('employee')
    ->name('employee.')
    ->group(function () {
        Route::get('/orders', [EmployeeOrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{order}', [EmployeeOrderController::class, 'show'])
            ->name('orders.show');

        Route::patch('/orders/{order}/status', [EmployeeOrderController::class, 'updateStatus'])
            ->name('orders.status');

        Route::patch('/orders/{order}/cancel', [EmployeeOrderController::class, 'cancel'])
            ->name('orders.cancel');
    });
