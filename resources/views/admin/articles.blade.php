@extends('layouts.app')

@section('title', 'Kelola Artikel — DuREN Admin')

@section('content')
@php
    $currentFilter = request('filter');
@endphp

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-[28px] sm:text-[32px] font-extrabold text-[#1B1E19] tracking-tight">Kelola Artikel Edukasi</h1>
            <p class="text-[13.5px] text-[#556052] mt-1">Tulis dan kelola panduan durian serta ketentuan garansi untuk pengunjung.</p>
        </div>
        <button id="btn-open-drawer" type="button" onclick="openDrawerCreate()" class="pill-btn-dark h-11 px-6 text-[13px] inline-flex items-center gap-1.5 self-start sm:self-auto cursor-pointer">
            <span class="material-symbols-outlined text-[18px]">add</span>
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
            <a href="{{ route('admin.articles', array_filter(['search' => request('search')])) }}"
               class="px-4 py-2 rounded-full text-[12.5px] {{ empty($currentFilter) ? 'bg-[#1B1E19] text-white font-bold' : 'pill-btn-glass font-semibold' }}">
                Semua
            </a>
            <a href="{{ route('admin.articles', array_filter(['filter' => 'terbit', 'search' => request('search')])) }}"
               class="px-4 py-2 rounded-full text-[12.5px] {{ $currentFilter === 'terbit' ? 'bg-[#1B1E19] text-white font-bold' : 'pill-btn-glass font-semibold' }}">
                Terbit
            </a>
            <a href="{{ route('admin.articles', array_filter(['filter' => 'draft', 'search' => request('search')])) }}"
               class="px-4 py-2 rounded-full text-[12.5px] {{ $currentFilter === 'draft' ? 'bg-[#1B1E19] text-white font-bold' : 'pill-btn-glass font-semibold' }}">
                Draft
            </a>
        </div>

        <form method="GET" action="{{ route('admin.articles') }}" class="relative w-full sm:w-[300px]">
            @if(request('filter'))
                <input type="hidden" name="filter" value="{{ request('filter') }}">
            @endif
            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#556052] text-[19px]">search</span>
            <input name="search" type="text" value="{{ request('search') }}" placeholder="Cari judul artikel..."
                   class="glass-input w-full h-10 pl-10 pr-4 !rounded-full text-[13px]">
        </form>
    </div>

    {{-- DAFTAR ARTIKEL KACA + FOTO ASLI --}}
    <div class="glass-card p-5 sm:p-6">
        <div tabindex="0" role="region" aria-label="Tabel daftar artikel" class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[720px]">
                <thead>
                    <tr class="border-b border-[#D7DDD0] text-[11.5px] font-bold text-[#556052] uppercase tracking-wider">
                        <th scope="col" class="py-3 px-3">Artikel</th>
                        <th scope="col" class="py-3 px-3">Tanggal</th>
                        <th scope="col" class="py-3 px-3">Status</th>
                        <th scope="col" class="py-3 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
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
                                    <button type="button" data-article='@json($articlePayload)' onclick="openDrawerEdit(JSON.parse(this.dataset.article))"
                                            aria-label="Edit artikel {{ $a->title }}" class="pill-btn-dark h-8 px-3.5 text-[12px] cursor-pointer">
                                        Edit
                                    </button>
                                    <form method="POST" action="{{ route('admin.articles.destroy', $a->id) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Hapus artikel {{ $a->title }}" class="pill-btn-glass w-8 h-8 inline-flex items-center justify-center hover:text-[#B42318] cursor-pointer">
                                            <span class="material-symbols-outlined text-[16px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-[#556052]">Belum ada artikel.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- DRAWER TULIS / EDIT ARTIKEL --}}
