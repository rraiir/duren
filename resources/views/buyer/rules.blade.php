@extends('layouts.app')

@section('title', 'Aturan & Garansi — DuREN')

@section('content')
<div class="mb-7">
    <h1 class="text-[28px] sm:text-[34px] font-extrabold text-[#1B1E19] tracking-tight">Aturan &amp; Garansi</h1>
    <p class="text-[14px] text-[#556052] mt-1">Ketentuan pemesanan durian utuh, batas bayar QRIS, pengiriman, dan klaim penggantian.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="glass-card glass-card-hover p-6">
        <div class="w-12 h-12 rounded-[16px] bg-[#DCEAD0] flex items-center justify-center text-[#2C502E] mb-4">
            <span class="material-symbols-outlined text-[24px]">shopping_bag</span>
        </div>
        <h2 class="text-[18px] font-bold text-[#1B1E19] mb-2">1. Pemesanan &amp; Tawar Harga</h2>
        <p class="text-[13.5px] text-[#3E473B] leading-relaxed">
            Pembeli dapat memesan durian <strong>Ready Stock</strong> maupun <strong>Pre-Order</strong>, serta mengajukan tawar harga di halaman detail varian. Untuk pesanan dengan penawaran harga, tagihan QRIS dibuka setelah Admin menyetujui tawaran Anda.
        </p>
    </div>

    <div class="glass-card glass-card-hover p-6">
        <div class="w-12 h-12 rounded-[16px] bg-[#FFF3C9] flex items-center justify-center text-[#695212] mb-4">
            <span class="material-symbols-outlined text-[24px]">qr_code_2</span>
        </div>
        <h2 class="text-[18px] font-bold text-[#1B1E19] mb-2">2. Batas Pembayaran QRIS</h2>
        <p class="text-[13.5px] text-[#3E473B] leading-relaxed">
            Pembayaran menggunakan QRIS resmi toko berlaku selama <strong>{{ $payDeadlineMinutes }} menit</strong> sejak tagihan dibuka. Pembeli dapat mengunggah bukti bayar maksimal {{ \App\Models\Order::MAX_PROOF_UPLOADS }} kali untuk diverifikasi manual oleh Admin.
        </p>
    </div>

    <div class="glass-card glass-card-hover p-6">
        <div class="w-12 h-12 rounded-[16px] bg-[#DCEAD0] flex items-center justify-center text-[#2C502E] mb-4">
            <span class="material-symbols-outlined text-[24px]">local_shipping</span>
        </div>
        <h2 class="text-[18px] font-bold text-[#1B1E19] mb-2">3. Ongkos Kirim (Maks. {{ $setting->shipping_fee_deadline_days ?? 2 }} Hari)</h2>
        <p class="text-[13.5px] text-[#3E473B] leading-relaxed whitespace-pre-line">{{ $setting->shipping_rules_text ?? 'Ongkos kirim dikonfirmasi Admin melalui WhatsApp setelah pembayaran durian diverifikasi dan dibayar terpisah sebelum pengiriman.' }}</p>
    </div>

    <div class="glass-forest p-6">
        <div class="w-12 h-12 rounded-[16px] bg-[#A8E832] flex items-center justify-center text-[#1B1E19] mb-4">
            <span class="material-symbols-outlined text-[24px]">verified_user</span>
        </div>
        <h2 class="text-[18px] font-bold text-white mb-2">4. Garansi Video Unboxing</h2>
        <p class="text-[13.5px] text-[#DCEAD0] leading-relaxed whitespace-pre-line">{{ $setting->warranty_text ?? 'Klaim wajib disertai video unboxing tanpa dipotong dan diajukan maksimal 24 jam setelah durian diterima.' }}</p>
    </div>
</div>
@endsection
