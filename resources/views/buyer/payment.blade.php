@extends('layouts.app')

@section('title', 'Pembayaran QRIS ' . $order->code . ' - DuREN')

@section('content')
@php
    $payDeadlineMinutes = \App\Models\Order::PAY_DEADLINE_MINUTES;
    $maxUploads = \App\Models\Order::MAX_PROOF_UPLOADS;
    $hasCustomQris = $setting && $setting->qris_image_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($setting->qris_image_path);
    $canUpload = in_array($order->status, [\App\Models\Order::STATUS_WAITING_PAYMENT, 'payment_rejected'], true)
        && $order->proof_upload_count < $maxUploads;
    $waAdmin = $setting->admin_whatsapp ?: ($waAdminSistem ?? config('duren.wa_admin'));
@endphp

<div class="flex flex-col mb-8">
    <div class="mb-3">
        <a class="inline-flex items-center gap-1.5 text-[14px] font-medium text-[#7A6420] hover:underline" href="{{ route('buyer.orders.show', $order->code) }}">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            <span>Kembali ke Detail Pesanan</span>
        </a>
    </div>
    <div class="flex items-center gap-3 flex-wrap">
        <h1 class="text-[40px] leading-[56px] font-bold text-[#1F261D] tracking-[-0.02em]">Pembayaran</h1>
        <x-badge-status :type="$order->status" />
    </div>
    <p class="text-[16px] text-[#6B7366]">Pesanan {{ $order->code }}</p>
</div>

@if($order->status === 'payment_rejected' && $order->reject_reason)
    <div class="mb-6 p-4 rounded-[14px] bg-[#FBDDC6] border border-[#EFC3A3] text-[#8C4A1A] flex items-start gap-3">
        <span class="material-symbols-outlined text-[22px] text-[#BA1A1A] shrink-0 mt-0.5">warning</span>
        <div class="text-[14px]">
            <strong class="block mb-0.5">Bukti Pembayaran Sebelumnya Ditolak</strong>
            <span>Alasan Admin: {{ $order->reject_reason }}. Silakan unggah ulang bukti transfer yang valid.</span>
        </div>
    </div>
@endif