<dialog id="articleDialog" class="duren-drawer" closedby="any" aria-labelledby="drawer-title">
    <div class="flex flex-col h-full w-full">
        <div class="p-6 border-b border-[#D7DDD0] flex items-center justify-between shrink-0">
            <h2 class="text-[19px] font-extrabold text-[#1B1E19]" id="drawer-title">Tulis Artikel</h2>
            <button id="btn-close-drawer" aria-label="Tutup panel" onclick="closeDrawer()" type="button" class="pill-btn-glass w-9 h-9 flex items-center justify-center cursor-pointer">
                <span class="material-symbols-outlined text-[19px]">close</span>
            </button>
        </div>

        <form id="articleForm" method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data" class="flex-1 flex flex-col justify-between overflow-hidden">
            @csrf
            <input type="hidden" name="_method" id="articleFormMethod" value="POST">
            <input type="hidden" name="is_published" id="inputIsPublishedHidden" value="1">

            <div class="flex-1 overflow-y-auto p-6 space-y-4">
                <div>
                    <label class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5" for="input-article-title">Judul Artikel</label>
                    <input class="glass-input w-full h-11 px-4 text-[13.5px]" id="input-article-title" name="title" placeholder="Masukkan judul..." type="text" required>
                </div>

                <div>
                    <label class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5" for="input-article-summary">Ringkasan</label>
                    <textarea class="glass-input w-full p-3 text-[13.5px]" id="input-article-summary" name="summary" rows="2" placeholder="Ringkasan singkat..." required></textarea>
                </div>

                <div>
                    <span class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5">Gambar Sampul</span>
                    <label for="cover_file" class="border-2 border-dashed border-[#8EAF7E] bg-white/75 rounded-[18px] p-5 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-white transition-colors">
                        <span class="material-symbols-outlined text-[26px] text-[#2C502E]">image</span>
                        <span class="text-[12.5px] font-bold text-[#1B1E19] mt-1" id="coverFileName">Klik untuk memilih foto</span>
                        <span class="text-[11px] text-[#556052]">JPG atau PNG, maks. 2 MB</span>
                        <input type="file" name="cover" id="cover_file" class="hidden" accept="image/jpeg,image/png,image/jpg" onchange="handleCoverChange(this)">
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
                    <button id="btn-toggle-publish" aria-label="Toggle terbitkan" aria-checked="true" role="switch" type="button" onclick="togglePublishState()"
                            class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent bg-[#2C502E] transition-colors">
                        <span id="toggle-dot" class="pointer-events-none inline-block h-5 w-5 translate-x-5 rounded-full bg-white shadow-xs transition-transform"></span>
                    </button>
                </div>
            </div>

            <div class="p-5 border-t border-[#D7DDD0] flex gap-3 shrink-0">
                <button class="pill-btn-glass flex-1 h-11 text-[13px] cursor-pointer" onclick="closeDrawer()" type="button">Batal</button>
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
    let isPublished = true;

    function openDrawer() {
        if (articleDialog && !articleDialog.open) articleDialog.showModal();
    }

    function closeDrawer() {
        if (articleDialog && articleDialog.open) articleDialog.close();
    }

    function openDrawerCreate() {
        drawerTitle.textContent = 'Tulis Artikel Baru';
        form.action = '{{ route("admin.articles.store") }}';
        methodInput.value = 'POST';
        inputTitle.value = '';
        inputSummary.value = '';
        inputContent.value = '';
        coverFileName.textContent = 'Klik untuk memilih foto';
        setPublishState(true);
        openDrawer();
    }

    function openDrawerEdit(article) {
        drawerTitle.textContent = 'Ubah Artikel';
        form.action = '{{ url("/admin/artikel") }}/' + article.id;
        methodInput.value = 'PUT';
        inputTitle.value = article.title || '';
        inputSummary.value = article.summary || '';
        inputContent.value = article.body || '';
        coverFileName.textContent = 'Klik jika ingin mengganti foto sampul';
        setPublishState(Boolean(article.published));
        openDrawer();
    }

    function setPublishState(state) {
        isPublished = state;
        inputIsPublishedHidden.value = isPublished ? '1' : '0';
        toggleBtn.setAttribute('aria-checked', String(isPublished));
        if (isPublished) {
            toggleBtn.classList.remove('bg-[#D7DDD0]');
            toggleBtn.classList.add('bg-[#2C502E]');
            toggleDot.classList.remove('translate-x-0');
            toggleDot.classList.add('translate-x-5');
        } else {
            toggleBtn.classList.remove('bg-[#2C502E]');
            toggleBtn.classList.add('bg-[#D7DDD0]');
            toggleDot.classList.remove('translate-x-5');
            toggleDot.classList.add('translate-x-0');
        }
    }

    function togglePublishState() {
        setPublishState(!isPublished);
    }

    function handleCoverChange(input) {
        if (input.files && input.files[0]) coverFileName.textContent = input.files[0].name;
    }
</script>
@endpush
@endsection
