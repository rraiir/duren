@extends('layouts.app')

@php
    $displayCode = $order->code;
    $orderStatus = $order->status;
    $orderType = $order->type;
    $orderTotal = $order->total_price;
    $orderCreatedAt = $order->created_at ? $order->created_at->format('d M Y, H:i') . ' WIB' : '-';
    $hasReview = (bool) $order->review;

    $steps = [
        ['label' => 'Bayar', 'icon' => 'payments', 'done' => in_array($orderStatus, ['waiting_verification', 'waiting_shipping_fee', 'processing', 'shipped', 'completed']), 'active' => $orderStatus === 'waiting_payment'],
        ['label' => 'Verifikasi', 'icon' => 'fact_check', 'done' => in_array($orderStatus, ['waiting_shipping_fee', 'processing', 'shipped', 'completed']), 'active' => $orderStatus === 'waiting_verification'],
        ['label' => 'Ongkir', 'icon' => 'request_quote', 'done' => in_array($orderStatus, ['processing', 'shipped', 'completed']), 'active' => $orderStatus === 'waiting_shipping_fee'],
        ['label' => 'Proses', 'icon' => 'inventory_2', 'done' => in_array($orderStatus, ['shipped', 'completed']), 'active' => $orderStatus === 'processing'],
        ['label' => 'Kirim', 'icon' => 'local_shipping', 'done' => $orderStatus === 'completed', 'active' => $orderStatus === 'shipped'],
        ['label' => 'Selesai', 'icon' => 'check_circle', 'done' => $orderStatus === 'completed', 'active' => false],
    ];
@endphp

@section('title', 'Detail Pesanan ' . $displayCode . ' — DuREN')

@section('content')
<div class="mb-5">
    <a href="{{ url('/pesanan-saya') }}" class="pill-btn-glass h-10 px-4 text-[13px] inline-flex items-center gap-1.5">
        <span class="material-symbols-outlined text-[17px]">arrow_back</span>
        <span>Kembali ke Riwayat</span>
    </a>
</div>

<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="text-[28px] sm:text-[34px] font-extrabold text-[#1B1E19] tracking-tight">{{ $displayCode }}</h1>
            <x-badge-status :type="$orderStatus" />
        </div>
        <p class="text-[13px] text-[#556052] mt-1">
            {{ $orderType === 'preorder' ? 'Pre-Order' : 'Ready Stock' }} • Dibuat {{ $orderCreatedAt }}
        </p>
    </div>
</div>

@if ($orderStatus === 'payment_rejected' && $order->reject_reason)
    <div role="alert" class="mb-6 p-4 rounded-[20px] bg-[#FEE4E2]/90 border border-white text-[#912018] flex items-start gap-3 text-[13.5px]">
        <span class="material-symbols-outlined text-[#B42318] text-[22px] shrink-0">warning</span>
        <div>
            <p class="font-bold">Bukti bayar ditolak</p>
            <p>{{ $order->reject_reason }}. Unggah bukti bayar yang baru.</p>
        </div>
    </div>
@endif

@if ($orderStatus === 'waiting_price_approval' || ($order->negotiation_status === 'pending'))
    <div class="mb-6 p-5 rounded-[22px] bg-[#FFF3C9]/90 border border-white flex items-start gap-3.5 text-[#5C4A12]">
        <span class="material-symbols-outlined text-[#695212] text-[24px] shrink-0 mt-0.5">hourglass_top</span>
        <div class="text-[13.5px] leading-relaxed">
            <p class="font-bold text-[#1B1E19]">Tawaran menunggu persetujuan</p>
            <p class="mt-0.5">Bayar <strong>{{ numberToRupiah($orderTotal) }}</strong> lewat QRIS setelah admin menyetujui tawaran.</p>
        </div>
    </div>
@endif

@if ($orderStatus === 'waiting_shipping_fee')
    <section aria-label="Langkah berikutnya" class="mb-6 flex items-start gap-3 rounded-[20px] border border-white bg-[#DCEAD0]/80 p-4 text-[13.5px] leading-relaxed text-[#2C502E]">
        <span aria-hidden="true" class="material-symbols-outlined mt-0.5 shrink-0">chat</span>
        <div>
            <p class="font-bold">Pembayaran durian sudah diterima</p>
            <p>Admin akan menghubungi Anda lewat WhatsApp untuk memberi tahu nominal ongkir. Bayar ongkir setelah mendapat kabar dari admin.</p>
        </div>
    </section>
