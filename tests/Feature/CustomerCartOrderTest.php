<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Flower;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerCartOrderTest extends TestCase
{
    use RefreshDatabase;

    private function createFlower(array $overrides = []): Flower
    {
        $category = Category::query()->create([
            'name' => 'Hoa sinh nhật',
            'slug' => 'hoa-sinh-nhat-'.uniqid(),
            'status' => $overrides['category_status'] ?? Category::STATUS_ACTIVE,
        ]);

        return Flower::query()->create([
            'category_id' => $category->id,
            'name' => $overrides['name'] ?? 'Bó hoa hồng đỏ',
            'slug' => 'bo-hoa-hong-do-'.uniqid(),
            'description' => 'Hoa tươi mỗi ngày',
            'price' => $overrides['price'] ?? 250000,
            'stock' => $overrides['stock'] ?? 10,
            'status' => $overrides['status'] ?? Flower::STATUS_ACTIVE,
        ]);
    }

    public function test_can_add_update_and_remove_available_flowers_in_cart(): void
    {
        $flower = $this->createFlower(['price' => 300000, 'stock' => 5]);

        $this->from(route('catalog.show', $flower->id))
            ->post(route('cart.store'), [
                'flower_id' => $flower->id,
                'quantity' => 2,
            ])
            ->assertRedirect(route('catalog.show', $flower->id))
            ->assertSessionHas('success');

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Bó hoa hồng đỏ')
            ->assertSee('600.000 đ');

        $this->patch(route('cart.update', $flower->id), ['quantity' => 4])
            ->assertRedirect(route('cart.index'));

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('1.200.000 đ');

        $this->delete(route('cart.destroy', $flower->id))
            ->assertRedirect(route('cart.index'));

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Giỏ hàng của bạn đang trống');
    }

    public function test_cannot_add_inactive_flower_or_exceed_stock(): void
    {
        $inactiveFlower = $this->createFlower(['status' => Flower::STATUS_INACTIVE, 'stock' => 10]);
        $limitedFlower = $this->createFlower(['stock' => 2]);

        $this->post(route('cart.store'), [
            'flower_id' => $inactiveFlower->id,
            'quantity' => 1,
        ])->assertSessionHasErrors('flower_id');

        $this->post(route('cart.store'), [
            'flower_id' => $limitedFlower->id,
            'quantity' => 3,
        ])->assertSessionHasErrors('quantity');
    }

    public function test_buyer_can_checkout_save_price_snapshot_and_deduct_stock(): void
    {
        $buyer = User::factory()->create();
        $flower = $this->createFlower(['price' => 350000, 'stock' => 8]);

        $this->actingAs($buyer)
            ->post(route('cart.store'), [
                'flower_id' => $flower->id,
                'quantity' => 3,
            ]);

        $response = $this->actingAs($buyer)
            ->post(route('checkout.store'), [
                'recipient_name' => 'Trần Minh Thư',
                'phone' => '0909111222',
                'address' => '100 Nguyễn Thị Minh Khai, Q.3',
                'note' => 'Giao buổi sáng',
            ]);

        $order = Order::query()->where('user_id', $buyer->id)->firstOrFail();
        $response->assertRedirect(route('orders.show', $order));
        $response->assertSessionHas('success');

        $this->assertStringStartsWith('DH', $order->order_code);
        $this->assertSame(Order::STATUS_PENDING, $order->status);
        $this->assertEquals(1050000.00, (float) $order->total);

        $item = $order->items()->firstOrFail();
        $this->assertEquals(350000.00, (float) $item->unit_price);
        $this->assertSame(3, $item->quantity);

        $flower->refresh();
        $this->assertSame(5, $flower->stock);

        // Changing product price later must not alter historical order item unit price (BR-07).
        $flower->update(['price' => 500000]);
        $item->refresh();
        $this->assertEquals(350000.00, (float) $item->unit_price);
    }

    public function test_checkout_rejects_when_stock_dropped_below_cart_quantity(): void
    {
        $buyer = User::factory()->create();
        $flower = $this->createFlower(['stock' => 5]);

        $this->actingAs($buyer)
            ->post(route('cart.store'), [
                'flower_id' => $flower->id,
                'quantity' => 4,
            ]);

        $flower->update(['stock' => 2]);

        $response = $this->actingAs($buyer)
            ->post(route('checkout.store'), [
                'recipient_name' => 'Trần Minh Thư',
                'phone' => '0909111222',
                'address' => '100 Nguyễn Thị Minh Khai, Q.3',
            ]);

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHasErrors('cart');
        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(2, $flower->fresh()->stock);
    }

    public function test_buyer_only_sees_own_orders_and_cannot_view_or_cancel_others(): void
    {
        $owner = User::factory()->create();
        $otherBuyer = User::factory()->create();
        $flower = $this->createFlower(['stock' => 10]);

        $order = Order::query()->create([
            'user_id' => $owner->id,
            'order_code' => 'DH20261127-OWNER1',
            'recipient_name' => 'Chủ đơn',
            'phone' => '0901234567',
            'address' => 'TP.HCM',
            'total' => 250000,
            'status' => Order::STATUS_PENDING,
        ]);

        $order->items()->create([
            'flower_id' => $flower->id,
            'flower_name' => $flower->name,
            'unit_price' => 250000,
            'quantity' => 1,
            'subtotal' => 250000,
        ]);

        $this->actingAs($otherBuyer)
            ->get(route('orders.index'))
            ->assertOk()
            ->assertDontSee('DH20261127-OWNER1');

        $this->actingAs($otherBuyer)
            ->get(route('orders.show', $order))
            ->assertForbidden();

        $this->actingAs($otherBuyer)
            ->post(route('orders.cancel', $order))
            ->assertForbidden();
    }

    public function test_buyer_can_cancel_pending_order_once_and_restore_stock_but_not_confirmed(): void
    {
        $buyer = User::factory()->create();
        $flower = $this->createFlower(['stock' => 10]);

        $this->actingAs($buyer)
            ->post(route('cart.store'), [
                'flower_id' => $flower->id,
                'quantity' => 3,
            ]);

        $this->actingAs($buyer)
            ->post(route('checkout.store'), [
                'recipient_name' => 'Người nhận',
                'phone' => '0901234567',
                'address' => '12 Nguyễn Huệ',
            ]);

        $order = Order::query()->where('user_id', $buyer->id)->firstOrFail();
        $this->assertSame(7, $flower->fresh()->stock);

        // Cancel pending order -> stock restored once to 10
        $this->actingAs($buyer)
            ->post(route('orders.cancel', $order), [
                'cancel_reason' => 'Đổi lịch nhận hoa',
            ])
            ->assertRedirect(route('orders.show', $order));

        $order->refresh();
        $this->assertSame(Order::STATUS_CANCELLED, $order->status);
        $this->assertSame('Đổi lịch nhận hoa', $order->cancel_reason);
        $this->assertSame(10, $flower->fresh()->stock);

        // Attempting to cancel again must not restore stock a second time
        $this->actingAs($buyer)
            ->from(route('orders.show', $order))
            ->post(route('orders.cancel', $order))
            ->assertSessionHasErrors('order');

        $this->assertSame(10, $flower->fresh()->stock);

        // Confirmed order cannot be cancelled by buyer
        $confirmedOrder = Order::query()->create([
            'user_id' => $buyer->id,
            'order_code' => 'DH20261127-CONF01',
            'recipient_name' => 'Người nhận',
            'phone' => '0901234567',
            'address' => '12 Nguyễn Huệ',
            'total' => 250000,
            'status' => Order::STATUS_CONFIRMED,
        ]);

        $this->actingAs($buyer)
            ->from(route('orders.show', $confirmedOrder))
            ->post(route('orders.cancel', $confirmedOrder))
            ->assertSessionHasErrors('order');

        $this->assertSame(Order::STATUS_CONFIRMED, $confirmedOrder->fresh()->status);
    }

    public function test_employee_cannot_access_buyer_checkout_or_orders(): void
    {
        $employee = User::factory()->employee()->create();

        $this->actingAs($employee)
            ->get(route('orders.index'))
            ->assertForbidden();

        $this->actingAs($employee)
            ->get(route('cart.index'))
            ->assertForbidden();
    }

    public function test_catalog_show_renders_add_to_cart_form_and_guest_checkout_redirects_to_login(): void
    {
        $flower = $this->createFlower(['name' => 'Hoa tulip trắng', 'stock' => 6]);

        $this->get(route('catalog.show', $flower->id))
            ->assertOk()
            ->assertSee('Thêm vào giỏ hàng')
            ->assertSee(route('cart.store'));

        $this->post(route('cart.store'), [
            'flower_id' => $flower->id,
            'quantity' => 1,
        ])->assertRedirect();

        $this->get(route('checkout.create'))
            ->assertRedirect(route('login'));
    }

    public function test_buyer_can_filter_orders_by_status(): void
    {
        $buyer = User::factory()->create();

        Order::query()->create([
            'user_id' => $buyer->id,
            'order_code' => 'DH20261127-PEND01',
            'recipient_name' => 'A',
            'phone' => '0901234567',
            'address' => 'TP.HCM',
            'total' => 200000,
            'status' => Order::STATUS_PENDING,
        ]);

        Order::query()->create([
            'user_id' => $buyer->id,
            'order_code' => 'DH20261127-COMP01',
            'recipient_name' => 'B',
            'phone' => '0901234567',
            'address' => 'TP.HCM',
            'total' => 300000,
            'status' => Order::STATUS_COMPLETED,
        ]);

        $this->actingAs($buyer)
            ->get(route('orders.index', ['status' => Order::STATUS_COMPLETED]))
            ->assertOk()
            ->assertSee('DH20261127-COMP01')
            ->assertDontSee('DH20261127-PEND01');
    }
}
