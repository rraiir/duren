<?php

namespace Tests\Feature;

use App\Models\BuyerAddress;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CartAndNegotiationTest extends TestCase
{
    use RefreshDatabase;

    public function test_t1_cart_add_accumulate_update_remove_and_stock_limits(): void
    {
        [, $buyer, $otherBuyer, $category] = $this->usersFixture();
        $product = $this->createReadyProduct($category, [
            'name' => 'Montong T1',
            'price' => 250000,
            'stock' => 3,
        ]);

        // Tambah ke keranjang 1 buah, lalu tambah 2 buah (terakumulasi menjadi 3).
        $this->actingAs($buyer)
            ->post(route('buyer.cart.store'), ['product_id' => $product->id, 'quantity' => 1])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->post(route('buyer.cart.store'), ['product_id' => $product->id, 'quantity' => 2])
            ->assertRedirect()
            ->assertSessionHas('success');

        $cartItem = CartItem::where('user_id', $buyer->id)->where('product_id', $product->id)->firstOrFail();
        $this->assertSame(3, $cartItem->quantity);

        // Tambah lagi melebihi stok harus ditolak tanpa mengubah jumlah keranjang.
        $this->post(route('buyer.cart.store'), ['product_id' => $product->id, 'quantity' => 1])
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertSame(3, $cartItem->fresh()->quantity);

        // Pembeli lain tidak bisa mengubah atau menghapus item keranjang milik pembeli ini.
        $this->actingAs($otherBuyer)
            ->patch(route('buyer.cart.update', $cartItem->id), ['quantity' => 1])
            ->assertStatus(404);
        $this->delete(route('buyer.cart.destroy', $cartItem->id))
            ->assertStatus(404);

        // Pemilik keranjang memperbarui jumlah ke 2, gagal jika melebihi stok (4), hapus jika 0.
        $this->actingAs($buyer)
            ->patch(route('buyer.cart.update', $cartItem->id), ['quantity' => 2])
            ->assertRedirect(route('buyer.cart'))
            ->assertSessionHas('success');
        $this->assertSame(2, $cartItem->fresh()->quantity);

        $this->patch(route('buyer.cart.update', $cartItem->id), ['quantity' => 4])
            ->assertRedirect(route('buyer.cart'))
            ->assertSessionHas('error');
        $this->assertSame(2, $cartItem->fresh()->quantity);

        $this->patch(route('buyer.cart.update', $cartItem->id), ['quantity' => 0])
            ->assertRedirect(route('buyer.cart'))
            ->assertSessionHas('info');
        $this->assertDatabaseCount('cart_items', 0);

        // Tambah kembali lalu hapus lewat rute DELETE.
        $this->post(route('buyer.cart.store'), ['product_id' => $product->id, 'quantity' => 1]);
        $readded = CartItem::sole();
        $this->delete(route('buyer.cart.destroy', $readded->id))
            ->assertRedirect(route('buyer.cart'))
            ->assertSessionHas('info');
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_t1_cart_checkout_with_saved_address_creates_order_decrements_stock_and_clears_cart(): void
    {
        $this->travelTo(now()->startOfSecond());

        [, $buyer, , $category] = $this->usersFixture();
        $first = $this->createReadyProduct($category, [
            'name' => 'Montong Parigi',
            'price' => 250000,
            'stock' => 2,
        ]);
        $second = $this->createReadyProduct($category, [
            'name' => 'Musang King',
            'price' => 320000,
            'stock' => 1,
        ]);

        BuyerAddress::create([
            'user_id' => $buyer->id,
            'label' => 'Rumah',
            'recipient_name' => 'Siti Utama',
            'phone' => '6281234567890',
            'address_line' => 'Jl. Dharmahusada No. 1, Surabaya',
            'is_primary' => true,
        ]);
        $officeAddress = BuyerAddress::create([
            'user_id' => $buyer->id,
            'label' => 'Kantor',
            'recipient_name' => 'Siti Kantor',
            'phone' => '6281299998888',
            'address_line' => 'Jl. Basuki Rahmat No. 50, Surabaya',
            'is_primary' => false,
        ]);

        $this->actingAs($buyer)->post(route('buyer.cart.store'), ['product_id' => $first->id, 'quantity' => 2]);
        $this->post(route('buyer.cart.store'), ['product_id' => $second->id, 'quantity' => 1]);

        $this->get(route('buyer.checkout', ['from_cart' => 1]))
            ->assertOk()
            ->assertSee('Montong Parigi')
            ->assertSee('Musang King')
            ->assertSee('Rp 820.000');

        $response = $this->post(route('buyer.checkout.process'), [
            'from_cart' => '1',
            'address_choice' => 'saved',
            'saved_address_id' => $officeAddress->id,
            'terms' => '1',
        ]);

        $order = Order::with('orderItems')->sole();
        $response->assertRedirect(route('buyer.payment', $order->code));
        $response->assertSessionHas('success');

        $this->assertSame(Order::STATUS_WAITING_PAYMENT, $order->status);
        $this->assertSame(Order::NEGO_NONE, $order->negotiation_status);
        $this->assertSame(820000, $order->total_price);
        $this->assertNull($order->proposed_price);
        $this->assertTrue($order->pay_deadline->equalTo(now()->addMinutes(Order::PAY_DEADLINE_MINUTES)));
        $this->assertStringContainsString('Siti Kantor (6281299998888) - Jl. Basuki Rahmat No. 50, Surabaya', $order->shipping_address);

        $this->assertSame(2, $order->orderItems->count());
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $first->id,
            'quantity' => 2,
            'price_at_purchase' => 250000,
        ]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $second->id,
            'quantity' => 1,
            'price_at_purchase' => 320000,
        ]);

        $this->assertSame(0, $first->fresh()->stock);
        $this->assertSame(0, $second->fresh()->stock);
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_t1_cart_checkout_rolls_back_when_one_item_becomes_inactive(): void
    {
        [, $buyer, , $category] = $this->usersFixture();
        $activeProduct = $this->createReadyProduct($category, ['name' => 'Bawor Aktif', 'stock' => 2, 'price' => 210000]);
        $inactiveProduct = $this->createReadyProduct($category, ['name' => 'Petruk Nonaktif', 'stock' => 1, 'price' => 180000]);

        BuyerAddress::create([
            'user_id' => $buyer->id,
            'label' => 'Rumah',
            'recipient_name' => 'Pembeli Uji',
            'phone' => '6281234567890',
            'address_line' => 'Jl. Uji Rollback No. 9',
            'is_primary' => true,
        ]);

        $this->actingAs($buyer)->post(route('buyer.cart.store'), ['product_id' => $activeProduct->id, 'quantity' => 1]);
        $this->post(route('buyer.cart.store'), ['product_id' => $inactiveProduct->id, 'quantity' => 1]);

        $inactiveProduct->update(['is_active' => false]);

        $this->post(route('buyer.checkout.process'), [
            'from_cart' => '1',
            'address_choice' => 'primary',
            'terms' => '1',
        ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(2, $activeProduct->fresh()->stock);
        $this->assertDatabaseCount('cart_items', 2);
    }

    public function test_t2_negotiation_submit_and_admin_approval_opens_payment_with_agreed_price_and_deadline(): void
    {
        Storage::fake('local');
        $this->travelTo(now()->startOfSecond());

        [$admin, $buyer, , $category] = $this->usersFixture();
        $product = $this->createReadyProduct($category, [
            'name' => 'Black Thorn',
            'price' => 400000,
            'stock' => 1,
        ]);

        $this->actingAs($buyer)
            ->get(route('buyer.checkout', [
                'product_id' => $product->id,
                'quantity' => 1,
                'is_negotiated' => 1,
                'proposed_price' => 350000,
            ]))
            ->assertOk()
            ->assertSee('Rp 350.000')
            ->assertSee('Ajukan Tawaran Harga');

        $submitResponse = $this->post(route('buyer.checkout.process'), [
            'product_id' => $product->id,
            'quantity' => 1,
            'is_negotiated' => '1',
            'proposed_price' => 350000,
            'negotiation_note' => 'Ambil hari ini via instan',
            'address_choice' => 'new',
            'new_recipient_name' => 'Pembeli Nego',
            'new_phone' => '081234567890',
            'new_address_line' => 'Jl. Nego No. 12, Surabaya',
            'terms' => '1',
        ]);

        $order = Order::with('orderItems')->sole();
        $submitResponse->assertRedirect(route('buyer.orders.show', $order->code));
        $submitResponse->assertSessionHas('success');

        $this->assertSame(Order::STATUS_WAITING_PRICE_APPROVAL, $order->status);
        $this->assertSame(Order::NEGO_PENDING, $order->negotiation_status);
        $this->assertSame(350000, $order->total_price);
        $this->assertSame(350000, $order->proposed_price);
        $this->assertSame('Ambil hari ini via instan', $order->negotiation_note);
        $this->assertNull($order->pay_deadline);
        $this->assertSame(0, $product->fresh()->stock);
        $this->assertSame(350000, $order->orderItems->sole()->price_at_purchase);

        // Sebelum tawaran disetujui, unggah bukti bayar harus ditolak.
        $this->post(route('buyer.payment.upload', $order->code), [
            'proof' => UploadedFile::fake()->image('early.jpg'),
        ])
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertNull($order->fresh()->proof_path);

        // Admin menyetujui tawaran 10 menit kemudian -> status menjadi waiting_payment dan tenggat 15 menit dimulai.
        $this->travel(10)->minutes();
        $approvalTime = now()->copy();

        $this->actingAs($admin)
            ->post(route('admin.orders.nego.approve', $order->code))
            ->assertRedirect()
            ->assertSessionHas('success');

        $order->refresh();
        $this->assertSame(Order::STATUS_WAITING_PAYMENT, $order->status);
        $this->assertSame(Order::NEGO_APPROVED, $order->negotiation_status);
        $this->assertSame(350000, $order->total_price);
        $this->assertTrue($order->pay_deadline->equalTo($approvalTime->addMinutes(Order::PAY_DEADLINE_MINUTES)));

        // Persetujuan ulang tidak diizinkan jika sudah bukan status negosiasi tertunda.
        $this->post(route('admin.orders.nego.approve', $order->code))
            ->assertRedirect()
            ->assertSessionHas('error');

        // Pembeli sekarang bisa membuka halaman QRIS dengan nominal disepakati dan mengunggah bukti.
        $this->actingAs($buyer)
            ->get(route('buyer.payment', $order->code))
            ->assertOk()
            ->assertSee('Kode QRIS DuREN')
            ->assertSee('Rp 350.000');

        $this->post(route('buyer.payment.upload', $order->code), [
            'proof' => UploadedFile::fake()->image('agreed.jpg'),
        ])->assertRedirect(route('buyer.orders.show', $order->code));

        $order->refresh();
        $this->assertSame(Order::STATUS_WAITING_VERIFICATION, $order->status);
        Storage::disk('local')->assertExists($order->proof_path);
    }

    public function test_t2_offer_below_85_percent_floor_is_rejected_and_exact_floor_is_accepted(): void
    {
        [, $buyer, , $category] = $this->usersFixture();
        $product = $this->createReadyProduct($category, [
            'name' => 'Musang King Presisi',
            'price' => 200001,
            'stock' => 1,
        ]);

        // Batas minimal: ceil(200001 * 85 / 100) = 170001.
        $this->assertSame(170001, $product->min_negotiation_price);

        $basePayload = [
            'product_id' => $product->id,
            'quantity' => 1,
            'is_negotiated' => '1',
            'address_choice' => 'new',
            'new_recipient_name' => 'Pembeli Uji',
            'new_phone' => '081234567890',
            'new_address_line' => 'Jl. Batas Tawar No. 5',
            'terms' => '1',
        ];

        $this->actingAs($buyer)
            ->post(route('buyer.checkout.process'), [...$basePayload, 'proposed_price' => 170000])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(1, $product->fresh()->stock);

        $this->post(route('buyer.checkout.process'), [...$basePayload, 'proposed_price' => 170001])
            ->assertRedirect()
            ->assertSessionHas('success');

        $order = Order::sole();
        $this->assertSame(Order::STATUS_WAITING_PRICE_APPROVAL, $order->status);
        $this->assertSame(170001, $order->total_price);
        $this->assertSame(0, $product->fresh()->stock);
    }

    public function test_t2_offer_equal_to_catalog_price_proceeds_as_regular_payment(): void
    {
        $this->travelTo(now()->startOfSecond());

        [, $buyer, , $category] = $this->usersFixture();
        $product = $this->createReadyProduct($category, [
            'name' => 'Montong Pas',
            'price' => 200000,
            'stock' => 1,
        ]);

        $response = $this->actingAs($buyer)->post(route('buyer.checkout.process'), [
            'product_id' => $product->id,
            'quantity' => 1,
            'is_negotiated' => '1',
            'proposed_price' => 200000,
            'address_choice' => 'new',
            'new_recipient_name' => 'Pembeli Pas',
            'new_phone' => '081234567890',
            'new_address_line' => 'Jl. Harga Pas No. 7',
            'terms' => '1',
        ]);

        $order = Order::sole();
        $response->assertRedirect(route('buyer.payment', $order->code));
        $this->assertSame(Order::STATUS_WAITING_PAYMENT, $order->status);
        $this->assertSame(Order::NEGO_NONE, $order->negotiation_status);
        $this->assertNull($order->proposed_price);
        $this->assertSame(200000, $order->total_price);
        $this->assertTrue($order->pay_deadline->equalTo(now()->addMinutes(Order::PAY_DEADLINE_MINUTES)));
    }

    private function usersFixture(): array
    {
        $adminRole = Role::firstOrCreate(['name' => Role::ADMIN], ['label' => 'Administrator']);
        $buyerRole = Role::firstOrCreate(['name' => Role::BUYER], ['label' => 'Pembeli']);

        $admin = User::create([
            'name' => 'Admin Uji',
            'phone' => '62881081111833',
            'password' => Hash::make('admin123'),
            'role_id' => $adminRole->id,
            'is_active' => true,
        ]);

        $buyer = User::create([
            'name' => 'Pembeli Satu',
            'phone' => '6281234567890',
            'password' => Hash::make('buyer123'),
            'role_id' => $buyerRole->id,
            'is_active' => true,
        ]);

        $otherBuyer = User::create([
            'name' => 'Pembeli Dua',
            'phone' => '6281234567891',
            'password' => Hash::make('buyer123'),
            'role_id' => $buyerRole->id,
            'is_active' => true,
        ]);

        $category = Category::create([
            'name' => 'Durian Uji',
            'slug' => 'durian-uji',
            'price_per_kg' => 100000,
        ]);

        return [$admin, $buyer, $otherBuyer, $category];
    }

    private function createReadyProduct(Category $category, array $overrides = []): Product
    {
        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Durian Uji',
            'size' => 'M',
            'est_weight_gram' => 2000,
            'price' => 200000,
            'price_per_kg' => 100000,
            'is_weight_confirmed' => true,
            'stock' => 1,
            'type' => Product::TYPE_READY,
            'is_active' => true,
        ], $overrides));
    }
}
