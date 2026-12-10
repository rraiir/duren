<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $title ?? 'DuREN')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-[#F1F3EC] text-[#1B1E19] relative antialiased flex flex-col min-h-dvh w-full overflow-x-hidden font-sans selection:bg-[#DCEAD0] selection:text-[#1B1E19]">

    <x-orchard-backdrop />

    {{-- Floating Dark Navbar --}}
    <div class="relative z-40 px-4 sm:px-6 lg:px-8 pt-4">
        <header class="glass-navbar glass-navbar-clear max-w-[1220px] mx-auto h-[64px] rounded-full pl-3.5 pr-2.5 flex items-center justify-between gap-3">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 shrink-0">
                <div class="w-9 h-9 rounded-[11px] bg-[#F5F6F1] border border-white/95 overflow-hidden shrink-0">
                    <img src="{{ asset('images/duren-logo.jpg') }}" alt="DuREN" class="w-full h-full object-cover">
                </div>
                <span class="font-extrabold text-[18px] tracking-tight text-white">DuREN</span>
            </a>

            <nav aria-label="Navigasi publik" class="hidden md:flex items-center gap-2">
                <a href="{{ url('/') }}" class="glass-nav-pill px-4 py-2 rounded-full text-[13px] font-medium">Beranda</a>
                <a href="{{ url('/#koleksi-durian') }}" class="glass-nav-pill px-4 py-2 rounded-full text-[13px] font-medium">Katalog</a>
                <a href="{{ url('/artikel') }}" class="glass-nav-pill px-4 py-2 rounded-full text-[13px] font-medium">Artikel</a>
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
        <div class="relative isolate mx-auto w-full max-w-[960px] pt-[88px] pb-5 sm:py-12">
            <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 -inset-x-4 -z-10 overflow-hidden sm:inset-x-0">
                <img src="{{ asset('images/login-glass-wave.webp') }}" alt="" width="1160" height="580" decoding="async"
                    class="absolute top-1/2 left-1/2 w-[155%] max-w-none -translate-x-1/2 -translate-y-1/2 sm:w-full">
            </div>

            <button type="button" disabled data-hero-fruit aria-label="Durian. Tahan atau gunakan tombol panah untuk menggeser."
                class="absolute top-0 right-[8%] z-10 w-[96px] rounded-full sm:top-2 sm:right-[4%] sm:w-[145px] lg:top-8 lg:right-[12%] lg:w-[158px]">
                <img src="{{ asset('images/hero-durian.webp') }}" alt="Durian utuh" width="820" height="750" draggable="false"
                    class="pointer-events-none block h-auto w-full">
            </button>

            <div class="auth-glass-panel relative z-30 mx-auto max-w-[440px] rounded-[30px] p-6 sm:p-9">
                <div class="mb-6">
                    <h1 class="text-center text-[28px] font-extrabold tracking-tight text-[#214024] sm:text-[32px]">@yield('heading')</h1>
                </div>
                @yield('content')
            </div>
        </div>
    </main>

    @stack('scripts')
</body>
</html>
