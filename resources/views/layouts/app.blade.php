<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? ($namaSistem ?? 'DuREN') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="relative min-h-dvh w-full bg-[#F1F3EC] text-[#1B1E19] overflow-x-hidden font-sans selection:bg-[#DCEAD0] selection:text-[#1B1E19]">

    {{-- Ambient Blurred Glass Refraction Orbs (Mengacu Figma Canvas) --}}
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 overflow-hidden z-0">
        <div class="absolute -top-24 left-1/2 -translate-x-1/2 w-[620px] h-[180px] rounded-full bg-[#A8E832]/20 blur-[90px]"></div>
        <div class="absolute -top-20 -right-24 w-[520px] h-[520px] rounded-full bg-[#C5D8BC]/55 blur-[95px]"></div>
        <div class="absolute top-[380px] -left-28 w-[480px] h-[480px] rounded-full bg-[#E3ECD2]/65 blur-[95px]"></div>
    </div>

    @php
        $role = $sidebarRole ?? (auth()->check() ? (auth()->user()->isAdmin() ? 'admin' : 'buyer') : (request()->is('admin*') ? 'admin' : 'buyer'));
    @endphp

    @if($role === 'admin')
        {{-- TATA LETAK ADMIN: Sidebar Floating Kaca Gelap di Kiri (Admin Portal) --}}
        @include('layouts.partials.sidebar-admin')

        <main class="relative z-10 lg:pl-[284px] pr-4 sm:pr-6 lg:pr-8 pl-4 sm:pl-6 pt-24 lg:pt-8 pb-12 min-h-dvh">
            <div class="max-w-[1220px] mx-auto">
    @else
        {{-- TATA LETAK PEMBELI: Storefront Konsumen Penuh + Navbar Pil Kaca Mengambang (Non-Dashboard) --}}
        @include('layouts.partials.header')

        <main class="relative z-10 max-w-[1260px] mx-auto px-4 sm:px-6 lg:px-8 pt-28 pb-16 min-h-dvh">
            <div>
    @endif
                {{-- Pesan Flash Terpusat Bergaya Glass Pill --}}
                @if(session('success'))
                    <div id="flash-success" role="status" class="mb-6 flex items-center gap-3 px-4 py-3 rounded-[18px] bg-[#DCEAD0]/90 backdrop-blur-md border border-white text-[#1B1E19] shadow-sm">
                        <span aria-hidden="true" class="material-symbols-outlined text-[#2C502E] text-[20px] shrink-0">check_circle</span>
                        <span class="text-[13.5px] font-semibold leading-snug">{{ session('success') }}</span>
                        <button type="button" data-dismiss="flash-success" aria-label="Tutup notifikasi" class="ml-auto text-[#3E473B] hover:text-[#1B1E19] shrink-0 cursor-pointer">
                            <span aria-hidden="true" class="material-symbols-outlined text-[18px]">close</span>
                        </button>
                    </div>
                @endif
                @if(session('error'))
                    <div id="flash-error" role="alert" class="mb-6 flex items-center gap-3 px-4 py-3 rounded-[18px] bg-[#FEE4E2]/90 backdrop-blur-md border border-white text-[#912018] shadow-sm">
                        <span aria-hidden="true" class="material-symbols-outlined text-[#B42318] text-[20px] shrink-0">error</span>
                        <span class="text-[13.5px] font-semibold leading-snug">{{ session('error') }}</span>
                        <button type="button" data-dismiss="flash-error" aria-label="Tutup notifikasi" class="ml-auto text-[#912018] hover:opacity-70 shrink-0 cursor-pointer">
                            <span aria-hidden="true" class="material-symbols-outlined text-[18px]">close</span>
                        </button>
                    </div>
                @endif
                @if(session('info'))
                    <div id="flash-info" role="status" class="mb-6 flex items-center gap-3 px-4 py-3 rounded-[18px] bg-white/85 backdrop-blur-md border border-white text-[#1B1E19] shadow-sm">
                        <span aria-hidden="true" class="material-symbols-outlined text-[#2C502E] text-[20px] shrink-0">info</span>
                        <span class="text-[13.5px] font-semibold leading-snug">{{ session('info') }}</span>
                        <button type="button" data-dismiss="flash-info" aria-label="Tutup notifikasi" class="ml-auto text-[#556052] hover:text-[#1B1E19] shrink-0 cursor-pointer">
                            <span aria-hidden="true" class="material-symbols-outlined text-[18px]">close</span>
                        </button>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>

    @if($role !== 'admin')
        <footer class="relative z-10 max-w-[1260px] mx-auto px-4 sm:px-6 lg:px-8 pb-8">
            <div class="glass-card px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-[12.5px] text-[#556052]">
                <div class="flex items-center gap-2.5 font-semibold text-[#1B1E19]">
                    <img src="{{ asset('images/duren-logo.jpg') }}" alt="Logo DuREN" class="w-6 h-6 rounded-[7px] object-cover border border-white">
                    <span>{{ $namaSistem ?? 'DuREN' }} • {{ $taglineSistem ?? 'Pusat Durian Utuh Terpilih' }}</span>
                </div>
                <div class="text-center sm:text-right">
                    Garansi Kesegaran Video Unboxing • Surabaya &amp; Sekitarnya • © {{ date('Y') }}
                </div>
            </div>
        </footer>
    @endif

    @stack('scripts')
</body>
</html>
