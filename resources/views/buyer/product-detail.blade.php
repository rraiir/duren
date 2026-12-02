@extends('layouts.app')

@section('title', $product->name . ' ' . $product->size . ' — DuREN')

@php
    $otherProducts = $otherProducts ?? collect();
@endphp

@section('content')
<div class="mb-5">
    <a href="{{ route('buyer.catalog') }}" class="pill-btn-glass h-10 px-4 text-[13px] inline-flex items-center gap-1.5">
        <span class="material-symbols-outlined text-[17px]">arrow_back</span>
        <span>Kembali ke Katalog</span>
    </a>
</div>

{{-- SPLIT PRODUK: SHOWCASE FOTO ASLI + 3 BUBBLE KACA MELAYANG & PANEL PEMBELIAN KACA --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-stretch">
    {{-- KIRI (5 COLS): SHOWCASE FOTO + 3 FROSTED SPEC BUBBLES --}}
    <div class="lg:col-span-5 glass-card p-5 relative flex flex-col justify-between min-h-[420px] sm:min-h-[480px] overflow-hidden">
        <div class="flex items-center justify-between gap-2 z-10">
            <x-badge-status :type="$product->type" />
            <span class="px-3 py-1 rounded-full bg-white/85 border border-[#D7DDD0] text-[12px] font-bold text-[#1B1E19]">
                Uk. {{ $product->size }} • {{ $product->formatted_weight }}
            </span>
        </div>

        <div class="relative my-5 flex-1 flex items-center justify-center">
            <div class="w-full aspect-square max-w-[360px] rounded-[26px] overflow-hidden bg-[#F8FAF5] border border-white shadow-sm">
                <img src="{{ $product->photo_url }}" alt="{{ $product->name }} {{ $product->size }}" fetchpriority="high" decoding="async" class="w-full h-full object-cover">
            </div>

            {{-- Bubble 1 Kanan Atas --}}
            <div class="glass-bubble hidden sm:flex flex-col items-center justify-center text-center w-[98px] h-[118px] rounded-[48px] px-2 absolute top-1 right-1 z-20">
                <span class="material-symbols-outlined text-[18px] text-white mb-1">scale</span>
                <span class="text-[11px] font-semibold text-white leading-tight">Estimasi<br>Berat</span>
                <span class="text-[11px] font-bold text-[#A8E832] mt-1">{{ $product->formatted_weight }}</span>
            </div>

            {{-- Bubble 2 Kiri Tengah --}}
            <div class="glass-bubble hidden sm:flex flex-col items-center justify-center text-center w-[98px] h-[118px] rounded-[48px] px-2 absolute bottom-8 left-0 z-20">
                <span class="material-symbols-outlined text-[18px] text-white mb-1">inventory_2</span>
                <span class="text-[11px] font-semibold text-white leading-tight">{{ $product->isPreorder() ? 'Kuota Slot' : 'Stok Siap' }}</span>
                <span class="text-[11px] font-bold text-[#A8E832] mt-1">{{ $product->stock }} Buah</span>
            </div>

            {{-- Bubble 3 Kanan Bawah --}}
            <div class="glass-bubble hidden sm:flex flex-col items-center justify-center text-center w-[98px] h-[118px] rounded-[48px] px-2 absolute bottom-2 right-1 z-20">
                <span class="material-symbols-outlined text-[18px] text-white mb-1">verified_user</span>
                <span class="text-[11px] font-semibold text-white leading-tight">Garansi<br>Segar</span>
                <span class="text-[11px] font-bold text-[#A8E832] mt-1">Tukar Baru</span>
            </div>
        </div>

        {{-- Spec Strip Ringkas di Mobile (< sm) --}}
        <div class="grid grid-cols-3 gap-2 sm:hidden text-center text-[11px]">
            <div class="glass-card-inset p-2 font-semibold">{{ $product->formatted_weight }}</div>
            <div class="glass-card-inset p-2 font-semibold">{{ $product->stock }} Buah</div>
            <div class="glass-card-inset p-2 font-semibold text-[#2C502E]">Garansi Segar</div>
        </div>
    </div>

    {{-- KANAN (7 COLS): DETAIL & MODUL PEMBELIAN + TAWAR HARGA INDRIVE --}}
    <div class="lg:col-span-7 glass-card p-6 sm:p-8 flex flex-col justify-between">
        <div>
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full glass-card-inset text-[12px] font-bold text-[#2C502E]">
                    <span class="material-symbols-outlined text-[15px]">eco</span>
                    <span>Matang Pohon Alami</span>
                </span>
                <div class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px] {{ $product->review_count > 0 ? 'text-[#D4A017]' : 'text-[#9BA398]' }}" style="font-variation-settings:'FILL' 1">star</span>
                    <span class="text-[13.5px] font-extrabold text-[#1B1E19]">{{ number_format($product->average_rating, 1) }}</span>
                    <span class="text-[12.5px] text-[#556052]">({{ $product->review_count }} ulasan)</span>
                </div>
            </div>

            <h1 class="text-[28px] sm:text-[34px] font-extrabold text-[#1B1E19] tracking-tight leading-tight">
                {{ $product->name }} — Ukuran {{ $product->size }}
            </h1>

            <div class="flex items-baseline gap-2.5 mt-3">
                <span class="text-[28px] sm:text-[32px] font-extrabold text-[#1B1E19]">{{ numberToRupiah($product->price) }}</span>
                <span class="text-[13px] font-medium text-[#556052]">/ buah utuh</span>
            </div>

            <div class="flex flex-wrap gap-2 mt-4">
                <span class="px-3.5 py-1.5 rounded-full bg-[#DCEAD0] text-[#2C502E] text-[12px] font-bold">Ukuran {{ $product->size }}</span>
                <span class="px-3.5 py-1.5 rounded-full bg-[#DCEAD0] text-[#2C502E] text-[12px] font-bold">Est. {{ $product->formatted_weight }}</span>
                <span class="px-3.5 py-1.5 rounded-full bg-[#DCEAD0] text-[#2C502E] text-[12px] font-bold">Bisa Tawar Harga</span>
            </div>

            @if($product->isPreorder() && $product->eta_text)
                <p class="mt-3 px-3.5 py-2 rounded-[14px] bg-[#FFF3C9] text-[#695212] text-[12.5px] font-semibold inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]">event</span>
                    <span>Estimasi Panen: {{ $product->eta_text }}</span>
                </p>
            @endif

            <p class="text-[14.5px] text-[#3E473B] leading-relaxed mt-5">
                {{ $product->description ?: 'Durian utuh pilihan dengan daging buah tebal creamy, manis berkarakter, dan aroma wangi semerbak.' }}
            </p>
        </div>

        {{-- FORM PEMESANAN & PENAWARAN HARGA --}}
        <div class="mt-6 pt-5 border-t border-[#D7DDD0]">
            <form id="orderForm" method="GET" action="{{ route('buyer.checkout') }}" class="space-y-4">
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" id="inputQuantity" value="1">
                <input type="hidden" name="is_negotiated" id="inputIsNego" value="0">
                <input type="hidden" name="proposed_price" id="inputProposedPrice" value="{{ $product->price }}">

                {{-- Pilih Jumlah Buah --}}
                <div class="flex items-center justify-between glass-card-inset px-4 py-3">
                    <span class="text-[13.5px] font-bold text-[#1B1E19]">Jumlah Buah</span>
                    <div class="flex items-center gap-3">
                        <button type="button" data-qty-delta="-1" aria-label="Kurangi jumlah"
                                class="w-9 h-9 rounded-full bg-[#F1F3EC] hover:bg-[#DCEAD0] text-[#1B1E19] flex items-center justify-center cursor-pointer transition-colors">
                            <span aria-hidden="true" class="material-symbols-outlined text-[18px]">remove</span>
                        </button>
                        <span id="qty-val" class="w-8 text-center font-extrabold text-[16px] text-[#1B1E19]">1</span>
                        <button type="button" data-qty-delta="1" aria-label="Tambah jumlah"
                                class="w-9 h-9 rounded-full bg-[#1B1E19] hover:bg-[#2C502E] text-white flex items-center justify-center cursor-pointer transition-colors">
                            <span aria-hidden="true" class="material-symbols-outlined text-[18px]">add</span>
                        </button>
                    </div>
                </div>

                {{-- Modul Tawar Harga ala inDrive --}}
                @if ($product->stock > 0)
                    <div class="glass-card-inset p-4 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2 text-[13px] font-bold text-[#2C502E]">
                                <span aria-hidden="true" class="material-symbols-outlined text-[18px]">handshake</span>
                                <span>Ajukan Tawar Harga (Opsional)</span>
                            </div>
                            <div class="flex gap-1.5">
                                <button type="button" id="btnModeNormal" data-nego-toggle="0" aria-pressed="true" class="px-3 py-1 rounded-full text-[11.5px] font-bold bg-[#1B1E19] text-white cursor-pointer">Harga Pas</button>
                                <button type="button" id="btnModeNego" data-nego-toggle="1" aria-pressed="false" class="px-3 py-1 rounded-full text-[11.5px] font-semibold bg-[#DCEAD0] text-[#2C502E] cursor-pointer">Tawar</button>
                            </div>
                        </div>

                        <div id="negoBox" class="hidden pt-3 border-t border-[#D7DDD0] space-y-2.5">
                            <div class="flex items-center justify-between text-[12.5px] text-[#556052]">
                                <span>Harga Katalog:</span>
                                <span class="line-through font-semibold">{{ numberToRupiah($product->price) }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-3 bg-white p-3 rounded-[16px] border border-[#C5D8BC]">
                                <button type="button" data-nego-delta="-5000" aria-label="Turunkan tawaran" class="w-9 h-9 rounded-full bg-[#DCEAD0] text-[#2C502E] flex items-center justify-center cursor-pointer">
                                    <span aria-hidden="true" class="material-symbols-outlined text-[18px]">remove</span>
                                </button>
                                <div class="text-center">
                                    <span class="text-[11px] text-[#556052] block">Tawaran per Buah</span>
                                    <span id="displayNegoPrice" class="text-[20px] font-extrabold text-[#1B1E19]">{{ numberToRupiah($product->price) }}</span>
                                    <span id="displayHemat" class="text-[11px] font-bold text-[#2C502E] block">Hemat Rp 0</span>
                                </div>
                                <button type="button" data-nego-delta="5000" aria-label="Naikkan tawaran" class="w-9 h-9 rounded-full bg-[#DCEAD0] text-[#2C502E] flex items-center justify-center cursor-pointer">
                                    <span aria-hidden="true" class="material-symbols-outlined text-[18px]">add</span>
                                </button>
                            </div>
                            <p class="text-[11px] text-[#556052]">Minimal penawaran {{ numberToRupiah($product->min_negotiation_price) }}. Admin akan meninjau tawaran sebelum Anda membayar QRIS.</p>
                        </div>
                    </div>
                @endif

                <div class="flex flex-col sm:flex-row gap-3 pt-1">
                    @if ($product->stock > 0)
                        <button type="submit" id="btnSubmitOrder" class="pill-btn-dark flex-1 h-[52px] px-6 text-[14px] flex items-center justify-center gap-2 cursor-pointer">
                            <span class="material-symbols-outlined text-[19px]">shopping_cart_checkout</span>
                            <span id="btnOrderText">Pesan Sekarang</span>
                        </button>
                    @else
                        <button disabled class="flex-1 h-[52px] rounded-full bg-white/75 border border-[#D7DDD0] text-[#7A8275] font-bold text-[14px] cursor-not-allowed">
                            Stok Habis
                        </button>
                    @endif
                </div>
            </form>

            @if ($product->stock > 0)
                <form method="POST" action="{{ route('buyer.cart.store') }}" class="mt-2.5">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" id="cartQuantityInput" value="1">
                    <button type="submit" class="pill-btn-glass w-full h-[48px] text-[13.5px] text-[#2C502E] flex items-center justify-center gap-2 cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">add_shopping_cart</span>
                        <span>Tambah ke Keranjang</span>
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>

{{-- INFO PENTING & ULASAN PEMBELI --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mt-7">
    <div class="lg:col-span-5 glass-card p-6 space-y-4">
        <h2 class="font-bold text-[18px] text-[#1B1E19]">Informasi Pembelian</h2>
        <div class="space-y-3 text-[13.5px] text-[#3E473B]">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-[#DCEAD0] flex items-center justify-center text-[#2C502E] shrink-0"><span class="material-symbols-outlined text-[18px]">scale</span></div>
                <span>Berat produk ({{ $product->formatted_weight }}) adalah estimasi buah utuh.</span>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-[#DCEAD0] flex items-center justify-center text-[#2C502E] shrink-0"><span class="material-symbols-outlined text-[18px]">sell</span></div>
                <span>Harga berlaku tetap per buah utuh, bukan ecer timbang ulang.</span>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-[#DCEAD0] flex items-center justify-center text-[#2C502E] shrink-0"><span class="material-symbols-outlined text-[18px]">verified_user</span></div>
                <span>Simak <a href="{{ route('buyer.rules') }}" class="font-bold text-[#2C502E] underline">Aturan &amp; Garansi</a> untuk klaim unboxing.</span>
            </div>
        </div>
    </div>

    <div class="lg:col-span-7 glass-card p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-[18px] text-[#1B1E19]">Ulasan Pembeli</h2>
            <span class="px-3 py-1 rounded-full bg-[#DCEAD0] text-[#2C502E] text-[12px] font-bold">{{ $product->review_count }} Ulasan</span>
        </div>

        @if ($product->reviews->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                @foreach ($product->reviews as $rev)
                    <div class="glass-card-inset p-4">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="font-bold text-[13.5px] text-[#1B1E19]">{{ $rev->user->name ?? 'Pembeli' }}</span>
                            <span class="text-[12px] font-bold text-[#2C502E]">★ {{ $rev->rating }}.0</span>
                        </div>
                        <p class="text-[13px] text-[#556052] italic">"{{ $rev->comment }}"</p>
                    </div>
                @endforeach
            </div>
        @else
            <div class="glass-card-inset p-8 text-center text-[#556052] text-[13.5px]">
                Belum ada ulasan pembeli untuk varian ini.
            </div>
        @endif
    </div>
</div>

@if ($otherProducts->isNotEmpty())
    <div class="mt-9">
        <h2 class="font-extrabold text-[22px] text-[#1B1E19] mb-4">Varian Durian Lainnya</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach ($otherProducts as $op)
                <a href="{{ route('buyer.product.show', $op->id) }}" class="glass-card glass-card-hover p-4 flex items-center gap-4 group">
                    <img src="{{ $op->photo_url }}" alt="{{ $op->name }}" class="w-20 h-20 rounded-[16px] object-cover bg-[#F8FAF5] border border-white shrink-0">
                    <div class="min-w-0 flex-1">
                        <x-badge-status :type="$op->type" />
                        <p class="font-bold text-[15px] text-[#1B1E19] group-hover:text-[#2C502E] truncate mt-1">{{ $op->name }} {{ $op->size }}</p>
                        <p class="font-extrabold text-[15px] text-[#2C502E]">{{ numberToRupiah($op->price) }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
    const basePrice = {{ $product->price }};
    const minNegoPrice = {{ $product->min_negotiation_price }};
    const maxStock = {{ max(1, $product->stock) }};
    let currentNegoPrice = basePrice;

    const formatRupiah = (num) => 'Rp ' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');

    function updateNegoDisplay() {
        document.getElementById('displayNegoPrice').textContent = formatRupiah(currentNegoPrice);
        document.getElementById('inputProposedPrice').value = currentNegoPrice;
        const hemat = basePrice - currentNegoPrice;
        document.getElementById('displayHemat').textContent = hemat > 0 ? 'Hemat ' + formatRupiah(hemat) + ' per buah' : 'Harga Katalog Normal';
    }

    document.querySelectorAll('[data-qty-delta]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const valSpan = document.getElementById('qty-val');
            const current = Math.max(1, Math.min(maxStock, (parseInt(valSpan.textContent) || 1) + Number(btn.dataset.qtyDelta)));
            valSpan.textContent = current;
            document.getElementById('inputQuantity').value = current;
            const cartInput = document.getElementById('cartQuantityInput');
            if (cartInput) cartInput.value = current;
        });
    });

    document.querySelectorAll('[data-nego-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const active = btn.dataset.negoToggle === '1';
            const box = document.getElementById('negoBox');
            const btnNormal = document.getElementById('btnModeNormal');
            const btnNego = document.getElementById('btnModeNego');
            box?.classList.toggle('hidden', !active);
            document.getElementById('inputIsNego').value = active ? '1' : '0';
            currentNegoPrice = active ? Math.max(minNegoPrice, basePrice - 10000) : basePrice;
            updateNegoDisplay();
            document.getElementById('btnOrderText').textContent = active ? 'Ajukan Tawaran & Pesan' : 'Pesan Sekarang';
            btnNego?.setAttribute('aria-pressed', String(active));
            btnNormal?.setAttribute('aria-pressed', String(!active));
            if (btnNego && btnNormal) {
                btnNego.className = 'px-3 py-1 rounded-full text-[11.5px] cursor-pointer ' + (active ? 'font-bold bg-[#1B1E19] text-white' : 'font-semibold bg-[#DCEAD0] text-[#2C502E]');
                btnNormal.className = 'px-3 py-1 rounded-full text-[11.5px] cursor-pointer ' + (!active ? 'font-bold bg-[#1B1E19] text-white' : 'font-semibold bg-[#DCEAD0] text-[#2C502E]');
            }
        });
    });

    document.querySelectorAll('[data-nego-delta]').forEach((btn) => {
        btn.addEventListener('click', () => {
            currentNegoPrice = Math.max(minNegoPrice, Math.min(basePrice, currentNegoPrice + Number(btn.dataset.negoDelta)));
            updateNegoDisplay();
        });
    });
</script>
@endpush
