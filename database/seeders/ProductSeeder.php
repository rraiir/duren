<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $inventory = [
            'musang-king' => [1400, 1750],
            'montong' => [1600, 2200],
            'duri-hitam' => [1200, 1800],
            'bawor' => [1800, 2400],
            'lokal-prigi' => [1300, 1700],
            'lokal-sigaluh' => [1400, 2000],
        ];

        foreach ($inventory as $slug => $weights) {
            $category = Category::where('slug', $slug)->firstOrFail();

            foreach ($weights as $weight) {
                $name = $category->name;
                $size = Product::sizeForWeightGram($weight);

                Product::firstOrCreate(
                    [
                        'category_id' => $category->id,
                        'name' => $name,
                        'est_weight_gram' => $weight,
                        'is_weight_confirmed' => true,
                    ],
                    [
                        'size' => $size,
                        'price_per_kg' => $category->price_per_kg,
                        'price' => (int) round($category->price_per_kg * $weight / 1000),
                        'stock' => 1,
                        'is_weight_confirmed' => true,
                        'type' => Product::TYPE_READY,
                        'eta_text' => null,
                        'description' => null,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
