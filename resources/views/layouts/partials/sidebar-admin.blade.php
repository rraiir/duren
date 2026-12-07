@php
    $currentFilter = request()->get('filter');
    $isVerifikasi = request()->is('admin/verifikasi-bayar*') || (request()->is('admin/pesanan*') && $currentFilter === 'verify');

    $isDashboardActive = request()->is('admin') && !request()->is('admin/*');
    $isDurianActive = request()->is('admin/durian*');
    $isKategoriActive = request()->is('admin/kategori*');
    $isPesananActive = request()->is('admin/pesanan*') && !$isVerifikasi;
    $isVerifikasiActive = $isVerifikasi;
    $isPembeliActive = request()->is('admin/pembeli*');
    $isArtikelActive = request()->is('admin/artikel*');
    $isLaporanActive = request()->is('admin/laporan*');
    $isPengaturanActive = request()->is('admin/pengaturan*');
    $isProfileActive = request()->is('admin/profil*');

    $adminNav = [
        ['label' => 'Dashboard', 'url' => url('/admin'), 'active' => $isDashboardActive],
        ['label' => 'Kelola Durian', 'url' => url('/admin/durian'), 'active' => $isDurianActive],
        ['label' => 'Kategori Durian', 'url' => route('admin.categories.index'), 'active' => $isKategoriActive],
        ['label' => 'Kelola Pesanan', 'url' => url('/admin/pesanan'), 'active' => $isPesananActive],
        ['label' => 'Verifikasi Bayar', 'url' => url('/admin/verifikasi-bayar'), 'active' => $isVerifikasiActive],
        ['label' => 'Data Pembeli', 'url' => url('/admin/pembeli'), 'active' => $isPembeliActive],
        ['label' => 'Kelola Artikel', 'url' => url('/admin/artikel'), 'active' => $isArtikelActive],
        ['label' => 'Laporan', 'url' => url('/admin/laporan'), 'active' => $isLaporanActive],
        ['label' => 'Pengaturan', 'url' => url('/admin/pengaturan'), 'active' => $isPengaturanActive],
    ];
@endphp

{{-- MOBILE TOP ADMIN BAR (< lg) --}}
<div class="lg:hidden fixed top-4 left-4 right-4 z-50">
    <div class="glass-navbar h-[60px] rounded-full px-3 flex items-center justify-between gap-3">
        <a href="{{ url('/admin') }}" class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-[11px] bg-[#F5F6F1] border border-white overflow-hidden shrink-0">
                <img src="{{ asset('images/duren-logo.jpg') }}" alt="DuREN" class="w-full h-full object-cover">
            </div>
            <div>
                <p class="font-extrabold text-[15px] leading-tight text-white">DuREN</p>
                <p class="text-[10.5px] font-semibold text-[#A8E832] leading-tight">Admin</p>
            </div>
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ url('/') }}" class="glass-nav-admin px-3 py-1.5 rounded-full text-[11.5px] font-semibold">Beranda</a>
            <button type="button" popovertarget="admin-mobile-menu" popovertargetaction="toggle" aria-controls="admin-mobile-menu" aria-label="Menu Admin" class="glass-nav-pill w-9 h-9 rounded-full flex items-center justify-center cursor-pointer">
                <span class="material-symbols-outlined text-[20px]">menu</span>
            </button>
        </div>
    </div>

    <nav id="admin-mobile-menu" popover="auto" aria-label="Navigasi mobile admin" class="glass-popover-nav text-white space-y-1.5">
        @foreach($adminNav as $item)
            <a href="{{ $item['url'] }}" @if($item['active']) aria-current="page" @endif class="flex items-center gap-2.5 px-4 py-2.5 rounded-full text-[13px] font-semibold {{ $item['active'] ? 'bg-white text-[#1B1E19]' : 'text-white/90 hover:bg-white/10' }}">
                <span class="w-2 h-2 rounded-full {{ $item['active'] ? 'bg-[#1B1E19]' : 'bg-[#A8E832]' }}"></span>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
        <a href="{{ route('admin.profile') }}" @if($isProfileActive) aria-current="page" @endif class="flex items-center gap-2.5 px-4 py-2.5 rounded-full text-[13px] font-semibold {{ $isProfileActive ? 'bg-white text-[#1B1E19]' : 'text-white/90 hover:bg-white/10' }}">
            <span class="w-2 h-2 rounded-full {{ $isProfileActive ? 'bg-[#1B1E19]' : 'bg-[#A8E832]' }}"></span>
            <span>Profil Admin</span>
        </a>
        <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-white/15">
            @csrf
            <button type="submit" class="w-full py-2 rounded-full bg-white/15 text-white text-[12.5px] font-semibold cursor-pointer">Keluar Akun</button>
        </form>
    </nav>
