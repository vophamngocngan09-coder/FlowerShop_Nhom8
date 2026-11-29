<?php

namespace App\Http\Controllers;

use App\Http\Requests\CancelOrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $allowedStatuses = array_keys(Order::STATUS_LABELS);

        $query = Order::query()
            ->where('user_id', $request->user()->id)
            ->withCount('items')
            ->latest('id');

        if (is_string($status) && in_array($status, $allowedStatuses, true)) {
            $query->where('status', $status);
        } else {
            $status = null;
        }

        return view('orders.index', [
            'orders' => $query->paginate(10)->withQueryString(),
            'activeStatus' => $status,
            'statuses' => Order::STATUS_LABELS,
        ]);
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);

        $order->load(['items.flower', 'user']);

        return view('orders.show', [
            'order' => $order,
        ]);
    }

    public function cancel(CancelOrderRequest $request, Order $order, OrderService $orderService): RedirectResponse
    {
        Gate::authorize('cancel', $order);

        $orderService->cancelByBuyer(
            $order,
            $request->user(),
            $request->validated()['cancel_reason'] ?? null,
        );

        return redirect()->route('orders.show', $order)
            ->with('success', "Đã hủy đơn hàng {$order->order_code} và hoàn lại tồn kho sản phẩm.");
    }
}
