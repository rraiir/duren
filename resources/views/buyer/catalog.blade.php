@extends('layouts.app')

@section('title', 'Jelajah Katalog Durian — DuREN')

@section('content')
@php
    $currentType = request('type');
    $spotlight = $products->where('stock', '>', 0)->first() ?? $products->first();
@endphp

{{-- HEADER STOREFRONT --}}
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6">
    <div>
        <h1 class="text-[28px] sm:text-[34px] font-extrabold text-[#1B1E19] tracking-tight">Durian Pilihan untuk Anda</h1>
        <p class="text-[14px] text-[#556052] mt-1">Pilih varietas durian utuh matang pohon. Klik kartu untuk melihat detail &amp; ajukan tawar harga.</p>
    </div>

    <a href="{{ route('buyer.rules') }}" class="pill-btn-glass h-10 px-4 text-[12.5px] text-[#2C502E] inline-flex items-center gap-1.5 self-start lg:self-auto shrink-0">
        <span class="material-symbols-outlined text-[17px]">verified_user</span>
        <span>Aturan &amp; Garansi Pembelian</span>
    </a>
</div>

{{-- SEARCH & FILTER PILL STRIP --}}
<div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3 mb-7">
    <div class="flex flex-wrap items-center gap-2" id="filter-chips">
        <a href="{{ route('buyer.catalog') }}" class="catalog-filter-btn px-4 py-2 rounded-full text-[13px] transition-all {{ empty($currentType) ? 'bg-[#1B1E19] text-white font-bold shadow-xs' : 'pill-btn-glass font-semibold' }}">
            Semua ({{ $products->count() }})
        </a>
        <a href="{{ route('buyer.catalog', ['type' => 'ready']) }}" class="catalog-filter-btn px-4 py-2 rounded-full text-[13px] transition-all {{ $currentType === 'ready' ? 'bg-[#1B1E19] text-white font-bold shadow-xs' : 'pill-btn-glass font-semibold' }}">
            Ready Stock
        </a>
        <a href="{{ route('buyer.catalog', ['type' => 'preorder']) }}" class="catalog-filter-btn px-4 py-2 rounded-full text-[13px] transition-all {{ $currentType === 'preorder' ? 'bg-[#1B1E19] text-white font-bold shadow-xs' : 'pill-btn-glass font-semibold' }}">
            Pre-Order
        </a>
    </div>

    <div class="relative w-full md:w-[300px]">
        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#556052] text-[19px]">search</span>
        <input id="catalog-search" type="text" placeholder="Cari varian durian..."
               class="glass-input w-full h-11 pl-10 pr-4 !rounded-full text-[13.5px]">
    </div>
</div>

