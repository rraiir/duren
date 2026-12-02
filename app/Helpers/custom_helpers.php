<?php

if (!function_exists('numberToRupiah')) {
    /**
     * Format angka menjadi format mata uang Rupiah (contoh: Rp 250.000).
     */
    function numberToRupiah($angka): string
    {
        return 'Rp ' . number_format((int) $angka, 0, ',', '.');
    }
}

if (!function_exists('rupiahToNumber')) {
    /**
     * Konversi string format rupiah atau teks berangka ke integer murni.
     */
    function rupiahToNumber(string $rp): int
    {
        return (int) preg_replace('/\D/', '', $rp);
    }
}

if (!function_exists('normalizePhoneNumber')) {
    /**
     * Normalisasi nomor WhatsApp menjadi format digit berawalan 62.
     */
    function normalizePhoneNumber(string $phone): string
    {
        $cleanPhone = preg_replace('/\D/', '', $phone) ?? '';

        if (str_starts_with($cleanPhone, '0')) {
            return '62' . substr($cleanPhone, 1);
        }

        if (str_starts_with($cleanPhone, '8')) {
            return '62' . $cleanPhone;
        }

        return $cleanPhone;
    }
}
