@if ($paginator->hasPages())
    <nav aria-label="Halaman hasil" class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3">
        <p class="text-[13px] text-[#556052]">
            Menampilkan <strong class="font-semibold text-[#1B1E19]">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</strong>
            dari {{ $paginator->total() }} hasil
        </p>

        <ul class="flex flex-wrap items-center gap-2">
            <li>
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" aria-label="Halaman sebelumnya" class="inline-flex size-10 items-center justify-center rounded-full border border-[#D7DDD0] text-[#656F61]">
                        <span aria-hidden="true" class="material-symbols-outlined">chevron_left</span>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya" class="pill-btn-glass inline-flex size-10 items-center justify-center">
                        <span aria-hidden="true" class="material-symbols-outlined">chevron_left</span>
                    </a>
                @endif
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="px-1 text-[#556052]"><span aria-hidden="true">{{ $element }}</span></li>
                @else
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page === $paginator->currentPage())
                                <span aria-current="page" aria-label="Halaman {{ $page }}" class="inline-flex h-10 min-w-10 items-center justify-center rounded-full bg-[#2C502E] px-2 text-[13px] font-semibold text-white">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" aria-label="Halaman {{ $page }}" class="pill-btn-glass inline-flex h-10 min-w-10 items-center justify-center px-2 text-[13px]">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya" class="pill-btn-glass inline-flex size-10 items-center justify-center">
                        <span aria-hidden="true" class="material-symbols-outlined">chevron_right</span>
                    </a>
                @else
                    <span aria-disabled="true" aria-label="Halaman berikutnya" class="inline-flex size-10 items-center justify-center rounded-full border border-[#D7DDD0] text-[#656F61]">
                        <span aria-hidden="true" class="material-symbols-outlined">chevron_right</span>
                    </span>
                @endif
            </li>
        </ul>
    </nav>
@endif
