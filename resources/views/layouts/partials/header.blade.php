<!-- HEADER TETAP 72px -->
<header class="fixed top-0 left-0 right-0 h-[72px] bg-white border-b border-[#E4E9DA] px-6 lg:px-[48px] flex items-center justify-between z-50">
    <!-- Kiri: Logo Kotak + Teks -->
    <a href="{{ (auth()->check() && auth()->user()->role === 'admin') ? url('/admin') : url('/katalog') }}" class="flex items-center space-x-3 shrink-0">
        <div class="w-9 h-9 rounded-[12px] bg-[#E3F1DC] flex items-center justify-center">
            <span class="material-symbols-outlined text-[#4E6B43] text-[22px]">eco</span>
        </div>
        <span class="text-[20px] font-semibold text-[#1F261D] tracking-tight">DuREN</span>
    </a>

    <!-- Tengah: Navigasi Khusus Pembeli (Storefront E-Commerce Navbar) -->
    @if(auth()->check() && auth()->user()->role === 'buyer')
        <nav aria-label="Navigasi pembeli" class="hidden md:flex items-center space-x-1 lg:space-x-3">
            <a href="{{ route('buyer.catalog') }}" @if(request()->is('katalog*')) aria-current="page" @endif class="px-3.5 py-2 rounded-[12px] text-[14px] font-medium transition-all {{ request()->is('katalog*') ? 'bg-[#E3F1DC] text-[#1F3318] font-semibold' : 'text-[#4A5246] hover:bg-[#F8FAF2] hover:text-[#1F261D]' }}">
                Katalog Durian
            </a>
            <a href="{{ route('buyer.cart') }}" @if(request()->is('keranjang*')) aria-current="page" @endif class="px-3.5 py-2 rounded-[12px] text-[14px] font-medium transition-all flex items-center gap-1.5 {{ request()->is('keranjang*') ? 'bg-[#E3F1DC] text-[#1F3318] font-semibold' : 'text-[#4A5246] hover:bg-[#F8FAF2] hover:text-[#1F261D]' }}">
                <span>Keranjang</span>
                @if(($cartItemCount ?? 0) > 0)
                    <span class="min-w-[20px] h-5 px-1.5 rounded-full bg-[#F2D98A] text-[#5C4A12] text-[11px] font-bold flex items-center justify-center">{{ $cartItemCount }}</span>
                @endif
            </a>
            <a href="{{ route('buyer.orders') }}" @if(request()->is('pesanan*')) aria-current="page" @endif class="px-3.5 py-2 rounded-[12px] text-[14px] font-medium transition-all {{ request()->is('pesanan*') ? 'bg-[#E3F1DC] text-[#1F3318] font-semibold' : 'text-[#4A5246] hover:bg-[#F8FAF2] hover:text-[#1F261D]' }}">
                Pesanan Saya
            </a>
            <a href="{{ route('articles.index') }}" @if(request()->is('artikel*')) aria-current="page" @endif class="px-3.5 py-2 rounded-[12px] text-[14px] font-medium transition-all {{ request()->is('artikel*') ? 'bg-[#E3F1DC] text-[#1F3318] font-semibold' : 'text-[#4A5246] hover:bg-[#F8FAF2] hover:text-[#1F261D]' }}">
                Artikel
            </a>
            <a href="{{ route('buyer.rules') }}" @if(request()->is('aturan-garansi*')) aria-current="page" @endif class="px-3.5 py-2 rounded-[12px] text-[14px] font-medium transition-all {{ request()->is('aturan-garansi*') ? 'bg-[#E3F1DC] text-[#1F3318] font-semibold' : 'text-[#4A5246] hover:bg-[#F8FAF2] hover:text-[#1F261D]' }}">
                Aturan &amp; Garansi
            </a>
        </nav>

        <details class="md:hidden relative">
            <summary class="list-none h-10 px-3 rounded-[12px] border border-[#E4E9DA] bg-white flex items-center gap-1.5 text-[13px] font-medium text-[#1F261D] cursor-pointer">
                <span class="material-symbols-outlined text-[20px]">menu</span>
                <span>Menu</span>
                @if(($cartItemCount ?? 0) > 0)
                    <span class="min-w-[18px] h-[18px] px-1 rounded-full bg-[#F2D98A] text-[#5C4A12] text-[10px] font-bold flex items-center justify-center">{{ $cartItemCount }}</span>
                @endif
            </summary>
            <nav aria-label="Menu navigasi mobile" class="absolute right-0 mt-2 w-56 rounded-[16px] bg-white border border-[#E4E9DA] shadow-lg p-2 flex flex-col gap-1 z-50">
                <a href="{{ route('buyer.catalog') }}" class="px-3 py-2 rounded-[10px] text-[13px] font-medium {{ request()->is('katalog*') ? 'bg-[#E3F1DC] text-[#1F3318] font-semibold' : 'text-[#4A5246] hover:bg-[#F8FAF2]' }}">Katalog Durian</a>
                <a href="{{ route('buyer.cart') }}" class="px-3 py-2 rounded-[10px] text-[13px] font-medium flex items-center justify-between {{ request()->is('keranjang*') ? 'bg-[#E3F1DC] text-[#1F3318] font-semibold' : 'text-[#4A5246] hover:bg-[#F8FAF2]' }}">
                    <span>Keranjang</span>
                    @if(($cartItemCount ?? 0) > 0)
                        <span class="px-2 py-0.5 rounded-full bg-[#F2D98A] text-[#5C4A12] text-[11px] font-bold">{{ $cartItemCount }}</span>
                    @endif
                </a>
                <a href="{{ route('buyer.orders') }}" class="px-3 py-2 rounded-[10px] text-[13px] font-medium {{ request()->is('pesanan*') ? 'bg-[#E3F1DC] text-[#1F3318] font-semibold' : 'text-[#4A5246] hover:bg-[#F8FAF2]' }}">Pesanan Saya</a>
                <a href="{{ route('articles.index') }}" class="px-3 py-2 rounded-[10px] text-[13px] font-medium {{ request()->is('artikel*') ? 'bg-[#E3F1DC] text-[#1F3318] font-semibold' : 'text-[#4A5246] hover:bg-[#F8FAF2]' }}">Artikel</a>
                <a href="{{ route('buyer.rules') }}" class="px-3 py-2 rounded-[10px] text-[13px] font-medium {{ request()->is('aturan-garansi*') ? 'bg-[#E3F1DC] text-[#1F3318] font-semibold' : 'text-[#4A5246] hover:bg-[#F8FAF2]' }}">Aturan &amp; Garansi</a>
            </nav>
        </details>
    @endif

    <!-- Kanan: Profil & Tombol Keluar -->
    <div class="flex items-center space-x-3 lg:space-x-5">
        <a href="{{ (auth()->check() && auth()->user()->role === 'admin') ? route('admin.profile') : route('buyer.profile') }}" class="flex items-center space-x-2.5 hover:opacity-80 transition-opacity">
            <div class="w-8 h-8 rounded-full bg-[#E3F1DC] flex items-center justify-center text-[#3F5B34]">
                <span class="material-symbols-outlined text-[18px]">person</span>
            </div>
            <span class="text-[14px] font-medium text-[#1F261D] hidden sm:inline">{{ auth()->user()->name ?? 'Pengguna' }}</span>
        </a>
        <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf
            <button type="submit" class="h-10 px-3.5 lg:px-4 rounded-[14px] border border-[#E4E9DA] bg-white hover:bg-[#F8FAF2] text-[#4A5246] hover:text-[#1F261D] flex items-center space-x-1.5 lg:space-x-2 text-[14px] font-medium transition-colors cursor-pointer" title="Keluar">
                <span class="material-symbols-outlined text-[18px]">logout</span>
                <span class="hidden sm:inline">Keluar</span>
            </button>
        </form>
    </div>
</header>
