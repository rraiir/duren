@extends('layouts.app')

@section('title', 'Beranda Belanja — DuREN')

@section('content')
<div class="glass-forest p-6 sm:p-8 mb-7 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
    <div>
        <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#A8E832] text-[#1B1E19] text-[11px] font-extrabold mb-3">
            Selamat Datang, {{ auth()->user()->name }}
        </span>
        <h1 class="text-[26px] sm:text-[32px] font-extrabold text-white leading-tight">Belanja Durian Matang Pohon Hari Ini</h1>
        <p class="text-[13.5px] text-[#DCEAD0] mt-1.5 max-w-[540px]">Jelajahi varian Montong, Musang King, Bawor, hingga Duri Hitam dengan pengiriman instan dan garansi video unboxing.</p>
    </div>
    <div class="flex flex-wrap gap-3 shrink-0">
        <a href="{{ route('buyer.catalog') }}" class="pill-btn-lime h-12 px-6 text-[13.5px] inline-flex items-center gap-2">
            <span>Buka Katalog Durian</span>
            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
        </a>
        <a href="{{ route('buyer.orders') }}" class="h-12 px-5 rounded-full bg-white/15 border border-white/40 text-white text-[13.5px] font-semibold inline-flex items-center hover:bg-white/25 transition-colors">
            Riwayat Pesanan
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-7 glass-card p-6">
        <h2 class="font-bold text-[18px] text-[#1B1E19] mb-4">Pesanan Terbaru Anda</h2>
        @if($latestOrder)
            <div class="glass-card-inset p-5 space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-extrabold text-[17px] text-[#1B1E19]">{{ $latestOrder->code }}</span>
                    <x-badge-status :type="$latestOrder->status" />
                </div>
                <p class="text-[13.5px] text-[#3E473B]">
                    {{ $latestOrder->orderItems->map(fn ($it) => ($it->product->name ?? 'Durian') . ' ' . ($it->product->size ?? ''))->join(', ') ?: 'Durian Pilihan' }}
                </p>
                <div class="flex items-center justify-between pt-2 border-t border-[#D7DDD0]">
                    <span class="font-extrabold text-[17px] text-[#2C502E]">{{ numberToRupiah($latestOrder->total_price) }}</span>
                    <a href="{{ route('buyer.orders.show', $latestOrder->code) }}" class="pill-btn-dark h-9 px-4 text-[12px] inline-flex items-center">
                        Lihat Detail
                    </a>
                </div>
            </div>
        @else
            <div class="glass-card-inset p-8 text-center">
                <p class="text-[14px] font-semibold text-[#1B1E19]">Belum ada transaksi aktif</p>
                <p class="text-[12.5px] text-[#556052] mt-1 mb-4">Mulai pilih varietas durian utuh favorit Anda dari katalog.</p>
                <a href="{{ route('buyer.catalog') }}" class="pill-btn-dark h-10 px-5 text-[12.5px] inline-flex items-center gap-1.5">
                    <span>Jelajah Katalog</span>
                    <span class="material-symbols-outlined text-[16px]">north_east</span>
                </a>
            </div>
        @endif
    </div>

    <div class="lg:col-span-5 space-y-4">
        <a href="{{ route('buyer.cart') }}" class="glass-card glass-card-hover p-5 flex items-center justify-between gap-4 block">
            <div>
                <h3 class="font-bold text-[16px] text-[#1B1E19]">Keranjang Belanja</h3>
                <p class="text-[12.5px] text-[#556052] mt-0.5">Periksa durian sebelum checkout</p>
            </div>
            <span class="w-10 h-10 rounded-full bg-[#1B1E19] text-white flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
            </span>
        </a>
        <a href="{{ route('buyer.rules') }}" class="glass-card glass-card-hover p-5 flex items-center justify-between gap-4 block">
            <div>
                <h3 class="font-bold text-[16px] text-[#1B1E19]">Panduan &amp; Garansi</h3>
                <p class="text-[12.5px] text-[#556052] mt-0.5">Syarat klaim unboxing &amp; pengiriman</p>
            </div>
            <span class="w-10 h-10 rounded-full bg-[#DCEAD0] text-[#2C502E] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[18px]">verified_user</span>
            </span>
        </a>
    </div>
</div>
@endsection
