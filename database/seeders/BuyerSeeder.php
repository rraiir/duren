<?php

namespace Database\Seeders;

use App\Models\BuyerAddress;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BuyerSeeder extends Seeder
{
    /**
     * Seed akun pembeli demo beserta alamat pengiriman utama.
     */
    public function run(): void
    {
        $buyerRole = Role::firstOrCreate(
            ['name' => Role::BUYER],
            ['label' => 'Pembeli']
        );

        $buyers = [
            [
                'name' => 'Siti Rahmawati',
                'phone' => '6281234567890',
                'password' => 'pembeli123',
                'address' => 'Jl. Dharmahusada Indah No. 28, Mulyorejo, Surabaya',
                'address_label' => 'Rumah',
            ],
            [
                'name' => 'Budi Santoso',
                'phone' => '6285678901234',
                'password' => 'pembeli123',
                'address' => 'Jl. Raya Gubeng No. 104, Gubeng, Surabaya',
                'address_label' => 'Kantor',
            ],
        ];

        foreach ($buyers as $item) {
            $user = User::updateOrCreate(
                ['phone' => $item['phone']],
                [
                    'name' => $item['name'],
                    'address' => $item['address'],
                    'password' => Hash::make($item['password']),
                    'role_id' => $buyerRole->id,
                    'is_active' => true,
                ]
            );

            BuyerAddress::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'label' => $item['address_label'],
                ],
                [
                    'recipient_name' => $item['name'],
                    'phone' => $item['phone'],
                    'address_line' => $item['address'],
                    'is_primary' => true,
                ]
            );
        }
    }
}
