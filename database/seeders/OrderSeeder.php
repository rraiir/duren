<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Seed contoh transaksi pesanan beserta ulasan untuk pesanan yang selesai.
     */
    public function run(): void
    {
        $siti = User::where('phone', '6281234567890')->first();
        $budi = User::where('phone', '6285678901234')->first();

        $montongL = Product::where('name', 'Montong Parigi')->where('size', 'L')->first();
        $musangM = Product::where('name', 'Musang King')->where('size', 'M')->first();
        $baworL = Product::where('name', 'Bawor Banyumas')->where('size', 'L')->first();

        if (! $siti || ! $budi || ! $montongL || ! $musangM || ! $baworL) {
            return;
        }

        $now = Carbon::now();

        // 1. Pesanan selesai + ulasan pembeli terverifikasi
        $completedOrder = Order::updateOrCreate(
            ['code' => 'DRN-20261201-001'],
            [
                'user_id' => $siti->id,
                'status' => Order::STATUS_COMPLETED,
                'type' => Product::TYPE_READY,
                'total_price' => $montongL->price + $musangM->price,
                'proposed_price' => null,
                'negotiation_status' => Order::NEGO_NONE,
                'negotiation_note' => null,
                'shipping_address' => 'Siti Rahmawati (6281234567890) — Jl. Dharmahusada Indah No. 28, Mulyorejo, Surabaya',
                'checkout_at' => $now->copy()->subDays(4),
                'pay_deadline' => $now->copy()->subDays(4)->addMinutes(Order::PAY_DEADLINE_MINUTES),
                'proof_path' => 'images/qris-duren.jpg',
                'proof_upload_count' => 1,
                'verified_at' => $now->copy()->subDays(4)->addMinutes(10),
                'terms_accepted_at' => $now->copy()->subDays(4),
                'shipping_fee_paid_at' => $now->copy()->subDays(3),
                'delivery_method' => 'instant',
                'courier_name' => 'Kurir Instan DuREN',
                'tracking_number' => 'DRN-INST-8821',
                'completed_at' => $now->copy()->subDays(2),
            ]
        );

        OrderItem::updateOrCreate(
            ['order_id' => $completedOrder->id, 'product_id' => $montongL->id],
            ['quantity' => 1, 'price_at_purchase' => $montongL->price]
        );
        OrderItem::updateOrCreate(
            ['order_id' => $completedOrder->id, 'product_id' => $musangM->id],
            ['quantity' => 1, 'price_at_purchase' => $musangM->price]
        );

        Review::updateOrCreate(
            ['order_id' => $completedOrder->id, 'product_id' => $montongL->id],
            [
                'user_id' => $siti->id,
                'rating' => 5,
                'comment' => 'Daging Montongnya tebal banget, manis legit, dan aromanya mantap. Pengiriman instan cepat sampai!',
            ]
        );

        // 2. Pesanan sedang diproses oleh admin
        $processingOrder = Order::updateOrCreate(
            ['code' => 'DRN-20261202-002'],
            [
                'user_id' => $budi->id,
                'status' => Order::STATUS_PROCESSING,
                'type' => Product::TYPE_READY,
                'total_price' => $baworL->price,
                'proposed_price' => null,
                'negotiation_status' => Order::NEGO_NONE,
                'negotiation_note' => null,
                'shipping_address' => 'Budi Santoso (6285678901234) — Jl. Raya Gubeng No. 104, Gubeng, Surabaya',
                'checkout_at' => $now->copy()->subDay(),
                'pay_deadline' => $now->copy()->subDay()->addMinutes(Order::PAY_DEADLINE_MINUTES),
                'proof_path' => 'images/qris-duren.jpg',
                'proof_upload_count' => 1,
                'verified_at' => $now->copy()->subHours(20),
                'terms_accepted_at' => $now->copy()->subDay(),
                'shipping_fee_paid_at' => $now->copy()->subHours(18),
            ]
        );

        OrderItem::updateOrCreate(
            ['order_id' => $processingOrder->id, 'product_id' => $baworL->id],
            ['quantity' => 1, 'price_at_purchase' => $baworL->price]
        );

        // 3. Pesanan menunggu persetujuan tawar harga dari admin
        $negoOrder = Order::updateOrCreate(
            ['code' => 'DRN-20261203-003'],
            [
                'user_id' => $siti->id,
                'status' => Order::STATUS_WAITING_PRICE_APPROVAL,
                'type' => Product::TYPE_READY,
                'total_price' => $musangM->price,
                'proposed_price' => 380000,
                'negotiation_status' => Order::NEGO_PENDING,
                'negotiation_note' => 'Langganan mingguan DuREN, mohon harga spesial Rp 380.000 ya Admin.',
                'shipping_address' => 'Siti Rahmawati (6281234567890) — Jl. Dharmahusada Indah No. 28, Mulyorejo, Surabaya',
                'checkout_at' => $now->copy()->subHours(3),
                'pay_deadline' => null,
                'terms_accepted_at' => $now->copy()->subHours(3),
            ]
        );

        OrderItem::updateOrCreate(
            ['order_id' => $negoOrder->id, 'product_id' => $musangM->id],
            ['quantity' => 1, 'price_at_purchase' => $musangM->price]
        );
    }
}
