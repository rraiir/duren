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
    <div class="relative pt-5">
        <div aria-hidden="true" data-deck-layer-2 class="deck-layer pointer-events-none absolute top-0 inset-x-7 h-10 rounded-t-[26px] bg-[#DCEAD0]/50 border border-white/70"></div>
        <div aria-hidden="true" data-deck-layer-1 class="deck-layer pointer-events-none absolute top-2.5 inset-x-3.5 h-10 rounded-t-[26px] bg-[#C5D8BC]/60 border border-white/75"></div>

        <div class="relative overflow-hidden rounded-[30px] border border-[#C5D8BC]/80 bg-[#2C502E]/80 shadow-[0_16px_36px_rgba(20,36,20,0.18)] backdrop-blur-[6px]">
            <div class="deck-track" tabindex="0" role="group" aria-label="Daftar durian">
                <div class="deck-rail" data-deck-rail>
                @foreach($slides as $idx => $p)
                    @php
                        $detailUrl = $isBuyer ? route('buyer.product.show', $p->id) : url('/login');
                        $checkoutUrl = $isBuyer ? route('buyer.checkout', ['product_id' => $p->id]) : url('/login');
                    @endphp
                    <article class="deck-slide p-4 {{ $idx !== 0 ? 'is-inactive' : '' }}" role="group" aria-roledescription="slide" aria-label="{{ $idx + 1 }} dari {{ $slides->count() }}: {{ $p->name }}" data-slide-index="{{ $idx }}">
                        <div class="flex items-center justify-between mb-3 px-1">
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#214024]/55 border border-white/40 text-[11.5px] font-semibold text-white">
                                <span aria-hidden="true" class="w-2 h-2 rounded-full bg-[#A8E832]"></span>
                                <span>{{ $badgeText }}</span>
                            </span>
                            <a href="{{ $detailUrl }}" draggable="false" aria-label="Buka detail {{ $p->name }} {{ $p->formatted_weight }}" class="w-9 h-9 rounded-full border border-white/85 bg-white/65 text-[#2C502E] flex items-center justify-center hover:bg-white">
                                <span aria-hidden="true" class="material-symbols-outlined text-[18px]">north_east</span>
                            </a>
                        </div>

                        <div class="bg-[#F8FAF5]/85 border border-white/80 rounded-[22px] p-4">
                            <a href="{{ $detailUrl }}" draggable="false" class="block aspect-square rounded-[16px]">
                                <img src="{{ $p->photo_url }}" alt="{{ $p->name }} {{ $p->formatted_weight }}"
                                     draggable="false"
                                     @if($idx === 0) fetchpriority="high" loading="eager" @else fetchpriority="low" loading="lazy" @endif
                                     decoding="async"
                                     class="w-full h-full product-photo hover:scale-[1.03] transition-transform duration-300">
                            </a>

                            <div class="mt-4">
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <span class="text-[11.5px] font-bold text-[#2C502E] bg-[#DCEAD0] px-2.5 py-0.5 rounded-full">
                                        {{ $p->formatted_weight }}
                                    </span>
                                    <span class="text-[12px] font-semibold text-[#556052]">
                                        Stok: {{ $p->stock }}
                                    </span>
                                </div>

                                <div class="flex items-baseline justify-between gap-2 mt-2">
                                    <a href="{{ $detailUrl }}" draggable="false" class="font-extrabold text-[17px] text-[#1B1E19] hover:text-[#2C502E] truncate">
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
                                        <a href="{{ $checkoutUrl }}" draggable="false" class="pill-btn-dark w-full h-11 mt-3.5 text-[13px] inline-flex items-center justify-center gap-1.5">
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
                    class="pill-btn-glass w-9 h-7 flex items-center justify-center cursor-pointer">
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
        const rail = deck.querySelector('[data-deck-rail]');
        const slides = Array.from(deck.querySelectorAll('.deck-slide'));
        const dots = Array.from(deck.querySelectorAll('.deck-dot'));
        const statusEl = deck.querySelector('[data-deck-status]');
        const layer1 = deck.querySelector('[data-deck-layer-1]');
        const layer2 = deck.querySelector('[data-deck-layer-2]');
        if (!track || !rail || slides.length <= 1) return;

        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let active = 0;
        let lastAnnounced = 0;
        let dragFrameId = null;

        const setRailOffset = (offsetPx) => {
            rail.style.transform = `translate3d(${offsetPx}px, 0, 0)`;
        };

        const syncVisualState = (idx) => {
            active = idx;
            slides.forEach((slide, i) => {
                slide.classList.toggle('is-inactive', i !== idx);
            });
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

        const pulseLayers = () => {
            if (!layer1 || !layer2 || prefersReducedMotion) return;
            layer1.style.transform = 'translateY(3px) scale(0.985)';
            layer2.style.transform = 'translateY(5px) scale(0.97)';
            setTimeout(() => {
                layer1.style.transform = '';
                layer2.style.transform = '';
            }, 150);
        };

        const goTo = (nextIdx, { wrap = true } = {}) => {
            const clamped = wrap
                ? (nextIdx + slides.length) % slides.length
                : Math.max(0, Math.min(slides.length - 1, nextIdx));
            const width = Math.max(1, track.clientWidth);

            track.classList.remove('is-dragging');
            syncVisualState(clamped);
            pulseLayers();
            setRailOffset(-clamped * width);
            announce(clamped);
        };

        deck.querySelector('[data-deck-prev]')?.addEventListener('click', () => goTo(active - 1));
        deck.querySelector('[data-deck-next]')?.addEventListener('click', () => goTo(active + 1));
        dots.forEach((dot, idx) => dot.addEventListener('click', () => goTo(idx)));

        track.addEventListener('keydown', (e) => {
            if (e.target.closest('a, button') && e.target !== track) return;
            if (e.key === 'ArrowLeft') { e.preventDefault(); goTo(active - 1); }
            if (e.key === 'ArrowRight') { e.preventDefault(); goTo(active + 1); }
        });

        let pointerDrag = null;
        let suppressNextClick = false;

        track.addEventListener('pointerdown', (e) => {
            if (e.pointerType === 'mouse' && e.button !== 0) return;

            const width = Math.max(1, track.clientWidth);
            pointerDrag = {
                id: e.pointerId,
                startX: e.clientX,
                startY: e.clientY,
                baseOffset: -active * width,
                lastX: e.clientX,
                lastTime: performance.now(),
                velocity: 0,
                lockedAxis: null,
                pendingDx: 0,
            };
        });

        track.addEventListener('pointermove', (e) => {
            if (!pointerDrag || e.pointerId !== pointerDrag.id) return;

            const dx = e.clientX - pointerDrag.startX;
            const dy = e.clientY - pointerDrag.startY;

            if (!pointerDrag.lockedAxis) {
                if (Math.hypot(dx, dy) < 6) return;
                if (Math.abs(dy) > Math.abs(dx) * 1.15) {
                    pointerDrag = null;
                    return;
                }
                pointerDrag.lockedAxis = 'x';
                suppressNextClick = true;
                track.classList.add('is-dragging');
                track.setPointerCapture(e.pointerId);
            }

            const now = performance.now();
            const dt = Math.max(1, now - pointerDrag.lastTime);
            pointerDrag.velocity = (e.clientX - pointerDrag.lastX) / dt;
            pointerDrag.lastX = e.clientX;
            pointerDrag.lastTime = now;

            const atFirst = active === 0 && dx > 0;
            const atLast = active === slides.length - 1 && dx < 0;
            pointerDrag.pendingDx = (atFirst || atLast) ? dx * 0.32 : dx;

            if (dragFrameId === null) {
                dragFrameId = requestAnimationFrame(() => {
                    dragFrameId = null;
                    if (pointerDrag && pointerDrag.lockedAxis === 'x') {
                        setRailOffset(pointerDrag.baseOffset + pointerDrag.pendingDx);
                    }
                });
            }
        });

        const finishPointerDrag = (e) => {
            if (!pointerDrag || (e && e.pointerId !== pointerDrag.id)) return;
            const state = pointerDrag;
            pointerDrag = null;

            if (dragFrameId !== null) {
                cancelAnimationFrame(dragFrameId);
                dragFrameId = null;
            }

            if (track.hasPointerCapture(state.id)) {
                track.releasePointerCapture(state.id);
            }
            track.classList.remove('is-dragging');

            if (state.lockedAxis !== 'x') return;

            const width = Math.max(1, track.clientWidth);
            const dx = (e ? e.clientX : state.lastX) - state.startX;
            const shouldAdvance = Math.abs(state.velocity) > 0.28 || Math.abs(dx) > width * 0.18;

            let targetIdx = active;
            if (shouldAdvance) {
                targetIdx = dx < 0 ? active + 1 : active - 1;
            }

            goTo(targetIdx, { wrap: false });
            setTimeout(() => { suppressNextClick = false; }, 80);
        };

        track.addEventListener('pointerup', finishPointerDrag);
        track.addEventListener('pointercancel', finishPointerDrag);
        track.addEventListener('click', (e) => {
            if (suppressNextClick) {
                e.preventDefault();
                e.stopPropagation();
                suppressNextClick = false;
            }
        }, true);

        const realignWithoutTransition = () => {
            track.classList.add('is-dragging');
            setRailOffset(-active * Math.max(1, track.clientWidth));
            requestAnimationFrame(() => track.classList.remove('is-dragging'));
        };

        if (typeof ResizeObserver !== 'undefined') {
            new ResizeObserver(realignWithoutTransition).observe(track);
        } else {
            window.addEventListener('resize', realignWithoutTransition);
        }
    });
</script>
@endpush
@endonce
