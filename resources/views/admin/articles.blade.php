@extends('layouts.app')

@section('title', 'Kelola Artikel — DuREN Admin')

@section('content')
@php
    $currentFilter = request('filter');
@endphp

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-[28px] sm:text-[32px] font-extrabold text-[#1B1E19] tracking-tight">Artikel</h1>
        </div>
        <button id="btn-open-drawer" type="button" data-article-create class="pill-btn-dark h-11 px-6 text-[13px] inline-flex items-center gap-1.5 self-start sm:self-auto cursor-pointer">
            <span aria-hidden="true" class="material-symbols-outlined text-[18px]">add</span>
            <span>Tulis Artikel</span>
        </button>
    </div>

    @if ($errors->any())
        <div role="alert" class="p-4 rounded-[20px] bg-[#FEE4E2]/90 border border-white text-[#912018] text-[13px]">
            <ul class="list-disc list-inside space-y-0.5 text-[12px]">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FILTER BAR KACA --}}
    <div class="glass-card p-4 sm:p-5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.articles.index', array_filter(['search' => request('search')])) }}"
               class="px-4 py-2 rounded-full text-[12.5px] {{ empty($currentFilter) ? 'bg-[#1B1E19] text-white font-bold' : 'pill-btn-glass font-semibold' }}">
                Semua ({{ $articles->total() }})
            </a>
            <a href="{{ route('admin.articles.index', array_filter(['filter' => 'terbit', 'search' => request('search')])) }}"
               class="px-4 py-2 rounded-full text-[12.5px] {{ $currentFilter === 'terbit' ? 'bg-[#1B1E19] text-white font-bold' : 'pill-btn-glass font-semibold' }}">
                Terbit
            </a>
            <a href="{{ route('admin.articles.index', array_filter(['filter' => 'draft', 'search' => request('search')])) }}"
               class="px-4 py-2 rounded-full text-[12.5px] {{ $currentFilter === 'draft' ? 'bg-[#1B1E19] text-white font-bold' : 'pill-btn-glass font-semibold' }}">
                Draft
            </a>
        </div>

        <search class="w-full sm:w-[300px]">
            <form method="GET" action="{{ route('admin.articles.index') }}" class="relative w-full">
                @if(request('filter'))
                    <input type="hidden" name="filter" value="{{ request('filter') }}">
                @endif
                <label for="adminArticleSearch" class="sr-only">Cari judul artikel</label>
                <span aria-hidden="true" class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#556052] text-[19px]">search</span>
                <input id="adminArticleSearch" name="search" type="search" value="{{ request('search') }}" placeholder="Cari judul artikel..."
                       enterkeyhint="search" class="glass-input w-full h-10 pl-10 pr-4 !rounded-full text-[13px]">
            </form>
        </search>
    </div>

    {{-- DAFTAR ARTIKEL KACA + FOTO ASLI --}}
    <div class="glass-card p-5 sm:p-6">
        <div tabindex="0" role="region" aria-label="Tabel daftar artikel" class="overflow-x-auto">
            <table @class(['w-full text-left border-collapse', 'min-w-[720px]' => $articles->isNotEmpty()])>
                @if($articles->isNotEmpty())
                    <thead>
                        <tr class="border-b border-[#D7DDD0] text-[11.5px] font-bold text-[#556052] uppercase tracking-wider">
                            <th scope="col" class="py-3 px-3">Artikel</th>
                            <th scope="col" class="py-3 px-3">Tanggal</th>
                            <th scope="col" class="py-3 px-3">Status</th>
                            <th scope="col" class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                @endif
                <tbody class="divide-y divide-[#D7DDD0]/70 text-[13.5px]">
                    @forelse ($articles as $a)
                        @php
                            $articlePayload = [
                                'id' => $a->id,
                                'title' => $a->title,
                                'summary' => $a->summary,
                                'body' => $a->body,
                                'published' => (bool) $a->is_published,
                            ];
                        @endphp
                        <tr class="hover:bg-white/55 transition-colors">
                            <td class="py-3.5 px-3">
                                <div class="flex items-center gap-3.5">
                                    <img src="{{ $a->cover_url }}" alt="{{ $a->title }}" class="w-16 h-12 rounded-[12px] object-cover border border-white shrink-0">
                                    <div class="min-w-0">
                                        <p class="font-bold text-[#1B1E19] truncate max-w-[380px]">{{ $a->title }}</p>
                                        <p class="text-[12px] text-[#556052] truncate max-w-[380px]">{{ $a->summary }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-3 text-[#556052] text-[12.5px] whitespace-nowrap">
                                {{ $a->published_at ? $a->published_at->format('d M Y') : $a->created_at->format('d M Y') }}
                            </td>
                            <td class="py-3.5 px-3"><x-badge-status :type="$a->is_published ? 'terbit' : 'draft'" /></td>
                            <td class="py-3.5 px-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button" data-article='@json($articlePayload)'
                                            aria-label="Edit artikel {{ $a->title }}" class="pill-btn-dark h-8 px-3.5 text-[12px] cursor-pointer">
                                        Edit
                                    </button>
                                    <form method="POST" action="{{ route('admin.articles.destroy', $a->id) }}" class="inline" data-confirm="Apakah Anda yakin ingin menghapus artikel ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Hapus artikel {{ $a->title }}" class="pill-btn-glass w-8 h-8 inline-flex items-center justify-center hover:text-[#B42318] cursor-pointer">
                                            <span aria-hidden="true" class="material-symbols-outlined text-[16px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-[#556052]">Belum ada artikel yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($articles->hasPages())
            <div class="mt-5 pt-4 border-t border-[#D7DDD0]/70">
                {{ $articles->onEachSide(1)->links('pagination.glass') }}
            </div>
        @endif
    </div>
</div>

{{-- DRAWER TULIS / EDIT ARTIKEL --}}
<dialog id="articleDialog" class="duren-drawer" closedby="any" aria-labelledby="drawer-title">
    <div class="flex flex-col h-full w-full">
        <div class="p-6 border-b border-[#D7DDD0] flex items-center justify-between shrink-0">
            <h1 class="text-[19px] font-extrabold text-[#1B1E19]" id="drawer-title">Tulis Artikel</h1>
            <button id="btn-close-drawer" aria-label="Tutup panel" data-article-close type="button" class="pill-btn-glass w-9 h-9 flex items-center justify-center cursor-pointer">
                <span aria-hidden="true" class="material-symbols-outlined text-[19px]">close</span>
            </button>
        </div>

        <form id="articleForm" method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data" class="flex-1 flex flex-col justify-between overflow-hidden">
            @csrf
            <input type="hidden" name="_method" id="articleFormMethod" value="POST">
            <input type="hidden" name="is_published" id="inputIsPublishedHidden" value="1">

            <div class="flex-1 overflow-y-auto p-6 space-y-4">
                <div>
                    <label class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5" for="input-article-title">Judul Artikel</label>
                    <input class="glass-input w-full h-11 px-4 text-[13.5px]" id="input-article-title" name="title" placeholder="Masukkan judul..." type="text" required autofocus>
                </div>

                <div>
                    <label class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5" for="input-article-summary">Ringkasan</label>
                    <textarea class="glass-input w-full p-3 text-[13.5px]" id="input-article-summary" name="summary" rows="2" placeholder="Ringkasan singkat..." required></textarea>
                </div>

                <div>
                    <span class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5">Gambar Sampul</span>
                    <label for="cover_file" class="border-2 border-dashed border-[#8EAF7E] bg-white/75 rounded-[18px] p-5 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-white transition-colors">
                        <span aria-hidden="true" class="material-symbols-outlined text-[26px] text-[#2C502E]">image</span>
                        <span class="text-[12.5px] font-bold text-[#1B1E19] mt-1" id="coverFileName">Klik untuk memilih foto</span>
                        <span class="text-[11px] text-[#556052]">JPG atau PNG, maks. 2 MB</span>
                        <input type="file" name="cover" id="cover_file" class="sr-only" accept="image/jpeg,image/png,image/jpg">
                    </label>
                </div>

                <div>
                    <label class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5" for="input-article-content">Isi Artikel</label>
                    <textarea class="glass-input w-full p-3 text-[13.5px]" id="input-article-content" name="body" rows="6" placeholder="Tulis isi artikel..." required></textarea>
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-[#D7DDD0]">
                    <div>
                        <span class="text-[13px] font-bold text-[#1B1E19] block">Terbitkan</span>
                        <span class="text-[11.5px] text-[#556052]">Tampil langsung di arsip artikel</span>
                    </div>
                    <button id="btn-toggle-publish" aria-label="Toggle terbitkan" aria-checked="true" role="switch" type="button"
                            class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent bg-[#2C502E] transition-colors">
                        <span id="toggle-dot" class="pointer-events-none inline-block h-5 w-5 translate-x-5 rounded-full bg-white shadow-xs transition-transform"></span>
                    </button>
                </div>
            </div>

            <div class="p-5 border-t border-[#D7DDD0] flex gap-3 shrink-0">
                <button class="pill-btn-glass flex-1 h-11 text-[13px] cursor-pointer" data-article-close type="button">Batal</button>
                <button class="pill-btn-dark flex-1 h-11 text-[13px] cursor-pointer" type="submit">Simpan Artikel</button>
            </div>
        </form>
    </div>
</dialog>

@push('scripts')
<script>
    const articleDialog = document.getElementById('articleDialog');
    const drawerTitle = document.getElementById('drawer-title');
    const form = document.getElementById('articleForm');
    const methodInput = document.getElementById('articleFormMethod');
    const inputTitle = document.getElementById('input-article-title');
    const inputSummary = document.getElementById('input-article-summary');
    const inputContent = document.getElementById('input-article-content');
    const toggleBtn = document.getElementById('btn-toggle-publish');
    const toggleDot = document.getElementById('toggle-dot');
    const inputIsPublishedHidden = document.getElementById('inputIsPublishedHidden');
    const coverFileName = document.getElementById('coverFileName');
    const coverFileInput = document.getElementById('cover_file');
    let isPublished = true;

    const openDrawer = () => { if (articleDialog && !articleDialog.open) articleDialog.showModal(); };
    const closeDrawer = () => { if (articleDialog && articleDialog.open) articleDialog.close(); };

    function setPublishState(state) {
        isPublished = state;
        inputIsPublishedHidden.value = isPublished ? '1' : '0';
        toggleBtn.setAttribute('aria-checked', String(isPublished));
        toggleBtn.classList.toggle('bg-[#2C502E]', isPublished);
        toggleBtn.classList.toggle('bg-[#D7DDD0]', !isPublished);
        toggleDot.classList.toggle('translate-x-5', isPublished);
        toggleDot.classList.toggle('translate-x-0', !isPublished);
    }

    document.querySelector('[data-article-create]')?.addEventListener('click', () => {
        drawerTitle.textContent = 'Tulis Artikel Baru';
        form.action = '{{ route("admin.articles.store") }}';
        methodInput.value = 'POST';
        inputTitle.value = '';
        inputSummary.value = '';
        inputContent.value = '';
        coverFileName.textContent = 'Klik untuk memilih foto';
        setPublishState(true);
        openDrawer();
    });

    document.querySelectorAll('[data-article]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const article = JSON.parse(btn.dataset.article);
            drawerTitle.textContent = 'Ubah Artikel';
            form.action = '{{ url("/admin/artikel") }}/' + article.id;
            methodInput.value = 'PUT';
            inputTitle.value = article.title || '';
            inputSummary.value = article.summary || '';
            inputContent.value = article.body || '';
            coverFileName.textContent = 'Klik jika ingin mengganti foto sampul';
            setPublishState(Boolean(article.published));
            openDrawer();
        });
    });

    document.querySelectorAll('[data-article-close]').forEach((btn) => btn.addEventListener('click', closeDrawer));
    toggleBtn?.addEventListener('click', () => setPublishState(!isPublished));
    coverFileInput?.addEventListener('change', () => {
        if (coverFileInput.files?.[0]) coverFileName.textContent = coverFileInput.files[0].name;
    });
</script>
@endpush
@endsection
