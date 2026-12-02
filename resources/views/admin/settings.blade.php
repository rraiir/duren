@extends('layouts.app')

@section('title', 'Pengaturan Toko — DuREN Admin')

@section('content')
@php
    $hasCustomQris = $setting->qris_image_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($setting->qris_image_path);
@endphp

<div class="space-y-6 max-w-[820px]">
    <div>
        <h1 class="text-[28px] sm:text-[32px] font-extrabold text-[#1B1E19] tracking-tight">Pengaturan Toko</h1>
        <p class="text-[13.5px] text-[#556052] mt-1">Konfigurasi QRIS resmi toko, kontak WhatsApp Admin, dan ketentuan garansi.</p>
    </div>

    <div class="glass-card p-6 sm:p-8">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-[13.5px] font-bold text-[#1B1E19] mb-1" for="qris-image">Gambar QRIS Pembayaran</label>
                <p class="text-[12px] text-[#556052] mb-3">Ditampilkan kepada pembeli saat halaman tagihan QRIS dibuka.</p>
                <div class="flex flex-wrap items-center gap-5">
                    <div class="w-32 h-32 glass-card-inset flex flex-col items-center justify-center p-2 text-center overflow-hidden">
                        @if($hasCustomQris)
                            <img src="{{ asset('storage/' . $setting->qris_image_path) }}" alt="Preview QRIS DuREN" class="w-full h-full object-contain rounded-[12px]">
                        @else
                            <span class="material-symbols-outlined text-[34px] text-[#2C502E] mb-1">qr_code_2</span>
                            <span class="text-[11px] font-bold text-[#556052]">QRIS Toko</span>
                        @endif
                    </div>
                    <div class="space-y-2">
                        <label for="qris-image" class="pill-btn-glass h-10 px-4 text-[12.5px] inline-flex items-center gap-2 cursor-pointer">
                            <span class="material-symbols-outlined text-[17px]">upload</span>
                            <span id="qrisFileLabel">Pilih Gambar QRIS Baru</span>
                        </label>
                        <input id="qris-image" name="qris_image" type="file" accept=".jpg,.jpeg,.png,.webp" class="sr-only">
                        <p class="text-[11.5px] text-[#556052]">JPG, PNG, atau WebP, maks. 2 MB.</p>
                    </div>
                </div>
                @error('qris_image')
                    <p class="text-[12px] text-[#B42318] mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <hr class="border-[#D7DDD0]">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[13px] font-bold text-[#1B1E19] mb-1.5" for="admin-wa">Nomor WhatsApp Admin</label>
                    <input class="glass-input w-full h-11 px-4 text-[13.5px]" id="admin-wa" name="admin_whatsapp" type="tel" inputmode="tel" autocomplete="tel" placeholder="Contoh: 0881081111833" value="{{ old('admin_whatsapp', $setting->admin_whatsapp ?: config('duren.wa_admin')) }}">
                </div>

                <div>
                    <label class="block text-[13px] font-bold text-[#1B1E19] mb-1.5" for="deadline-days">Batas Pelunasan Ongkir (Hari)</label>
                    <input class="glass-input w-full h-11 px-4 text-[13.5px]" id="deadline-days" name="shipping_fee_deadline_days" type="number" min="1" max="30" value="{{ old('shipping_fee_deadline_days', $setting->shipping_fee_deadline_days) }}" required>
                </div>
            </div>

            <div>
                <label class="block text-[13px] font-bold text-[#1B1E19] mb-1.5" for="shipping-rules">Teks Aturan Ongkir &amp; Pengiriman</label>
                <textarea class="glass-input w-full p-3.5 text-[13.5px]" id="shipping-rules" name="shipping_rules_text" rows="3" required>{{ old('shipping_rules_text', $setting->shipping_rules_text) }}</textarea>
            </div>

            <div>
                <label class="block text-[13px] font-bold text-[#1B1E19] mb-1.5" for="warranty-text">Teks Kebijakan Garansi Unboxing</label>
                <textarea class="glass-input w-full p-3.5 text-[13.5px]" id="warranty-text" name="warranty_text" rows="4" required>{{ old('warranty_text', $setting->warranty_text) }}</textarea>
            </div>

            <div class="pt-2 flex justify-end">
                <button class="pill-btn-dark h-11 px-6 text-[13.5px] inline-flex items-center gap-2 cursor-pointer" type="submit">
                    <span class="material-symbols-outlined text-[18px]">check</span>
                    <span>Simpan Pengaturan</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const qrisInput = document.getElementById('qris-image');
    const qrisLabel = document.getElementById('qrisFileLabel');
    if (qrisInput && qrisLabel) {
        qrisInput.addEventListener('change', () => {
            if (qrisInput.files && qrisInput.files[0]) qrisLabel.textContent = qrisInput.files[0].name;
        });
    }
</script>
@endpush
@endsection
