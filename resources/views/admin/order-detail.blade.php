@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->code . ' — DuREN Admin')

@section('content')
@php
    $steps = [
        ['key' => 'waiting_payment', 'label' => 'Bayar', 'rank' => 1],
        ['key' => 'waiting_verification', 'label' => 'Verifikasi', 'rank' => 2],
        ['key' => 'waiting_shipping_fee', 'label' => 'Ongkir', 'rank' => 3],
        ['key' => 'processing', 'label' => 'Proses', 'rank' => 4],
        ['key' => 'shipped', 'label' => 'Kirim', 'rank' => 5],
        ['key' => 'completed', 'label' => 'Selesai', 'rank' => 6],
    ];
    $rankMap = [
        'waiting_price_approval' => 0,
        'waiting_payment' => 1,
        'payment_rejected' => 1,
        'waiting_verification' => 2,
        'waiting_shipping_fee' => 3,
        'processing' => 4,
        'shipped' => 5,
        'completed' => 6,
        'cancelled' => -1,
    ];
    $currentRank = $rankMap[$order->status] ?? 0;
    $proofUrl = $order->proof_url;
    $isProofPdf = $proofUrl && str_ends_with(strtolower((string) $order->proof_path), '.pdf');
@endphp

<div class="space-y-6">
    <div>
        <a href="{{ route('admin.orders') }}" class="pill-btn-glass h-10 px-4 text-[13px] inline-flex items-center gap-1.5 mb-4">
            <span class="material-symbols-outlined text-[17px]">arrow_back</span>
            <span>Kembali ke Pesanan</span>
        </a>

        <div class="flex flex-wrap items-center gap-3">
            <h1 class="text-[28px] sm:text-[32px] font-extrabold text-[#1B1E19] tracking-tight">Pesanan {{ $order->code }}</h1>
            <x-badge-status :type="$order->status" />
            <x-badge-status :type="$order->type" />
        </div>
        <p class="text-[13px] text-[#556052] mt-1">
            Dibuat {{ $order->created_at ? $order->created_at->format('d M Y, H:i') . ' WIB' : '-' }}
            @if($order->pay_deadline)
                • Batas bayar {{ $order->pay_deadline->format('H:i') }} WIB
            @endif
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- KOLOM KIRI (8 COLS) --}}
        <div class="lg:col-span-8 space-y-5">
            @if($order->status === 'waiting_price_approval' && $order->negotiation_status === 'pending')
                <section class="glass-card p-6 border-l-4 border-[#A8E832] space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-[#FFF3C9] flex items-center justify-center text-[#695212]">
                                <span class="material-symbols-outlined text-[20px]">handshake</span>
                            </div>
                            <div>
                                <h2 class="font-bold text-[17px] text-[#1B1E19]">Tawaran pembeli</h2>
                                <p class="text-[12.5px] text-[#556052]">Setujui agar pembeli bisa bayar lewat QRIS.</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 glass-card-inset p-4">
                        <div>
                            <span class="text-[11.5px] font-bold text-[#556052]">Harga Katalog Normal</span>
                            <p class="font-semibold text-[15px] text-[#556052] line-through">{{ numberToRupiah($order->orderItems->sum(fn ($i) => ($i->product->price ?? 0) * $i->quantity)) }}</p>
                        </div>
                        <div>
                            <span class="text-[11.5px] font-bold text-[#2C502E]">Harga yang Diajukan</span>
                            <p class="font-extrabold text-[20px] text-[#1B1E19]">{{ numberToRupiah($order->proposed_price ?? $order->total_price) }}</p>
                        </div>
                    </div>

                    @if($order->negotiation_note)
                        <p class="text-[13px] text-[#3E473B] glass-card-inset p-3">Catatan: "{{ $order->negotiation_note }}"</p>
                    @endif

                    <div class="flex flex-wrap gap-2.5">
                        <form method="POST" action="{{ route('admin.orders.nego.approve', $order->code) }}" class="inline">
                            @csrf
                            <button type="submit" class="pill-btn-dark h-10 px-5 text-[13px] inline-flex items-center gap-1.5 cursor-pointer">
                                <span class="material-symbols-outlined text-[17px]">check</span>
                                <span>Setujui Tawaran &amp; Buka QRIS</span>
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.orders.nego.reject', $order->code) }}" class="inline">
                            @csrf
                            <button type="submit" class="pill-btn-glass h-10 px-5 text-[13px] text-[#912018] inline-flex items-center gap-1.5 cursor-pointer">
                                <span class="material-symbols-outlined text-[17px]">close</span>
                                <span>Tolak Tawaran</span>
                            </button>
                        </form>
                    </div>
                </section>
            @endif

            {{-- Progress Tracker --}}
            <section class="glass-card p-6">
                <h2 class="font-bold text-[17px] text-[#1B1E19] mb-4">Status pesanan</h2>
                <div class="grid grid-cols-3 sm:grid-cols-6 gap-3 text-center">
                    @foreach($steps as $step)
                        <div class="flex flex-col items-center gap-1.5">
                            <div class="w-9 h-9 rounded-full flex items-center justify-center {{ $currentRank > $step['rank'] ? 'bg-[#2C502E] text-white' : ($currentRank === $step['rank'] ? 'bg-[#A8E832] text-[#1B1E19] font-bold ring-4 ring-[#DCEAD0]' : 'glass-card-inset text-[#556052]') }}">
                                {{ $step['rank'] }}
                            </div>
                            <span class="text-[11.5px] {{ $currentRank >= $step['rank'] ? 'font-bold text-[#1B1E19]' : 'text-[#556052]' }}">{{ $step['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Bukti Pembayaran & Verifikasi Manual --}}
            <section class="glass-card p-6 space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-bold text-[17px] text-[#1B1E19]">Bukti Pembayaran QRIS</h2>
                    <span class="px-3 py-1 rounded-full bg-[#DCEAD0] text-[#2C502E] text-[11.5px] font-bold">Cek Mutasi Secara Manual</span>
                </div>

                <div class="flex flex-col sm:flex-row gap-5 items-start">
                    <div class="w-full sm:w-[240px] h-[220px] shrink-0 glass-card-inset p-3 flex flex-col items-center justify-center overflow-hidden">
                        @if($proofUrl && !$isProofPdf)
                            <a href="{{ $proofUrl }}" target="_blank" class="w-full h-full flex items-center justify-center">
                                <img src="{{ $proofUrl }}" alt="Bukti transfer {{ $order->code }}" class="max-h-full max-w-full object-contain rounded-[12px]">
                            </a>
                        @elseif($isProofPdf)
                            <a href="{{ $proofUrl }}" target="_blank" class="flex flex-col items-center gap-2 text-[#2C502E] font-bold text-[13px]">
                                <span class="material-symbols-outlined text-[40px]">picture_as_pdf</span>
                                <span>Buka File PDF</span>
                            </a>
                        @else
                            <span class="material-symbols-outlined text-[36px] text-[#556052] mb-2">receipt_long</span>
                            <span class="text-[12.5px] font-semibold text-[#556052] text-center">
                                {{ $order->proof_upload_count > 0 ? basename((string) $order->proof_path) : 'Belum ada bukti diunggah' }}
                            </span>
                        @endif
                    </div>

                    <div class="flex-1 space-y-3 w-full">
                        <div class="glass-card-inset p-4">
                            <span class="text-[11.5px] font-bold text-[#556052] block">Total Tagihan Buah</span>
                            <span class="text-[22px] font-extrabold text-[#1B1E19]">{{ numberToRupiah($order->total_price) }}</span>
                        </div>
                        <div class="glass-card-inset p-4 space-y-1 text-[13px]">
                            <p><strong class="text-[#1B1E19]">Unggahan:</strong> {{ $order->proof_upload_count }} dari {{ \App\Models\Order::MAX_PROOF_UPLOADS }}x</p>
                            <p><strong class="text-[#1B1E19]">Pembaruan:</strong> {{ $order->verified_at ? 'Diverifikasi ' . $order->verified_at->format('d M Y, H:i') . ' WIB' : ($order->updated_at?->format('d M Y, H:i') . ' WIB') }}</p>
                        </div>
                    </div>
                </div>

                @if($order->status === 'waiting_verification')
                    <form method="POST" action="{{ route('admin.orders.verify', $order->code) }}" class="space-y-4 pt-4 border-t border-[#D7DDD0]">
                        @csrf
                        <div>
                            <label class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5" for="reject-reason">Alasan Penolakan (wajib jika menolak bukti)</label>
                            <textarea name="reject_reason" id="reject-reason" rows="2" maxlength="255" placeholder="Contoh: Nominal tidak sesuai atau foto buram..." class="glass-input w-full p-3 text-[13.5px]">{{ old('reject_reason') }}</textarea>
                        </div>
                        <div class="flex flex-wrap gap-2.5">
                            <button type="submit" name="action" value="accept" class="pill-btn-dark h-11 px-6 text-[13px] inline-flex items-center gap-1.5 cursor-pointer">
                                <span class="material-symbols-outlined text-[18px]">check</span>
                                <span>Terima Pembayaran</span>
                            </button>
                            <button type="submit" name="action" value="reject" class="pill-btn-glass h-11 px-5 text-[13px] text-[#912018] inline-flex items-center gap-1.5 cursor-pointer">
                                <span class="material-symbols-outlined text-[18px]">close</span>
                                <span>Tolak Bukti</span>
                            </button>
                        </div>
                    </form>
                @endif
            </section>

            {{-- Item Pesanan + Foto Studio --}}
            <section class="glass-card p-6 space-y-4">
                <h2 class="font-bold text-[17px] text-[#1B1E19]">Item Pesanan ({{ $order->orderItems->sum('quantity') }} Buah)</h2>
                <div class="space-y-3">
                    @foreach($order->orderItems as $item)
                        <div class="glass-card-inset p-3.5 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <img src="{{ $item->product ? $item->product->photo_url : asset('images/hero-durian.webp') }}" alt="{{ $item->product->name ?? 'Durian' }}" class="w-14 h-14 product-photo shrink-0">
                                <div class="min-w-0">
                                    <p class="font-bold text-[14.5px] text-[#1B1E19] truncate">{{ $item->product->name ?? 'Durian' }} ({{ $item->product?->formatted_weight ?? 'berat tidak tersedia' }}) × {{ $item->quantity }}</p>
                                    <p class="text-[12px] text-[#556052]">{{ numberToRupiah($item->price_at_purchase) }} / buah ({{ $item->product?->formatted_weight ?? 'berat tidak tersedia' }})</p>
                                </div>
                            </div>
                            <span class="font-extrabold text-[15px] text-[#1B1E19] shrink-0">{{ numberToRupiah($item->price_at_purchase * $item->quantity) }}</span>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        {{-- KOLOM KANAN (4 COLS): DATA PEMBELI & PENGIRIMAN --}}
        <aside class="lg:col-span-4 space-y-5">
            <section class="glass-card p-6 space-y-4">
                <h2 class="font-bold text-[17px] text-[#1B1E19]">Informasi Pembeli</h2>
                <div class="flex items-center gap-3">
                    <span aria-hidden="true" class="w-11 h-11 inline-flex items-center justify-center rounded-full bg-[#DCEAD0] text-[#2C502E] shrink-0">
                        <span class="material-symbols-outlined text-[18px]">person</span>
                    </span>
                    <div class="min-w-0">
                        <p class="font-bold text-[15px] text-[#1B1E19] truncate">{{ $order->user->name ?? 'Pembeli' }}</p>
                        <p class="text-[12.5px] font-mono text-[#556052]">{{ $order->user->phone ?? '-' }}</p>
                    </div>
                </div>
                <div class="pt-3 border-t border-[#D7DDD0]">
                    <span class="text-[11.5px] font-bold text-[#556052] block mb-1">Alamat Tujuan</span>
                    <p class="text-[13px] text-[#3E473B] leading-relaxed">{{ $order->shipping_address }}</p>
                </div>
            </section>

            <section class="glass-card p-6 space-y-4">
                <h2 class="font-bold text-[17px] text-[#1B1E19]">Ongkir &amp; Pengiriman</h2>

                @if($order->status === 'waiting_shipping_fee')
                    <p class="text-[13px] leading-relaxed text-[#556052]">Hubungi pembeli dan beri tahu nominal ongkir. Setelah pembayaran ongkir masuk, tandai lunas.</p>
                    @if($order->user?->phone)
                        <a href="https://wa.me/{{ normalizePhoneNumber($order->user->phone) }}?text={{ urlencode('Halo, saya admin DuREN. Pembayaran durian untuk pesanan ' . $order->code . ' sudah kami terima. Saya mau konfirmasi ongkos kirimnya.') }}"
                           target="_blank" rel="noopener noreferrer"
                           class="pill-btn-glass flex h-11 w-full items-center justify-center gap-1.5 text-[13px]">
                            <span aria-hidden="true" class="material-symbols-outlined text-[18px]">chat</span>
                            Hubungi pembeli lewat WhatsApp
                        </a>
                    @endif
                    <form method="POST" action="{{ route('admin.orders.shipping-fee', $order->code) }}">
                        @csrf
                        <button type="submit" class="pill-btn-lime w-full h-11 text-[13px] flex items-center justify-center gap-1.5 cursor-pointer">
                            <span class="material-symbols-outlined text-[18px]">payments</span>
                            <span>Tandai Ongkir Lunas</span>
                        </button>
                    </form>
                @elseif($order->shipping_fee_paid_at)
                    <div class="p-3 rounded-[14px] bg-[#DCEAD0] text-[#2C502E] text-[12.5px] font-bold flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">check_circle</span>
                        <span>Ongkir Lunas ({{ $order->shipping_fee_paid_at->format('d M Y, H:i') }} WIB)</span>
                    </div>
                @else
                    <p class="text-[12px] text-[#556052]">Ongkir bisa dikonfirmasi setelah pembayaran durian diterima.</p>
                @endif

                @if(in_array($order->status, [\App\Models\Order::STATUS_PROCESSING, \App\Models\Order::STATUS_SHIPPED], true))
                    <form method="POST" action="{{ route('admin.orders.shipping', $order->code) }}" class="space-y-3 pt-2 border-t border-[#D7DDD0]">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-[12px] font-bold text-[#3E473B] mb-1" for="courier-name">Nama Kurir</label>
                            <input id="courier-name" name="courier_name" type="text" value="{{ old('courier_name', $order->courier_name) }}" placeholder="Lalamove, GoSend, Paxel..." required class="glass-input w-full h-10 px-3 text-[13px]">
                        </div>
                        <div>
                            <label class="block text-[12px] font-bold text-[#3E473B] mb-1" for="tracking-num">Nomor Resi / Pelacakan</label>
                            <input id="tracking-num" name="tracking_number" type="text" value="{{ old('tracking_number', $order->tracking_number) }}" placeholder="Masukkan resi..." required class="glass-input w-full h-10 px-3 text-[13px]">
                        </div>
                        <button type="submit" class="pill-btn-dark w-full h-11 text-[13px] cursor-pointer">Simpan &amp; Kirim Pesanan</button>
                    </form>
                @elseif($order->courier_name || $order->tracking_number)
                    <div class="glass-card-inset p-3.5 text-[12.5px] space-y-1">
                        <p><strong>Kurir:</strong> {{ $order->courier_name }}</p>
                        <p><strong>Resi:</strong> <span class="font-mono font-bold">{{ $order->tracking_number }}</span></p>
                    </div>
                @endif

                @if(!in_array($order->status, [\App\Models\Order::STATUS_SHIPPED, \App\Models\Order::STATUS_COMPLETED, \App\Models\Order::STATUS_CANCELLED], true))
                    <form method="POST" action="{{ route('admin.orders.cancel', $order->code) }}" data-confirm="Batalkan pesanan {{ $order->code }} dan kembalikan stok ready?" class="pt-3 border-t border-[#D7DDD0]">
                        @csrf
                        <button type="submit" class="w-full h-10 rounded-full bg-[#FEE4E2] hover:bg-[#FECDCA] text-[#912018] text-[12.5px] font-bold flex items-center justify-center gap-1.5 cursor-pointer transition-colors">
                            <span aria-hidden="true" class="material-symbols-outlined text-[17px]">cancel</span>
                            <span>Batalkan Pesanan</span>
                        </button>
                    </form>
                @endif
            </section>
        </aside>
    </div>
</div>
@endsection
