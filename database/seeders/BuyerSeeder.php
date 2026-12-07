<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BuyerSeeder extends Seeder
{
    /**
     * Siapkan dua akun pembeli untuk demo kelompok.
     */
    public function run(): void
    {
        $buyerRole = Role::firstOrCreate(
            ['name' => Role::BUYER],
            ['label' => 'Pembeli']
        );

        $buyers = [
            ['name' => 'Fikri', 'phone' => '088122223333', 'password' => '12345678'],
            ['name' => 'Naufal', 'phone' => '088222223333', 'password' => '123456789'],
        ];

        foreach ($buyers as $item) {
            User::updateOrCreate(
                ['phone' => normalizePhoneNumber($item['phone'])],
                [
                    'name' => $item['name'],
                    'password' => Hash::make($item['password']),
                    'role_id' => $buyerRole->id,
                    'is_active' => true,
                ]
            );
        }
    }
}