@if($order->pay_deadline)
    <div class="w-full rounded-[20px] bg-white p-6 shadow-[0_8px_24px_rgba(40,52,30,0.06)] border border-[#E4E9DA] flex flex-col gap-4 mb-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-2">
            <div class="flex flex-col">
                <span class="text-[18px] font-semibold text-[#1F261D]">Sisa Waktu Bayar</span>
                <span class="text-[36px] font-bold text-[#1F261D] tracking-tight font-mono" id="countdown-timer">--:--</span>
            </div>
            <div class="flex items-center gap-2 text-[#6B7366] text-[14px]">
                <span class="material-symbols-outlined text-[18px] text-[#4E6B43]">schedule</span>
                <span>Batas waktu {{ $payDeadlineMinutes }} menit (hingga {{ $order->pay_deadline->format('H:i') }} WIB).</span>
            </div>
        </div>
        <div class="w-full h-2 rounded-full bg-[#F1F5E8] overflow-hidden">
            <div id="countdown-bar" class="h-full bg-[#F2D98A] rounded-full transition-all duration-500 ease-out" style="width: 100%;"></div>
        </div>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
    <div class="rounded-[20px] bg-white p-6 shadow-[0_8px_24px_rgba(40,52,30,0.06)] border border-[#E4E9DA] flex flex-col justify-between gap-6">
        <div class="flex flex-col gap-5">
            <h2 class="text-[20px] font-semibold text-[#1F261D]">Bayar dengan QRIS</h2>

            <div class="flex flex-col items-center justify-center p-6 bg-[#F8FAF2] rounded-[16px] border border-[#E4E9DA]">
                <div class="relative w-[240px] h-[240px] bg-white rounded-[14px] p-3 flex flex-col items-center justify-center border border-[#E4E9DA] shadow-sm">
                    @if($hasCustomQris)
                        <img src="{{ asset('storage/' . $setting->qris_image_path) }}" alt="Kode QRIS Resmi DuREN" class="w-full h-full object-contain rounded-[10px]">
                    @else
                        <svg class="w-[180px] h-[180px] text-[#1F261D]" fill="currentColor" viewBox="0 0 100 100" aria-hidden="true">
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
                        <div class="mt-2 inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[#E8F3E1] border border-[#CFE6C5]">
                            <span class="material-symbols-outlined text-[13px] text-[#4E6B43]">qr_code_2</span>
                            <span class="text-[12px] font-semibold text-[#1F3318]">QRIS DuREN</span>
                        </div>
                    @endif
                </div>
                <span class="mt-3 text-[13px] text-[#6B7366] text-center">Scan dengan aplikasi e-wallet atau mobile banking apa pun.</span>
            </div>

            <div class="p-4 rounded-[14px] bg-[#F8FAF2] border border-[#E4E9DA] flex items-center justify-between">
                <div class="flex flex-col">
                    <span class="text-[13px] text-[#6B7366]">Total tagihan</span>
                    <span class="text-[32px] font-bold text-[#1F261D] tracking-tight">{{ numberToRupiah($order->total_price) }}</span>
                </div>
            </div>
        </div>

        <div class="pt-4 border-t border-[#E4E9DA] flex flex-col gap-2">
            <span class="text-[14px] font-semibold text-[#4A5246]">Petunjuk Pembayaran:</span>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-[13px]">
                <div class="flex items-center gap-2 p-1">
                    <div class="w-6 h-6 rounded-full bg-[#E8F3E1] text-[#1F3318] flex items-center justify-center font-bold shrink-0">1</div>
                    <span class="text-[#1F261D]">Scan kode QRIS</span>
                </div>
                <div class="flex items-center gap-2 p-1">
                    <div class="w-6 h-6 rounded-full bg-[#E8F3E1] text-[#1F3318] flex items-center justify-center font-bold shrink-0">2</div>
                    <span class="text-[#1F261D]">Bayar sesuai nominal</span>
                </div>
                <div class="flex items-center gap-2 p-1">
                    <div class="w-6 h-6 rounded-full bg-[#E8F3E1] text-[#1F3318] flex items-center justify-center font-bold shrink-0">3</div>
                    <span class="text-[#1F261D]">Unggah bukti transfer</span>
                </div>
            </div>
        </div>
    </div>

    <div class="rounded-[20px] bg-white p-6 shadow-[0_8px_24px_rgba(40,52,30,0.06)] border border-[#E4E9DA] flex flex-col justify-between gap-6">
        <form action="{{ route('buyer.payment.upload', $order->code) }}" method="POST" enctype="multipart/form-data" class="flex flex-col justify-between gap-6 flex-1">
            @csrf
            <div class="flex flex-col gap-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-[20px] font-semibold text-[#1F261D]">Unggah Bukti Bayar</h2>
                    <span class="text-[13px] text-[#6B7366] font-medium">Unggahan {{ $order->proof_upload_count }} dari {{ $maxUploads }}</span>
                </div>

                @if($errors->any())
                    <div class="p-3 rounded-[12px] bg-[#FBDDC6] text-[#8C4A1A] text-[13px]">
                        {{ $errors->first() }}
                    </div>
                @endif

                <label for="proofInput" class="border-2 border-dashed border-[#B7D7A8] bg-[#F8FAF2] rounded-[16px] p-8 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-[#F1F5E8] transition-colors group">
                    <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center mb-3 shadow-sm group-hover:scale-105 transition-transform">
                        <span class="material-symbols-outlined text-[24px] text-[#4E6B43]">upload_file</span>
                    </div>
                    <span id="proofFileName" class="text-[14px] font-semibold text-[#1F261D]">Pilih foto atau screenshot bukti transfer</span>
                    <span class="text-[12px] text-[#6B7366] mt-1">Format JPG, PNG, WebP, atau PDF, maksimal 2 MB</span>
                    <input id="proofInput" type="file" name="proof" accept=".jpg,.jpeg,.png,.webp,.pdf" class="sr-only" {{ $canUpload ? 'required' : 'disabled' }}>
                </label>

                <div class="p-4 rounded-[14px] bg-[#FAF1CE] border border-[#ECDDA1] flex items-start gap-3">
                    <span class="material-symbols-outlined text-[20px] text-[#7A6420] shrink-0 mt-0.5">verified_user</span>
                    <p class="text-[13px] text-[#5C4A12] leading-relaxed">
                        Admin memeriksa bukti transfer secara manual dan mencocokkannya dengan mutasi rekening.
                    </p>
                </div>
            </div>

            <div class="pt-4 border-t border-[#E4E9DA]">
                @if($canUpload)
                    <button type="submit" class="w-full h-12 rounded-[14px] bg-[#F2D98A] hover:bg-[#ECDDA1] text-[#1F261D] font-semibold text-[14px] flex items-center justify-center gap-2 transition-all shadow-sm cursor-pointer">
                        <span>Kirim Bukti Pembayaran</span>
                        <span class="material-symbols-outlined text-[18px]">send</span>
                    </button>
                @else
                    <a href="https://wa.me/{{ $waAdmin }}?text={{ urlencode('Halo Admin DuREN, saya butuh bantuan untuk pembayaran pesanan ' . $order->code) }}" target="_blank" class="w-full h-12 rounded-[14px] bg-[#E3F1DC] hover:bg-[#CFE6C5] text-[#1F3318] font-semibold text-[14px] flex items-center justify-center gap-2 transition-all">
                        <span class="material-symbols-outlined text-[18px]">chat</span>
                        <span>Hubungi Admin WhatsApp</span>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const proofInput = document.getElementById('proofInput');
    const proofFileName = document.getElementById('proofFileName');
    if (proofInput && proofFileName) {
        proofInput.addEventListener('change', () => {
            if (proofInput.files && proofInput.files[0]) {
                proofFileName.textContent = 'File dipilih: ' + proofInput.files[0].name;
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
        const hrs = Math.floor(remainingSec / 3600);
        const mins = Math.floor((remainingSec % 3600) / 60);
        const secs = remainingSec % 60;
        const pad = (n) => String(n).padStart(2, '0');
        timerEl.textContent = hrs > 0 ? `${pad(hrs)}:${pad(mins)}:${pad(secs)}` : `${pad(mins)}:${pad(secs)}`;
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
@endsection
