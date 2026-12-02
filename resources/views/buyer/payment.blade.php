@extends('layouts.app')

@section('title', 'Pembayaran QRIS ' . $order->code . ' — DuREN')

@section('content')
@php
    $payDeadlineMinutes = \App\Models\Order::PAY_DEADLINE_MINUTES;
    $maxUploads = \App\Models\Order::MAX_PROOF_UPLOADS;
    $hasCustomQris = $setting && $setting->qris_image_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($setting->qris_image_path);
    $canUpload = in_array($order->status, [\App\Models\Order::STATUS_WAITING_PAYMENT, 'payment_rejected'], true)
        && $order->proof_upload_count < $maxUploads;
    $waAdmin = $setting->admin_whatsapp ?: ($waAdminSistem ?? config('duren.wa_admin'));
@endphp

<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <a href="{{ route('buyer.orders.show', $order->code) }}" class="pill-btn-glass h-10 px-4 text-[13px] inline-flex items-center gap-1.5">
        <span class="material-symbols-outlined text-[17px]">arrow_back</span>
        <span>Detail Pesanan</span>
    </a>

    @if($order->pay_deadline)
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#DCEAD0] border border-white text-[#2C502E] text-[12.5px] font-bold">
            <span class="w-2 h-2 rounded-full bg-[#2C502E] animate-pulse"></span>
            <span>Menunggu Pembayaran •</span>
            <span id="countdown-timer" class="font-mono font-extrabold text-[#1B1E19]">--:--</span>
        </div>
    @endif
</div>

<div class="mb-6">
    <h1 class="text-[28px] sm:text-[34px] font-extrabold text-[#1B1E19] tracking-tight">Selesaikan Pembayaran</h1>
    <p class="text-[14px] text-[#556052] mt-1">Pindai kode QRIS di bawah lalu unggah bukti transfer sebelum {{ $order->pay_deadline?->format('H:i') }} WIB.</p>
</div>