{{-- SPLIT CONSUMER STOREFRONT LAYOUT (SPOTLIGHT KIRI + KATALOG LIST KACA KANAN) --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
    {{-- KIRI (4 COLS): KARTU TUMPUK SPOTLIGHT REKOMENDASI --}}
    @if($spotlight)
        <aside class="lg:col-span-4 lg:sticky lg:top-28">
            <div class="relative pt-5">
                <div aria-hidden="true" class="absolute top-0 inset-x-7 h-10 rounded-t-[26px] bg-[#C5D8BC]/90 border border-white/75"></div>
                <div aria-hidden="true" class="absolute top-2.5 inset-x-3.5 h-10 rounded-t-[26px] bg-[#8EAF7E] border border-white/50"></div>

                <div class="relative bg-[#2C502E] rounded-[30px] p-4 border border-[#A8E832]/40 shadow-[0_18px_38px_rgba(20,36,20,0.18)]">
                    <div class="flex items-center justify-between mb-3 px-1">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur-md border border-white/40 text-[11.5px] font-semibold text-white">
                            <span class="w-2 h-2 rounded-full bg-[#A8E832]"></span>
                            <span>Rekomendasi Hari Ini</span>
                        </span>
                        <a href="{{ route('buyer.product.show', $spotlight->id) }}" aria-label="Buka detail {{ $spotlight->name }}" class="w-9 h-9 rounded-full bg-white text-[#1B1E19] flex items-center justify-center hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[18px]">north_east</span>
                        </a>
                    </div>

                    <div class="bg-[#F8FAF5] rounded-[22px] p-4">
                        <a href="{{ route('buyer.product.show', $spotlight->id) }}" class="block aspect-square rounded-[16px] overflow-hidden bg-[#F7F9F4]">
                            <img src="{{ $spotlight->photo_url }}" alt="{{ $spotlight->name }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                        </a>

                        <div class="mt-4">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="text-[11.5px] font-bold text-[#2C502E] bg-[#DCEAD0] px-2.5 py-0.5 rounded-full">Uk. {{ $spotlight->size }} • {{ $spotlight->formatted_weight }}</span>
                                <span class="text-[12px] font-semibold text-[#556052]">Stok: {{ $spotlight->stock }}</span>
                            </div>
                            <div class="flex items-baseline justify-between gap-2 mt-2">
                                <a href="{{ route('buyer.product.show', $spotlight->id) }}" class="font-extrabold text-[17px] text-[#1B1E19] hover:text-[#2C502E] truncate">
                                    {{ $spotlight->name }}
                                </a>
                                <span class="font-extrabold text-[16.5px] text-[#2C502E] shrink-0">{{ numberToRupiah($spotlight->price) }}</span>
                            </div>
                            <p class="text-[12px] text-[#556052] mt-1 line-clamp-2">{{ $spotlight->description ?: 'Durian pilihan utama dengan daging tebal creamy dan aroma khas.' }}</p>

                            @if($spotlight->stock > 0)
                                <a href="{{ route('buyer.checkout', ['product_id' => $spotlight->id]) }}" class="pill-btn-dark w-full h-11 mt-4 text-[13px] inline-flex items-center justify-center gap-1.5">
                                    <span>Pesan Cepat</span>
                                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </aside>
    @endif

    {{-- KANAN (8 COLS): DAFTAR KATALOG KACA HORIZONTAL --}}
    <div class="{{ $spotlight ? 'lg:col-span-8' : 'lg:col-span-12' }} space-y-4" id="catalog-grid">
        <div class="flex items-center justify-between px-1">
            <h2 class="font-bold text-[15px] text-[#1B1E19]">Daftar Lengkap Katalog ({{ $products->count() }} Varian)</h2>
            <span class="text-[11.5px] font-semibold text-[#2C502E] bg-[#DCEAD0] px-3 py-1 rounded-full">Harga Per Buah Utuh</span>
        </div>

        @forelse ($products as $p)
            <article class="catalog-card glass-card glass-card-hover p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-5 {{ $p->stock == 0 ? 'opacity-70' : '' }}"
                     data-id="{{ $p->id }}" data-name="{{ $p->name }} {{ $p->size }}" data-type="{{ $p->type }}"
                     ondblclick="location.href='{{ route('buyer.product.show', $p->id) }}'">
                {{-- Thumbnail Foto Asli --}}
                <a href="{{ route('buyer.product.show', $p->id) }}" class="w-full sm:w-[122px] h-[160px] sm:h-[122px] rounded-[20px] glass-card-inset overflow-hidden shrink-0 block">
                    <img src="{{ $p->photo_url }}" alt="{{ $p->name }} {{ $p->size }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                </a>

                {{-- Detail Kiri-Tengah --}}
                <div class="flex-1 min-w-0 space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <x-badge-status :type="$p->type" />
                        <span class="px-2.5 py-0.5 rounded-full bg-white/80 border border-[#D7DDD0] text-[11px] font-bold text-[#1B1E19]">
                            Uk. {{ $p->size }} ({{ $p->formatted_weight }})
                        </span>
                        @if ($p->stock == 0)
                            <span class="px-2.5 py-0.5 rounded-full bg-[#FEE4E2] text-[#B42318] text-[11px] font-bold">Habis</span>
                        @elseif ($p->stock <= 5)
                            <span class="px-2.5 py-0.5 rounded-full bg-[#FFF3C9] text-[#695212] text-[11px] font-bold">Sisa {{ $p->stock }}</span>
                        @else
                            <span class="text-[11.5px] font-medium text-[#556052]">Stok: {{ $p->stock }}</span>
                        @endif
                    </div>

                    <h3 class="font-extrabold text-[18px] text-[#1B1E19] truncate">
                        <a href="{{ route('buyer.product.show', $p->id) }}" class="hover:text-[#2C502E] transition-colors">
                            {{ $p->name }} {{ $p->size }}
                        </a>
                    </h3>

                    <p class="text-[13px] text-[#556052] line-clamp-1">
                        {{ $p->description ?: 'Durian utuh matang pohon pilihan dengan aroma semerbak.' }}
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-0.5 text-[12px]">
                        <span class="inline-flex items-center gap-1 font-bold text-[#1B1E19]">
                            <span class="material-symbols-outlined text-[15px] {{ $p->review_count > 0 ? 'text-[#D4A017]' : 'text-[#9BA398]' }}" style="font-variation-settings:'FILL' 1">star</span>
                            {{ number_format($p->average_rating, 1) }}
                            <span class="font-normal text-[#556052]">({{ $p->review_count }})</span>
                        </span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[#DCEAD0] text-[#2C502E] text-[11px] font-bold">
                            <span class="material-symbols-outlined text-[13px]">handshake</span>
                            Bisa Tawar Harga
                        </span>
                    </div>
                </div>

                {{-- Kanan: Harga + Aksi Pil --}}
                <div class="flex sm:flex-col items-center sm:items-end justify-between gap-3 pt-3 sm:pt-0 border-t sm:border-t-0 border-[#D7DDD0]/70 shrink-0" onclick="event.stopPropagation()">
                    <div class="text-left sm:text-right">
                        <span class="text-[11px] font-semibold text-[#556052] block">Harga Utuh</span>
                        <span class="text-[19px] font-extrabold text-[#1B1E19]">{{ numberToRupiah($p->price) }}</span>
                    </div>

                    @if($p->stock > 0)
                        <div class="flex items-center gap-2">
                            <form action="{{ route('buyer.cart.store') }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $p->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" aria-label="Tambah {{ $p->name }} {{ $p->size }} ke keranjang" title="Tambah ke Keranjang"
                                        class="pill-btn-glass w-10 h-10 flex items-center justify-center text-[#2C502E] cursor-pointer">
                                    <span class="material-symbols-outlined text-[18px]">add_shopping_cart</span>
                                </button>
                            </form>
                            <a href="{{ route('buyer.product.show', $p->id) }}" class="pill-btn-glass h-10 px-3.5 text-[12.5px] inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px] text-[#2C502E]">handshake</span>
                                <span>Tawar</span>
                            </a>
                            <a href="{{ route('buyer.checkout', ['product_id' => $p->id]) }}" aria-label="Pesan {{ $p->name }}"
                               class="pill-btn-dark h-10 px-4 text-[12.5px] inline-flex items-center gap-1">
                                <span>Pesan</span>
                                <span class="material-symbols-outlined text-[16px]">north_east</span>
                            </a>
                        </div>
                    @else
                        <button disabled class="h-9 px-4 rounded-full bg-white/70 border border-[#D7DDD0] text-[#7A8275] text-[12px] font-semibold cursor-not-allowed">
                            Stok Habis
                        </button>
                    @endif
                </div>
            </article>
        @empty
            <div class="glass-card p-12 text-center text-[#556052]">
                Tidak ada varian durian yang tersedia untuk filter ini.
            </div>
        @endforelse
    </div>
</div>
@endsection

@push('scripts')
<script>
    const searchInput = document.getElementById('catalog-search');
    const cards = document.querySelectorAll('.catalog-card');

    searchInput?.addEventListener('input', function () {
        const query = this.value.toLowerCase().trim();
        cards.forEach((card) => {
            const name = (card.getAttribute('data-name') || '').toLowerCase();
            card.style.display = (!query || name.includes(query)) ? '' : 'none';
        });
    });
</script>
@endpush
