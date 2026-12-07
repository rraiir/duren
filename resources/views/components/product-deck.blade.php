@props([
    'products' => collect(),
    'badgeText' => 'Katalog durian',
    'isBuyer' => false,
    'showQuickBuy' => false,
    'maxWidth' => 'max-w-[380px]',
])

@php
    $slides = $products->values();
    $deckId = 'deck-' . uniqid();
@endphp

@if($slides->isNotEmpty())
<section id="{{ $deckId }}" class="w-full {{ $maxWidth }} mx-auto select-none" data-product-deck aria-roledescription="carousel" aria-label="{{ $badgeText }}">
    {{-- Kartu Tumpuk 3 Lapis (Stacked Glass Showcase Deck) --}}
    <div class="relative pt-5">
        <div aria-hidden="true" class="pointer-events-none absolute top-0 inset-x-7 h-10 rounded-t-[26px] bg-[#C5D8BC]/90 border border-white/75"></div>
        <div aria-hidden="true" class="pointer-events-none absolute top-2.5 inset-x-3.5 h-10 rounded-t-[26px] bg-[#8EAF7E] border border-white/50"></div>

        <div class="relative bg-[#2C502E] rounded-[30px] border border-[#A8E832]/40 shadow-[0_20px_42px_rgba(20,36,20,0.2)] overflow-hidden">
            <div class="deck-track" tabindex="0" role="group" aria-label="Daftar durian">
                @foreach($slides as $idx => $p)
                    @php
                        $detailUrl = $isBuyer ? route('buyer.product.show', $p->id) : url('/login');
                        $checkoutUrl = $isBuyer ? route('buyer.checkout', ['product_id' => $p->id]) : url('/login');
                    @endphp
                    <article class="deck-slide p-4" role="group" aria-roledescription="slide" aria-label="{{ $idx + 1 }} dari {{ $slides->count() }}: {{ $p->name }}" data-slide-index="{{ $idx }}">
                        <div class="flex items-center justify-between mb-3 px-1">
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/40 text-[11.5px] font-semibold text-white">
                                <span aria-hidden="true" class="w-2 h-2 rounded-full bg-[#A8E832]"></span>
                                <span>{{ $badgeText }}</span>
                            </span>
                            <a href="{{ $detailUrl }}" aria-label="Buka detail {{ $p->name }} {{ $p->formatted_weight }}" class="w-9 h-9 rounded-full bg-white text-[#1B1E19] flex items-center justify-center shadow-xs hover:scale-105 transition-transform">
                                <span aria-hidden="true" class="material-symbols-outlined text-[18px]">north_east</span>
                            </a>
                        </div>

                        <div class="bg-[#F8FAF5] rounded-[22px] p-4">
                            <a href="{{ $detailUrl }}" class="block aspect-square rounded-[16px] overflow-hidden bg-[#F7F9F4]">
                                <img src="{{ $p->photo_url }}" alt="{{ $p->name }} {{ $p->formatted_weight }}"
                                     @if($idx === 0) fetchpriority="high" loading="eager" @else fetchpriority="low" loading="lazy" @endif
                                     decoding="async"
                                     class="w-full h-full object-cover hover:scale-[1.03] transition-transform duration-300">
                            </a>

                            <div class="mt-4">
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <span class="text-[11.5px] font-bold text-[#2C502E] bg-[#DCEAD0] px-2.5 py-0.5 rounded-full">
                                        {{ $p->formatted_weight }}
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
                                <p class="text-[11.5px] text-[#556052]">{{ numberToRupiah($p->price_per_kg) }} / kg</p>

                                @if($showQuickBuy)
                                    @if($p->description)
                                        <p class="text-[12px] text-[#556052] mt-1 line-clamp-2">{{ $p->description }}</p>
                                    @endif
                                    @if($p->stock > 0)
                                        <a href="{{ $checkoutUrl }}" class="pill-btn-dark w-full h-11 mt-3.5 text-[13px] inline-flex items-center justify-center gap-1.5">
                                            <span>Pesan</span>
                                            <span aria-hidden="true" class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                        </a>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>

    <p class="sr-only" role="status" aria-live="polite" data-deck-status></p>

    {{-- Bilah Kontrol Geser (<  ● • • •  >) --}}
    @if($slides->count() > 1)
        <div class="mt-4 flex items-center justify-center gap-2">
            <button type="button" data-deck-prev aria-label="Produk sebelumnya"
                    class="pill-btn-glass w-9 h-7 flex items-center justify-center text-[#1B1E19] cursor-pointer">
                <span aria-hidden="true" class="material-symbols-outlined text-[17px]">chevron_left</span>
            </button>

            <nav class="flex items-center" aria-label="Pilih durian">
                @foreach($slides as $idx => $p)
                    <button type="button" data-deck-dot="{{ $idx }}"
                            aria-label="Tampilkan {{ $p->name }} {{ $p->formatted_weight }}"
                            @if($idx === 0) aria-current="true" @endif
                            class="deck-dot min-w-6 min-h-6 flex items-center justify-center cursor-pointer group">
                        <span class="deck-dot-pill block h-2 rounded-full transition-all duration-200 {{ $idx === 0 ? 'w-6 bg-[#2C502E]' : 'w-2 bg-[#C5D2BE] group-hover:bg-[#8EAF7E]' }}"></span>
                    </button>
                @endforeach
            </nav>

            <button type="button" data-deck-next aria-label="Produk berikutnya"
                    class="w-9 h-7 rounded-full bg-[#1B1E19] hover:bg-[#2C502E] text-white flex items-center justify-center transition-colors cursor-pointer">
                <span aria-hidden="true" class="material-symbols-outlined text-[17px]">chevron_right</span>
            </button>
        </div>
    @endif
