@extends('layouts.app')

@section('title', 'Checkout & Pengiriman — DuREN')

@section('content')
<div class="mb-6">
    <a href="{{ url('/katalog') }}" class="pill-btn-glass h-10 px-4 text-[13px] inline-flex items-center gap-1.5 mb-4">
        <span class="material-symbols-outlined text-[17px]">arrow_back</span>
        <span>Kembali ke Katalog</span>
    </a>
    <h1 class="text-[28px] sm:text-[34px] font-extrabold text-[#1B1E19] tracking-tight">Checkout &amp; Pengiriman</h1>
    <p class="text-[14px] text-[#556052] mt-1">Konfirmasi tujuan pengantaran dan rincian pesanan durian Anda.</p>
</div>

@if (isset($errors) && $errors->any())
    <div role="alert" class="mb-6 p-4 rounded-[20px] bg-[#FEE4E2]/90 border border-white text-[#912018] text-[13.5px]">
        <p class="font-bold mb-1">Periksa kembali data Anda:</p>
        <ul class="list-disc list-inside space-y-0.5 text-[12.5px]">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('buyer.checkout.process') }}" method="POST" data-single-submit>
    @csrf
    <input type="hidden" name="from_cart" value="{{ !empty($fromCart) ? '1' : '0' }}">
    <input type="hidden" name="product_id" value="{{ $product->id ?? 1 }}">
    <input type="hidden" name="quantity" value="{{ $quantity ?? 1 }}">
    <input type="hidden" name="proposed_price" value="{{ $proposedUnitPrice ?? ($product->price ?? 0) }}">
    <input type="hidden" name="is_negotiated" value="{{ $isNegotiated ? '1' : '0' }}">

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- KOLOM KIRI (8 COLS): ALAMAT, PRODUK, METODE --}}
        <div class="lg:col-span-8 space-y-5">
            {{-- 1. Alamat Pengiriman --}}
            <div class="glass-card p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#2C502E] text-[20px]">location_on</span>
                        <h2 class="font-bold text-[17px] text-[#1B1E19]">Alamat Pengiriman</h2>
                    </div>
                    @if ($addresses->isNotEmpty())
                        <span class="px-3 py-0.5 rounded-full bg-[#DCEAD0] text-[#2C502E] text-[11.5px] font-bold">
                            {{ $addresses->count() }} Alamat Tersimpan
                        </span>
                    @endif
                </div>

                @if ($addresses->isNotEmpty())
                    <div class="space-y-3">
                        @if ($primaryAddress)
                            <label id="label-choice-primary" class="p-4 rounded-[18px] border flex items-start gap-3 cursor-pointer transition-all {{ old('address_choice', 'primary') === 'primary' ? 'border-[#2C502E] bg-white/95 ring-1 ring-[#2C502E]' : 'border-[#D7DDD0] bg-white/60 hover:bg-white/85' }}">
                                <input type="radio" name="address_choice" value="primary" class="mt-1 accent-[#2C502E]" {{ old('address_choice', 'primary') === 'primary' ? 'checked' : '' }}>
                                <div class="flex-1">
                                    <div class="flex flex-wrap items-center gap-2 mb-1">
                                        <span class="px-2.5 py-0.5 rounded-full bg-[#DCEAD0] text-[#2C502E] text-[11px] font-bold">Alamat Utama</span>
                                        <span class="font-bold text-[14px] text-[#1B1E19]">{{ $primaryAddress->recipient_name }}</span>
                                        <span class="text-[12.5px] text-[#556052]">• {{ $primaryAddress->phone }}</span>
                                    </div>
                                    <p class="text-[13px] text-[#3E473B]">{{ $primaryAddress->address_line }}</p>
                                </div>
                            </label>
                        @endif

                        @if ($addresses->count() > 1)
                            <label id="label-choice-saved" class="p-4 rounded-[18px] border flex items-start gap-3 cursor-pointer transition-all {{ old('address_choice') === 'saved' ? 'border-[#2C502E] bg-white/95 ring-1 ring-[#2C502E]' : 'border-[#D7DDD0] bg-white/60 hover:bg-white/85' }}">
                                <input type="radio" name="address_choice" value="saved" class="mt-1 accent-[#2C502E]" {{ old('address_choice') === 'saved' ? 'checked' : '' }}>
                                <div class="flex-1">
                                    <span class="font-bold text-[14px] text-[#1B1E19] block">Gunakan Alamat Tersimpan Lain</span>
                                    <div id="saved-address-selector" class="{{ old('address_choice') === 'saved' ? 'block' : 'hidden' }} mt-2">
                                        <select name="saved_address_id" aria-label="Pilih alamat tersimpan" class="glass-input w-full h-10 px-3 text-[13px]">
                                            @foreach ($addresses as $addr)
                                                <option value="{{ $addr->id }}" {{ old('saved_address_id') == $addr->id ? 'selected' : '' }}>
                                                    {{ $addr->label }} — {{ $addr->recipient_name }} ({{ $addr->phone }}): {{ Str::limit($addr->address_line, 48) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </label>
                        @endif

                        <label id="label-choice-new" class="p-4 rounded-[18px] border flex items-start gap-3 cursor-pointer transition-all {{ old('address_choice') === 'new' ? 'border-[#2C502E] bg-white/95 ring-1 ring-[#2C502E]' : 'border-[#D7DDD0] bg-white/60 hover:bg-white/85' }}">
                            <input type="radio" name="address_choice" value="new" class="mt-1 accent-[#2C502E]" {{ old('address_choice') === 'new' ? 'checked' : '' }}>
                            <div class="flex-1">
                                <span class="font-bold text-[14px] text-[#1B1E19]">Kirim ke Alamat Baru / Hadiah</span>
                                <p class="text-[12px] text-[#556052]">Alamat baru akan tersimpan otomatis di daftar akun Anda.</p>

                                <div id="new-address-form" class="{{ old('address_choice') === 'new' ? 'block' : 'hidden' }} mt-4 pt-3 border-t border-[#D7DDD0] space-y-3">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label for="newLabelAdd" class="block text-[12px] font-bold text-[#3E473B] mb-1">Label Alamat</label>
                                            <input id="newLabelAdd" type="text" name="new_label" value="{{ old('new_label', 'Alamat Baru') }}" class="glass-input w-full h-10 px-3 text-[13px]">
                                        </div>
                                        <div>
                                            <label for="newRecipientAdd" class="block text-[12px] font-bold text-[#3E473B] mb-1">Nama Penerima *</label>
                                            <input id="newRecipientAdd" type="text" name="new_recipient_name" autocomplete="name" value="{{ old('new_recipient_name') }}" class="glass-input w-full h-10 px-3 text-[13px]">
                                        </div>
                                    </div>
                                    <div>
                                        <label for="newPhoneAdd" class="block text-[12px] font-bold text-[#3E473B] mb-1">No. WhatsApp Penerima *</label>
                                        <input id="newPhoneAdd" type="tel" inputmode="tel" autocomplete="tel" name="new_phone" value="{{ old('new_phone') }}" class="glass-input w-full h-10 px-3 text-[13px]">
                                    </div>
                                    <div>
                                        <label for="newAddressLineAdd" class="block text-[12px] font-bold text-[#3E473B] mb-1">Alamat Lengkap *</label>
                                        <textarea id="newAddressLineAdd" name="new_address_line" autocomplete="street-address" rows="2" class="glass-input w-full p-3 text-[13px]">{{ old('new_address_line') }}</textarea>
                                    </div>
                                    <label class="inline-flex items-center gap-2 text-[12.5px] font-medium text-[#1B1E19] cursor-pointer">
                                        <input type="checkbox" name="set_primary" value="1" class="accent-[#2C502E]">
                                        <span>Jadikan Alamat Utama berikutnya</span>
                                    </label>
                                </div>
                            </div>
                        </label>
                    </div>
                @else
                    <input type="hidden" name="address_choice" value="new">
                    <div class="p-3.5 rounded-[14px] bg-[#DCEAD0]/65 text-[12.5px] font-medium text-[#2C502E] mb-4">
                        Alamat pertama Anda otomatis disimpan sebagai Alamat Utama untuk transaksi berikutnya.
                    </div>
                    <div class="space-y-3">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="firstLabelAdd" class="block text-[12px] font-bold text-[#3E473B] mb-1">Label Alamat</label>
                                <input id="firstLabelAdd" type="text" name="new_label" value="{{ old('new_label', 'Rumah') }}" class="glass-input w-full h-10 px-3 text-[13px]">
                            </div>
                            <div>
                                <label for="firstRecipientAdd" class="block text-[12px] font-bold text-[#3E473B] mb-1">Nama Penerima *</label>
                                <input id="firstRecipientAdd" type="text" name="new_recipient_name" autocomplete="name" value="{{ old('new_recipient_name', $user->name) }}" class="glass-input w-full h-10 px-3 text-[13px]" required>
                            </div>
                        </div>
                        <div>
                            <label for="firstPhoneAdd" class="block text-[12px] font-bold text-[#3E473B] mb-1">No. WhatsApp Penerima *</label>
                            <input id="firstPhoneAdd" type="tel" inputmode="tel" autocomplete="tel" name="new_phone" value="{{ old('new_phone', $user->phone) }}" class="glass-input w-full h-10 px-3 text-[13px]" required>
                        </div>
                        <div>
                            <label for="firstAddressLineAdd" class="block text-[12px] font-bold text-[#3E473B] mb-1">Alamat Lengkap *</label>
                            <textarea id="firstAddressLineAdd" name="new_address_line" autocomplete="street-address" rows="3" placeholder="Nama jalan, nomor rumah, kecamatan, kota..." class="glass-input w-full p-3 text-[13px]" required>{{ old('new_address_line') }}</textarea>
                        </div>
                    </div>
                @endif
            </div>

            {{-- 2. Daftar Durian yang Dipesan --}}
            <div class="glass-card p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-[17px] text-[#1B1E19]">Durian yang Dipesan</h2>
                    <x-badge-status :type="$product->type ?? 'ready'" />
                </div>

                <div class="divide-y divide-[#D7DDD0]/75">
                    @foreach($checkoutItems as $cItem)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3.5">
                                <img src="{{ $cItem->product->photo_url }}" alt="{{ $cItem->product->name }}" class="w-14 h-14 rounded-[14px] object-cover bg-white border border-[#D7DDD0] shrink-0">
                                <div>
                                    <p class="font-bold text-[14.5px] text-[#1B1E19]">{{ $cItem->product->name }} ({{ $cItem->product->size }}) × {{ $cItem->quantity }}</p>
                                    <p class="text-[12px] text-[#556052]">Est. {{ $cItem->product->formatted_weight }} / buah</p>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                @if ($isNegotiated)
                                    <span class="text-[12px] text-[#556052] line-through block">{{ numberToRupiah($cItem->product->price * $cItem->quantity) }}</span>
                                    <span class="font-extrabold text-[15.5px] text-[#2C502E]">{{ numberToRupiah($cItem->unit_price * $cItem->quantity) }}</span>
                                @else
                                    <span class="font-extrabold text-[15.5px] text-[#1B1E19]">{{ numberToRupiah($cItem->unit_price * $cItem->quantity) }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($isNegotiated)
                    <div class="mt-4 p-4 rounded-[18px] bg-[#FFF3C9]/85 border border-[#E8DA98] space-y-2.5">
                        <div class="flex items-center gap-2 font-bold text-[13.5px] text-[#695212]">
                            <span class="material-symbols-outlined text-[18px]">handshake</span>
                            <span>Pengajuan Tawaran Harga</span>
                        </div>
                        <p class="text-[12.5px] text-[#5C4A12]">
                            Penawaran <strong>{{ numberToRupiah($proposedUnitPrice) }} / buah</strong> diajukan ke Admin toko sebelum tagihan QRIS dibuka.
                        </p>
                        <div>
                            <label for="negotiationNoteInput" class="block text-[11.5px] font-bold text-[#695212] mb-1">Catatan ke Admin (Opsional)</label>
                            <input id="negotiationNoteInput" type="text" name="negotiation_note" placeholder="Contoh: Pesan 3 buah sekalian..." class="glass-input w-full h-9 px-3 text-[12.5px]">
                        </div>
                    </div>
                @endif
            </div>

            {{-- 3. Persetujuan Aturan --}}
            <div class="glass-card p-5">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" name="terms" value="1" checked class="mt-1 w-4 h-4 accent-[#2C502E]">
                    <span class="text-[13px] text-[#3E473B] leading-relaxed">
                        Saya setuju dengan <a href="{{ url('/aturan-garansi') }}" target="_blank" class="font-bold text-[#2C502E] underline">Aturan &amp; Garansi DuREN</a>, termasuk ketentuan penimbangan estimasi &amp; video unboxing.
                    </span>
                </label>
            </div>
        </div>

        {{-- KOLOM KANAN (4 COLS): RINGKASAN PEMBAYARAN STICKY --}}
        <aside class="lg:col-span-4 glass-card p-6 lg:sticky lg:top-28 space-y-5">
            <h2 class="font-bold text-[18px] text-[#1B1E19]">Ringkasan Pembayaran</h2>

            <div class="space-y-3 text-[13.5px] pb-4 border-b border-[#D7DDD0]">
                <div class="flex items-center justify-between">
                    <span class="text-[#556052]">Durian ({{ $quantity }} buah)</span>
                    <span class="font-bold text-[#1B1E19]">{{ numberToRupiah($subtotal) }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[#556052]">Pengiriman Instan</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#DCEAD0] text-[#2C502E] text-[11px] font-bold">Konfirmasi via WA</span>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <span class="font-bold text-[15px] text-[#1B1E19]">Total {{ $isNegotiated ? 'Tawaran' : 'Bayar' }}</span>
                <span class="font-extrabold text-[22px] text-[#1B1E19]">{{ numberToRupiah($subtotal) }}</span>
            </div>

            <button type="submit" class="pill-btn-dark w-full h-[50px] text-[14px] flex items-center justify-center gap-2 cursor-pointer">
                <span>{{ $isNegotiated ? 'Ajukan Tawaran Harga' : 'Buat Pesanan & Bayar QRIS' }}</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </button>
        </aside>
    </div>
</form>
@endsection

@push('scripts')
<script>
    function updateAddressChoice(type) {
        const savedSelector = document.getElementById('saved-address-selector');
        const newForm = document.getElementById('new-address-form');
        const lblPrimary = document.getElementById('label-choice-primary');
        const lblSaved = document.getElementById('label-choice-saved');
        const lblNew = document.getElementById('label-choice-new');

        if (savedSelector) savedSelector.classList.toggle('hidden', type !== 'saved');
        if (newForm) newForm.classList.toggle('hidden', type !== 'new');

        [lblPrimary, lblSaved, lblNew].forEach((lbl) => {
            if (!lbl) return;
            lbl.classList.remove('border-[#2C502E]', 'bg-white/95', 'ring-1', 'ring-[#2C502E]');
            lbl.classList.add('border-[#D7DDD0]', 'bg-white/60');
        });

        const active = type === 'primary' ? lblPrimary : (type === 'saved' ? lblSaved : lblNew);
        if (active) {
            active.classList.remove('border-[#D7DDD0]', 'bg-white/60');
            active.classList.add('border-[#2C502E]', 'bg-white/95', 'ring-1', 'ring-[#2C502E]');
        }
    }

    document.querySelectorAll('input[name="address_choice"]').forEach((radio) => {
        radio.addEventListener('change', () => updateAddressChoice(radio.value));
    });
</script>
@endpush
