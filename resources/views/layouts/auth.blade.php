<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Masuk — DuREN' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-[#F1F3EC] text-[#1B1E19] relative antialiased flex flex-col min-h-dvh w-full overflow-x-hidden font-sans selection:bg-[#DCEAD0] selection:text-[#1B1E19]">

    {{-- Ambient Blurred Background Orbs --}}
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 overflow-hidden z-0">
        <div class="absolute -top-24 left-1/2 -translate-x-1/2 w-[560px] h-[160px] rounded-full bg-[#A8E832]/20 blur-[90px]"></div>
        <div class="absolute top-28 -left-24 w-[480px] h-[480px] rounded-full bg-[#C5D8BC]/55 blur-[95px]"></div>
        <div class="absolute bottom-0 -right-24 w-[520px] h-[520px] rounded-full bg-[#DCEAD0]/65 blur-[95px]"></div>
    </div>

    {{-- Floating Dark Navbar --}}
    <div class="relative z-40 px-4 sm:px-6 lg:px-8 pt-4">
        <header class="glass-navbar max-w-[1220px] mx-auto h-[64px] rounded-full pl-3.5 pr-2.5 flex items-center justify-between gap-3">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 shrink-0">
                <div class="w-9 h-9 rounded-[11px] bg-[#F5F6F1] border border-white/95 overflow-hidden shrink-0">
                    <img src="{{ asset('images/duren-logo.jpg') }}" alt="DuREN" class="w-full h-full object-cover">
                </div>
                <span class="font-extrabold text-[18px] tracking-tight text-white">DuREN</span>
            </a>

            <nav aria-label="Navigasi publik" class="hidden md:flex items-center gap-2">
                <a href="{{ url('/') }}" class="glass-nav-pill px-4 py-2 rounded-full text-[13px] font-medium">Beranda</a>
                <a href="{{ url('/#koleksi-durian') }}" class="glass-nav-pill px-4 py-2 rounded-full text-[13px] font-medium">Koleksi Durian</a>
                <a href="{{ url('/artikel') }}" class="glass-nav-pill px-4 py-2 rounded-full text-[13px] font-medium">Edukasi</a>
            </nav>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('login') }}" @if(request()->routeIs('login')) aria-current="page" @endif class="px-4 py-2 rounded-full text-[12.5px] {{ request()->routeIs('login') ? 'glass-nav-pill-active font-bold' : 'glass-nav-pill font-medium' }}">
                    Masuk
                </a>
                <a href="{{ route('register') }}" @if(request()->routeIs('register')) aria-current="page" @endif class="px-4 py-2 rounded-full text-[12.5px] {{ request()->routeIs('register') ? 'glass-nav-pill-active font-bold' : 'glass-nav-admin font-semibold' }}">
                    Daftar
                </a>
            </div>
        </header>
    </div>

    <main class="relative z-10 flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8 py-8">
        <div class="w-full max-w-[1100px]">
            @yield('content')
        </div>
    </main>

    @stack('scripts')
</body>
</html>
