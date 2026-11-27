<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $accounts = [
            [
                'email' => 'test@example.com',
                'name' => 'Test User',
                'phone' => '0900000001',
                'address' => '123 Đường Hoa Hồng, Quận 1, TP.HCM',
                'role' => User::ROLE_BUYER,
            ],
            [
                'email' => 'buyer@flowershop.local',
                'name' => 'Nguyễn Minh Anh',
                'phone' => '0901234567',
                'address' => '45 Nguyễn Huệ, Quận 1, TP.HCM',
                'role' => User::ROLE_BUYER,
            ],
            [
                'email' => 'employee@flowershop.local',
                'name' => 'Trần Gia Huy',
                'phone' => '0902345678',
                'address' => 'Cửa hàng FlowerShop',
                'role' => User::ROLE_EMPLOYEE,
            ],
            [
                'email' => 'admin@flowershop.local',
                'name' => 'Quản trị FlowerShop',
                'phone' => '0903456789',
                'address' => 'Văn phòng FlowerShop',
                'role' => User::ROLE_ADMIN,
            ],
        ];

        foreach ($accounts as $account) {
            $user = User::query()->firstOrNew(['email' => $account['email']]);
            if (! $user->exists) {
                $user->password = Hash::make('password');
                $user->email_verified_at = now();
            }
            $user->name = $account['name'];
            $user->phone = $account['phone'];
            $user->address = $account['address'];
            $user->role = $account['role'];
            $user->status = User::STATUS_ACTIVE;
            $user->save();
        }

        $this->call([
            FlowerCatalogSeeder::class,
        ]);
    }
}
