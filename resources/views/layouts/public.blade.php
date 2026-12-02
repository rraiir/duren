<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DuREN - Pusat Durian Utuh Terpilih')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-[#F1F3EC] text-[#1B1E19] min-h-dvh relative overflow-x-hidden font-sans selection:bg-[#DCEAD0] selection:text-[#1B1E19]">

    {{-- Ornamen Refraksi Kaca Latar Belakang --}}
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 overflow-hidden z-0">
        <div class="absolute -top-24 left-1/2 -translate-x-1/2 w-[620px] h-[180px] rounded-full bg-[#A8E832]/20 blur-[90px]"></div>
        <div class="absolute top-12 -right-24 w-[480px] h-[480px] rounded-full bg-[#C5D8BC]/55 blur-[95px]"></div>
        <div class="absolute top-[600px] -left-24 w-[460px] h-[460px] rounded-full bg-[#E3ECD2]/65 blur-[95px]"></div>
    </div>

    {{-- Floating Dark Frosted Glass Top Navbar --}}
    <div class="fixed top-4 left-0 right-0 z-50 px-4 sm:px-6 lg:px-8">
        <header class="glass-navbar max-w-[1220px] mx-auto h-[64px] rounded-full pl-3 sm:pl-4 pr-2.5 flex items-center justify-between gap-3">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 shrink-0 focus-visible:outline-white">
                <div class="w-9 h-9 rounded-[11px] bg-[#F5F6F1] border border-white/95 overflow-hidden flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/duren-logo.jpg') }}" alt="DuREN" class="w-full h-full object-cover">
                </div>
                <span class="font-extrabold text-[18px] tracking-tight text-white">DuREN</span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-2">
                <a href="{{ url('/') }}" @if(request()->is('/')) aria-current="page" @endif class="px-[18px] py-[8px] rounded-full text-[13.5px] {{ request()->is('/') ? 'glass-nav-pill-active' : 'glass-nav-pill font-medium' }}">
                    Jelajah
                </a>
                <a href="{{ auth()->check() && auth()->user()->role === 'buyer' ? route('buyer.catalog') : url('/#koleksi-durian') }}" class="glass-nav-pill font-medium px-[18px] py-[8px] rounded-full text-[13.5px]">
                    Koleksi Durian
                </a>
                <a href="{{ url('/artikel') }}" @if(request()->is('artikel*')) aria-current="page" @endif class="px-[18px] py-[8px] rounded-full text-[13.5px] {{ request()->is('artikel*') ? 'glass-nav-pill-active' : 'glass-nav-pill font-medium' }}">
                    Edukasi
                </a>
            </nav>

            <div class="flex items-center gap-2 shrink-0">
                @auth
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('buyer.catalog') }}" class="glass-nav-admin px-4 py-[8px] rounded-full text-[12.5px] font-semibold flex items-center gap-1.5">
                        <span aria-hidden="true" class="material-symbols-outlined text-[16px]">{{ auth()->user()->role === 'admin' ? 'space_dashboard' : 'storefront' }}</span>
                        <span>{{ auth()->user()->role === 'admin' ? 'Portal Admin' : 'Katalog Toko' }}</span>
                    </a>
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.profile') : route('buyer.profile') }}" aria-label="Profil {{ auth()->user()->name }}" class="w-9 h-9 rounded-full overflow-hidden border border-white/80 shrink-0 hidden sm:block">
                        <img src="{{ asset(auth()->user()->role === 'admin' ? 'images/avatar-admin.jpg' : 'images/avatar-buyer.jpg') }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover object-top">
                    </a>
                @else
                    <a href="{{ url('/login') }}" class="glass-nav-pill hidden sm:inline-flex items-center px-4 py-[8px] rounded-full text-[13px] font-medium">
                        Masuk
                    </a>
                    <a href="{{ url('/daftar') }}" class="glass-nav-pill-active inline-flex items-center px-4 py-[8px] rounded-full text-[13px] font-bold">
                        Daftar
                    </a>
                @endauth

                {{-- Mobile Menu Toggle (Popover API) --}}
                <button type="button" popovertarget="public-mobile-menu" popovertargetaction="toggle" aria-controls="public-mobile-menu" aria-label="Buka menu navigasi" class="md:hidden glass-nav-pill w-9 h-9 rounded-full flex items-center justify-center cursor-pointer">
                    <span class="material-symbols-outlined text-[20px]">menu</span>
                </button>
            </div>
        </header>

        <nav id="public-mobile-menu" popover="auto" aria-label="Menu mobile" class="glass-popover-nav text-white space-y-2">
            <a href="{{ url('/') }}" @if(request()->is('/')) aria-current="page" @endif class="block px-4 py-2.5 rounded-full text-[13.5px] font-semibold {{ request()->is('/') ? 'bg-white text-[#1B1E19]' : 'text-white/90 hover:bg-white/10' }}">Jelajah</a>
            <a href="{{ auth()->check() && auth()->user()->role === 'buyer' ? route('buyer.catalog') : url('/#koleksi-durian') }}" class="block px-4 py-2.5 rounded-full text-[13.5px] font-semibold text-white/90 hover:bg-white/10">Koleksi Durian</a>
            <a href="{{ url('/artikel') }}" @if(request()->is('artikel*')) aria-current="page" @endif class="block px-4 py-2.5 rounded-full text-[13.5px] font-semibold {{ request()->is('artikel*') ? 'bg-white text-[#1B1E19]' : 'text-white/90 hover:bg-white/10' }}">Edukasi</a>
            @guest
                <div class="pt-2 border-t border-white/15 flex gap-2">
                    <a href="{{ url('/login') }}" class="flex-1 text-center py-2 rounded-full border border-white/50 text-[13px] font-semibold">Masuk</a>
                    <a href="{{ url('/daftar') }}" class="flex-1 text-center py-2 rounded-full bg-white text-[#1B1E19] text-[13px] font-bold">Daftar</a>
                </div>
            @endguest
        </nav>
    </div>

    <main class="relative z-10 w-full">
        @yield('content')
    </main>

    {{-- Footer Minimal Bersih --}}
    <footer class="relative z-10 max-w-[1220px] mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="glass-card px-6 py-5 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/duren-logo.jpg') }}" alt="DuREN" class="w-8 h-8 rounded-[10px] object-cover border border-white">
                <div>
                    <p class="font-bold text-[14px] text-[#1B1E19]">{{ $namaSistem ?? 'DuREN' }} Official</p>
                    <p class="text-[12px] text-[#556052]">{{ $taglineSistem ?? 'Pusat Durian Utuh Berkualitas' }}</p>
                </div>
            </div>
            <nav aria-label="Navigasi footer" class="flex flex-wrap items-center justify-center gap-6 text-[13px] font-semibold text-[#3E473B]">
                <a href="{{ url('/') }}" class="hover:text-[#2C502E] transition-colors">Beranda</a>
                <a href="{{ url('/artikel') }}" class="hover:text-[#2C502E] transition-colors">Edukasi</a>
                <a href="{{ url('/login') }}" class="hover:text-[#2C502E] transition-colors">Masuk Pembeli</a>
                <a href="{{ url('/daftar') }}" class="hover:text-[#2C502E] transition-colors">Daftar Gratis</a>
            </nav>
            <p class="text-[12.5px] text-[#556052]">© {{ date('Y') }} DuREN Indonesia</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
