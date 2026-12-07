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

    public function test_checkout_from_cart_redirects_when_fruit_is_sold_out_or_unconfirmed(): void
    {
        [, $buyer, $product] = $this->orderFixture(Order::STATUS_WAITING_PAYMENT);
        CartItem::create(['user_id' => $buyer->id, 'product_id' => $product->id, 'quantity' => 1]);

        foreach ([['stock' => 0], ['stock' => 1, 'is_weight_confirmed' => false]] as $unavailable) {
            $product->update($unavailable);

            $this->actingAs($buyer)
                ->get(route('buyer.checkout', ['from_cart' => 1]))
                ->assertRedirect(route('buyer.cart'))
                ->assertSessionHas('error', fn ($message) => str_contains($message, 'Montong Uji') && str_contains($message, 'sudah tidak tersedia'));
        }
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
