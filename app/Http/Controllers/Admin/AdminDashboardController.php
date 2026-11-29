<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Flower;
use App\Models\Order;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_orders' => Order::query()->count(),
            'pending_orders' => Order::query()->where('status', Order::STATUS_PENDING)->count(),
            'completed_orders' => Order::query()->where('status', Order::STATUS_COMPLETED)->count(),
            'completed_revenue' => (float) Order::query()->where('status', Order::STATUS_COMPLETED)->sum('total'),
            'active_flowers' => Flower::query()->available()->count(),
            'total_flowers' => Flower::query()->count(),
            'out_of_stock_flowers' => Flower::query()->where('stock', '<=', 0)->count(),
            'active_categories' => Category::query()->available()->count(),
            'total_categories' => Category::query()->count(),
            'total_users' => User::query()->count(),
            'employee_count' => User::query()->where('role', User::ROLE_EMPLOYEE)->count(),
            'buyer_count' => User::query()->where('role', User::ROLE_BUYER)->count(),
        ];

        $recentOrders = Order::query()
            ->with('user')
            ->latest('created_at')
            ->limit(6)
            ->get();

        $lowStockFlowers = Flower::query()
            ->with('category')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->orderBy('name')
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStockFlowers'));
    }
}
