<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class EmployeeOrderController extends Controller
{
    /**
     * Danh sách đơn hàng dành cho Employee.
     */
    public function index(Request $request)
    {
        $query = Order::with('user')
            ->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search');

            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhere('recipient_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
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

        return view('employee.orders.index', compact(
            'orders',
            'statuses'
        ));
    }

    /**
     * Chi tiết đơn hàng.
     */
    public function show(Order $order)
    {
        $order->load([
            'user',
            'items.flower',
        ]);

        return view('employee.orders.show', compact('order'));
    }

    /**
     * Cập nhật trạng thái đơn hàng.
     */
    public function updateStatus(Request $request, Order $order)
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
            Order::STATUS_PENDING => [
                Order::STATUS_CONFIRMED,
            ],

            Order::STATUS_CONFIRMED => [
                Order::STATUS_PREPARING,
            ],

            Order::STATUS_PREPARING => [
                Order::STATUS_SHIPPING,
            ],

            Order::STATUS_SHIPPING => [
                Order::STATUS_COMPLETED,
            ],
        ];

        $currentStatus = $order->status;

        if (
            ! isset($allowedTransitions[$currentStatus]) ||
            ! in_array($newStatus, $allowedTransitions[$currentStatus], true)
        ) {
            throw ValidationException::withMessages([
                'status' => 'Không thể chuyển đơn hàng từ trạng thái hiện tại sang trạng thái này.',
            ]);
        }

        $order->update([
            'status' => $newStatus,
        ]);

        return redirect()
            ->route('employee.orders.show', $order)
            ->with('success', 'Cập nhật trạng thái đơn hàng thành công.');
    }

    /**
     * Hủy đơn hàng bởi Employee.
     */
    public function cancel(Request $request, Order $order, OrderService $orderService)
    {
        $validated = $request->validate([
            'cancel_reason' => [
                'required',
                'string',
                'min:3',
                'max:1000',
            ],
        ]);

        if (! in_array($order->status, [
            Order::STATUS_PENDING,
            Order::STATUS_CONFIRMED,
        ], true)) {
            throw ValidationException::withMessages([
                'cancel_reason' => 'Đơn hàng hiện tại không thể hủy.',
            ]);
        }

        $orderService->cancelByEmployee(
            $order,
            $request->user(),
            $validated['cancel_reason']
        );

        return redirect()
            ->route('employee.orders.show', $order)
            ->with('success', 'Đã hủy đơn hàng.');
    }
}
