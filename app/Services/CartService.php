<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Flower;
use Illuminate\Validation\ValidationException;

class CartService
{
    private const SESSION_KEY = 'cart';

    /** @return array<int, int> */
    public function rawItems(): array
    {
        $raw = session(self::SESSION_KEY, []);

        if (! is_array($raw)) {
            return [];
        }

        $items = [];
        foreach ($raw as $flowerId => $quantity) {
            $id = (int) $flowerId;
            $qty = (int) $quantity;
            if ($id > 0 && $qty > 0) {
                $items[$id] = $qty;
            }
        }

        return $items;
    }

    public function count(): int
    {
        return array_sum($this->rawItems());
    }

    public function isEmpty(): bool
    {
        return $this->rawItems() === [];
    }

    /**
     * Build detailed cart state against live flower records.
     *
     * @return array{
     *     items: array<int, array{
     *         flower_id: int,
     *         flower: Flower|null,
     *         name: string,
     *         unit_price: float,
     *         quantity: int,
     *         subtotal: float,
     *         stock: int,
     *         is_available: bool,
     *         issue: string|null,
     *     }>,
     *     total: float,
     *     has_issues: bool,
     * }
     */
    public function detailedSummary(): array
    {
        $raw = $this->rawItems();
        if ($raw === []) {
            return [
                'items' => [],
                'total' => 0.0,
                'has_issues' => false,
            ];
        }

        $flowers = Flower::query()
            ->with('category')
            ->whereIn('id', array_keys($raw))
            ->get()
            ->keyBy('id');

        $items = [];
        $total = 0.0;
        $hasIssues = false;

        foreach ($raw as $flowerId => $quantity) {
            /** @var Flower|null $flower */
            $flower = $flowers->get($flowerId);
            $issue = null;
            $isAvailable = false;
            $unitPrice = 0.0;
            $stock = 0;
            $name = 'Sản phẩm không còn tồn tại';

            if (! $flower) {
                $issue = 'Sản phẩm này đã bị gỡ khỏi cửa hàng. Vui lòng xóa khỏi giỏ.';
            } else {
                $name = $flower->name;
                $unitPrice = (float) $flower->price;
                $stock = (int) $flower->stock;
                $isActiveFlower = $flower->status === Flower::STATUS_ACTIVE
                    && $flower->category?->status === Category::STATUS_ACTIVE;

                if (! $isActiveFlower) {
                    $issue = 'Sản phẩm hiện đã ngừng kinh doanh. Vui lòng xóa khỏi giỏ.';
                } elseif ($stock <= 0) {
                    $issue = 'Sản phẩm tạm hết hàng. Vui lòng xóa khỏi giỏ.';
                } elseif ($quantity > $stock) {
                    $issue = "Số lượng trong giỏ ({$quantity}) vượt quá tồn kho hiện có ({$stock}). Vui lòng giảm số lượng.";
                } else {
                    $isAvailable = true;
                }
            }

            if ($issue !== null) {
                $hasIssues = true;
            }

            $subtotal = round($unitPrice * $quantity, 2);
            $total += $subtotal;

            $items[] = [
                'flower_id' => $flowerId,
                'flower' => $flower,
                'name' => $name,
                'unit_price' => $unitPrice,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
                'stock' => $stock,
                'is_available' => $isAvailable,
                'issue' => $issue,
            ];
        }

        return [
            'items' => $items,
            'total' => round($total, 2),
            'has_issues' => $hasIssues,
        ];
    }

    public function add(int $flowerId, int $quantity): Flower
    {
        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'Số lượng thêm vào giỏ phải tối thiểu là 1.',
            ]);
        }

        $flower = Flower::query()->available()->find($flowerId);
        if (! $flower) {
            throw ValidationException::withMessages([
                'flower_id' => 'Sản phẩm không tồn tại hoặc đã ngừng kinh doanh.',
            ]);
        }

        if ((int) $flower->stock <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'Sản phẩm này hiện đang tạm hết hàng.',
            ]);
        }

        $raw = $this->rawItems();
        $currentQuantity = $raw[$flowerId] ?? 0;
        $newQuantity = $currentQuantity + $quantity;

        if ($newQuantity > (int) $flower->stock) {
            $remaining = max(0, (int) $flower->stock - $currentQuantity);
            $message = $currentQuantity > 0
                ? "Tồn kho chỉ còn {$flower->stock} sản phẩm (trong giỏ đã có {$currentQuantity}, chỉ thêm được tối đa {$remaining})."
                : "Số lượng đặt vượt quá tồn kho hiện có (còn {$flower->stock} sản phẩm).";

            throw ValidationException::withMessages([
                'quantity' => $message,
            ]);
        }

        $raw[$flowerId] = $newQuantity;
        session([self::SESSION_KEY => $raw]);

        return $flower;
    }

    public function update(int $flowerId, int $quantity): Flower
    {
        $raw = $this->rawItems();

        if (! array_key_exists($flowerId, $raw)) {
            throw ValidationException::withMessages([
                'cart' => 'Sản phẩm không có trong giỏ hàng.',
            ]);
        }

        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'Số lượng sản phẩm phải tối thiểu là 1.',
            ]);
        }

        $flower = Flower::query()->available()->find($flowerId);
        if (! $flower) {
            throw ValidationException::withMessages([
                'cart' => 'Sản phẩm đã ngừng kinh doanh, vui lòng xóa khỏi giỏ hàng.',
            ]);
        }

        if ((int) $flower->stock <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'Sản phẩm hiện đã hết hàng, vui lòng xóa khỏi giỏ hàng.',
            ]);
        }

        if ($quantity > (int) $flower->stock) {
            throw ValidationException::withMessages([
                'quantity' => "Số lượng yêu cầu ({$quantity}) vượt quá tồn kho hiện có ({$flower->stock}).",
            ]);
        }

        $raw[$flowerId] = $quantity;
        session([self::SESSION_KEY => $raw]);

        return $flower;
    }

    public function remove(int $flowerId): void
    {
        $raw = $this->rawItems();
        unset($raw[$flowerId]);
        session([self::SESSION_KEY => $raw]);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }
}