</div>

{{-- DESKTOP FLOATING DARK FROSTED GLASS SIDEBAR (lg+) --}}
<aside class="hidden lg:flex flex-col glass-sidebar fixed top-4 left-4 bottom-4 w-[244px] rounded-[28px] p-4 z-40">
    {{-- Brand Top --}}
    <a href="{{ url('/admin') }}" class="flex items-center gap-3 px-1.5 pt-1 pb-5 shrink-0">
        <div class="w-[42px] h-[42px] rounded-[12px] bg-[#F5F6F1] border border-white/95 overflow-hidden shrink-0">
            <img src="{{ asset('images/duren-logo.jpg') }}" alt="DuREN" class="w-full h-full object-cover">
        </div>
        <div>
            <p class="font-extrabold text-[19px] leading-tight text-white">DuREN</p>
            <p class="text-[11.5px] font-semibold text-[#A8E832] leading-tight">Admin</p>
        </div>
    </a>

    {{-- Navigasi Pil Kaca --}}
    <nav aria-label="Menu Admin" class="flex-1 overflow-y-auto space-y-2 pr-0.5">
        @foreach($adminNav as $item)
            <a href="{{ $item['url'] }}" @if($item['active']) aria-current="page" @endif
               class="h-[42px] px-4 rounded-full flex items-center gap-3 transition-all text-[13px] {{ $item['active'] ? 'glass-nav-pill-active' : 'glass-nav-pill font-medium' }}">
                <span class="w-2 h-2 rounded-full shrink-0 {{ $item['active'] ? 'bg-[#1B1E19]' : 'bg-[#A8E832]' }}"></span>
                <span class="truncate">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    {{-- Bagian Bawah: Kartu Profil Foto Asli + Mode Beranda + Keluar --}}
    <div class="pt-4 mt-3 space-y-2.5 shrink-0">
        <a href="{{ route('admin.profile') }}" @if($isProfileActive) aria-current="page" @endif class="flex items-center gap-2.5 p-2.5 rounded-[18px] border {{ $isProfileActive ? 'border-white bg-white/95 text-[#1B1E19]' : 'border-white/45 bg-white/10 text-white hover:bg-white/18' }} transition-colors">
            <span aria-hidden="true" class="w-9 h-9 inline-flex items-center justify-center rounded-full bg-[#DCEAD0] text-[#2C502E] shrink-0">
                <span class="material-symbols-outlined text-[18px]">person</span>
            </span>
            <div class="min-w-0 flex-1">
                <p class="text-[12.5px] font-bold truncate leading-tight">{{ auth()->user()->name ?? 'Admin' }}</p>
                <p class="text-[10.5px] {{ $isProfileActive ? 'text-[#556052]' : 'text-[#DCEAD0]' }} truncate leading-tight mt-0.5">Admin</p>
            </div>
        </a>

        <a href="{{ url('/') }}" class="glass-nav-admin h-10 px-4 rounded-full flex items-center justify-center gap-1.5 text-[12px] font-bold text-white">
            <span>Beranda Toko</span>
            <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full h-9 rounded-full border border-white/40 bg-white/10 hover:bg-white/20 text-white text-[12px] font-semibold flex items-center justify-center gap-1.5 transition-colors cursor-pointer">
                <span class="material-symbols-outlined text-[15px]">logout</span>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>
