<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Musang King? namanya hewan tapi Durian!! yu kenalan sama durian Musang King.',
                'summary' => 'Kenalan dengan durian yang namanya mirip hewan ini, dari asal-usul sampai rasanya.',
                'cover_path' => 'images/articles/artikel-musang-duri-hitam.jpg',
                'body' => "Namanya memang bikin orang membayangkan hewan. Musang King sebenarnya nama varietas durian yang populer dari Malaysia. Di sana, varietas ini juga dikenal dengan kode D197.\n\nDaging buahnya biasanya berwarna kuning pekat, tebal, dan lembut. Rasanya manis dengan sedikit pahit di ujung. Aroma dan rasa bisa berbeda antarbuah, tergantung tingkat matang dan kondisi panen.\n\nKarena kualitas dan permintaannya tinggi, harga Musang King biasanya lebih mahal daripada durian lokal. Di toko ini, tiap buah ditimbang lebih dulu. Jadi harga yang terlihat mengikuti berat buah tersebut.",
            ],
            [
                'title' => 'Bedanya Durian lokal dengan durian lain',
                'summary' => 'Durian lokal punya banyak karakter. Kenali bedanya sebelum memilih.',
                'cover_path' => 'images/articles/artikel-memilih-matang.jpg',
                'body' => "Durian lokal bukan satu jenis yang rasanya seragam. Nama daerah seperti Prigi atau Sigaluh menandai asal buah, tetapi rasa dan teksturnya tetap bisa berbeda dari satu pohon ke pohon lain.\n\nBeberapa durian lokal terasa lebih ringan dan sedikit berair. Ada juga yang dagingnya tebal, manis, atau punya aroma kuat. Varietas seperti Musang King dan Duri Hitam biasanya lebih konsisten cirinya, tetapi tetap dipengaruhi kematangan buah.\n\nKalau belum tahu mau pilih yang mana, mulai dari rasa yang disukai: manis ringan, legit, atau manis dengan sedikit pahit. Tanyakan juga kapan buah dibelah dan bagaimana cara penyimpanannya.",
            ],
            [
                'title' => '200 rb cuma buat sekilo durian, apakah worth it?',
                'summary' => 'Harga tinggi belum tentu cocok untuk semua orang. Ini yang bisa dipertimbangkan.',
                'cover_path' => 'images/articles/artikel-simpan-durian.jpg',
                'body' => "Rp200 ribu untuk sekilo memang bukan harga yang kecil. Nilainya terasa sepadan buat orang yang memang mencari rasa khas, daging tebal, dan tekstur lembut dari varietas tertentu seperti Duri Hitam.\n\nTapi harga mahal tidak otomatis berarti semua orang akan lebih suka. Ada yang lebih cocok dengan durian lokal yang rasanya ringan dan harganya lebih terjangkau. Soal durian, selera pribadi tetap jadi penentu.\n\nPeriksa berat buah dan harga akhirnya sebelum membeli. Di DuREN, harga per buah dihitung dari tarif per kilogram dikalikan berat hasil timbangan. Jadi total harga sudah jelas sebelum masuk checkout.",
            ],
        ];

        foreach ($articles as $index => $data) {
            Article::firstOrCreate(['title' => $data['title']], [
                ...$data,
                'is_published' => true,
                'published_at' => Carbon::now()->subDays(2 - $index),
            ]);
        }
    }
}
