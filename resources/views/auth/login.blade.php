@extends('layouts.auth')

@section('title', 'Masuk — DuREN')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
    {{-- KIRI: Panel Hutan Kaca Gelap + Foto Nyata Kebun Durian --}}
    <div class="lg:col-span-5 glass-forest p-5 sm:p-6 flex flex-col justify-between">
        <div>
            <div class="rounded-[20px] overflow-hidden border border-white/25 aspect-[16/10] bg-[#1B1E19] mb-5">
                <img src="{{ asset('images/showcase-durian.jpg') }}" alt="Koleksi Durian Utuh DuREN" class="w-full h-full object-cover">
            </div>

            <span class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-[#1B1E19] border border-[#466D49] text-[#A8E832] text-[11.5px] font-bold mb-4">
                Akun Resmi {{ $namaSistem ?? 'DuREN' }}
            </span>

            <h1 class="text-[24px] sm:text-[28px] font-extrabold text-white leading-tight">
                Pesan Durian Utuh Premium dalam Satu Akun
            </h1>
            <p class="text-[13.5px] text-[#DCEAD0] mt-2.5 leading-relaxed">
                Belanja Montong Parigi, Musang King, Bawor, hingga Duri Hitam dengan pantauan kurir instan dan garansi kesegaran penuh.
            </p>
        </div>

        <ul class="mt-6 pt-5 border-t border-white/15 space-y-2.5 text-[13px] text-white font-medium">
            <li class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-[#A8E832] shrink-0"></span>
                <span>Penimbangan transparan &amp; opsi tawar harga fleksibel</span>
            </li>
            <li class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-[#A8E832] shrink-0"></span>
                <span>Pembayaran QRIS praktis &amp; konfirmasi cepat</span>
            </li>
            <li class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-[#A8E832] shrink-0"></span>
                <span>Garansi tukar baru dengan rekaman video unboxing</span>
            </li>
        </ul>
    </div>

    {{-- KANAN: Kartu Form Login Kaca Terang --}}
    <div class="lg:col-span-7 glass-card p-6 sm:p-10 flex flex-col justify-center">
        <div class="mb-6">
            <h2 class="text-[26px] font-extrabold text-[#1B1E19]">Masuk ke {{ $namaSistem ?? 'DuREN' }}</h2>
            <p class="text-[13.5px] text-[#556052] mt-1">Masukkan nomor WhatsApp dan kata sandi akun Anda untuk melanjutkan.</p>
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
                       class="glass-input w-full h-[50px] px-4 text-[14px] @error('phone') !border-[#B42318] @enderror">
                @error('phone')
                    <p class="text-[12px] text-[#B42318] mt-1.5 font-semibold flex items-center gap-1">
                        <span class="material-symbols-outlined text-[15px]">error</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label for="passwordInput" class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5">Password</label>
                <div class="relative flex items-center">
                    <input id="passwordInput" name="password" type="password" autocomplete="current-password" enterkeyhint="done"
                           placeholder="Masukkan password Anda" required
                           class="glass-input w-full h-[50px] pl-4 pr-20 text-[14px] @error('password') !border-[#B42318] @enderror">
                    <button id="toggleLoginPwdBtn" type="button" onclick="togglePassword()" aria-label="Tampilkan password" aria-pressed="false"
                            class="absolute right-3 px-3 py-1 rounded-full bg-[#DCEAD0] hover:bg-[#c5d8bc] text-[#2C502E] text-[11.5px] font-bold cursor-pointer transition-colors">
                        Lihat
                    </button>
                </div>
                @error('password')
                    <p class="text-[12px] text-[#B42318] mt-1.5 font-semibold flex items-center gap-1">
                        <span class="material-symbols-outlined text-[15px]">error</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div class="flex items-center justify-between pt-1">
                <label class="inline-flex items-center gap-2 text-[13px] font-medium text-[#3E473B] cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="w-4 h-4 rounded accent-[#2C502E]">
                    <span>Ingat sesi di perangkat ini</span>
                </label>
            </div>

            <div class="pt-2 space-y-3">
                <button type="submit" class="pill-btn-dark w-full h-[52px] text-[14.5px] flex items-center justify-center gap-2 cursor-pointer">
                    <span>Masuk &amp; Mulai Belanja</span>
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </button>
                <a href="{{ url('/') }}" class="pill-btn-glass w-full h-[46px] text-[13px] flex items-center justify-center">
                    Kembali ke Beranda Toko
                </a>
            </div>
        </form>

        <p class="mt-6 text-center text-[13px] font-semibold text-[#556052]">
            Belum memiliki akun? <a href="{{ route('register') }}" class="text-[#2C502E] font-bold hover:underline">Daftar Gratis Sekarang</a>
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePassword() {
        const pwd = document.getElementById('passwordInput');
        const btn = document.getElementById('toggleLoginPwdBtn');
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
