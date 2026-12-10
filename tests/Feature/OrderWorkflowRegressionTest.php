<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class OrderWorkflowRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_cannot_cancel_shipped_order_or_restore_its_stock(): void
    {
        [$admin, $buyer, $product, $order] = $this->orderFixture(Order::STATUS_SHIPPED);
        $product->update(['stock' => 3]);
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price_at_purchase' => $product->price,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.orders.cancel', $order->code))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertSame(Order::STATUS_SHIPPED, $order->fresh()->status);
        $this->assertSame(3, $product->fresh()->stock);
        $this->actingAs($admin)->get(route('admin.orders.show', $order->code))
            ->assertDontSee('Batalkan Pesanan');
    }

    public function test_admin_cannot_ship_order_before_shipping_fee_confirmation(): void
    {
        [$admin, , , $order] = $this->orderFixture(Order::STATUS_WAITING_SHIPPING_FEE);

        $this->actingAs($admin)
            ->put(route('admin.orders.shipping', $order->code), [
                'courier_name' => 'Kurir Uji',
                'tracking_number' => 'RESI-123',
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $order->refresh();
        $this->assertSame(Order::STATUS_WAITING_SHIPPING_FEE, $order->status);
        $this->assertNull($order->shipping_fee_paid_at);
        $this->assertNull($order->courier_name);
        $this->actingAs($admin)->get(route('admin.orders.show', $order->code))
            ->assertDontSee('Simpan &amp; Kirim Pesanan');
    }

    public function test_checkout_creates_order_with_valid_code(): void
    {
        [, $buyer, $product] = $this->orderFixture(Order::STATUS_WAITING_PAYMENT);
        $this->actingAs($buyer)
            ->post(route('buyer.checkout.process'), [
                'address_choice' => 'new',
                'new_recipient_name' => 'Pembeli Uji',
                'new_phone' => '6281234567890',
                'new_address_line' => 'Jl. Uji No. 1',
                'product_id' => $product->id,
                'quantity' => 1,
                'terms' => '1',
            ])
            ->assertRedirect();

        $order = Order::where('user_id', $buyer->id)->latest('id')->firstOrFail();
        $this->assertMatchesRegularExpression('/^DRN-\d{4,}$/', $order->code);
    }

    public function test_cart_marks_sold_out_fruit_unavailable_and_disables_checkout(): void
    {
        [, $buyer, $product] = $this->orderFixture(Order::STATUS_WAITING_PAYMENT);
        $product->update(['stock' => 0]);
        CartItem::create(['user_id' => $buyer->id, 'product_id' => $product->id, 'quantity' => 1]);

        $this->actingAs($buyer)
            ->get(route('buyer.cart'))
            ->assertOk()
            ->assertSee('Buah ini sudah habis atau tidak tersedia.')
            ->assertSee('Hapus buah yang tidak tersedia')
            ->assertSee('Hapus Montong Uji dari keranjang');
    }

    public function test_checkout_from_cart_redirects_when_fruit_is_unavailable(): void
    {
        [, $buyer, $product] = $this->orderFixture(Order::STATUS_WAITING_PAYMENT);
        CartItem::create(['user_id' => $buyer->id, 'product_id' => $product->id, 'quantity' => 1]);

        foreach ([
            ['stock' => 0],
            ['stock' => 1, 'is_weight_confirmed' => false],
            ['is_weight_confirmed' => true, 'type' => Product::TYPE_PREORDER],
        ] as $unavailable) {
            $product->update($unavailable);

            $this->actingAs($buyer)
                ->get(route('buyer.checkout', ['from_cart' => 1]))
                ->assertRedirect(route('buyer.cart'))
                ->assertSessionHas('error', fn ($message) => str_contains($message, 'Montong Uji') && str_contains($message, 'sudah tidak tersedia'));
        }
    }

    public function test_buyer_can_still_read_legacy_preorder(): void
    {
        [, $buyer, , $order] = $this->orderFixture(Order::STATUS_COMPLETED);
        $order->update(['type' => Product::TYPE_PREORDER]);

        $this->actingAs($buyer)->get(route('buyer.orders.show', $order->code))
            ->assertOk()
            ->assertSee('Pre-Order');
    }

    public function test_direct_checkout_and_private_payment_through_completion(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        [$admin, $buyer, $product, $existing] = $this->orderFixture(Order::STATUS_WAITING_PAYMENT);
        $existing->delete();
        $product->update(['stock' => 1, 'price' => 41001]);

        $checkout = [
            'address_choice' => 'new',
            'new_recipient_name' => 'Pembeli Uji',
            'new_phone' => '081234567890',
            'new_address_line' => 'Jl. Uji No. 1',
            'product_id' => $product->id,
            'quantity' => 1,
            'terms' => '1',
        ];
        $this->actingAs($buyer)->post(route('buyer.checkout.process'), [
            ...$checkout, 'new_label' => str_repeat('a', 51),
        ])->assertSessionHasErrors('new_label');
        $this->post(route('buyer.checkout.process'), [
            ...$checkout, 'address_choice' => 'primary',
        ])->assertSessionHas('error');
        $this->post(route('buyer.checkout.process'), [
            ...$checkout, 'is_negotiated' => '1', 'proposed_price' => 34850,
        ])->assertSessionHas('error');
        $this->assertSame(1, $product->fresh()->stock);
        $this->assertDatabaseCount('orders', 0);

        $this->post(route('buyer.checkout.process'), $checkout)->assertRedirect();
        $order = Order::sole();
        $this->assertSame('DRN-' . str_pad((string) $order->id, 4, '0', STR_PAD_LEFT), $order->code);
        $this->assertSame(0, $product->fresh()->stock);

        $uploadRoute = route('buyer.payment.upload', $order->code);
        $paymentRoute = route('buyer.payment', $order->code);
        $this->get($paymentRoute)->assertOk()->assertSee('Kode QRIS DuREN');
        $this->travel(16)->minutes();
        $this->get($paymentRoute)->assertOk()
            ->assertSee('Batas unggah sudah lewat')
            ->assertDontSee('Kode QRIS DuREN')
            ->assertDontSee('Unduh Gambar QRIS')
            ->assertDontSee('Pindai QRIS');
        $this->post($uploadRoute, ['proof' => UploadedFile::fake()->image('late.jpg')])
            ->assertSessionHas('error');
        $this->assertNull($order->fresh()->proof_path);
        $this->assertSame(0, $product->fresh()->stock);
        $this->travelBack();

        $this->post($uploadRoute, ['proof' => UploadedFile::fake()->image('first.jpg')])
            ->assertRedirect(route('buyer.orders.show', $order->code));
        $firstPath = $order->fresh()->proof_path;
        Storage::disk('local')->assertExists($firstPath);
        Storage::disk('public')->assertMissing($firstPath);

        $this->travelTo($order->pay_deadline->copy()->addMinute());
        $this->actingAs($admin)->post(route('admin.orders.verify', $order->code), [
            'action' => 'reject', 'reject_reason' => 'Nominal tidak cocok.',
        ])->assertRedirect();
        $this->assertTrue($order->fresh()->pay_deadline->equalTo(now()->addMinutes(Order::PAY_DEADLINE_MINUTES)));
        $this->actingAs($buyer)->post($uploadRoute, ['proof' => UploadedFile::fake()->image('second.jpg')])
            ->assertRedirect(route('buyer.orders.show', $order->code));
        Storage::disk('local')->assertMissing($firstPath);
        Storage::disk('local')->assertExists($order->fresh()->proof_path);

        $this->actingAs($admin)->post(route('admin.orders.verify', $order->code), ['action' => 'accept'])
            ->assertSessionHas('success');
        $this->post(route('admin.orders.shipping-fee', $order->code))->assertSessionHas('success');
        $this->put(route('admin.orders.shipping', $order->code), [
            'courier_name' => 'Kurir Uji', 'tracking_number' => 'RESI-123',
        ])->assertSessionHas('success');
        $this->actingAs($buyer)->post(route('buyer.orders.complete', $order->code))->assertSessionHas('success');
        $this->assertSame(Order::STATUS_COMPLETED, $order->fresh()->status);
        $this->get($paymentRoute)->assertOk()
            ->assertSee('Pesanan sudah selesai.')
            ->assertDontSee('Kode QRIS DuREN');

        $review = ['rating' => 5, 'comment' => 'Buah duriannya enak.'];
        $this->post(route('buyer.review.store', $order->code), $review)->assertSessionHas('success');
        $this->post(route('buyer.review.store', $order->code), $review)->assertSessionHas('info');
        $this->assertDatabaseCount('reviews', 1);
    }

    public function test_rejecting_the_last_proof_does_not_extend_the_deadline(): void
    {
        [$admin, $buyer, , $order] = $this->orderFixture(Order::STATUS_WAITING_VERIFICATION);
        $deadline = now()->subMinute()->startOfSecond();
        $order->update(['proof_upload_count' => Order::MAX_PROOF_UPLOADS, 'pay_deadline' => $deadline]);

        $this->actingAs($admin)->post(route('admin.orders.verify', $order->code), [
            'action' => 'reject', 'reject_reason' => 'Bukti tidak terbaca.',
        ])->assertSessionHas('success');

        $this->assertTrue($order->fresh()->pay_deadline->equalTo($deadline));
        $this->actingAs($buyer)->get(route('buyer.payment', $order->code))->assertOk()
            ->assertSee('Batas unggah bukti sudah tercapai')
            ->assertDontSee('Kode QRIS DuREN');
    }

    public function test_cart_checkout_and_rejected_offer_restore_only_the_reserved_fruit(): void
    {
        [$admin, $buyer, $fruit] = $this->orderFixture(Order::STATUS_WAITING_PAYMENT);
        $fruit->update(['stock' => 1]);
        $second = $fruit->replicate();
        $second->save();
        $third = $fruit->replicate();
        $third->save();

        foreach ([$fruit, $second] as $item) {
            $this->actingAs($buyer)->post(route('buyer.cart.store'), ['product_id' => $item->id]);
        }

        $address = [
            'address_choice' => 'new',
            'new_recipient_name' => 'Pembeli Uji',
            'new_phone' => '081234567890',
            'new_address_line' => 'Jl. Uji No. 1',
            'terms' => '1',
        ];
        $this->post(route('buyer.checkout.process'), [...$address, 'from_cart' => 1])->assertRedirect();
        $cartOrder = Order::latest('id')->firstOrFail();
        $this->assertSame(2, $cartOrder->orderItems()->count());
        $this->assertSame(400000, $cartOrder->total_price);
        $this->assertSame(0, $fruit->fresh()->stock);
        $this->assertSame(0, $second->fresh()->stock);
        $this->assertDatabaseCount('cart_items', 0);

        $this->post(route('buyer.checkout.process'), [
            'address_choice' => 'primary',
            'terms' => '1',
            'product_id' => $third->id,
            'quantity' => 1,
            'is_negotiated' => '1',
            'proposed_price' => 170000,
        ])->assertRedirect();
        $offer = Order::latest('id')->firstOrFail();
        $this->assertNotSame($cartOrder->code, $offer->code);
        $this->assertSame(Order::STATUS_WAITING_PRICE_APPROVAL, $offer->status);

        $this->actingAs($admin)->post(route('admin.orders.nego.reject', $offer->code), [
            'reason' => 'Harga belum cocok.',
        ])->assertSessionHas('info');
        $this->assertSame(Order::STATUS_CANCELLED, $offer->fresh()->status);
        $this->assertSame(1, $third->fresh()->stock);
        $this->assertSame(0, $fruit->fresh()->stock);

        $this->post(route('admin.orders.cancel', $cartOrder->code))->assertSessionHas('success');
        $this->assertSame(1, $fruit->fresh()->stock);
        $this->assertSame(1, $second->fresh()->stock);

        $offer->update(['negotiation_status' => Order::NEGO_PENDING]);
        $this->post(route('admin.orders.nego.approve', $offer->code))->assertSessionHas('error');
        $this->post(route('admin.orders.nego.reject', $offer->code))->assertSessionHas('error');
        $this->assertSame(Order::STATUS_CANCELLED, $offer->fresh()->status);
        $this->assertSame(1, $third->fresh()->stock);
    }

    private function orderFixture(string $status): array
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
            'name' => 'Pembeli Uji',
            'phone' => '6281234567890',
            'password' => Hash::make('buyer123'),
            'role_id' => $buyerRole->id,
            'is_active' => true,
        ]);
        $category = Category::create(['name' => 'Durian Uji', 'slug' => 'durian-uji']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Montong Uji',
            'size' => 'M',
            'est_weight_gram' => 2000,
            'price' => 200000,
            'stock' => 5,
            'type' => Product::TYPE_READY,
            'is_active' => true,
        ]);
        $order = Order::create([
            'code' => 'DRN-TEST-1',
            'user_id' => $buyer->id,
            'status' => $status,
            'type' => Product::TYPE_READY,
            'total_price' => 200000,
            'negotiation_status' => Order::NEGO_NONE,
            'shipping_address' => 'Jl. Uji No. 1',
            'checkout_at' => now(),
            'terms_accepted_at' => now(),
        ]);

        return [$admin, $buyer, $product, $order];
    }
}
