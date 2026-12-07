@extends('layouts.auth')

@section('title', 'Daftar Akun Pembeli — DuREN')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
    {{-- KIRI: Panel Hutan Kaca Gelap + Foto Nyata --}}
    <div class="relative hidden lg:block lg:col-span-5 rounded-[20px] overflow-hidden bg-[#1B1E19]">
        <img src="{{ asset('images/showcase-durian.jpg') }}" alt="" class="absolute inset-0 w-full h-full object-cover">
    </div>

    {{-- KANAN: Form Registrasi Glass Card --}}
    <div class="lg:col-span-7 glass-card p-6 sm:p-10 flex flex-col justify-center">
        <div class="mb-6">
            <h1 class="text-[26px] font-extrabold text-[#1B1E19]">Daftar akun pembeli</h1>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="regNameInput" class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5">Nama Lengkap</label>
                <input id="regNameInput" name="name" type="text" autocomplete="name" enterkeyhint="next"
                       value="{{ old('name') }}" required autofocus
                       @error('name') aria-invalid="true" aria-describedby="reg-name-error" @enderror
                       class="glass-input w-full h-[48px] px-4 text-[14px] @error('name') !border-[#B42318] @enderror">
                @error('name')
                    <p id="reg-name-error" class="text-[12px] text-[#B42318] mt-1 font-semibold flex items-center gap-1">
                        <span aria-hidden="true" class="material-symbols-outlined text-[15px]">error</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label for="regPhoneInput" class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5">Nomor WhatsApp Aktif</label>
                <input id="regPhoneInput" name="phone" type="tel" inputmode="tel" autocomplete="tel" enterkeyhint="next" spellcheck="false"
                       value="{{ old('phone') }}" placeholder="Contoh: 081234567890" required
                       aria-describedby="reg-phone-desc"
                       @error('phone') aria-invalid="true" @enderror
                       class="glass-input w-full h-[48px] px-4 text-[14px] @error('phone') !border-[#B42318] @enderror">
                @error('phone')
                    <p id="reg-phone-desc" class="text-[12px] text-[#B42318] mt-1 font-semibold flex items-center gap-1">
                        <span aria-hidden="true" class="material-symbols-outlined text-[15px]">error</span>
                        <span>{{ $message }}</span>
                    </p>
                @else
                    <p id="reg-phone-desc" class="text-[11.5px] text-[#556052] mt-1">Digunakan admin untuk konfirmasi ongkir instan &amp; garansi.</p>
                @enderror
            </div>

            <div>
                <label for="regPasswordInput" class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5">Buat Password</label>
                <div class="relative flex items-center">
                    <input id="regPasswordInput" name="password" type="password" autocomplete="new-password" enterkeyhint="done" minlength="8"
                           placeholder="Minimal 8 karakter" required
                           @error('password') aria-invalid="true" aria-describedby="reg-password-error" @enderror
                           class="glass-input w-full h-[48px] pl-4 pr-20 text-[14px] @error('password') !border-[#B42318] @enderror">
                    <button id="toggleRegPwdBtn" type="button" data-toggle-password="regPasswordInput" aria-label="Tampilkan password" aria-pressed="false"
                            class="absolute right-3 px-3 py-1 rounded-full bg-[#DCEAD0] hover:bg-[#c5d8bc] text-[#2C502E] text-[11.5px] font-bold cursor-pointer transition-colors">
                        Lihat
                    </button>
                </div>
                @error('password')
                    <p id="reg-password-error" class="text-[12px] text-[#B42318] mt-1 font-semibold flex items-center gap-1">
                        <span aria-hidden="true" class="material-symbols-outlined text-[15px]">error</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div class="pt-3">
                <button type="submit" class="pill-btn-dark w-full h-[52px] text-[14.5px] flex items-center justify-center gap-2 cursor-pointer">
                    <span>Daftar</span>
                </button>
            </div>
        </form>

        <p class="mt-6 text-center text-[13px] font-semibold text-[#556052]">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-[#2C502E] font-bold hover:underline">Masuk</a>
        </p>
    </div>
</div>
@endsection
