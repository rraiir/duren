@extends('layouts.app')

@section('title', 'Profil & Alamat Akun — DuREN')

@section('content')
@php
    $savedAddresses = $user->addresses ?? collect();
    $primaryAddr = $user->primaryAddress ?? $savedAddresses->first();
    $avatarPath = $user->role === 'admin' ? 'images/avatar-admin.jpg' : 'images/avatar-buyer.jpg';
@endphp

<div class="mb-6">
    <h1 class="text-[28px] sm:text-[34px] font-extrabold text-[#1B1E19] tracking-tight">Profil &amp; Alamat Akun</h1>
    <p class="text-[14px] text-[#556052] mt-1">Kelola biodata akun, alamat pengiriman tersimpan, dan pintasan aktivitas Anda.</p>
</div>

{{-- TATA LETAK PROFIL MATCH FIGMA 300:7391 --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    {{-- KIRI (5 COLS): KARTU HUTAN PROFIL + FOTO NYATA --}}
    <div class="lg:col-span-5 glass-forest p-6 flex flex-col justify-between space-y-6">
        <div class="flex items-center gap-4">
            <img src="{{ asset($avatarPath) }}" alt="{{ $user->name }}" class="w-20 h-20 rounded-full object-cover object-top border-2 border-[#DCEAD0] shrink-0">
            <div class="min-w-0">
                <h2 class="font-extrabold text-[22px] text-white truncate">{{ $user->name }}</h2>
                <p class="text-[13px] text-[#DCEAD0] font-mono">{{ $user->phone }}</p>
                <span class="inline-flex items-center px-3 py-0.5 rounded-full text-[11px] font-bold bg-[#A8E832] text-[#1B1E19] mt-2">
                    {{ $user->role === 'admin' ? 'Administrator Toko' : 'Pembeli Terverifikasi' }}
                </span>
            </div>
        </div>

        <div class="p-4 rounded-[18px] bg-black/25 border border-white/15 space-y-1.5 text-[13px] text-[#DCEAD0]">
            @if($user->role === 'buyer')
                <p><strong class="text-white">Total Transaksi:</strong> {{ $totalOrders }} Pesanan ({{ $completedOrders }} Selesai, {{ $activeOrders }} Aktif)</p>
            @endif
            <p><strong class="text-white">Status Akun:</strong> {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</p>
            <p><strong class="text-white">Bergabung Sejak:</strong> {{ $user->created_at ? $user->created_at->locale('id')->isoFormat('D MMMM YYYY') : '-' }}</p>
        </div>

        <div class="space-y-2.5">
            @if($user->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="pill-btn-lime w-full h-11 text-[13.5px] flex items-center justify-center gap-2">
                    <span>Masuk Portal Admin</span>
                    <span class="material-symbols-outlined text-[17px]">arrow_forward</span>
                </a>
            @else
                <a href="{{ route('buyer.catalog') }}" class="pill-btn-lime w-full h-11 text-[13.5px] flex items-center justify-center gap-2">
                    <span>Jelajahi Katalog Durian</span>
                    <span class="material-symbols-outlined text-[17px]">arrow_forward</span>
                </a>
            @endif

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full h-11 rounded-full bg-[#1B1E19] hover:bg-black text-white font-semibold text-[13px] flex items-center justify-center gap-2 transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-[17px]">logout</span>
                    <span>Keluar Akun</span>
                </button>
            </form>
        </div>
    </div>

    {{-- KANAN (7 COLS): KARTU ALAMAT & NAVIGASI CEPAT KONSUMEN --}}
    <div class="lg:col-span-7 space-y-4">
        {{-- Alamat Utama (Menggunakan komponen modul x-card) --}}
        <x-card>
            <div class="flex items-center justify-between gap-2 mb-3">
                <span class="text-[11.5px] font-extrabold uppercase tracking-[0.06em] text-[#2C502E]">Alamat Pengiriman Utama</span>
                @if($primaryAddr)
                    <span class="px-3 py-0.5 rounded-full bg-[#DCEAD0] text-[#2C502E] text-[11px] font-bold">{{ $primaryAddr->label }}</span>
                @endif
            </div>

            @if($primaryAddr)
                <p class="font-bold text-[16px] text-[#1B1E19]">{{ $primaryAddr->address_line }}</p>
                <p class="text-[13px] text-[#556052] mt-1">Penerima: {{ $primaryAddr->recipient_name }} • {{ $primaryAddr->phone }}</p>

                @if($savedAddresses->count() > 1)
                    <div class="mt-4 pt-3 border-t border-[#D7DDD0] space-y-1.5">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#556052] block">Alamat Tersimpan Lain ({{ $savedAddresses->count() - 1 }})</span>
                        @foreach($savedAddresses->where('id', '!=', $primaryAddr->id) as $otherAddr)
                            <p class="text-[12.5px] text-[#3E473B]">
                                <strong class="text-[#1B1E19]">{{ $otherAddr->label }}:</strong> {{ $otherAddr->recipient_name }} ({{ $otherAddr->phone }}) — {{ $otherAddr->address_line }}
                            </p>
                        @endforeach
                    </div>
                @endif
            @else
                <p class="text-[14.5px] font-semibold text-[#1B1E19]">{{ $user->address ?: 'Belum ada alamat tersimpan — akan disimpan otomatis saat checkout pertama.' }}</p>
            @endif
        </x-card>

        @if($user->role === 'buyer')
            <div class="glass-card p-5 flex items-center justify-between gap-4">
                <div>
                    <h3 class="font-bold text-[16px] text-[#1B1E19]">Riwayat Pesanan &amp; Pelacakan</h3>
                    <p class="text-[13px] text-[#556052] mt-0.5">{{ $activeOrders }} pesanan berjalan • {{ $completedOrders }} selesai</p>
                </div>
                <a href="{{ route('buyer.orders') }}" class="pill-btn-dark h-10 px-5 text-[12.5px] inline-flex items-center gap-1 shrink-0">
                    <span>Buka Riwayat</span>
                    <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                </a>
            </div>

            <div class="glass-card p-5 flex items-center justify-between gap-4">
                <div>
                    <h3 class="font-bold text-[16px] text-[#1B1E19]">Keranjang &amp; Checkout</h3>
                    <p class="text-[13px] text-[#556052] mt-0.5">Lihat daftar durian siap pesan di keranjang Anda</p>
                </div>
                <a href="{{ route('buyer.cart') }}" class="pill-btn-dark h-10 px-5 text-[12.5px] inline-flex items-center gap-1 shrink-0">
                    <span>Buka Keranjang</span>
                    <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                </a>
            </div>

            <div class="glass-card p-5 flex items-center justify-between gap-4">
                <div>
                    <h3 class="font-bold text-[16px] text-[#1B1E19]">Aturan &amp; Garansi Kesegaran</h3>
                    <p class="text-[13px] text-[#556052] mt-0.5">Syarat garansi tukar baru &amp; konfirmasi ongkir instan</p>
                </div>
                <a href="{{ route('buyer.rules') }}" class="pill-btn-glass h-10 px-5 text-[12.5px] inline-flex items-center gap-1 shrink-0">
                    <span>Baca Kebijakan</span>
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
