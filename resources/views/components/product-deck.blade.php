@props([
    'products' => collect(),
    'badgeText' => 'Produk Pilihan',
    'isBuyer' => false,
    'showQuickBuy' => false,
    'maxWidth' => 'max-w-[380px]',
])

@php
    $slides = $products->values();
    $deckId = 'deck-' . uniqid();
@endphp

@if($slides->isNotEmpty())
<div id="{{ $deckId }}" class="w-full {{ $maxWidth }} mx-auto select-none" data-product-deck tabindex="0" aria-roledescription="carousel" aria-label="{{ $badgeText }}">
    {{-- Kartu Tumpuk 3 Lapis (Stacked Glass Showcase Deck) --}}
    <div class="relative pt-5">
        <div aria-hidden="true" class="pointer-events-none absolute top-0 inset-x-7 h-10 rounded-t-[26px] bg-[#C5D8BC]/90 border border-white/75"></div>
        <div aria-hidden="true" class="pointer-events-none absolute top-2.5 inset-x-3.5 h-10 rounded-t-[26px] bg-[#8EAF7E] border border-white/50"></div>

        <div class="relative bg-[#2C502E] rounded-[30px] p-4 border border-[#A8E832]/40 shadow-[0_20px_42px_rgba(20,36,20,0.2)] overflow-hidden" style="touch-action: pan-y;">
            @foreach($slides as $idx => $p)
                @php
                    $detailUrl = $isBuyer ? route('buyer.product.show', $p->id) : url('/login');
                    $checkoutUrl = $isBuyer ? route('buyer.checkout', ['product_id' => $p->id]) : url('/login');
                @endphp
                <div class="deck-slide {{ $idx === 0 ? 'block' : 'hidden' }} transition-opacity duration-300" data-slide-index="{{ $idx }}">
                    <div class="flex items-center justify-between mb-3 px-1">
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/40 text-[11.5px] font-semibold text-white">
                            <span class="w-2 h-2 rounded-full bg-[#A8E832]"></span>
                            <span>{{ $badgeText }}</span>
                        </span>
                        <a href="{{ $detailUrl }}" aria-label="Buka detail {{ $p->name }}" class="w-9 h-9 rounded-full bg-white text-[#1B1E19] flex items-center justify-center shadow-xs hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[18px]">north_east</span>
                        </a>
                    </div>

                    <div class="bg-[#F8FAF5] rounded-[22px] p-4">
                        <a href="{{ $detailUrl }}" class="block aspect-square rounded-[16px] overflow-hidden bg-[#F7F9F4]">
                            <img src="{{ $p->photo_url }}" alt="{{ $p->name }} {{ $p->size }}" class="w-full h-full object-cover hover:scale-[1.03] transition-transform duration-300 pointer-events-none">
                        </a>

                        <div class="mt-4">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="text-[11.5px] font-bold text-[#2C502E] bg-[#DCEAD0] px-2.5 py-0.5 rounded-full">
                                    Uk. {{ $p->size }} • {{ $p->formatted_weight }}
                                </span>
                                <span class="text-[12px] font-semibold text-[#556052]">
                                    {{ $p->isPreorder() ? 'Kuota: ' . $p->stock : 'Stok: ' . $p->stock }}
                                </span>
                            </div>

                            <div class="flex items-baseline justify-between gap-2 mt-2">
                                <a href="{{ $detailUrl }}" class="font-extrabold text-[17px] text-[#1B1E19] hover:text-[#2C502E] truncate">
                                    {{ $p->name }}
                                </a>
                                <span class="font-extrabold text-[16.5px] text-[#2C502E] shrink-0">{{ numberToRupiah($p->price) }}</span>
                            </div>

                            @if($showQuickBuy)
                                <p class="text-[12px] text-[#556052] mt-1 line-clamp-2 min-h-[34px]">
                                    {{ $p->description ?: 'Durian utuh matang pohon pilihan dengan daging tebal creamy.' }}
                                </p>
                                @if($p->stock > 0)
                                    <a href="{{ $checkoutUrl }}" class="pill-btn-dark w-full h-11 mt-3.5 text-[13px] inline-flex items-center justify-center gap-1.5">
                                        <span>Pesan Cepat</span>
                                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                    </a>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Bilah Kontrol Geser (<  ● • • •  >) --}}
    @if($slides->count() > 1)
        <div class="mt-4 flex items-center justify-center gap-3">
            <button type="button" data-deck-prev aria-label="Produk sebelumnya"
                    class="pill-btn-glass w-9 h-7 flex items-center justify-center text-[#1B1E19] cursor-pointer">
                <span class="material-symbols-outlined text-[17px]">chevron_left</span>
            </button>

            <div class="flex items-center gap-1.5" role="tablist" aria-label="Pilih produk sorotan">
                @foreach($slides as $idx => $p)
                    <button type="button" data-deck-dot="{{ $idx }}"
                            aria-label="Tampilkan {{ $p->name }} {{ $p->size }}"
                            aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                            class="deck-dot h-2 rounded-full transition-all duration-200 cursor-pointer {{ $idx === 0 ? 'w-6 bg-[#2C502E]' : 'w-2 bg-[#C5D2BE] hover:bg-[#8EAF7E]' }}"></button>
                @endforeach
            </div>

            <button type="button" data-deck-next aria-label="Produk berikutnya"
                    class="w-9 h-7 rounded-full bg-[#1B1E19] hover:bg-[#2C502E] text-white flex items-center justify-center transition-colors cursor-pointer">
                <span class="material-symbols-outlined text-[17px]">chevron_right</span>
            </button>
        </div>
    @endif
</div>
@endif

@once
@push('scripts')
<script>
    document.querySelectorAll('[data-product-deck]').forEach((deck) => {
        const slides = Array.from(deck.querySelectorAll('.deck-slide'));
        const dots = Array.from(deck.querySelectorAll('.deck-dot'));
        if (slides.length <= 1) return;

        let active = 0;
        let pointerStartX = null;

        const goTo = (nextIdx) => {
            active = (nextIdx + slides.length) % slides.length;
            slides.forEach((slide, i) => {
                slide.classList.toggle('hidden', i !== active);
                slide.classList.toggle('block', i === active);
            });
            dots.forEach((dot, i) => {
                const isActive = i === active;
                dot.setAttribute('aria-selected', String(isActive));
                dot.className = isActive
                    ? 'deck-dot h-2 rounded-full transition-all duration-200 cursor-pointer w-6 bg-[#2C502E]'
                    : 'deck-dot h-2 rounded-full transition-all duration-200 cursor-pointer w-2 bg-[#C5D2BE] hover:bg-[#8EAF7E]';
            });
        };

        deck.querySelector('[data-deck-prev]')?.addEventListener('click', () => goTo(active - 1));
        deck.querySelector('[data-deck-next]')?.addEventListener('click', () => goTo(active + 1));
        dots.forEach((dot, idx) => dot.addEventListener('click', () => goTo(idx)));

        deck.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') goTo(active - 1);
            if (e.key === 'ArrowRight') goTo(active + 1);
        });

        deck.addEventListener('pointerdown', (e) => {
            if (e.target.closest('a, button')) return;
            pointerStartX = e.clientX;
        });

        deck.addEventListener('pointerup', (e) => {
            if (pointerStartX === null) return;
            const deltaX = e.clientX - pointerStartX;
            pointerStartX = null;
            if (Math.abs(deltaX) >= 36) {
                goTo(deltaX < 0 ? active + 1 : active - 1);
            }
        });
    });
</script>
@endpush
@endonce
