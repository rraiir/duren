<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed data awal varian durian (selaras dengan duren_full.sql & foto aset).
     */
    public function run(): void
    {
        $montong = Category::firstOrCreate(
            ['slug' => 'durian-montong'],
            ['name' => 'Durian Montong', 'description' => 'Durian berdaging tebal dan manis legit.']
        );
        $premium = Category::firstOrCreate(
            ['slug' => 'durian-premium-malaysia'],
            ['name' => 'Durian Premium Malaysia', 'description' => 'Varietas premium bittersweet dan creamy.']
        );
        $lokal = Category::firstOrCreate(
            ['slug' => 'durian-lokal-nusantara'],
            ['name' => 'Durian Lokal Nusantara', 'description' => 'Durian lokal unggulan Indonesia.']
        );

        $products = [
            [
                'category_id' => $montong->id,
                'name' => 'Montong Parigi',
                'size' => 'L',
                'est_weight_gram' => 3200,
                'price' => 250000,
                'stock' => 12,
                'type' => Product::TYPE_READY,
                'eta_text' => null,
                'description' => 'Durian Montong berdaging tebal, manis legit, aroma harum khas, cocok untuk dinikmati bersama keluarga.',
                'is_active' => true,
            ],
            [
                'category_id' => $montong->id,
                'name' => 'Montong Parigi',
                'size' => 'M',
                'est_weight_gram' => 2400,
                'price' => 190000,
                'stock' => 20,
                'type' => Product::TYPE_READY,
                'eta_text' => null,
                'description' => 'Ukuran medium dengan proporsi daging dan biji pas, rasa manis pulen berserat halus.',
                'is_active' => true,
            ],
            [
                'category_id' => $premium->id,
                'name' => 'Musang King',
                'size' => 'M',
                'est_weight_gram' => 1800,
                'price' => 420000,
                'stock' => 8,
                'type' => Product::TYPE_READY,
                'eta_text' => null,
                'description' => 'Varian premium dengan citarasa manis pekat dan aftertaste sedikit pahit (bittersweet), daging creamy warna kuning kunyit.',
                'is_active' => true,
            ],
            [
                'category_id' => $premium->id,
                'name' => 'Musang King',
                'size' => 'S',
                'est_weight_gram' => 1300,
                'price' => 310000,
                'stock' => 5,
                'type' => Product::TYPE_READY,
                'eta_text' => null,
                'description' => 'Ukuran compact, rasa manis legit tajam berkelas dengan biji kempes.',
                'is_active' => true,
            ],
            [
                'category_id' => $premium->id,
                'name' => 'Black Thorn (Duri Hitam)',
                'size' => 'L',
                'est_weight_gram' => 2600,
                'price' => 580000,
                'stock' => 4,
                'type' => Product::TYPE_PREORDER,
                'eta_text' => 'Estimasi panen akhir pekan depan',
                'description' => 'Raja durian dengan tekstur sangat lembut dan rasa manis creamy kompleks beraroma tajam menawan.',
                'is_active' => true,
            ],
            [
                'category_id' => $lokal->id,
                'name' => 'Bawor Banyumas',
                'size' => 'L',
                'est_weight_gram' => 3500,
                'price' => 230000,
                'stock' => 10,
                'type' => Product::TYPE_READY,
                'eta_text' => null,
                'description' => 'Durian lokal unggulan Jawa Tengah berdaging tebal oranye, biji kecil, rasa manis legit dan sedikit pahit.',
                'is_active' => true,
            ],
            [
                'category_id' => $lokal->id,
                'name' => 'Petruk Jepara',
                'size' => 'M',
                'est_weight_gram' => 2000,
                'price' => 160000,
                'stock' => 6,
                'type' => Product::TYPE_READY,
                'eta_text' => null,
                'description' => 'Durian lokal khas Jawa Tengah aroma wangi semerbak, rasa manis pulen khas citarasa nusantara.',
                'is_active' => true,
            ],
            [
                'category_id' => $lokal->id,
                'name' => 'Bawor Banyumas',
                'size' => 'M',
                'est_weight_gram' => 2200,
                'price' => 175000,
                'stock' => 5,
                'type' => Product::TYPE_READY,
                'eta_text' => null,
                'description' => 'Varian medium stok saat ini sedang dalam proses sortir kebun dan dinonaktifkan sementara.',
                'is_active' => false,
            ],
        ];

        foreach ($products as $item) {
            Product::updateOrCreate(
                [
                    'name' => $item['name'],
                    'size' => $item['size'],
                ],
                $item
            );
        }
    }
}
