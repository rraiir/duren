@extends('layouts.public')

@section('title', ($namaSistem ?? 'DuREN') . ' — ' . ($taglineSistem ?? 'Pusat Durian Utuh Terpilih'))

@section('content')
@php
    $heroProduct = $featuredProducts->first();
    $isBuyerLogged = auth()->check() && auth()->user()->role === 'buyer';
@endphp

{{-- HERO SECTION WITH REAL ORCHARD BACKDROP + GLASS STACKED DECK --}}
<section class="relative overflow-hidden pt-28 pb-16 sm:pt-32 sm:pb-24">
    {{-- Foto Kanopi Kebun Durian Nyata memudar halus ke #F1F3EC --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[560px] sm:h-[640px] z-0 overflow-hidden">
        <img src="{{ asset('images/hero-orchard.jpg') }}" alt="" class="w-full h-full object-cover object-top opacity-90">
        <div class="absolute inset-0 bg-gradient-to-b from-[#F1F3EC]/15 via-[#F1F3EC]/55 to-[#F1F3EC]"></div>
    </div>

    <div class="relative z-10 max-w-[1220px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-center">
            {{-- Kolom Kiri: Emblem Kaca + Headline + Pill CTAs --}}
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-3.5 glass-card px-4 py-2.5 !rounded-[20px]">
                    <div class="w-12 h-12 rounded-[14px] bg-[#F5F6F1] border border-white overflow-hidden shadow-xs shrink-0">
                        <img src="{{ asset('images/duren-logo.jpg') }}" alt="Logo DuREN" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <p class="font-extrabold text-[18px] leading-tight text-[#1B1E19]">{{ $namaSistem ?? 'DuREN' }}</p>
                        <p class="text-[11px] font-bold tracking-[0.06em] uppercase text-[#2C502E]">Pusat Durian Utuh Berkualitas</p>
                    </div>
                </div>

                <h1 class="text-[38px] sm:text-[50px] lg:text-[56px] font-extrabold tracking-[-0.025em] leading-[1.08] text-[#1B1E19] drop-shadow-[0_2px_10px_rgba(255,255,255,0.65)]">
                    Menikmati Durian Utuh<br class="hidden sm:inline"> Dalam Sekali Ketuk
                </h1>

                <p class="text-[15.5px] sm:text-[17px] leading-[1.6] text-[#3E473B] max-w-[540px] font-medium">
                    Pesan Montong Parigi, Musang King, Bawor, hingga Duri Hitam langsung dari kebun pilihan. Dilengkapi penimbangan transparan dan garansi kesegaran.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="{{ $isBuyerLogged ? route('buyer.catalog') : url('/login') }}" class="pill-btn-dark h-[50px] px-7 text-[14px] inline-flex items-center gap-2">
                        <span>Mulai Belanja</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                    <a href="{{ url('/artikel') }}" class="pill-btn-glass h-[50px] px-6 text-[14px] inline-flex items-center gap-2">
                        <span>Lihat Panduan Durian</span>
                    </a>
                    @guest
                        <a href="{{ url('/daftar') }}" class="pill-btn-glass h-[50px] px-6 text-[14px] text-[#2C502E] inline-flex items-center">
                            Masuk / Daftar
                        </a>
                    @endguest
                </div>
            </div>

            {{-- Kolom Kanan: Kartu Tumpuk 3 Lapis (Stacked Glass Showcase) --}}
            <div class="lg:col-span-5 flex justify-center lg:justify-end">
                @if($heroProduct)
                    <a href="{{ $isBuyerLogged ? route('buyer.product.show', $heroProduct->id) : url('/login') }}" class="group relative block w-full max-w-[360px] pt-5">
                        {{-- Lapisan Tumpuk Kaca/Organik Atas --}}
                        <div aria-hidden="true" class="absolute top-0 inset-x-7 h-10 rounded-t-[26px] bg-[#C5D8BC]/90 border border-white/70"></div>
                        <div aria-hidden="true" class="absolute top-2.5 inset-x-3.5 h-10 rounded-t-[26px] bg-[#8EAF7E] border border-white/50"></div>

                        {{-- Kartu Utama Hutan Gelap + Foto Studio Asli --}}
                        <div class="relative bg-[#2C502E] rounded-[30px] p-4 border border-[#A8E832]/40 shadow-[0_22px_45px_rgba(20,36,20,0.22)] transition-transform duration-300 group-hover:-translate-y-1">
                            <div class="flex items-center justify-between mb-3 px-1">
                                <span class="px-3.5 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/40 text-[12px] font-semibold text-white">
                                    Produk Bulan Ini
                                </span>
                                <span class="w-9 h-9 rounded-full bg-white text-[#1B1E19] flex items-center justify-center shadow-xs group-hover:scale-105 transition-transform">
                                    <span class="material-symbols-outlined text-[18px]">north_east</span>
                                </span>
                            </div>

                            <div class="bg-[#F9FAF6] rounded-[22px] p-4 overflow-hidden">
                                <div class="aspect-square w-full overflow-hidden rounded-[16px] bg-[#F7F9F4]">
                                    <img src="{{ $heroProduct->photo_url }}" alt="{{ $heroProduct->name }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                                </div>
                                <div class="mt-4 flex items-end justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="font-bold text-[17px] text-[#1B1E19] truncate">{{ $heroProduct->name }}</p>
                                        <p class="text-[12.5px] text-[#556052]">Ukuran {{ $heroProduct->size }} • {{ $heroProduct->formatted_weight }}</p>
                                    </div>
                                    <p class="font-extrabold text-[17px] text-[#2C502E] shrink-0">{{ numberToRupiah($heroProduct->price) }}</p>
                                </div>
                            </div>
                        </div>
                    </a>
                @endif
            </div>
        </div>

        {{-- Pil Arah Gulir Bawah --}}
        <div class="mt-12 flex justify-center">
            <a href="#keunggulan" class="inline-flex items-center gap-2 px-5 py-2 rounded-full bg-[#DCEAD0]/85 backdrop-blur-sm border border-white text-[12.5px] font-bold text-[#2C502E] hover:bg-[#DCEAD0] transition-colors">
                <span>Gulir untuk Jelajahi {{ $namaSistem ?? 'DuREN' }}</span>
                <span class="material-symbols-outlined text-[16px]">arrow_downward</span>
            </a>
        </div>
    </div>
</section>

{{-- SECTION KEUNGGULAN (3 KARTU KACA) --}}
<section id="keunggulan" class="max-w-[1220px] mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="glass-card glass-card-hover p-6 flex items-start gap-4">
            <div class="w-11 h-11 rounded-[14px] bg-[#DCEAD0] flex items-center justify-center text-[#2C502E] shrink-0">
                <span class="material-symbols-outlined text-[22px]">eco</span>
            </div>
            <div>
                <h2 class="font-bold text-[16.5px] text-[#1B1E19]">Panen Matang Pohon</h2>
                <p class="text-[13.5px] text-[#556052] mt-1 leading-relaxed">Disortir harian oleh kurator berpengalaman untuk aroma kuat dan daging legit.</p>
            </div>
        </div>
        <div class="glass-card glass-card-hover p-6 flex items-start gap-4">
            <div class="w-11 h-11 rounded-[14px] bg-[#DCEAD0] flex items-center justify-center text-[#2C502E] shrink-0">
                <span class="material-symbols-outlined text-[22px]">two_wheeler</span>
            </div>
            <div>
                <h2 class="font-bold text-[16.5px] text-[#1B1E19]">Pengiriman Instan Aman</h2>
                <p class="text-[13.5px] text-[#556052] mt-1 leading-relaxed">Diantar kurir instan dengan kontrol suhu ruang agar kulit dan daging tetap prima.</p>
            </div>
        </div>
        <div class="glass-card glass-card-hover p-6 flex items-start gap-4">
            <div class="w-11 h-11 rounded-[14px] bg-[#DCEAD0] flex items-center justify-center text-[#2C502E] shrink-0">
                <span class="material-symbols-outlined text-[22px]">verified_user</span>
            </div>
            <div>
                <h2 class="font-bold text-[16.5px] text-[#1B1E19]">Garansi Video Unboxing</h2>
                <p class="text-[13.5px] text-[#556052] mt-1 leading-relaxed">Klaim tukar durian baru atau kompensasi penuh jika buah hambar atau busuk.</p>
            </div>
        </div>
    </div>
</section>

{{-- SECTION KATEGORI PILIHAN --}}
<section class="max-w-[1220px] mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <h2 class="text-[24px] sm:text-[28px] font-extrabold text-[#1B1E19]">Pilih Karakter Favoritmu</h2>
        <a href="{{ $isBuyerLogged ? route('buyer.catalog') : url('/login') }}" class="text-[13.5px] font-bold text-[#2C502E] hover:underline">Buka Katalog Lengkap →</a>
    </div>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ $isBuyerLogged ? route('buyer.catalog', ['type' => 'ready']) : url('/login') }}" class="glass-card glass-card-hover p-5">
            <p class="font-bold text-[16px] text-[#1B1E19]">Ready Stock</p>
            <p class="text-[12.5px] text-[#556052] mt-1">Siap kirim hari ini</p>
        </a>
        <a href="{{ $isBuyerLogged ? route('buyer.catalog', ['type' => 'preorder']) : url('/login') }}" class="glass-card glass-card-hover p-5">
            <p class="font-bold text-[16px] text-[#1B1E19]">Pre-Order Panen</p>
            <p class="text-[12.5px] text-[#556052] mt-1">Slot varietas langka</p>
        </a>
        <a href="{{ $isBuyerLogged ? route('buyer.catalog') : url('/login') }}" class="glass-card glass-card-hover p-5">
            <p class="font-bold text-[16px] text-[#1B1E19]">Legit Manis Pahit</p>
            <p class="text-[12.5px] text-[#556052] mt-1">Musang King &amp; Duri Hitam</p>
        </a>
        <a href="{{ $isBuyerLogged ? route('buyer.catalog') : url('/login') }}" class="glass-card glass-card-hover p-5">
            <p class="font-bold text-[16px] text-[#1B1E19]">Tebal Creamy</p>
            <p class="text-[12.5px] text-[#556052] mt-1">Montong &amp; Bawor Banyumas</p>
        </a>
    </div>
</section>

{{-- SECTION PRODUK TERPILIH (REAL STUDIO PHOTOGRAPHY) --}}
<section id="koleksi-durian" class="max-w-[1220px] mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <h2 class="text-[24px] sm:text-[28px] font-extrabold text-[#1B1E19]">Koleksi Durian {{ $namaSistem ?? 'DuREN' }}</h2>
        <a href="{{ $isBuyerLogged ? route('buyer.catalog') : url('/login') }}" class="text-[13.5px] font-bold text-[#2C502E] hover:underline">Lihat Semua Katalog →</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($featuredProducts as $p)
            <a href="{{ $isBuyerLogged ? route('buyer.product.show', $p->id) : url('/login') }}" class="glass-card glass-card-hover p-4 flex flex-col justify-between group">
                <div>
                    <div class="bg-[#F8FAF5] rounded-[20px] aspect-[4/3] overflow-hidden border border-[#E6ECE0] mb-4">
                        <img src="{{ $p->photo_url }}" alt="{{ $p->name }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                    </div>
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <x-badge-status :type="$p->type" />
                        <span class="text-[12px] font-semibold text-[#556052]">Ukuran {{ $p->size }} • {{ $p->formatted_weight }}</span>
                    </div>
                    <h3 class="font-bold text-[18px] text-[#1B1E19] group-hover:text-[#2C502E] transition-colors">{{ $p->name }}</h3>
                    <p class="text-[13px] text-[#556052] mt-1 line-clamp-2">{{ $p->description ?: 'Durian utuh terpilih dengan ketebalan daging prima.' }}</p>
                </div>

                <div class="mt-5 pt-3 border-t border-[#D7DDD0]/70 flex items-center justify-between">
                    <span class="font-extrabold text-[18px] text-[#2C502E]">{{ numberToRupiah($p->price) }}</span>
                    <span class="w-9 h-9 rounded-full bg-[#1B1E19] group-hover:bg-[#2C502E] text-white flex items-center justify-center transition-colors">
                        <span class="material-symbols-outlined text-[17px]">north_east</span>
                    </span>
                </div>
            </a>
        @empty
            <div class="col-span-full glass-card p-10 text-center text-[#556052]">
                Stok varian sedang diperbarui oleh admin.
            </div>
        @endforelse
    </div>
</section>

{{-- ULASAN PEMBELI RIIL (TAMPIL BILA SUDAH ADA TRANSAKSI & ULASAN) --}}
@if($customerReviews->isNotEmpty())
<section class="max-w-[1220px] mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <h2 class="text-[24px] sm:text-[28px] font-extrabold text-[#1B1E19] mb-6">Kata Pembeli Terverifikasi</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        @foreach($customerReviews as $rev)
            <div class="glass-card p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-1 text-[#2C502E] mb-3">
                        @for($i = 0; $i < $rev->rating; $i++)
                            <span class="material-symbols-outlined text-[16px]" style="font-variation-settings:'FILL' 1">star</span>
                        @endfor
                    </div>
                    <p class="text-[13.5px] text-[#3E473B] leading-relaxed italic">"{{ $rev->comment }}"</p>
                </div>
                <div class="mt-4 pt-3 border-t border-[#D7DDD0]/70 flex items-center justify-between text-[12px]">
                    <span class="font-bold text-[#1B1E19]">{{ $rev->user->name ?? 'Pembeli' }}</span>
                    <span class="text-[#2C502E] font-semibold">{{ $rev->product->name ?? 'Durian' }}</span>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- SECTION EDUKASI & PANDUAN --}}
<section class="max-w-[1220px] mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <h2 class="text-[24px] sm:text-[28px] font-extrabold text-[#1B1E19]">Edukasi &amp; Panduan Durian</h2>
        <a href="{{ url('/artikel') }}" class="text-[13.5px] font-bold text-[#2C502E] hover:underline">Buka Arsip Artikel →</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach($latestArticles->take(2) as $la)
            <a href="{{ route('articles.show', $la->id) }}" class="glass-card glass-card-hover p-3.5 flex flex-col sm:flex-row items-stretch sm:items-center gap-4 group">
                <div class="w-full sm:w-[190px] h-[150px] sm:h-[132px] rounded-[18px] overflow-hidden shrink-0 bg-[#E6ECE0]">
                    <img src="{{ $la->cover_url }}" alt="{{ $la->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <div class="min-w-0 flex-1 pr-2">
                    <h3 class="font-bold text-[16.5px] text-[#1B1E19] leading-snug group-hover:text-[#2C502E] transition-colors line-clamp-2">{{ $la->title }}</h3>
                    <p class="text-[12.5px] text-[#556052] mt-1.5 line-clamp-2">{{ $la->summary }}</p>
                    <p class="text-[12.5px] font-bold text-[#2C502E] mt-3 inline-flex items-center gap-1">
                        <span>Baca Panduan</span>
                        <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                    </p>
                </div>
            </a>
        @endforeach
    </div>
</section>

{{-- DARK FOREST CALL-TO-ACTION BANNER --}}
<section class="max-w-[1220px] mx-auto px-4 sm:px-6 lg:px-8 pb-4">
    <div class="glass-forest p-8 sm:p-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="max-w-[600px]">
            <h2 class="text-[26px] sm:text-[32px] font-extrabold text-white leading-tight">Siap Nikmati Panen Terbaik Hari Ini?</h2>
            <p class="text-[14.5px] text-[#DCEAD0] mt-2">Masuk untuk mulai memesan durian utuh atau buat akun pembeli gratis dengan nomor WhatsApp aktif.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3 shrink-0">
            @auth
                <a href="{{ $isBuyerLogged ? route('buyer.catalog') : route('admin.dashboard') }}" class="pill-btn-lime h-12 px-7 text-[13.5px] inline-flex items-center gap-2">
                    <span>{{ $isBuyerLogged ? 'Buka Katalog Durian' : 'Masuk Portal Admin' }}</span>
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </a>
            @else
                <a href="{{ url('/login') }}" class="h-12 px-6 rounded-full bg-white text-[#1B1E19] hover:bg-[#DCEAD0] font-bold text-[13.5px] inline-flex items-center transition-colors">
                    Masuk Pembeli
                </a>
                <a href="{{ url('/daftar') }}" class="pill-btn-lime h-12 px-6 text-[13.5px] inline-flex items-center">
                    Daftar Gratis
                </a>
            @endauth
        </div>
    </div>
</section>
@endsection
