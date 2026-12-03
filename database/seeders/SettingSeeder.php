<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Seed pengaturan awal toko DuREN (QRIS, WhatsApp admin, garansi, ongkir).
     */
    public function run(): void
    {
        $rawWhatsapp = env('DUREN_WA_ADMIN') ?: env('ADMIN_PHONE') ?: '62881081111833';

        Setting::updateOrCreate(
            ['id' => 1],
            [
                'qris_image_path' => null,
                'admin_whatsapp' => normalizePhoneNumber((string) $rawWhatsapp),
                'warranty_text' => 'Klaim wajib disertai video unboxing tanpa dipotong dan diajukan maksimal 24 jam setelah durian diterima. Durian busuk atau tidak layak makan diganti atau direfund setelah Admin memeriksa video. Selisih kecil dari estimasi berat dan selera rasa (misalnya kurang manis) tidak dijamin.',
                'shipping_rules_text' => 'Ongkir dikonfirmasi Admin lewat WhatsApp setelah pembayaran durian diterima, lalu dibayar terpisah sebelum pengiriman.',
                'shipping_fee_deadline_days' => 2,
            ]
        );
    }
}
