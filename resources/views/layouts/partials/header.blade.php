{{-- NAVBAR MENGAMBANG PEMBELI: Kaca Frosted Gelap Pil (Non-Dashboard Consumer Storefront) --}}
<div class="fixed top-4 left-0 right-0 z-50 px-4 sm:px-6 lg:px-8">
    <header class="glass-navbar max-w-[1220px] mx-auto h-[64px] rounded-full pl-3 sm:pl-4 pr-2.5 flex items-center justify-between gap-2 sm:gap-4">
        {{-- Kiri: Logo Emblem Asli + Nama Brand --}}
        <a href="{{ route('buyer.catalog') }}" class="flex items-center gap-2.5 shrink-0 focus-visible:outline-white">
            <div class="w-9 h-9 rounded-[11px] bg-[#F5F6F1] border border-white/95 overflow-hidden flex items-center justify-center shrink-0">
                <img src="{{ asset('images/duren-logo.jpg') }}" alt="Logo DuREN" class="w-full h-full object-cover">
            </div>
            <span class="font-extrabold text-[18px] tracking-tight text-white">DuREN</span>
        </a>

        {{-- Tengah: Navigasi Konsumen --}}
        @if(auth()->check() && auth()->user()->role === 'buyer')
            <nav aria-label="Navigasi pembeli" class="hidden md:flex items-center gap-2">
                <a href="{{ route('buyer.catalog') }}" @if(request()->is('katalog*')) aria-current="page" @endif class="px-[18px] py-[8px] rounded-full text-[13px] transition-all {{ request()->is('katalog*') ? 'glass-nav-pill-active' : 'glass-nav-pill font-medium' }}">
                    Jelajah
                </a>
                <a href="{{ route('buyer.orders') }}" @if(request()->is('pesanan*')) aria-current="page" @endif class="px-[18px] py-[8px] rounded-full text-[13px] transition-all {{ request()->is('pesanan*') ? 'glass-nav-pill-active' : 'glass-nav-pill font-medium' }}">
                    Riwayat
                </a>
                <a href="{{ route('articles.index') }}" @if(request()->is('artikel*')) aria-current="page" @endif class="px-[18px] py-[8px] rounded-full text-[13px] transition-all {{ request()->is('artikel*') ? 'glass-nav-pill-active' : 'glass-nav-pill font-medium' }}">
                    Edukasi
                </a>
                <a href="{{ route('buyer.rules') }}" @if(request()->is('aturan-garansi*')) aria-current="page" @endif class="px-[16px] py-[8px] rounded-full text-[13px] transition-all {{ request()->is('aturan-garansi*') ? 'glass-nav-pill-active' : 'glass-nav-pill font-medium' }}">
                    Garansi
                </a>
            </nav>
        @endif

        {{-- Kanan: Keranjang + Profil Foto Asli + Keluar --}}
        <div class="flex items-center gap-2 shrink-0">
            @if(auth()->check() && auth()->user()->role === 'buyer')
                <a href="{{ route('buyer.cart') }}" @if(request()->is('keranjang*') || request()->is('checkout*') || request()->is('pembayaran*')) aria-current="page" @endif class="px-3.5 py-[8px] rounded-full text-[12.5px] flex items-center gap-1.5 transition-all {{ (request()->is('keranjang*') || request()->is('checkout*') || request()->is('pembayaran*')) ? 'glass-nav-pill-active font-bold' : 'glass-nav-pill font-semibold' }}">
                    <span class="material-symbols-outlined text-[16px]">shopping_bag</span>
                    <span class="hidden sm:inline">Keranjang</span>
                    <span class="font-bold">({{ $cartItemCount ?? 0 }})</span>
                </a>
            @endif

            <a href="{{ route('buyer.profile') }}" @if(request()->is('profil*')) aria-current="page" @endif class="glass-nav-admin pl-1.5 pr-3 py-1 rounded-full flex items-center gap-2 text-[12.5px] font-semibold" title="Akun Saya">
                <img src="{{ asset('images/avatar-buyer.jpg') }}" alt="{{ auth()->user()->name ?? 'Pembeli' }}" class="w-7 h-7 rounded-full object-cover border border-white/85 shrink-0">
                <span class="hidden lg:inline max-w-[110px] truncate">{{ auth()->user()->name ?? 'Akun' }}</span>
            </a>

            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="glass-nav-pill w-9 h-9 rounded-full flex items-center justify-center cursor-pointer" title="Keluar" aria-label="Keluar dari akun">
                    <span class="material-symbols-outlined text-[18px]">logout</span>
                </button>
            </form>

            {{-- Trigger Menu Popover Mobile (< md) --}}
            @if(auth()->check() && auth()->user()->role === 'buyer')
                <button type="button" popovertarget="buyer-mobile-menu" popovertargetaction="toggle" aria-controls="buyer-mobile-menu" aria-label="Menu navigasi pembeli" class="md:hidden glass-nav-pill w-9 h-9 rounded-full flex items-center justify-center cursor-pointer">
                    <span class="material-symbols-outlined text-[20px]">menu</span>
                </button>
            @endif
        </div>
    </header>

    @if(auth()->check() && auth()->user()->role === 'buyer')
        <nav id="buyer-mobile-menu" popover="auto" aria-label="Menu navigasi mobile pembeli" class="glass-popover-nav text-white space-y-1.5">
            <a href="{{ route('buyer.catalog') }}" @if(request()->is('katalog*')) aria-current="page" @endif class="block px-4 py-2.5 rounded-full text-[13.5px] font-semibold {{ request()->is('katalog*') ? 'bg-white text-[#1B1E19]' : 'text-white/90 hover:bg-white/10' }}">Jelajah Katalog</a>
            <a href="{{ route('buyer.cart') }}" @if(request()->is('keranjang*')) aria-current="page" @endif class="flex items-center justify-between px-4 py-2.5 rounded-full text-[13.5px] font-semibold {{ request()->is('keranjang*') ? 'bg-white text-[#1B1E19]' : 'text-white/90 hover:bg-white/10' }}">
                <span>Keranjang</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#A8E832] text-[#1B1E19]">{{ $cartItemCount ?? 0 }}</span>
            </a>
            <a href="{{ route('buyer.orders') }}" @if(request()->is('pesanan*')) aria-current="page" @endif class="block px-4 py-2.5 rounded-full text-[13.5px] font-semibold {{ request()->is('pesanan*') ? 'bg-white text-[#1B1E19]' : 'text-white/90 hover:bg-white/10' }}">Riwayat Pesanan</a>
            <a href="{{ route('articles.index') }}" @if(request()->is('artikel*')) aria-current="page" @endif class="block px-4 py-2.5 rounded-full text-[13.5px] font-semibold {{ request()->is('artikel*') ? 'bg-white text-[#1B1E19]' : 'text-white/90 hover:bg-white/10' }}">Edukasi Durian</a>
            <a href="{{ route('buyer.rules') }}" @if(request()->is('aturan-garansi*')) aria-current="page" @endif class="block px-4 py-2.5 rounded-full text-[13.5px] font-semibold {{ request()->is('aturan-garansi*') ? 'bg-white text-[#1B1E19]' : 'text-white/90 hover:bg-white/10' }}">Aturan &amp; Garansi</a>
            <a href="{{ route('buyer.profile') }}" @if(request()->is('profil*')) aria-current="page" @endif class="block px-4 py-2.5 rounded-full text-[13.5px] font-semibold {{ request()->is('profil*') ? 'bg-white text-[#1B1E19]' : 'text-white/90 hover:bg-white/10' }}">Profil &amp; Alamat</a>
        </nav>
    @endif
</div>
