<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Akses Ditolak | {{ $namaSistem ?? 'DuREN' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F1F3EC] text-[#1B1E19] relative antialiased flex flex-col min-h-dvh w-full overflow-x-hidden font-sans selection:bg-[#DCEAD0] selection:text-[#1B1E19]">

    {{-- Ambient Blurred Glass Refraction Orbs --}}
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 overflow-hidden z-0">
        <div class="absolute -top-24 left-1/2 -translate-x-1/2 w-[560px] h-[160px] rounded-full bg-[#A8E832]/20 blur-[90px]"></div>
        <div class="absolute top-28 -left-24 w-[480px] h-[480px] rounded-full bg-[#C5D8BC]/55 blur-[95px]"></div>
        <div class="absolute bottom-0 -right-24 w-[520px] h-[520px] rounded-full bg-[#DCEAD0]/65 blur-[95px]"></div>
    </div>

    {{-- Floating Dark Frosted Glass Navbar --}}
    <div class="relative z-40 px-4 sm:px-6 lg:px-8 pt-4">
        <header class="glass-navbar max-w-[1220px] mx-auto h-[64px] rounded-full pl-3.5 pr-3 flex items-center justify-between gap-3">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 shrink-0">
                <div class="w-9 h-9 rounded-[11px] bg-[#F5F6F1] border border-white/95 overflow-hidden shrink-0">
                    <img src="{{ asset('images/duren-logo.jpg') }}" alt="DuREN" class="w-full h-full object-cover">
                </div>
                <span class="font-extrabold text-[18px] tracking-tight text-white">DuREN</span>
            </a>

            <div class="flex items-center gap-2">
                <a href="{{ url('/') }}" class="glass-nav-pill px-4 py-2 rounded-full text-[12.5px] font-medium">
                    Beranda
                </a>
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('buyer.catalog') }}" class="glass-nav-admin px-4 py-2 rounded-full text-[12.5px] font-semibold">
                        {{ auth()->user()->isAdmin() ? 'Portal Admin' : 'Katalog Toko' }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="glass-nav-pill-active px-4 py-2 rounded-full text-[12.5px] font-bold">
                        Masuk
                    </a>
                @endauth
            </div>
        </header>
    </div>

    {{-- Main 403 Glass Card --}}
    <main class="relative z-10 flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8 py-12">
        <div class="w-full max-w-[620px] glass-card p-7 sm:p-10 text-center space-y-6">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#FEE4E2] border border-white text-[#B42318] text-[12px] font-extrabold tracking-wide uppercase">
                <span aria-hidden="true" class="material-symbols-outlined text-[16px]">gpp_bad</span>
                <span>Kesalahan 403 • Akses Terbatas</span>
            </div>

            <div class="mx-auto w-20 h-20 rounded-[24px] glass-forest flex items-center justify-center">
                <span aria-hidden="true" class="material-symbols-outlined text-[40px] text-[#A8E832]">lock</span>
            </div>

            <div class="space-y-2">
                <h1 class="text-[28px] sm:text-[34px] font-extrabold tracking-tight text-[#1B1E19] leading-tight">
                    Akses Halaman Ditolak
                </h1>
                <p class="text-[14.5px] sm:text-[15.5px] text-[#3E473B] leading-relaxed max-w-[460px] mx-auto">
                    {{ isset($exception) && $exception->getMessage() ? $exception->getMessage() : 'Anda tidak memiliki akses ke halaman ini.' }}
                </p>
                <p class="text-[12.5px] text-[#556052]">
                    Peran akun Anda tidak diizinkan membuka area ini. Silakan kembali ke halaman yang sesuai dengan hak akses Anda.
                </p>
            </div>

            <div class="pt-2 flex flex-wrap items-center justify-center gap-3">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="pill-btn-dark h-11 px-6 text-[13.5px] inline-flex items-center gap-2">
                            <span aria-hidden="true" class="material-symbols-outlined text-[18px]">space_dashboard</span>
                            <span>Kembali ke Portal Admin</span>
                        </a>
                    @elseif(auth()->user()->isBuyer())
                        <a href="{{ route('buyer.catalog') }}" class="pill-btn-dark h-11 px-6 text-[13.5px] inline-flex items-center gap-2">
                            <span aria-hidden="true" class="material-symbols-outlined text-[18px]">storefront</span>
                            <span>Kembali ke Katalog</span>
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="pill-btn-dark h-11 px-6 text-[13.5px] inline-flex items-center gap-2">
                        <span aria-hidden="true" class="material-symbols-outlined text-[18px]">login</span>
                        <span>Masuk ke Akun</span>
                    </a>
                @endauth

                <a href="{{ url('/') }}" class="pill-btn-glass h-11 px-6 text-[13.5px] inline-flex items-center gap-2">
                    <span aria-hidden="true" class="material-symbols-outlined text-[18px]">home</span>
                    <span>Ke Beranda DuREN</span>
                </a>
            </div>
        </div>
    </main>

</body>
</html>