@if($order->status === 'payment_rejected' && $order->reject_reason)
    <div role="alert" class="mb-6 p-4 rounded-[20px] bg-[#FEE4E2]/90 border border-white text-[#912018] flex items-start gap-3 text-[13.5px]">
        <span class="material-symbols-outlined text-[#B42318] text-[22px] shrink-0">warning</span>
        <div>
            <p class="font-bold">Bukti Pembayaran Sebelumnya Ditolak</p>
            <p class="mt-0.5">{{ $order->reject_reason }}. Silakan unggah ulang bukti yang valid.</p>
        </div>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    {{-- KIRI (7 COLS): QRIS + INSTRUKSI + BANNER VERIFIKASI HIJAU --}}
    <div class="lg:col-span-7 glass-card p-6 space-y-5">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-[18px] text-[#1B1E19]">Pembayaran QRIS Resmi</h2>
            <span class="px-3 py-1 rounded-full bg-[#1B1E19] text-white text-[11.5px] font-bold">{{ $order->code }}</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 items-center">
            <div class="glass-card-inset p-5 flex flex-col items-center justify-center">
                <div class="w-[190px] h-[190px] bg-white rounded-[16px] p-2.5 flex items-center justify-center border border-[#D7DDD0]">
                    @if($hasCustomQris)
                        <img src="{{ asset('storage/' . $setting->qris_image_path) }}" alt="Kode QRIS Resmi DuREN" class="w-full h-full object-contain rounded-[10px]">
                    @else
                        <svg class="w-[155px] h-[155px] text-[#1B1E19]" fill="currentColor" viewBox="0 0 100 100" aria-hidden="true">
                            <rect fill="none" height="28" rx="4" stroke="currentColor" stroke-width="6" width="28" x="2" y="2"></rect>
                            <rect fill="currentColor" height="14" rx="2" width="14" x="9" y="9"></rect>
                            <rect fill="none" height="28" rx="4" stroke="currentColor" stroke-width="6" width="28" x="70" y="2"></rect>
                            <rect fill="currentColor" height="14" rx="2" width="14" x="77" y="9"></rect>
                            <rect fill="none" height="28" rx="4" stroke="currentColor" stroke-width="6" width="28" x="2" y="70"></rect>
                            <rect fill="currentColor" height="14" rx="2" width="14" x="9" y="77"></rect>
                            <rect height="10" rx="1" width="10" x="42" y="10"></rect>
                            <rect height="14" rx="1" width="14" x="43" y="43"></rect>
                            <rect height="10" rx="1" width="12" x="72" y="45"></rect>
                            <rect height="12" rx="1" width="14" x="44" y="76"></rect>
                            <rect height="14" rx="1" width="14" x="74" y="74"></rect>
                        </svg>
                    @endif
                </div>
                <span class="mt-2.5 text-[12px] font-bold text-[#1B1E19]">QRIS {{ $namaSistem ?? 'DuREN' }} Official</span>
            </div>

            <div class="space-y-3">
                <div class="glass-card-inset p-4">
                    <span class="text-[11.5px] font-bold text-[#2C502E] block">Total Nominal Transfer</span>
                    <span class="text-[26px] font-extrabold text-[#1B1E19] block mt-0.5">{{ numberToRupiah($order->total_price) }}</span>
                </div>
                <div class="space-y-2 text-[12.5px] text-[#3E473B]">
                    <p class="flex items-center gap-2"><span class="w-5 h-5 rounded-full bg-[#DCEAD0] text-[#2C502E] font-bold text-[11px] flex items-center justify-center shrink-0">1</span><span>Scan QRIS melalui m-Banking / e-Wallet</span></p>
                    <p class="flex items-center gap-2"><span class="w-5 h-5 rounded-full bg-[#DCEAD0] text-[#2C502E] font-bold text-[11px] flex items-center justify-center shrink-0">2</span><span>Transfer persis {{ numberToRupiah($order->total_price) }}</span></p>
                    <p class="flex items-center gap-2"><span class="w-5 h-5 rounded-full bg-[#DCEAD0] text-[#2C502E] font-bold text-[11px] flex items-center justify-center shrink-0">3</span><span>Unggah bukti di panel sebelah</span></p>
                </div>
            </div>
        </div>

        @if($order->pay_deadline)
            <div class="w-full h-2 rounded-full bg-white/80 border border-[#D7DDD0] overflow-hidden">
                <div id="countdown-bar" class="h-full bg-[#2C502E] rounded-full transition-all duration-500" style="width: 100%;"></div>
            </div>
        @endif

        <div class="glass-forest p-4 flex items-start gap-3">
            <span class="material-symbols-outlined text-[#A8E832] text-[20px] shrink-0 mt-0.5">verified_user</span>
            <p class="text-[12.5px] text-[#DCEAD0] leading-relaxed">
                Admin akan mengecek kesesuaian nominal pada bukti transfer lalu menghubungi nomor WhatsApp Anda untuk konfirmasi kurir pengantaran.
            </p>
        </div>
    </div>

    {{-- KANAN (5 COLS): FORM UNGGAH BUKTI BAYAR --}}
    <div class="lg:col-span-5 glass-card p-6">
        <form action="{{ route('buyer.payment.upload', $order->code) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <div class="flex items-center justify-between">
                <h2 class="font-bold text-[18px] text-[#1B1E19]">Unggah Bukti Bayar</h2>
                <span class="text-[12px] font-bold text-[#2C502E] bg-[#DCEAD0] px-3 py-1 rounded-full">{{ $order->proof_upload_count }} / {{ $maxUploads }}x</span>
            </div>

            @if($errors->any())
                <div class="p-3 rounded-[14px] bg-[#FEE4E2] text-[#912018] text-[12.5px] font-semibold">
                    {{ $errors->first() }}
                </div>
            @endif

            <label for="proofInput" class="block border-2 border-dashed border-[#8EAF7E] bg-white/75 rounded-[20px] p-7 text-center cursor-pointer hover:bg-white transition-colors">
                <div class="w-12 h-12 rounded-full bg-[#DCEAD0] text-[#2C502E] flex items-center justify-center mx-auto mb-3">
                    <span class="material-symbols-outlined text-[24px]">upload_file</span>
                </div>
                <span id="proofFileName" class="text-[13.5px] font-bold text-[#1B1E19] block">Pilih foto atau PDF bukti transfer</span>
                <span class="text-[11.5px] text-[#556052] block mt-1">JPG, PNG, WebP, atau PDF maks. 2 MB</span>
                <input id="proofInput" type="file" name="proof" accept=".jpg,.jpeg,.png,.webp,.pdf" class="sr-only" {{ $canUpload ? 'required' : 'disabled' }}>
            </label>

            @if($canUpload)
                <button type="submit" class="pill-btn-dark w-full h-[50px] text-[14px] flex items-center justify-center gap-2 cursor-pointer">
                    <span>Konfirmasi Sudah Bayar</span>
                    <span class="material-symbols-outlined text-[18px]">send</span>
                </button>
            @else
                <a href="https://wa.me/{{ $waAdmin }}?text={{ urlencode('Halo Admin DuREN, saya butuh bantuan untuk pembayaran pesanan ' . $order->code) }}" target="_blank"
                   class="pill-btn-glass w-full h-[48px] text-[13.5px] text-[#2C502E] flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">chat</span>
                    <span>Hubungi Admin WhatsApp</span>
                </a>
            @endif

            <a href="{{ route('buyer.orders') }}" class="block text-center text-[13px] font-bold text-[#556052] hover:text-[#1B1E19]">
                Lihat Riwayat Pesanan
            </a>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const proofInput = document.getElementById('proofInput');
    const proofFileName = document.getElementById('proofFileName');
    if (proofInput && proofFileName) {
        proofInput.addEventListener('change', () => {
            if (proofInput.files && proofInput.files[0]) {
                proofFileName.textContent = 'Terpilih: ' + proofInput.files[0].name;
            }
        });
    }

    @if($order->pay_deadline)
    const deadlineMs = new Date(@json($order->pay_deadline->toIso8601String())).getTime();
    const totalWindowSec = {{ $payDeadlineMinutes * 60 }};
    const timerEl = document.getElementById('countdown-timer');
    const barEl = document.getElementById('countdown-bar');

    function tickPaymentTimer() {
        const remainingSec = Math.max(0, Math.floor((deadlineMs - Date.now()) / 1000));
        const mins = Math.floor(remainingSec / 60);
        const secs = remainingSec % 60;
        const pad = (n) => String(n).padStart(2, '0');
        if (timerEl) timerEl.textContent = `${pad(mins)}:${pad(secs)}`;
        if (barEl) {
            const pct = Math.max(0, Math.min(100, Math.round((remainingSec / totalWindowSec) * 100)));
            barEl.style.width = pct + '%';
        }
    }
    tickPaymentTimer();
    setInterval(tickPaymentTimer, 1000);
    @endif
</script>
@endpush
