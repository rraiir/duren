@extends('layouts.app')

@section('title', 'Aturan & Garansi - DuREN')

@section('content')
<div class="flex flex-col mb-8">
    <h1 class="text-[40px] leading-[56px] font-bold text-[#1F261D] tracking-[-0.02em]">Aturan &amp; Garansi</h1>
    <p class="text-[16px] text-[#6B7366] mt-1">Ketentuan pembelian, pembayaran QRIS, pengiriman, dan garansi penggantian durian utuh.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="custom-card p-6 bg-white">
        <div class="w-12 h-12 rounded-[14px] bg-[#E3F1DC] flex items-center justify-center text-[#1F3318] mb-4">
            <span class="material-symbols-outlined text-[24px]">shopping_cart</span>
        </div>
        <h2 class="text-[20px] font-semibold text-[#1F261D] mb-2">1. Ketentuan Pemesanan &amp; Nego Harga</h2>
        <p class="text-[14px] text-[#4A5246] leading-relaxed">
            Pembeli dapat memesan durian <strong>Ready Stock</strong> maupun <strong>Pre-Order</strong>, serta mengajukan penawaran harga di halaman detail varian. Untuk pesanan dengan penawaran harga, tagihan QRIS dibuka setelah Admin menyetujui tawaran Anda.
        </p>
    </div>

    <div class="custom-card p-6 bg-white">
        <div class="w-12 h-12 rounded-[14px] bg-[#F2D98A] flex items-center justify-center text-[#5C4A12] mb-4">
            <span class="material-symbols-outlined text-[24px]">qr_code_2</span>
        </div>
        <h2 class="text-[20px] font-semibold text-[#1F261D] mb-2">2. Batas Waktu Pembayaran QRIS</h2>
        <p class="text-[14px] text-[#4A5246] leading-relaxed">
            Pembayaran dilakukan menggunakan QRIS statis dengan batas waktu maksimal <strong>{{ $payDeadlineMinutes }} menit</strong> setelah tagihan dibuka. Pembeli dapat mengunggah bukti transfer maksimal {{ \App\Models\Order::MAX_PROOF_UPLOADS }} kali untuk diverifikasi manual oleh Admin.
        </p>
    </div>

    <div class="custom-card p-6 bg-white">
        <div class="w-12 h-12 rounded-[14px] bg-[#CFE6C5] flex items-center justify-center text-[#1F3318] mb-4">
            <span class="material-symbols-outlined text-[24px]">local_shipping</span>
        </div>
        <h2 class="text-[20px] font-semibold text-[#1F261D] mb-2">3. Konfirmasi Ongkos Kirim (Maks. {{ $setting->shipping_fee_deadline_days ?? 2 }} Hari)</h2>
        <p class="text-[14px] text-[#4A5246] leading-relaxed whitespace-pre-line">{{ $setting->shipping_rules_text ?? 'Ongkos kirim dikonfirmasi Admin melalui WhatsApp setelah pembayaran durian diverifikasi dan dibayar terpisah sebelum pengiriman.' }}</p>
    </div>

    <div class="custom-card p-6 bg-white">
        <div class="w-12 h-12 rounded-[14px] bg-[#FBDDC6] flex items-center justify-center text-[#8C4A1A] mb-4">
            <span class="material-symbols-outlined text-[24px]">verified_user</span>
        </div>
        <h2 class="text-[20px] font-semibold text-[#1F261D] mb-2">4. Garansi &amp; Klaim Penggantian</h2>
        <p class="text-[14px] text-[#4A5246] leading-relaxed whitespace-pre-line">{{ $setting->warranty_text ?? 'Klaim wajib disertai video unboxing tanpa dipotong dan diajukan maksimal 24 jam setelah durian diterima.' }}</p>
    </div>
</div>
@endsection
