<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CustomerAuthProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_buyer_can_register_with_hashed_password_and_forced_buyer_role(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Nguyễn Lan Anh',
            'email' => 'lananh@example.com',
            'phone' => '0912345678',
            'address' => '12 Lê Lợi, Quận 1',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
            'role' => User::ROLE_ADMIN, // Attempted privilege escalation must be ignored
        ]);

        $response->assertRedirect(route('catalog.home'));
        $this->assertAuthenticated();

        $user = User::query()->where('email', 'lananh@example.com')->firstOrFail();
        $this->assertSame(User::ROLE_BUYER, $user->role);
        $this->assertSame(User::STATUS_ACTIVE, $user->status);
        $this->assertNotSame('Secret1234', $user->getRawOriginal('password'));
        $this->assertTrue(Hash::check('Secret1234', $user->password));
    }

    public function test_register_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'dup@example.com']);

        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Người dùng mới',
            'email' => 'dup@example.com',
            'password' => 'Secret1234',
            'password_confirmation' => 'Secret1234',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_buyer_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'buyer@example.com',
            'password' => Hash::make('Password123'),
        ]);

        $loginResponse = $this->post(route('login.store'), [
            'email' => 'buyer@example.com',
            'password' => 'Password123',
        ]);

        $loginResponse->assertRedirect(route('catalog.home'));
        $this->assertAuthenticatedAs($user);

        $logoutResponse = $this->post(route('logout'));
        $logoutResponse->assertRedirect(route('catalog.home'));
        $this->assertGuest();
    }

    public function test_locked_user_cannot_login(): void
    {
        User::factory()->locked()->create([
            'email' => 'locked@example.com',
            'password' => Hash::make('Password123'),
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'locked@example.com',
            'password' => 'Password123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_view_and_update_profile_and_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('OldPass123'),
        ]);

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee($user->email);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => 'Tên Đã Đổi',
                'email' => 'updated@example.com',
                'phone' => '0987654321',
                'address' => '99 Hai Bà Trưng',
                'role' => User::ROLE_ADMIN, // Must not change
            ])
            ->assertRedirect(route('profile.edit'));

        $user->refresh();
        $this->assertSame('Tên Đã Đổi', $user->name);
        $this->assertSame('updated@example.com', $user->email);
        $this->assertSame('0987654321', $user->phone);
        $this->assertSame('99 Hai Bà Trưng', $user->address);
        $this->assertSame(User::ROLE_BUYER, $user->role);

        $this->actingAs($user)
            ->put(route('profile.password'), [
                'current_password' => 'OldPass123',
                'password' => 'NewPass1234',
                'password_confirmation' => 'NewPass1234',
            ])
            ->assertRedirect(route('profile.edit'));

        $user->refresh();
        $this->assertTrue(Hash::check('NewPass1234', $user->password));
    }
}
