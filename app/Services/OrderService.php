<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Flower;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * Place an order inside a DB transaction using Policy A (deduct stock on order creation).
     *
     * @param  array{recipient_name: string, phone: string, address: string, note?: string|null}  $shippingData
     */
    public function placeOrder(User $buyer, array $shippingData, CartService $cart): Order
    {
        $rawItems = $cart->rawItems();
        if ($rawItems === []) {
            throw ValidationException::withMessages([
                'cart' => 'Giỏ hàng của bạn đang trống. Vui lòng chọn hoa trước khi đặt hàng.',
            ]);
        }

        $order = DB::transaction(function () use ($buyer, $shippingData, $rawItems): Order {
            $flowerIds = array_keys($rawItems);
            sort($flowerIds);

            $flowers = Flower::query()
                ->with('category')
                ->whereIn('id', $flowerIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lineItems = [];
            $total = 0.0;

            foreach ($rawItems as $flowerId => $quantity) {
                if ($quantity < 1) {
                    throw ValidationException::withMessages([
                        'cart' => 'Số lượng sản phẩm đặt mua phải tối thiểu là 1.',
                    ]);
                }

                /** @var Flower|null $flower */
                $flower = $flowers->get($flowerId);
                if (! $flower) {
                    throw ValidationException::withMessages([
                        'cart' => 'Một sản phẩm trong giỏ hàng không còn tồn tại. Vui lòng kiểm tra lại giỏ hàng.',
                    ]);
                }

                $isAvailable = $flower->status === Flower::STATUS_ACTIVE
                    && $flower->category?->status === Category::STATUS_ACTIVE;

                if (! $isAvailable) {
                    throw ValidationException::withMessages([
                        'cart' => "Sản phẩm \"{$flower->name}\" đã ngừng kinh doanh. Vui lòng xóa khỏi giỏ trước khi đặt.",
                    ]);
                }

                if ((int) $flower->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "Sản phẩm \"{$flower->name}\" chỉ còn {$flower->stock} sản phẩm trong kho (bạn đang đặt {$quantity}).",
                    ]);
                }

                $unitPrice = (float) $flower->price;
                $subtotal = round($unitPrice * $quantity, 2);
                $total += $subtotal;

                $lineItems[] = [
                    'flower' => $flower,
                    'flower_name' => $flower->name,
                    'unit_price' => $unitPrice,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
            }

            $order = Order::query()->create([
                'user_id' => $buyer->id,
                'order_code' => Order::generateUniqueCode(),
                'recipient_name' => trim($shippingData['recipient_name']),
                'phone' => trim($shippingData['phone']),
                'address' => trim($shippingData['address']),
                'note' => isset($shippingData['note']) && trim((string) $shippingData['note']) !== ''
                    ? trim((string) $shippingData['note'])
                    : null,
                'total' => round($total, 2),
                'status' => Order::STATUS_PENDING,
            ]);

            foreach ($lineItems as $item) {
                /** @var Flower $flower */
                $flower = $item['flower'];

                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'flower_id' => $flower->id,
                    'flower_name' => $item['flower_name'],
                    'unit_price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);

                $flower->decrement('stock', $item['quantity']);
            }

            return $order;
        });

        $cart->clear();

        return $order;
    }


    /**
     * Cancel an order by an employee and restore stock once.
     */
    public function cancelByEmployee(Order $order, User $employee, string $reason): Order
    {
        return DB::transaction(function () use ($order, $employee, $reason): Order {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::query()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($lockedOrder->status, [
                Order::STATUS_PENDING,
                Order::STATUS_CONFIRMED,
            ], true)) {
                throw ValidationException::withMessages([
                    'cancel_reason' => 'Đơn hàng hiện tại không thể hủy.',
                ]);
            }

            $items = $lockedOrder->items()
                ->orderBy('flower_id')
                ->get();

            $flowerIds = $items
                ->pluck('flower_id')
                ->unique()
                ->values()
                ->all();

            if ($flowerIds !== []) {
                $flowers = Flower::query()
                    ->whereIn('id', $flowerIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($items as $item) {
                    $flower = $flowers->get($item->flower_id);

                    if ($flower) {
                        $flower->increment('stock', $item->quantity);
                    }
                }
            }

            $lockedOrder->update([
                'status' => Order::STATUS_CANCELLED,
                'cancel_reason' => trim($reason),
                'cancelled_at' => now(),
                'cancelled_by' => $employee->id,
            ]);

            return $lockedOrder->fresh(['items']);
        });
    }

    /**
     * Cancel an order belonging to the buyer (only when PENDING) and restore stock once.
     */
    public function cancelByBuyer(Order $order, User $buyer, ?string $reason = null): Order
    {
        return DB::transaction(function () use ($order, $buyer, $reason): Order {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::query()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->user_id !== $buyer->id) {
                abort(403, 'Bạn không có quyền hủy đơn hàng này.');
            }

            if (! $lockedOrder->canBeCancelledByBuyer()) {
                throw ValidationException::withMessages([
                    'order' => 'Chỉ có thể hủy đơn hàng khi đơn đang ở trạng thái Chờ xác nhận.',
                ]);
            }

            $items = $lockedOrder->items()->orderBy('flower_id')->get();
            $flowerIds = $items->pluck('flower_id')->unique()->values()->all();

            if ($flowerIds !== []) {
                $flowers = Flower::query()
                    ->whereIn('id', $flowerIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($items as $item) {
                    $flower = $flowers->get($item->flower_id);
                    if ($flower) {
                        $flower->increment('stock', $item->quantity);
                    }
                }
            }

            $lockedOrder->update([
                'status' => Order::STATUS_CANCELLED,
                'cancel_reason' => filled($reason) ? trim((string) $reason) : 'Người mua tự hủy đơn',
                'cancelled_at' => now(),
                'cancelled_by' => $buyer->id,
            ]);

            return $lockedOrder->fresh(['items']);
        });
    }
}
