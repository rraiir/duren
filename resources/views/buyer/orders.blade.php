@extends('layouts.app')

@section('title', 'Riwayat & Pesanan Saya — DuREN')

@section('content')
@php
    $activeOrder = isset($orders)
        ? $orders->first(fn ($o) => in_array($o->status, ['shipped', 'processing', 'waiting_shipping_fee', 'waiting_verification', 'waiting_payment', 'waiting_price_approval'], true))
        : null;
@endphp

<div class="mb-6">
    <h1 class="text-[28px] sm:text-[34px] font-extrabold text-[#1B1E19] tracking-tight">Riwayat Pesanan</h1>
    <p class="text-[14px] text-[#556052] mt-1">Pantau status pengiriman durian, unggah bukti QRIS, dan tulis ulasan kesegaran.</p>
</div>

{{-- FILTER PILLS STATUS --}}
<div class="flex flex-wrap items-center gap-2 mb-7">
    <button class="order-filter-btn px-4 py-2 rounded-full text-[12.5px] font-bold bg-[#1B1E19] text-white cursor-pointer" data-filter="all" type="button">
        Semua ({{ isset($orders) ? $orders->count() : 0 }})
    </button>
    <button class="order-filter-btn pill-btn-glass px-4 py-2 text-[12.5px] font-semibold cursor-pointer" data-filter="waiting_price_approval" type="button">Nego Harga</button>
    <button class="order-filter-btn pill-btn-glass px-4 py-2 text-[12.5px] font-semibold cursor-pointer" data-filter="waiting_payment,payment_rejected" type="button">Menunggu Bayar</button>
    <button class="order-filter-btn pill-btn-glass px-4 py-2 text-[12.5px] font-semibold cursor-pointer" data-filter="waiting_verification" type="button">Verifikasi</button>
    <button class="order-filter-btn pill-btn-glass px-4 py-2 text-[12.5px] font-semibold cursor-pointer" data-filter="waiting_shipping_fee" type="button">Menunggu Ongkir</button>
    <button class="order-filter-btn pill-btn-glass px-4 py-2 text-[12.5px] font-semibold cursor-pointer" data-filter="processing" type="button">Diproses</button>
    <button class="order-filter-btn pill-btn-glass px-4 py-2 text-[12.5px] font-semibold cursor-pointer" data-filter="shipped" type="button">Dikirim</button>
    <button class="order-filter-btn pill-btn-glass px-4 py-2 text-[12.5px] font-semibold cursor-pointer" data-filter="completed" type="button">Selesai</button>
    <button class="order-filter-btn pill-btn-glass px-4 py-2 text-[12.5px] font-semibold cursor-pointer" data-filter="cancelled" type="button">Batal</button>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    {{-- KIRI (8 COLS): DAFTAR KARTU RIWAYAT PESANAN KACA --}}
    <div class="lg:col-span-8 space-y-4" id="order-list">
        @if(isset($orders) && $orders->isNotEmpty())
            @foreach($orders as $o)
                @php
                    $itemCount = $o->orderItems->sum('quantity') ?: 1;
                    $firstProduct = $o->orderItems->first()?->product;
                    $itemNames = $o->orderItems->map(fn ($it) => ($it->product->name ?? 'Durian') . ' ' . ($it->product->size ?? ''))->join(', ') ?: 'Durian Pilihan';
                @endphp
                <article class="buyer-order-card glass-card glass-card-hover p-5 space-y-4" data-status="{{ $o->status }}">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-[12px]">
                        <div class="flex flex-wrap items-center gap-2 text-[#556052]">
                            <span class="font-extrabold text-[#1B1E19] text-[14px]">{{ $o->code }}</span>
                            <span>•</span>
                            <span>{{ $o->created_at ? $o->created_at->format('d M Y, H:i') . ' WIB' : '-' }}</span>
                            @if($o->negotiation_status === 'pending')
                                <span class="px-2.5 py-0.5 rounded-full bg-[#FFF3C9] text-[#695212] text-[11px] font-bold">Nego inDrive</span>
                            @endif
                        </div>
                        <x-badge-status :type="$o->status" />
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4 min-w-0">
                            <img src="{{ $firstProduct ? $firstProduct->photo_url : asset('images/showcase-durian.jpg') }}" alt="{{ $itemNames }}"
                                 class="w-16 h-16 rounded-[16px] object-cover bg-white border border-[#D7DDD0] shrink-0">
                            <div class="min-w-0">
                                <h2 class="font-bold text-[15.5px] text-[#1B1E19] truncate">{{ $itemNames }}</h2>
                                <p class="text-[12.5px] text-[#556052] mt-0.5">{{ $itemCount }} buah • {{ $o->type === 'preorder' ? 'Pre-Order' : 'Ready Stock' }}</p>
                                @if($o->status === 'waiting_payment')
                                    <p class="text-[11.5px] font-bold text-[#B42318] mt-1">
                                        Batas bayar {{ $o->pay_deadline ? $o->pay_deadline->format('H:i') . ' WIB' : '15 menit' }}
                                    </p>
                                @elseif($o->status === 'shipped' && $o->courier_name)
                                    <p class="text-[11.5px] font-bold text-[#2C502E] mt-1">Kurir: {{ $o->courier_name }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex sm:flex-col items-center sm:items-end justify-between gap-2.5 shrink-0">
                            <span class="font-extrabold text-[17.5px] text-[#1B1E19]">{{ numberToRupiah($o->total_price) }}</span>

                            <div class="flex flex-wrap items-center gap-2">
                                @if(in_array($o->status, ['waiting_payment', 'payment_rejected'], true))
                                    <a href="{{ route('buyer.payment', $o->code) }}" class="pill-btn-dark h-9 px-4 text-[12px] inline-flex items-center">
                                        {{ $o->status === 'payment_rejected' ? 'Unggah Ulang' : 'Bayar QRIS' }}
                                    </a>
                                @elseif($o->status === 'completed' && !$o->review)
                                    <a href="{{ route('buyer.orders.show', $o->code) }}" class="pill-btn-lime h-9 px-4 text-[12px] inline-flex items-center gap-1">
                                        <span>Beri Ulasan</span>
                                    </a>
                                @endif
                                <a href="{{ route('buyer.orders.show', $o->code) }}" class="pill-btn-glass h-9 px-4 text-[12px] inline-flex items-center">
                                    Lacak / Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        @else
            <div class="glass-card p-12 text-center">
                <span class="material-symbols-outlined text-[46px] text-[#2C502E] mb-3">receipt_long</span>
                <h2 class="text-[20px] font-bold text-[#1B1E19]">Belum Ada Riwayat Pesanan</h2>
                <p class="text-[13.5px] text-[#556052] mt-1.5 mb-6">Anda belum membuat pesanan durian. Pilih durian terbaik di katalog untuk memulai.</p>
                <a href="{{ route('buyer.catalog') }}" class="pill-btn-dark h-11 px-6 text-[13.5px] inline-flex items-center gap-2">
                    <span>Jelajahi Katalog Durian</span>
                    <span class="material-symbols-outlined text-[17px]">arrow_forward</span>
                </a>
            </div>
        @endif
    </div>

    {{-- KANAN (4 COLS): PANEL LACAK AKTIF / CTA BELANJA --}}
    <aside class="lg:col-span-4 glass-card p-5 lg:sticky lg:top-28 space-y-5">
        @if($activeOrder)
            <div class="glass-forest p-5 space-y-2.5">
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#A8E832] text-[#1B1E19] text-[11px] font-extrabold">
                    Pesanan Berjalan
                </span>
                <h2 class="font-extrabold text-[19px] text-white leading-snug">{{ $activeOrder->code }}</h2>
                <div class="pt-0.5">
                    <x-badge-status :type="$activeOrder->status" />
                </div>
                @if($activeOrder->courier_name)
                    <p class="text-[12px] text-[#A8E832] font-semibold">Kurir: {{ $activeOrder->courier_name }}</p>
                @endif
            </div>

            <div class="space-y-3 px-1">
                <h3 class="font-bold text-[14.5px] text-[#1B1E19]">Ringkasan Perjalanan</h3>
                <div class="space-y-2.5 text-[12.5px]">
                    <div class="flex items-start gap-2.5">
                        <span class="w-2.5 h-2.5 mt-1 rounded-full bg-[#2C502E] shrink-0"></span>
                        <div>
                            <p class="font-bold text-[#1B1E19]">Pesanan Tercatat</p>
                            <p class="text-[#556052]">{{ $activeOrder->created_at?->format('d M Y, H:i') }} WIB</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-2.5">
                        <span class="w-2.5 h-2.5 mt-1 rounded-full {{ in_array($activeOrder->status, ['processing', 'shipped', 'completed']) ? 'bg-[#2C502E]' : 'bg-[#D7DDD0]' }} shrink-0"></span>
                        <div>
                            <p class="font-bold text-[#1B1E19]">Sortir &amp; Pengemasan</p>
                            <p class="text-[#556052]">Pemeriksaan kualitas kulit &amp; aroma</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-2.5">
                        <span class="w-2.5 h-2.5 mt-1 rounded-full {{ in_array($activeOrder->status, ['shipped', 'completed']) ? 'bg-[#2C502E]' : 'bg-[#D7DDD0]' }} shrink-0"></span>
                        <div>
                            <p class="font-bold text-[#1B1E19]">Menuju Alamat Anda</p>
                            <p class="text-[#556052] line-clamp-2">{{ $activeOrder->shipping_address ?: 'Alamat pengiriman Anda' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <a href="{{ route('buyer.orders.show', $activeOrder->code) }}" class="pill-btn-dark w-full h-11 text-[13px] flex items-center justify-center gap-1.5">
                <span>Buka Detail {{ $activeOrder->code }}</span>
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        @else
            <div class="glass-forest p-5 space-y-2.5">
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#A8E832] text-[#1B1E19] text-[11px] font-extrabold">
                    Panen Hari Ini
                </span>
                <h2 class="font-extrabold text-[19px] text-white leading-snug">Klaim Garansi Kesegaran DuREN</h2>
                <p class="text-[12.5px] text-[#DCEAD0] leading-relaxed">
                    Rekam video unboxing utuh saat durian tiba. Jika kualitas tidak sesuai, kami ganti buah baru.
                </p>
            </div>
            <a href="{{ route('buyer.catalog') }}" class="pill-btn-dark w-full h-11 text-[13px] flex items-center justify-center gap-2">
                <span>Belanja Durian Pilihan</span>
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        @endif
    </aside>
</div>
@endsection

@push('scripts')
<script>
    const filterBtns = document.querySelectorAll('.order-filter-btn');
    const cards = document.querySelectorAll('.buyer-order-card');

    filterBtns.forEach((btn) => {
        btn.setAttribute('aria-pressed', btn.dataset.filter === 'all' ? 'true' : 'false');
        btn.addEventListener('click', () => {
            filterBtns.forEach((b) => {
                b.className = 'order-filter-btn pill-btn-glass px-4 py-2 text-[12.5px] font-semibold cursor-pointer';
                b.setAttribute('aria-pressed', 'false');
            });
            btn.className = 'order-filter-btn px-4 py-2 rounded-full text-[12.5px] font-bold bg-[#1B1E19] text-white cursor-pointer';
            btn.setAttribute('aria-pressed', 'true');

            const allowed = (btn.getAttribute('data-filter') || 'all').split(',');
            cards.forEach((card) => {
                const status = card.getAttribute('data-status');
                card.hidden = !(allowed.includes('all') || allowed.includes(status));
            });
        });
    });
</script>
@endpush
