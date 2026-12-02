@extends('layouts.auth')

@section('title', 'Daftar Akun Pembeli — DuREN')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
    {{-- KIRI: Panel Hutan Kaca Gelap + Foto Nyata --}}
    <div class="lg:col-span-5 glass-forest p-5 sm:p-6 flex flex-col justify-between">
        <div>
            <div class="rounded-[20px] overflow-hidden border border-white/25 aspect-[16/10] bg-[#1B1E19] mb-5">
                <img src="{{ asset('images/showcase-durian.jpg') }}" alt="Durian Matang Pohon DuREN" class="w-full h-full object-cover">
            </div>

            <span class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-[#1B1E19] border border-[#466D49] text-[#A8E832] text-[11.5px] font-bold mb-4">
                Daftar Pembeli Gratis
            </span>

            <h1 class="text-[24px] sm:text-[28px] font-extrabold text-white leading-tight">
                Nikmati Panen Durian Berkualitas Langsung ke Rumah
            </h1>
            <p class="text-[13.5px] text-[#DCEAD0] mt-2.5 leading-relaxed">
                Buat akun gratis dengan nomor WhatsApp aktif untuk kemudahan pemesanan, nego harga grosir, dan pembaruan kurir instan.
            </p>
        </div>

        <ul class="mt-6 pt-5 border-t border-white/15 space-y-2.5 text-[13px] text-white font-medium">
            <li class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-[#A8E832] shrink-0"></span>
                <span>Simpan multi alamat pengiriman di akun</span>
            </li>
            <li class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-[#A8E832] shrink-0"></span>
                <span>Prioritas slot pre-order varietas favorit</span>
            </li>
            <li class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-[#A8E832] shrink-0"></span>
                <span>Lacak proses hingga garansi video unboxing</span>
            </li>
        </ul>
    </div>

    {{-- KANAN: Form Registrasi Glass Card --}}
    <div class="lg:col-span-7 glass-card p-6 sm:p-10 flex flex-col justify-center">
        <div class="mb-6">
            <h2 class="text-[26px] font-extrabold text-[#1B1E19]">Buat Akun Pembeli</h2>
            <p class="text-[13.5px] text-[#556052] mt-1">Isi biodata singkat di bawah ini untuk langsung mulai berbelanja.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="regNameInput" class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5">Nama Lengkap</label>
                <input id="regNameInput" name="name" type="text" autocomplete="name" enterkeyhint="next"
                       value="{{ old('name') }}" placeholder="Contoh: Budi Santoso" required autofocus
                       class="glass-input w-full h-[48px] px-4 text-[14px] @error('name') !border-[#B42318] @enderror">
                @error('name')
                    <p class="text-[12px] text-[#B42318] mt-1 font-semibold flex items-center gap-1">
                        <span class="material-symbols-outlined text-[15px]">error</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label for="regPhoneInput" class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5">Nomor WhatsApp Aktif</label>
                <input id="regPhoneInput" name="phone" type="tel" inputmode="tel" autocomplete="tel" enterkeyhint="next" spellcheck="false"
                       value="{{ old('phone') }}" placeholder="Contoh: 081234567890" required
                       class="glass-input w-full h-[48px] px-4 text-[14px] @error('phone') !border-[#B42318] @enderror">
                @error('phone')
                    <p class="text-[12px] text-[#B42318] mt-1 font-semibold flex items-center gap-1">
                        <span class="material-symbols-outlined text-[15px]">error</span>
                        <span>{{ $message }}</span>
                    </p>
                @else
                    <p class="text-[11.5px] text-[#556052] mt-1">Digunakan admin untuk konfirmasi ongkir instan &amp; garansi.</p>
                @enderror
            </div>

            <div>
                <label for="regPasswordInput" class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5">Buat Password</label>
                <div class="relative flex items-center">
                    <input id="regPasswordInput" name="password" type="password" autocomplete="new-password" enterkeyhint="done" minlength="8"
                           placeholder="Minimal 8 karakter" required
                           class="glass-input w-full h-[48px] pl-4 pr-20 text-[14px] @error('password') !border-[#B42318] @enderror">
                    <button id="toggleRegPwdBtn" type="button" onclick="toggleRegPassword()" aria-label="Tampilkan password" aria-pressed="false"
                            class="absolute right-3 px-3 py-1 rounded-full bg-[#DCEAD0] hover:bg-[#c5d8bc] text-[#2C502E] text-[11.5px] font-bold cursor-pointer transition-colors">
                        Lihat
                    </button>
                </div>
                @error('password')
                    <p class="text-[12px] text-[#B42318] mt-1 font-semibold flex items-center gap-1">
                        <span class="material-symbols-outlined text-[15px]">error</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div class="pt-3">
                <button type="submit" class="pill-btn-dark w-full h-[52px] text-[14.5px] flex items-center justify-center gap-2 cursor-pointer">
                    <span>Daftar &amp; Jelajahi Katalog</span>
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </button>
            </div>
        </form>

        <p class="mt-6 text-center text-[13px] font-semibold text-[#556052]">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-[#2C502E] font-bold hover:underline">Masuk Sekarang</a>
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleRegPassword() {
        const pwd = document.getElementById('regPasswordInput');
        const btn = document.getElementById('toggleRegPwdBtn');
        if (pwd.type === 'password') {
            pwd.type = 'text';
            btn.textContent = 'Tutup';
            btn.setAttribute('aria-pressed', 'true');
        } else {
            pwd.type = 'password';
            btn.textContent = 'Lihat';
            btn.setAttribute('aria-pressed', 'false');
        }
    }
</script>
@endpush
