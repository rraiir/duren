<?php

namespace Database\Seeders;

use App\Models\Article;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Seed artikel edukasi durian berbahasa Indonesia.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $articles = [
            [
                'title' => 'Cara Memilih Durian Matang Alami',
                'summary' => 'Kenali tanda durian yang siap dinikmati sebelum membeli: aroma, juring, dan bunyi ketukan.',
                'cover_path' => 'images/articles/artikel-memilih-matang.jpg',
                'body' => "Memilih durian utuh membutuhkan ketelitian karena buahnya tertutup kulit tebal berduri.\n\nPertama, periksa aroma dari bagian pantat buah. Durian yang matang pas akan mengeluarkan aroma harum manis tanpa bau asam atau alkohol yang menyengat.\n\nKedua, dengarkan bunyi ketukan pisau. Bila terdengar bunyi berongga (bluk-bluk), menandakan daging buah sudah empuk dan terpisah dari dinding kulit dalam.\n\nKetiga, amati tangkai buah. Tangkai yang masih basah dan seratnya segar menandakan durian baru saja dipanen atau jatuh dari pohon.",
                'is_published' => true,
                'published_at' => $now->copy()->subDays(5),
            ],
            [
                'title' => 'Perbedaan Karakter Rasa Musang King dan Duri Hitam',
                'summary' => 'Membandingkan dua varian durian paling diburu oleh penikmat durian sejati.',
                'cover_path' => 'images/articles/artikel-musang-duri-hitam.jpg',
                'body' => "Musang King dan Black Thorn sering menjadi perdebatan bagi penikmat durian.\n\nMusang King dikenal dengan warna daging kuning kunyit yang mencolok, tekstur lembut pekat, dan rasa manis legit dengan sentuhan aftertaste pahit yang nikmat.\n\nSementara Black Thorn memiliki warna oranye kemerahan dengan tekstur lebih halus meleleh di lidah, rasa manis creamy yang kaya, dan aroma harum semerbak.",
                'is_published' => true,
                'published_at' => $now->copy()->subDays(3),
            ],
            [
                'title' => 'Tips Menyimpan Durian Utuh Agar Kualitas Terjaga',
                'summary' => 'Cara tepat menyimpan buah durian utuh sebelum dibuka agar tidak cepat asam.',
                'cover_path' => 'images/articles/artikel-simpan-durian.jpg',
                'body' => "Durian utuh sebaiknya disimpan pada suhu ruangan yang sejuk dan memiliki sirkulasi udara baik.\n\nHindari meletakkan durian langsung di lantai dingin atau terkena paparan sinar matahari langsung karena dapat memicu fermentasi berlebihan.\n\nJika belum ingin disantap dalam 1-2 hari, letakkan di wadah beralas kardus kering agar pori-pori kulit buah tetap bernapas.",
                'is_published' => true,
                'published_at' => $now->copy()->subDay(),
            ],
            [
                'title' => 'Panduan Klaim Garansi dengan Video Unboxing',
                'summary' => 'Langkah mudah mengajukan garansi jika durian yang Anda terima tidak layak konsumsi.',
                'cover_path' => 'images/articles/artikel-garansi-unboxing.jpg',
                'body' => "Di DuREN, setiap pembelian dilindungi oleh garansi kualitas.\n\nPastikan Anda membuat video unboxing tanpa jeda saat durian pertama kali dibuka. Jika ditemukan daging buah busuk, berulat, atau hambar total, kirimkan video tersebut ke nomor WhatsApp Admin dalam kurun waktu 24 jam setelah paket diterima.",
                'is_published' => false,
                'published_at' => null,
            ],
        ];

        foreach ($articles as $item) {
            Article::updateOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }
}