</section>
@endif

@once
@push('scripts')
<script>
    document.querySelectorAll('[data-product-deck]').forEach((deck) => {
        const track = deck.querySelector('.deck-track');
        const slides = Array.from(deck.querySelectorAll('.deck-slide'));
        const dots = Array.from(deck.querySelectorAll('.deck-dot'));
        const statusEl = deck.querySelector('[data-deck-status]');
        if (!track || slides.length <= 1) return;

        let active = 0;
        let lastAnnounced = 0;

        const syncDots = (idx) => {
            active = idx;
            dots.forEach((dot, i) => {
                const isActive = i === idx;
                if (isActive) {
                    dot.setAttribute('aria-current', 'true');
                } else {
                    dot.removeAttribute('aria-current');
                }
                const pill = dot.querySelector('.deck-dot-pill');
                if (pill) {
                    pill.className = isActive
                        ? 'deck-dot-pill block h-2 rounded-full transition-all duration-200 w-6 bg-[#2C502E]'
                        : 'deck-dot-pill block h-2 rounded-full transition-all duration-200 w-2 bg-[#C5D2BE] group-hover:bg-[#8EAF7E]';
                }
            });
        };

        const announce = (idx) => {
            if (idx === lastAnnounced || !statusEl) return;
            lastAnnounced = idx;
            statusEl.textContent = slides[idx]?.getAttribute('aria-label') || '';
        };

        const goTo = (nextIdx) => {
            const target = (nextIdx + slides.length) % slides.length;
            syncDots(target);
            track.scrollTo({ left: target * track.clientWidth });
            if (!('onscrollend' in window)) announce(target);
        };

        deck.querySelector('[data-deck-prev]')?.addEventListener('click', () => goTo(active - 1));
        deck.querySelector('[data-deck-next]')?.addEventListener('click', () => goTo(active + 1));
        dots.forEach((dot, idx) => dot.addEventListener('click', () => goTo(idx)));

        track.addEventListener('keydown', (e) => {
            if (e.target.closest('a, button') && e.target !== track) return;
            if (e.key === 'ArrowLeft') { e.preventDefault(); goTo(active - 1); }
            if (e.key === 'ArrowRight') { e.preventDefault(); goTo(active + 1); }
        });

        let rafPending = false;
        let scrollTimer = null;
        const nearestIndex = () => Math.max(0, Math.min(slides.length - 1, Math.round(track.scrollLeft / Math.max(1, track.clientWidth))));

        track.addEventListener('scroll', () => {
            if (!rafPending) {
                rafPending = true;
                requestAnimationFrame(() => {
                    rafPending = false;
                    const idx = nearestIndex();
                    if (idx !== active) syncDots(idx);
                });
            }
            if (!('onscrollend' in window)) {
                clearTimeout(scrollTimer);
                scrollTimer = setTimeout(() => announce(nearestIndex()), 140);
            }
        }, { passive: true });

        if ('onscrollend' in window) {
            track.addEventListener('scrollend', () => {
                const idx = nearestIndex();
                syncDots(idx);
                announce(idx);
            });
        }
    });
</script>
@endpush
@endonce
