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

        Setting::firstOrCreate(
            ['id' => 1],
            [
                'qris_image_path' => null,
                'admin_whatsapp' => normalizePhoneNumber((string) $rawWhatsapp),
                'warranty_text' => 'Ajukan klaim maksimal 24 jam setelah durian tiba. Sertakan video saat membuka durian, dari awal sampai akhir tanpa potongan. Jika durian busuk atau tidak layak makan, admin akan memeriksa video sebelum mengganti buah atau mengembalikan uang. Selisih kecil berat dan selera rasa tidak masuk garansi.',
                'shipping_rules_text' => 'Setelah pembayaran durian diterima, admin mengabari jumlah ongkir lewat WhatsApp. Bayar ongkir sebelum pesanan dikirim.',
                'shipping_fee_deadline_days' => 2,
            ]
        );
    }
}
