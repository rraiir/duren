@extends('layouts.app')

@section('title', 'Pengaturan - DuREN')

@section('content')
@php
    $hasCustomQris = $setting->qris_image_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($setting->qris_image_path);
@endphp

<div class="space-y-6 max-w-[800px]">
    <div class="flex items-center justify-between pb-2">
        <div class="flex flex-col">
            <h1 class="text-[40px] leading-[56px] font-bold text-[#1F261D] tracking-[-0.02em]">Pengaturan Toko</h1>
            <p class="text-[16px] leading-[22px] text-[#6B7366] mt-1">Konfigurasi QRIS statis, nomor kontak WhatsApp, dan aturan toko.</p>
        </div>
    </div>

    <div class="custom-card !p-8">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-[14px] font-semibold text-[#1F261D] mb-1.5" for="qris-image">Gambar QRIS Pembayaran</label>
                <p class="text-[12px] text-[#6B7366] mb-3">Tampil di halaman pembayaran pembeli saat checkout.</p>
                <div class="flex items-center gap-5 flex-wrap">
                    <div class="w-32 h-32 rounded-[14px] bg-[#F8FAF2] border-2 border-dashed border-[#E4E9DA] flex flex-col items-center justify-center p-2 text-center text-[#7A8275] overflow-hidden">
                        @if($hasCustomQris)
                            <img src="{{ asset('storage/' . $setting->qris_image_path) }}" alt="Preview QRIS DuREN" class="w-full h-full object-contain rounded-[10px]">
                        @else
                            <span class="material-symbols-outlined text-[36px] text-[#7A8275] mb-1">qr_code_2</span>
                            <span class="text-[11px] font-medium">QRIS Toko</span>
                        @endif
                    </div>
                    <div class="space-y-2">
                        <label for="qris-image" class="h-10 px-4 rounded-[12px] bg-white border border-[#E4E9DA] hover:bg-[#F8FAF2] text-[#1F261D] text-[13px] font-medium inline-flex items-center gap-2 transition-colors cursor-pointer">
                            <span class="material-symbols-outlined text-[18px]">upload</span>
                            <span id="qrisFileLabel">Pilih Gambar QRIS Baru</span>
                        </label>
                        <input id="qris-image" name="qris_image" type="file" accept=".jpg,.jpeg,.png,.webp" class="sr-only">
                        <p class="text-[12px] text-[#6B7366]">Format JPG, PNG, atau WebP, maksimal 2 MB.</p>
                    </div>
                </div>
                @error('qris_image')
                    <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="h-[1px] bg-[#E4E9DA] w-full"></div>

            <div>
                <label class="block text-[14px] font-semibold text-[#1F261D] mb-1.5" for="admin-wa">Nomor WhatsApp Admin</label>
                <p class="text-[12px] text-[#6B7366] mb-2">Digunakan untuk tombol chat bantuan dan konfirmasi ongkir oleh pembeli.</p>
                <div class="relative max-w-[400px]">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#7A8275] text-[20px]">chat</span>
                    <input class="w-full h-12 pl-11 pr-4 rounded-[12px] border border-[#E4E9DA] bg-white text-[#1F261D] text-[14px] focus:outline-none focus:border-[#B7D7A8] transition-colors" id="admin-wa" name="admin_whatsapp" type="tel" inputmode="tel" autocomplete="tel" spellcheck="false" placeholder="Contoh: 0881081111833" value="{{ old('admin_whatsapp', $setting->admin_whatsapp ?: config('duren.wa_admin')) }}">
                </div>
            </div>

            <div class="h-[1px] bg-[#E4E9DA] w-full"></div>

            <div>
                <label class="block text-[14px] font-semibold text-[#1F261D] mb-1.5" for="deadline-days">Batas Waktu Pelunasan Ongkir</label>
                <p class="text-[12px] text-[#6B7366] mb-2">Ditampilkan pada panduan aturan pengiriman pembeli.</p>
                <div class="relative max-w-[200px]">
                    <input class="w-full h-12 pl-4 pr-14 rounded-[12px] border border-[#E4E9DA] bg-white text-[#1F261D] text-[14px] focus:outline-none focus:border-[#B7D7A8] transition-colors" id="deadline-days" name="shipping_fee_deadline_days" type="number" min="1" max="30" value="{{ old('shipping_fee_deadline_days', $setting->shipping_fee_deadline_days) }}" required>
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-[13px] text-[#6B7366]">hari</span>
                </div>
            </div>

            <div class="h-[1px] bg-[#E4E9DA] w-full"></div>

            <div>
                <label class="block text-[14px] font-semibold text-[#1F261D] mb-1.5" for="shipping-rules">Teks Aturan Ongkir &amp; Wilayah Layanan</label>
                <p class="text-[12px] text-[#6B7366] mb-2">Tampil pada halaman Aturan &amp; Garansi pembeli.</p>
                <textarea class="w-full rounded-[12px] border border-[#E4E9DA] p-3.5 text-[#1F261D] text-[14px] leading-relaxed focus:outline-none focus:border-[#B7D7A8] bg-white resize-none transition-colors" id="shipping-rules" name="shipping_rules_text" rows="3" required>{{ old('shipping_rules_text', $setting->shipping_rules_text) }}</textarea>
            </div>

            <div class="h-[1px] bg-[#E4E9DA] w-full"></div>

            <div>
                <label class="block text-[14px] font-semibold text-[#1F261D] mb-1.5" for="warranty-text">Teks Aturan Garansi</label>
                <p class="text-[12px] text-[#6B7366] mb-2">Wajib disetujui oleh pembeli saat checkout sebelum melakukan pemesanan.</p>
                <textarea class="w-full rounded-[12px] border border-[#E4E9DA] p-3.5 text-[#1F261D] text-[14px] leading-relaxed focus:outline-none focus:border-[#B7D7A8] bg-white resize-none transition-colors" id="warranty-text" name="warranty_text" rows="4" required>{{ old('warranty_text', $setting->warranty_text) }}</textarea>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3">
                <button class="h-12 px-6 rounded-[14px] bg-[#F2D98A] hover:bg-[#ebd07d] text-[#5C4A12] text-[14px] font-semibold transition-colors shadow-xs cursor-pointer flex items-center gap-2" type="submit">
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
            if (qrisInput.files && qrisInput.files[0]) {
                qrisLabel.textContent = qrisInput.files[0].name;
            }
        });
    }
</script>
@endpush
@endsection
