<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Seed data master kategori durian.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Durian Montong',
                'slug' => 'durian-montong',
                'description' => 'Durian berdaging tebal, biji kecil, rasa manis legit dengan aroma lembut yang ramah untuk keluarga.',
            ],
            [
                'name' => 'Durian Premium Malaysia',
                'slug' => 'durian-premium-malaysia',
                'description' => 'Varietas unggulan seperti Musang King dan Black Thorn dengan citarasa bittersweet pekat dan tekstur creamy.',
            ],
            [
                'name' => 'Durian Lokal Nusantara',
                'slug' => 'durian-lokal-nusantara',
                'description' => 'Durian varietas lokal terbaik Indonesia seperti Bawor Banyumas dan Petruk Jepara dengan aroma wangi khas.',
            ],
        ];

        foreach ($categories as $item) {
            Category::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'description' => $item['description'],
                ]
            );
        }
    }
}
