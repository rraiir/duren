@php
    $isBuyerLogged = auth()->check() && auth()->user()->role === 'buyer';
@endphp

@extends($isBuyerLogged ? 'layouts.app' : 'layouts.public')

@section('title', $article->title . ' — DuREN')

@section('content')
<div class="{{ $isBuyerLogged ? '' : 'max-w-[1220px] mx-auto px-4 sm:px-6 lg:px-8 pt-28 pb-12' }}">
    <div class="mb-5">
        <a href="{{ route('articles.index') }}" class="pill-btn-glass h-10 px-4 text-[13px] inline-flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[17px]">arrow_back</span>
            <span>Kembali ke Arsip Artikel</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- KIRI: Pembaca Artikel Glass Card --}}
        <article class="lg:col-span-8 glass-card p-5 sm:p-8">
            <div class="rounded-[22px] overflow-hidden aspect-[16/9] bg-[#E6ECE0] mb-6 border border-white">
                <img src="{{ $article->cover_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
            </div>

            <div class="flex flex-wrap items-center gap-2 mb-3">
                <span class="px-3.5 py-1 rounded-full bg-[#DCEAD0] text-[#2C502E] text-[12px] font-bold">Panduan Resmi {{ $namaSistem ?? 'DuREN' }}</span>
                <span class="text-[12.5px] font-medium text-[#556052]">
                    Diterbitkan {{ optional($article->published_at ?? $article->created_at)->format('d M Y') }}
                </span>
            </div>

            <h1 class="text-[26px] sm:text-[32px] font-extrabold text-[#1B1E19] leading-tight mb-4">
                {{ $article->title }}
            </h1>

            @if($article->summary)
                <p class="p-4 rounded-[18px] bg-[#DCEAD0]/55 border border-white text-[14.5px] font-semibold text-[#2C502E] leading-relaxed mb-6">
                    {{ $article->summary }}
                </p>
            @endif

            <div class="text-[15px] leading-[1.85] text-[#3E473B] whitespace-pre-line">
                {{ $article->body }}
            </div>
        </article>

        {{-- KANAN: Sidebar Artikel Terkait & CTA Katalog --}}
        <aside class="lg:col-span-4 space-y-5">
            <div class="glass-forest p-6">
                <h2 class="font-extrabold text-[18px] text-white">Cari Durian Terbaik Hari Ini?</h2>
                <p class="text-[13px] text-[#DCEAD0] mt-1.5 leading-relaxed">Lihat koleksi Montong Parigi, Musang King, Bawor, hingga Duri Hitam siap antar.</p>
                <a href="{{ $isBuyerLogged ? route('buyer.catalog') : url('/login') }}" class="pill-btn-lime w-full h-11 mt-4 text-[13px] inline-flex items-center justify-center gap-2">
                    <span>Jelajahi Katalog</span>
                    <span class="material-symbols-outlined text-[17px]">arrow_forward</span>
                </a>
            </div>

            @if($relatedArticles->isNotEmpty())
                <div class="glass-card p-5">
                    <h2 class="font-bold text-[16px] text-[#1B1E19] mb-4">Artikel Terkait</h2>
                    <div class="space-y-3">
                        @foreach($relatedArticles as $ra)
                            <a href="{{ route('articles.show', $ra->id) }}" class="flex items-center gap-3 p-2 -mx-2 rounded-[16px] hover:bg-white/65 transition-colors group">
                                <img src="{{ $ra->cover_url }}" alt="{{ $ra->title }}" class="w-16 h-14 rounded-[12px] object-cover shrink-0 border border-white">
                                <div class="min-w-0">
                                    <p class="font-bold text-[13.5px] text-[#1B1E19] line-clamp-2 group-hover:text-[#2C502E]">{{ $ra->title }}</p>
                                    <p class="text-[11.5px] text-[#556052] mt-0.5">{{ optional($ra->published_at ?? $ra->created_at)->format('d M Y') }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </aside>
    </div>
</div>
@endsection
