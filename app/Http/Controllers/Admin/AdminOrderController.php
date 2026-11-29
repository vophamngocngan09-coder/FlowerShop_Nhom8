<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::query()
            ->with('user')
            ->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status', (string) $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($q) use ($search): void {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhere('recipient_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search): void {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $orders = $query->paginate(10)->withQueryString();

        $statuses = [
            Order::STATUS_PENDING,
            Order::STATUS_CONFIRMED,
            Order::STATUS_PREPARING,
            Order::STATUS_SHIPPING,
            Order::STATUS_COMPLETED,
            Order::STATUS_CANCELLED,
        ];

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.flower', 'cancelledBy']);

        $nextStatusMap = [
            Order::STATUS_PENDING => Order::STATUS_CONFIRMED,
            Order::STATUS_CONFIRMED => Order::STATUS_PREPARING,
            Order::STATUS_PREPARING => Order::STATUS_SHIPPING,
            Order::STATUS_SHIPPING => Order::STATUS_COMPLETED,
        ];

        $nextStatus = $nextStatusMap[$order->status] ?? null;

        return view('admin.orders.show', compact('order', 'nextStatus'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'string',
                'in:' . implode(',', [
                    Order::STATUS_CONFIRMED,
                    Order::STATUS_PREPARING,
                    Order::STATUS_SHIPPING,
                    Order::STATUS_COMPLETED,
                ]),
            ],
        ]);

        $newStatus = $validated['status'];

        $allowedTransitions = [
            Order::STATUS_PENDING => [Order::STATUS_CONFIRMED],
            Order::STATUS_CONFIRMED => [Order::STATUS_PREPARING],
            Order::STATUS_PREPARING => [Order::STATUS_SHIPPING],
            Order::STATUS_SHIPPING => [Order::STATUS_COMPLETED],
        ];

        $currentStatus = $order->status;

        if (! isset($allowedTransitions[$currentStatus]) || ! in_array($newStatus, $allowedTransitions[$currentStatus], true)) {
            throw ValidationException::withMessages([
                'status' => 'Không thể chuyển đơn hàng từ trạng thái hiện tại sang trạng thái này.',
            ]);
        }

        $order->update([
            'status' => $newStatus,
        ]);

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Cập nhật trạng thái đơn hàng thành công.');
    }

    public function cancel(Request $request, Order $order, OrderService $orderService): RedirectResponse
    {
        $validated = $request->validate([
            'cancel_reason' => ['required', 'string', 'min:3', 'max:1000'],
        ], [], [
            'cancel_reason' => 'lý do hủy đơn',
        ]);

        $orderService->cancelByEmployee(
            $order,
            $request->user(),
            $validated['cancel_reason']
        );

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Đã hủy đơn hàng và hoàn tồn kho.');
    }
}
