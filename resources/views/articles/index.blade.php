@php
    $isBuyerLogged = auth()->check() && auth()->user()->role === 'buyer';
@endphp

@extends($isBuyerLogged ? 'layouts.app' : 'layouts.public')

@section('title', 'Edukasi & Panduan Durian — DuREN')

@section('content')
<div class="{{ $isBuyerLogged ? '' : 'max-w-[1220px] mx-auto px-4 sm:px-6 lg:px-8 pt-28 pb-10' }}">
    {{-- Header & Pencarian Kaca --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-7">
        <div>
            <h1 class="text-[28px] sm:text-[34px] font-extrabold text-[#1B1E19] tracking-tight">Edukasi &amp; Panduan Durian</h1>
            <p class="text-[14px] text-[#556052] mt-1">Artikel kurasi dari tim {{ $namaSistem ?? 'DuREN' }} tentang memilih durian matang, penyimpanan, dan klaim garansi.</p>
        </div>

        <search class="w-full md:w-[320px]">
            <form method="GET" action="{{ route('articles.index') }}" class="relative w-full">
                <label for="articleSearchInput" class="sr-only">Cari topik panduan durian</label>
                <span aria-hidden="true" class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#556052] text-[19px]">search</span>
                <input id="articleSearchInput" name="search" type="search" value="{{ request('search') }}" placeholder="Cari topik panduan..."
                       enterkeyhint="search" class="glass-input w-full h-11 pl-10 pr-4 !rounded-full text-[13.5px]">
            </form>
        </search>
    </div>

    @php
        $featuredArticle = $articles->first();
        $otherArticles = $articles->skip(1);
    @endphp

    @if($featuredArticle)
        {{-- Banner Artikel Unggulan (.glass-forest) --}}
        <a href="{{ route('articles.show', $featuredArticle->id) }}" class="block glass-forest p-5 sm:p-6 mb-7 group transition-transform hover:-translate-y-0.5">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <div class="lg:col-span-5 rounded-[20px] overflow-hidden aspect-[16/10] bg-[#1B1E19] border border-white/25">
                    <img src="{{ $featuredArticle->cover_url }}" alt="{{ $featuredArticle->title }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                </div>
                <div class="lg:col-span-7 space-y-3.5">
                    <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-[#1B1E19] text-[#A8E832] text-[11.5px] font-bold">
                        Panduan Unggulan • {{ optional($featuredArticle->published_at ?? $featuredArticle->created_at)->format('d M Y') }}
                    </span>
                    <h2 class="text-[22px] sm:text-[26px] font-extrabold text-white leading-snug">
                        {{ $featuredArticle->title }}
                    </h2>
                    <p class="text-[14px] text-[#DCEAD0] leading-relaxed line-clamp-3">
                        {{ $featuredArticle->summary }}
                    </p>
                    <div class="pt-1">
                        <span class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white text-[#1B1E19] text-[13px] font-bold group-hover:bg-[#A8E832] transition-colors">
                            <span>Baca Artikel Lengkap</span>
                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </span>
                    </div>
                </div>
            </div>
        </a>
    @endif

    {{-- Grid Artikel Kaca --}}
    @if($otherArticles->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($otherArticles as $a)
                <a href="{{ route('articles.show', $a->id) }}" class="glass-card glass-card-hover p-3.5 flex flex-col justify-between group">
                    <div>
                        <div class="aspect-[16/10] rounded-[18px] overflow-hidden bg-[#E6ECE0] mb-4">
                            <img src="{{ $a->cover_url }}" alt="{{ $a->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#DCEAD0] text-[#2C502E] text-[11px] font-bold mb-2">
                            Panduan {{ $namaSistem ?? 'DuREN' }}
                        </span>
                        <h3 class="font-bold text-[16.5px] text-[#1B1E19] leading-snug group-hover:text-[#2C502E] transition-colors line-clamp-2">
                            {{ $a->title }}
                        </h3>
                        <p class="text-[12.5px] text-[#556052] mt-1.5 line-clamp-2">{{ $a->summary }}</p>
                    </div>

                    <div class="mt-4 pt-3 border-t border-[#D7DDD0]/70 flex items-center justify-between text-[12px] text-[#556052]">
                        <span>{{ optional($a->published_at ?? $a->created_at)->format('d M Y') }}</span>
                        <span class="w-8 h-8 rounded-full bg-[#1B1E19] group-hover:bg-[#2C502E] text-white flex items-center justify-center transition-colors">
                            <span class="material-symbols-outlined text-[15px]">north_east</span>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    @elseif(!$featuredArticle)
        <div class="glass-card p-12 text-center">
            <span class="material-symbols-outlined text-[40px] text-[#556052] mb-2">article</span>
            <p class="font-bold text-[16px] text-[#1B1E19]">Artikel tidak ditemukan</p>
            <p class="text-[13px] text-[#556052] mt-1">Coba kata kunci lain atau lihat semua panduan yang tersedia.</p>
        </div>
    @endif

    @if($articles->hasPages())
        <div class="mt-8">
            {{ $articles->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection
