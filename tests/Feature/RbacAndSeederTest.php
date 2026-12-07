<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RbacAndSeederTest extends TestCase
{
    use RefreshDatabase;

    private function ensureAdminEnv(): void
    {
        if (empty(env('ADMIN_PHONE'))) {
            putenv('ADMIN_PHONE=62881081111833');
            $_ENV['ADMIN_PHONE'] = '62881081111833';
        }
        if (empty(env('ADMIN_PASSWORD'))) {
            putenv('ADMIN_PASSWORD=rahasia123');
            $_ENV['ADMIN_PASSWORD'] = 'rahasia123';
        }
    }

    public function test_database_seeder_creates_accounts_settings_and_demo_storefront(): void
    {
        $this->ensureAdminEnv();

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('roles', ['name' => Role::ADMIN]);
        $this->assertDatabaseHas('roles', ['name' => Role::BUYER]);

        $this->assertSame(1, User::roleName(Role::ADMIN)->count());

        $admin = User::roleName(Role::ADMIN)->first();
        $this->assertNotNull($admin);
        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($admin->isBuyer());

        $this->assertSame(2, User::roleName(Role::BUYER)->count());
        foreach ([
            ['Fikri', '088122223333', '12345678'],
            ['Naufal', '088222223333', '123456789'],
        ] as [$name, $phone, $password]) {
            $this->post('/login', ['phone' => $phone, 'password' => $password])
                ->assertRedirect(route('buyer.catalog'));
            $this->assertSame($name, auth()->user()->name);
            $this->post('/logout');
        }

        $this->assertNotNull(Setting::current());
        $this->assertDatabaseCount('categories', 6);
        $this->assertDatabaseCount('products', 12);
        $this->assertDatabaseCount('articles', 3);
        $this->assertDatabaseHas('products', [
            'name' => 'Musang King',
            'est_weight_gram' => 1400,
            'price_per_kg' => 150000,
            'price' => 210000,
            'stock' => 1,
        ]);
        foreach ([
            'Musang King? namanya hewan tapi Durian!! yu kenalan sama durian Musang King.',
            'Bedanya Durian lokal dengan durian lain',
            '200 rb cuma buat sekilo durian, apakah worth it?',
        ] as $title) {
            $this->assertDatabaseHas('articles', ['title' => $title, 'is_published' => true]);
        }
        foreach (['orders', 'reviews', 'buyer_addresses'] as $table) {
            $this->assertDatabaseEmpty($table);
        }

        $this->seed(DatabaseSeeder::class);
        $this->assertDatabaseCount('categories', 6);
        $this->assertDatabaseCount('products', 12);
        $this->assertDatabaseCount('articles', 3);
    }

    public function test_guest_is_redirected_to_login_for_protected_routes(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/katalog')->assertRedirect(route('login'));
    }

    public function test_buyer_accessing_admin_route_receives_403_indonesian_page(): void
    {
        $buyerRole = Role::create(['name' => Role::BUYER, 'label' => 'Pembeli']);
        $buyer = User::create([
            'name' => 'Pembeli Uji',
            'phone' => '6281112223334',
            'password' => Hash::make('password123'),
            'role_id' => $buyerRole->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($buyer)->get('/admin');

        $response->assertStatus(403);
        $response->assertSee('Anda tidak memiliki akses ke halaman ini.');
    }

    public function test_admin_accessing_buyer_route_receives_403_indonesian_page(): void
    {
        $adminRole = Role::create(['name' => Role::ADMIN, 'label' => 'Administrator']);
        $admin = User::create([
            'name' => 'Admin Uji',
            'phone' => '6281112223335',
            'password' => Hash::make('password123'),
            'role_id' => $adminRole->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get('/katalog');

        $response->assertStatus(403);
        $response->assertSee('Anda tidak memiliki akses ke halaman ini.');
    }

    public function test_registration_and_login_work_with_roles_table_relation(): void
    {
        Role::create(['name' => Role::BUYER, 'label' => 'Pembeli']);

        $registerResponse = $this->post('/daftar', [
            'name' => 'Andi Wijaya',
            'phone' => '081298765432',
            'password' => 'rahasia123',
        ]);

        $registerResponse->assertRedirect(route('buyer.catalog'));
        $this->assertAuthenticated();

        $user = User::where('phone', '6281298765432')->firstOrFail();
        $this->assertTrue($user->isBuyer());
        $this->assertFalse($user->isAdmin());

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();

        $loginResponse = $this->post('/login', [
            'phone' => '081298765432',
            'password' => 'rahasia123',
        ]);

        $loginResponse->assertRedirect(route('buyer.catalog'));
        $this->assertAuthenticatedAs($user);
    }
}
