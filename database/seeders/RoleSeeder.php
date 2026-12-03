<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Seed tabel roles (admin & buyer).
     */
    public function run(): void
    {
        $roles = [
            ['name' => Role::ADMIN, 'label' => 'Administrator'],
            ['name' => Role::BUYER, 'label' => 'Pembeli'],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role['name']],
                ['label' => $role['label']]
            );
        }
    }
}
