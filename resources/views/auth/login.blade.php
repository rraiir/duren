@extends('layouts.auth')

@section('title', 'Masuk — DuREN')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
    {{-- KIRI: Panel Hutan Kaca Gelap + Foto Nyata Kebun Durian --}}
    <div class="relative hidden lg:block lg:col-span-5 rounded-[20px] overflow-hidden bg-[#1B1E19]">
        <img src="{{ asset('images/showcase-durian.jpg') }}" alt="" class="absolute inset-0 w-full h-full object-cover">
    </div>

    {{-- KANAN: Kartu Form Login Kaca Terang --}}
    <div class="lg:col-span-7 glass-card p-6 sm:p-10 flex flex-col justify-center">
        <div class="mb-6">
            <h1 class="text-[26px] font-extrabold text-[#1B1E19]">Masuk ke DuREN</h1>
        </div>

        @if (session('success'))
            <div role="status" class="mb-5 p-3.5 rounded-[16px] bg-[#DCEAD0] border border-white text-[#1B1E19] text-[13.5px] font-semibold flex items-center gap-2.5">
                <span class="material-symbols-outlined text-[#2C502E] text-[20px]">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="loginPhone" class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5">Nomor WhatsApp</label>
                <input id="loginPhone" name="phone" type="tel" inputmode="tel" autocomplete="tel" enterkeyhint="next" spellcheck="false"
                       value="{{ old('phone') }}" placeholder="Contoh: 081234567890" required autofocus
                       @error('phone') aria-invalid="true" aria-describedby="login-phone-error" @enderror
                       class="glass-input w-full h-[50px] px-4 text-[14px] @error('phone') !border-[#B42318] @enderror">
                @error('phone')
                    <p id="login-phone-error" class="text-[12px] text-[#B42318] mt-1.5 font-semibold flex items-center gap-1">
                        <span aria-hidden="true" class="material-symbols-outlined text-[15px]">error</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label for="passwordInput" class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5">Password</label>
                <div class="relative flex items-center">
                    <input id="passwordInput" name="password" type="password" autocomplete="current-password" enterkeyhint="done"
                           required
                           @error('password') aria-invalid="true" aria-describedby="login-password-error" @enderror
                           class="glass-input w-full h-[50px] pl-4 pr-20 text-[14px] @error('password') !border-[#B42318] @enderror">
                    <button id="toggleLoginPwdBtn" type="button" data-toggle-password="passwordInput" aria-label="Tampilkan password" aria-pressed="false"
                            class="absolute right-3 px-3 py-1 rounded-full bg-[#DCEAD0] hover:bg-[#c5d8bc] text-[#2C502E] text-[11.5px] font-bold cursor-pointer transition-colors">
                        Lihat
                    </button>
                </div>
                @error('password')
                    <p id="login-password-error" class="text-[12px] text-[#B42318] mt-1.5 font-semibold flex items-center gap-1">
                        <span aria-hidden="true" class="material-symbols-outlined text-[15px]">error</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div class="flex items-center justify-between pt-1">
                <label class="inline-flex items-center gap-2 text-[13px] font-medium text-[#3E473B] cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="w-4 h-4 rounded accent-[#2C502E]">
                    <span>Ingat saya</span>
                </label>
            </div>

            <div class="pt-2">
                <button type="submit" class="pill-btn-dark w-full h-[52px] text-[14.5px] flex items-center justify-center gap-2 cursor-pointer">
                    <span>Masuk</span>
                </button>
            </div>
        </form>

        <p class="mt-6 text-center text-[13px] font-semibold text-[#556052]">
            Belum punya akun? <a href="{{ route('register') }}" class="text-[#2C502E] font-bold hover:underline">Daftar</a>
        </p>
    </div>
</div>
@endsection
