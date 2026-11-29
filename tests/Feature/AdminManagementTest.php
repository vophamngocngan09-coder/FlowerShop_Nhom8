<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Flower;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithRole(string $role, string $status = User::STATUS_ACTIVE): User
    {
        $user = User::factory()->create();
        $user->role = $role;
        $user->status = $status;
        $user->save();

        return $user;
    }

    public function test_guest_buyer_and_employee_cannot_access_admin_routes(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $buyer = $this->createUserWithRole(User::ROLE_BUYER);
        $this->actingAs($buyer)->get(route('admin.dashboard'))->assertForbidden();

        $employee = $this->createUserWithRole(User::ROLE_EMPLOYEE);
        $this->actingAs($employee)->get(route('admin.dashboard'))->assertForbidden();

        $lockedAdmin = $this->createUserWithRole(User::ROLE_ADMIN, User::STATUS_LOCKED);
        $this->actingAs($lockedAdmin)->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_admin_can_access_dashboard_and_manage_categories(): void
    {
        $admin = $this->createUserWithRole(User::ROLE_ADMIN);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Hoa khai trương',
                'description' => 'Lẵng hoa chúc mừng khai trương',
                'status' => Category::STATUS_ACTIVE,
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category = Category::query()->where('name', 'Hoa khai trương')->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.categories.toggle-status', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertSame(Category::STATUS_INACTIVE, $category->fresh()->status);

        // Category with flowers cannot be hard deleted
        Flower::query()->create([
            'category_id' => $category->id,
            'name' => 'Lẵng hoa phát tài',
            'slug' => 'lang-hoa-phat-tai',
            'price' => 500000,
            'stock' => 5,
            'status' => Flower::STATUS_ACTIVE,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_admin_can_create_flower_with_validation_and_cannot_save_negative_stock(): void
    {
        Storage::fake('public');

        $admin = $this->createUserWithRole(User::ROLE_ADMIN);
        $category = Category::query()->create([
            'name' => 'Hoa sinh nhật',
            'slug' => 'hoa-sinh-nhat',
            'status' => Category::STATUS_ACTIVE,
        ]);

        // Reject negative price & stock
        $this->actingAs($admin)
            ->from(route('admin.flowers.create'))
            ->post(route('admin.flowers.store'), [
                'category_id' => $category->id,
                'name' => 'Hoa lỗi giá',
                'price' => -1000,
                'stock' => -5,
                'status' => Flower::STATUS_ACTIVE,
            ])
            ->assertSessionHasErrors(['price', 'stock']);

        // Create valid flower with image
        $this->actingAs($admin)
            ->post(route('admin.flowers.store'), [
                'category_id' => $category->id,
                'name' => 'Bó hồng kem',
                'description' => 'Hoa hồng kem tươi',
                'price' => 350000,
                'stock' => 12,
                'image' => UploadedFile::fake()->image('rose.jpg'),
                'status' => Flower::STATUS_ACTIVE,
            ])
            ->assertRedirect(route('admin.flowers.index'));

        $flower = Flower::query()->where('name', 'Bó hồng kem')->firstOrFail();
        $this->assertNotNull($flower->image_path);
        Storage::disk('public')->assertExists($flower->image_path);

        // Reject negative stock adjustment
        $this->actingAs($admin)
            ->from(route('admin.flowers.index'))
            ->patch(route('admin.flowers.stock', $flower), ['stock' => -1])
            ->assertSessionHasErrors(['stock']);

        $this->assertSame(12, $flower->fresh()->stock);

        // Valid stock adjustment
        $this->actingAs($admin)
            ->from(route('admin.flowers.index'))
            ->patch(route('admin.flowers.stock', $flower), ['stock' => 25])
            ->assertRedirect(route('admin.flowers.index'));

        $this->assertSame(25, $flower->fresh()->stock);
    }

    public function test_admin_can_create_employee_lock_accounts_and_cannot_self_lock_or_demote(): void
    {
        $admin = $this->createUserWithRole(User::ROLE_ADMIN);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Nhân viên mới',
                'email' => 'staff.new@flowershop.local',
                'phone' => '0909888777',
                'password' => 'Secret1234',
                'password_confirmation' => 'Secret1234',
                'role' => User::ROLE_EMPLOYEE,
                'status' => User::STATUS_ACTIVE,
            ])
            ->assertRedirect(route('admin.users.index'));

        $employee = User::query()->where('email', 'staff.new@flowershop.local')->firstOrFail();
        $this->assertSame(User::ROLE_EMPLOYEE, $employee->role);
        $this->assertTrue(Hash::check('Secret1234', $employee->password));

        // Lock employee account
        $this->actingAs($admin)
            ->patch(route('admin.users.toggle-status', $employee))
            ->assertRedirect(route('admin.users.index'));

        $this->assertSame(User::STATUS_LOCKED, $employee->fresh()->status);

        // Cannot self-lock or self-demote
        $this->actingAs($admin)
            ->patch(route('admin.users.toggle-status', $admin))
            ->assertSessionHas('error');

        $this->actingAs($admin)
            ->from(route('admin.users.edit', $admin))
            ->put(route('admin.users.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => User::ROLE_BUYER,
                'status' => User::STATUS_LOCKED,
            ])
            ->assertSessionHasErrors(['role', 'status']);

        $this->assertSame(User::ROLE_ADMIN, $admin->fresh()->role);
        $this->assertSame(User::STATUS_ACTIVE, $admin->fresh()->status);
    }

    public function test_admin_can_view_and_support_orders_using_shared_order_rules(): void
    {
        $admin = $this->createUserWithRole(User::ROLE_ADMIN);
        $buyer = $this->createUserWithRole(User::ROLE_BUYER);

        $category = Category::query()->create([
            'name' => 'Hoa chúc mừng',
            'slug' => 'hoa-chuc-mung',
            'status' => Category::STATUS_ACTIVE,
        ]);

        $flower = Flower::query()->create([
            'category_id' => $category->id,
            'name' => 'Hướng dương',
            'slug' => 'huong-duong',
            'price' => 200000,
            'stock' => 8,
            'status' => Flower::STATUS_ACTIVE,
        ]);

        $order = Order::query()->create([
            'user_id' => $buyer->id,
            'order_code' => 'DH20261129-ADMIN1',
            'recipient_name' => 'Trần Văn A',
            'phone' => '0901111222',
            'address' => '123 Lê Lợi, Q1',
            'total' => 400000,
            'status' => Order::STATUS_PENDING,
        ]);

        OrderItem::query()->create([
            'order_id' => $order->id,
            'flower_id' => $flower->id,
            'flower_name' => $flower->name,
            'unit_price' => 200000,
            'quantity' => 2,
            'subtotal' => 400000,
        ]);

        // Cannot skip status PENDING -> COMPLETED
        $this->actingAs($admin)
            ->from(route('admin.orders.show', $order))
            ->patch(route('admin.orders.status', $order), ['status' => Order::STATUS_COMPLETED])
            ->assertSessionHasErrors(['status']);

        // Valid transition PENDING -> CONFIRMED
        $this->actingAs($admin)
            ->patch(route('admin.orders.status', $order), ['status' => Order::STATUS_CONFIRMED])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertSame(Order::STATUS_CONFIRMED, $order->fresh()->status);

        // Cancel order restores stock once
        $this->actingAs($admin)
            ->patch(route('admin.orders.cancel', $order), ['cancel_reason' => 'Khách yêu cầu hủy'])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertSame(Order::STATUS_CANCELLED, $order->fresh()->status);
        $this->assertSame(10, $flower->fresh()->stock);
    }
}