@endif

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    {{-- KIRI (8 COLS) --}}
    <div class="lg:col-span-8 space-y-5">
        {{-- Tracker Alur Status --}}
        <div class="glass-card p-6">
            <h2 class="font-bold text-[17px] text-[#1B1E19] mb-5">Status pesanan</h2>
            <div class="grid grid-cols-3 sm:grid-cols-6 gap-3 text-center">
                @foreach($steps as $s)
                    <div class="flex flex-col items-center gap-1.5">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $s['done'] ? 'bg-[#2C502E] text-white' : ($s['active'] ? 'bg-[#A8E832] text-[#1B1E19] ring-4 ring-[#DCEAD0]' : 'glass-card-inset text-[#556052]') }}">
                            <span class="material-symbols-outlined text-[18px]">{{ $s['icon'] }}</span>
                        </div>
                        <span class="text-[11.5px] {{ $s['active'] || $s['done'] ? 'font-bold text-[#1B1E19]' : 'font-medium text-[#556052]' }}">{{ $s['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Item Pesanan dengan Foto Studio Asli --}}
        <div class="glass-card p-6">
            <h2 class="font-bold text-[17px] text-[#1B1E19] mb-4">Item Pesanan</h2>
            <div class="space-y-3">
                @forelse ($order->orderItems as $item)
                    <div class="glass-card-inset p-3.5 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <img src="{{ $item->product ? $item->product->photo_url : asset('images/hero-durian.webp') }}" alt="{{ $item->product->name ?? 'Durian' }}"
                                 class="w-14 h-14 product-photo shrink-0">
                            <div class="min-w-0">
                                <p class="font-bold text-[14.5px] text-[#1B1E19] truncate">{{ $item->product->name ?? 'Durian' }} ({{ $item->product?->formatted_weight ?? 'berat tidak tersedia' }}) × {{ $item->quantity }}</p>
                                <p class="text-[12px] text-[#556052]">Berat timbang {{ $item->product?->formatted_weight ?? '—' }}</p>
                            </div>
                        </div>
                        <span class="font-extrabold text-[15.5px] text-[#1B1E19] shrink-0">{{ numberToRupiah($item->price_at_purchase * $item->quantity) }}</span>
                    </div>
                @empty
                    <p class="text-[13.5px] text-[#556052]">Belum ada barang di pesanan ini.</p>
                @endforelse
            </div>
        </div>

        {{-- Info Kurir & Resi --}}
        <div class="glass-card p-6">
            <h2 class="font-bold text-[17px] text-[#1B1E19] mb-4">Info Pengiriman</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="glass-card-inset p-4">
                    <span class="text-[11.5px] font-bold text-[#556052] block">Kurir Pengiriman</span>
                    <span class="font-bold text-[14.5px] text-[#1B1E19] mt-0.5 block">{{ $order->courier_name ?? 'Belum ditentukan' }}</span>
                </div>
                <div class="glass-card-inset p-4 flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <span class="text-[11.5px] font-bold text-[#556052] block">Nomor Resi</span>
                        <span class="font-mono font-bold text-[14px] text-[#1B1E19] mt-0.5 block truncate">{{ $order->tracking_number ?? 'Belum tersedia' }}</span>
                    </div>
                    @if($order->tracking_number)
                        <button type="button" data-copy="{{ $order->tracking_number }}" aria-label="Salin nomor resi {{ $order->tracking_number }}"
                                class="pill-btn-glass px-3 py-1 text-[11.5px] shrink-0 cursor-pointer">
                            Salin
                        </button>
                    @endif
                </div>
            </div>
        </div>

        {{-- Ulasan Buah --}}
        @if ($orderStatus === 'completed' || $hasReview)
            <div class="glass-card p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-[17px] text-[#1B1E19]">Ulasan durian</h2>
                    <span class="px-3 py-1 rounded-full bg-[#DCEAD0] text-[#2C502E] text-[11.5px] font-bold">
                        {{ $hasReview ? 'Sudah Diulas' : 'Tulis Ulasan' }}
                    </span>
                </div>

                @if ($hasReview)
                    <div class="glass-card-inset p-4 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="font-extrabold text-[14px] text-[#1B1E19]">★ {{ $order->review->rating }}.0</span>
                            <span class="text-[12px] text-[#556052]">{{ $order->review->created_at->format('d M Y') }}</span>
                        </div>
                        <p class="text-[13.5px] text-[#3E473B] italic">"{{ $order->review->comment }}"</p>
                    </div>
                @else
                    <form action="{{ route('buyer.review.store', $displayCode) }}" method="POST" class="space-y-4">
                        @csrf
                        <fieldset>
                            <legend class="block text-[13px] font-bold text-[#1B1E19] mb-2">Nilai durian</legend>
                            <div class="flex items-center gap-2" id="star-rating-container">
                                @for ($i = 1; $i <= 5; $i++)
                                    <button type="button" class="star-btn text-[#D4A017] hover:scale-110 transition-transform cursor-pointer" data-val="{{ $i }}" aria-label="Beri {{ $i }} bintang" aria-pressed="{{ $i === 5 ? 'true' : 'false' }}">
                                        <span aria-hidden="true" class="material-symbols-outlined text-[30px] star-icon" style="font-variation-settings:'FILL' 1">star</span>
                                    </button>
                                @endfor
                                <span class="text-[13.5px] font-bold text-[#1B1E19] ml-2" id="rating-label">5.0 (Sangat Puas)</span>
                            </div>
                            <input type="hidden" name="rating" id="rating-input" value="5">
                        </fieldset>

                        <div>
                            <label for="reviewCommentInput" class="block text-[13px] font-bold text-[#1B1E19] mb-1">Testimoni Anda</label>
                            <textarea id="reviewCommentInput" name="comment" rows="3" required placeholder="Ceritakan rasa, ketebalan daging, dan pengiriman..." class="glass-input w-full p-3 text-[13.5px]">{{ old('comment') }}</textarea>
                        </div>

                        <button type="submit" class="pill-btn-dark h-11 px-6 text-[13px] inline-flex items-center gap-2 cursor-pointer">
                            <span aria-hidden="true" class="material-symbols-outlined text-[17px]">send</span>
                            <span>Kirim Ulasan Buah</span>
                        </button>
                    </form>
                @endif
            </div>
        @endif
    </div>

    {{-- KANAN (4 COLS) --}}
    <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-28">
        <div class="glass-card p-6 space-y-4">
            <h2 class="font-bold text-[17px] text-[#1B1E19]">Rincian Tagihan</h2>
            <div class="space-y-2.5 text-[13.5px] pb-4 border-b border-[#D7DDD0]">
                <div class="flex items-center justify-between">
                    <span class="text-[#556052]">Total Tagihan Buah</span>
                    <span class="font-extrabold text-[18px] text-[#1B1E19]">{{ numberToRupiah($orderTotal) }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[#556052]">Ongkos Kirim</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#DCEAD0] text-[#2C502E] text-[11px] font-bold">
                        @if ($order->shipping_fee_paid_at)
                            Lunas
                        @elseif ($orderStatus === 'waiting_shipping_fee')
                            Menunggu info dari admin
                        @else
                            Belum ditagihkan
                        @endif
                    </span>
                </div>
            </div>

            <div class="space-y-2.5">
                @if (in_array($orderStatus, ['waiting_payment', 'payment_rejected'], true))
                    <a href="{{ route('buyer.payment', $displayCode) }}" class="pill-btn-dark w-full h-11 text-[13px] flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">qr_code_2</span>
                        <span>{{ $orderStatus === 'payment_rejected' ? 'Unggah Ulang Bukti QRIS' : 'Bayar Sekarang via QRIS' }}</span>
                    </a>
                @elseif ($orderStatus === 'shipped')
                    <form method="POST" action="{{ route('buyer.orders.complete', $displayCode) }}">
                        @csrf
                        <button type="submit" class="pill-btn-dark w-full h-11 text-[13px] flex items-center justify-center cursor-pointer">
                            Konfirmasi Pesanan Diterima
                        </button>
                    </form>
                @endif

                <a href="https://wa.me/{{ $waAdminSistem ?? '62881081111833' }}?text={{ urlencode('Halo Admin DuREN, saya menanyakan pesanan ' . $displayCode) }}" target="_blank"
                   class="pill-btn-glass w-full h-11 text-[13px] text-[#2C502E] flex items-center justify-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]">chat</span>
                    <span>{{ $orderStatus === 'waiting_shipping_fee' ? 'Tanya ongkir lewat WhatsApp' : 'Hubungi admin lewat WhatsApp' }}</span>
                </a>

                @if($proofUrl = $order->proof_url)
                    <a href="{{ $proofUrl }}" class="block text-center text-sm font-semibold text-[#2C502E]">Lihat bukti bayar</a>
                @endif
            </div>
        </div>

        <div class="glass-card p-6">
            <h2 class="font-bold text-[16px] text-[#1B1E19] mb-2">Alamat Pengiriman</h2>
            <p class="text-[13px] text-[#3E473B] leading-relaxed">{{ $order->shipping_address ?: 'Belum ada rincian alamat.' }}</p>
        </div>
    </aside>
</div>
@endsection

@push('scripts')
<script>
    const ratingLabels = {
        1: '1.0 (Kecewa)',
        2: '2.0 (Kurang Puas)',
        3: '3.0 (Cukup Baik)',
        4: '4.0 (Puas & Lezat)',
        5: '5.0 (Sangat Puas)'
    };

    document.querySelectorAll('.star-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const val = Number(btn.dataset.val);
            document.getElementById('rating-input').value = val;
            document.getElementById('rating-label').textContent = ratingLabels[val] || val + '.0';
            document.querySelectorAll('.star-btn').forEach((star, idx) => {
                star.setAttribute('aria-pressed', String(idx + 1 === val));
                const icon = star.querySelector('.star-icon');
                if (icon) icon.style.color = idx < val ? '#D4A017' : '#D7DDD0';
            });
        });
    });
</script>
@endpush
