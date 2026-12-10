@extends('layouts.public')

@section('title', 'DuREN — Toko Durian')

@section('content')
@php
    $isBuyerLogged = auth()->check() && auth()->user()->isBuyer();
@endphp

{{-- Beranda --}}
<section class="relative overflow-x-clip pt-28 pb-6 sm:pt-32 sm:pb-10 lg:pb-14">
    <x-orchard-backdrop class="[mask-image:linear-gradient(#000_60%,transparent)]" />

    <div class="relative z-10 max-w-[1220px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            {{-- Kolom kiri: Judul dan tautan --}}
            <div class="lg:col-span-7 space-y-6">
                <h1 class="text-[44px] sm:text-[58px] lg:text-[68px] font-extrabold tracking-[-0.045em] leading-[1.04] text-[#1B1E19] drop-shadow-[0_2px_10px_rgba(255,255,255,0.65)]">
                    Pesan durian utuh
                </h1>

                <p class="text-[15.5px] sm:text-[17px] leading-[1.6] text-[#3E473B] max-w-[540px] font-medium">
                    Durian dijual utuh, sudah ditimbang. Harga tiap buah mengikuti beratnya.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="{{ $isBuyerLogged ? route('buyer.catalog') : '#koleksi-durian' }}" class="pill-btn-dark h-[50px] px-7 text-[14px] inline-flex items-center gap-2">
                        <span>Lihat durian</span>
                    </a>
                    <a href="{{ url('/artikel') }}" class="pill-btn-glass h-[50px] px-6 text-[14px] inline-flex items-center gap-2">
                        <span>Baca artikel</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="relative mx-auto aspect-square max-w-[480px]">
                    @foreach([
                        ['name' => 'Montong', 'image' => 'hero-durian.webp', 'width' => 820, 'height' => 750, 'position' => 'right-0 bottom-[4%] w-[72%] lg:-right-[2%] lg:-bottom-[4%] lg:w-[77%]', 'priority' => 'high'],
                        ['name' => 'Musang King', 'image' => 'hero-musang-king.webp', 'width' => 520, 'height' => 390, 'position' => 'top-[6%] left-[18%] w-[38%] lg:top-[17%] lg:-left-[10%]', 'priority' => 'auto'],
                        ['name' => 'Duri Hitam', 'image' => 'hero-duri-hitam.webp', 'width' => 520, 'height' => 476, 'position' => 'left-0 bottom-0 w-[40%] lg:-left-[32%] lg:-bottom-[3%] lg:w-[43%]', 'priority' => 'auto'],
                    ] as $fruit)
                        <button type="button" disabled data-hero-fruit aria-label="{{ $fruit['name'] }}. Tahan atau gunakan tombol panah untuk menggeser."
                            class="absolute {{ $fruit['position'] }} rounded-full focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2C502E]">
                            <img src="{{ asset('images/' . $fruit['image']) }}" alt="{{ $fruit['name'] }}" width="{{ $fruit['width'] }}" height="{{ $fruit['height'] }}"
                                draggable="false" decoding="async" fetchpriority="{{ $fruit['priority'] }}" class="pointer-events-none block h-auto w-full">
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- SECTION PRODUK TERPILIH (REAL STUDIO PHOTOGRAPHY) --}}
<section id="koleksi-durian" class="scroll-mt-24 max-w-[1220px] mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <h2 class="text-[24px] sm:text-[28px] font-extrabold text-[#1B1E19]">Katalog durian</h2>
        @if($featuredProducts->isNotEmpty())
            <a href="{{ $isBuyerLogged ? route('buyer.catalog') : url('/login') }}" class="text-[13.5px] font-bold text-[#2C502E] hover:underline">{{ $isBuyerLogged ? 'Lihat semua durian' : 'Masuk untuk pesan' }} →</a>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($featuredProducts->take(3) as $p)
            <a href="{{ $isBuyerLogged ? route('buyer.product.show', $p->id) : url('/login') }}" class="glass-card glass-card-hover p-4 flex flex-col justify-between group">
                <div>
                    <div class="aspect-[4/3] mb-4">
                        <img src="{{ $p->photo_url }}" alt="{{ $p->name }}" loading="lazy" decoding="async" class="w-full h-full product-photo group-hover:scale-[1.03] transition-transform duration-300">
                    </div>
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <x-badge-status :type="$p->type" />
                        <span class="text-[12px] font-semibold text-[#556052]">Berat timbang {{ $p->formatted_weight }}</span>
                    </div>
                    <h3 class="font-bold text-[18px] text-[#1B1E19] group-hover:text-[#2C502E] transition-colors">{{ $p->name }}</h3>
                    @if($p->description)
                        <p class="text-[13px] text-[#556052] mt-1 line-clamp-2">{{ $p->description }}</p>
                    @endif
                </div>

                <div class="mt-5 pt-3 border-t border-[#D7DDD0]/70 flex items-center justify-between">
                    <span class="font-extrabold text-[18px] text-[#2C502E]">{{ numberToRupiah($p->price) }}</span>
                    <span class="text-[11.5px] text-[#556052]">{{ numberToRupiah($p->price_per_kg) }} / kg</span>
                    <span class="w-9 h-9 rounded-full bg-[#1B1E19] group-hover:bg-[#2C502E] text-white flex items-center justify-center transition-colors">
                        <span class="material-symbols-outlined text-[17px]">north_east</span>
                    </span>
                </div>
            </a>
        @empty
            <div class="col-span-full glass-card p-10 text-center text-[#556052]">
                Belum ada durian di katalog.
            </div>
        @endforelse
    </div>
</section>

{{-- ULASAN PEMBELI RIIL (TAMPIL BILA SUDAH ADA TRANSAKSI & ULASAN) --}}
@if($customerReviews->isNotEmpty())
<section class="max-w-[1220px] mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <h2 class="text-[24px] sm:text-[28px] font-extrabold text-[#1B1E19] mb-6">Ulasan pembeli</h2>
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
@if($latestArticles->isNotEmpty())
<section class="max-w-[1220px] mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <h2 class="text-[24px] sm:text-[28px] font-extrabold text-[#1B1E19]">Artikel</h2>
        <a href="{{ url('/artikel') }}" class="text-[13.5px] font-bold text-[#2C502E] hover:underline">Lihat semua artikel →</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach($latestArticles->take(2) as $la)
            <a href="{{ route('articles.show', $la->id) }}" class="glass-card glass-card-hover p-3.5 flex flex-col sm:flex-row items-stretch sm:items-center gap-4 group">
                <div class="w-full sm:w-[190px] h-[150px] sm:h-[132px] rounded-[18px] overflow-hidden shrink-0 bg-[#E6ECE0]">
                    <img src="{{ $la->cover_url }}" alt="{{ $la->title }}" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <div class="min-w-0 flex-1 pr-2">
                    <h3 class="font-bold text-[16.5px] text-[#1B1E19] leading-snug group-hover:text-[#2C502E] transition-colors line-clamp-2">{{ $la->title }}</h3>
                    <p class="text-[12.5px] text-[#556052] mt-1.5 line-clamp-2">{{ $la->summary }}</p>
                    <p class="text-[12.5px] font-bold text-[#2C502E] mt-3 inline-flex items-center gap-1">
                        <span>Baca artikel</span>
                        <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                    </p>
                </div>
            </a>
        @endforeach
    </div>
</section>
@endif
@endsection
