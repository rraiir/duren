<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (self::varieties() as [$name, $slug, $rate, $description]) {
            Category::firstOrCreate(['slug' => $slug], [
                'name' => $name,
                'price_per_kg' => $rate,
                'description' => $description,
            ]);
        }
    }

    public static function varieties(): array
    {
        return [
            ['Musang King', 'musang-king', 150000, 'Daging tebal, lembut, dengan rasa manis dan sedikit pahit.'],
            ['Montong', 'montong', 100000, 'Daging tebal dan rasa manis yang ringan.'],
            ['Duri Hitam', 'duri-hitam', 200000, 'Daging lembut dengan rasa manis dan pahit yang kuat.'],
            ['Bawor', 'bawor', 100000, 'Daging tebal, teksturnya lembut, rasanya manis legit.'],
            ['Lokal Prigi', 'lokal-prigi', 30000, 'Durian lokal dari Prigi dengan rasa dan ukuran yang beragam.'],
            ['Lokal Sigaluh', 'lokal-sigaluh', 50000, 'Durian lokal Sigaluh dengan aroma kuat dan rasa manis.'],
        ];
    }
}
