@extends('layouts.app')

@section('title', 'Kategori durian — DuREN Admin')

@section('content')
<div class="space-y-6">
    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-[28px] sm:text-[32px] font-extrabold text-[#1B1E19] tracking-tight">Kategori durian</h1>
        </div>
        <button id="btnOpenCategoryDrawer" type="button" data-category-create class="pill-btn-dark h-11 px-6 text-[13px] inline-flex items-center gap-1.5 self-start sm:self-auto cursor-pointer">
            <span aria-hidden="true" class="material-symbols-outlined text-[18px]">add</span>
            <span>Tambah Kategori</span>
        </button>
    </div>

    {{-- BAR PENCARIAN --}}
    <div class="glass-card p-4 sm:p-5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2 text-[13px] font-semibold text-[#3E473B]">
            <span class="px-4 py-1.5 rounded-full bg-[#DCEAD0] text-[#2C502E] font-bold">
                Total: {{ $categories->total() }} Kategori
            </span>
            @if(request('search'))
                <a href="{{ route('admin.categories.index') }}" class="pill-btn-glass px-3.5 py-1.5 text-[12px]">
                    Reset Pencarian
                </a>
            @endif
        </div>

        <search class="w-full sm:w-[300px]">
            <form method="GET" action="{{ route('admin.categories.index') }}" class="relative w-full">
                <label for="adminCategorySearch" class="sr-only">Cari nama atau slug kategori durian</label>
                <span aria-hidden="true" class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#556052] text-[19px]">search</span>
                <input id="adminCategorySearch" name="search" type="search" value="{{ request('search') }}" placeholder="Cari nama atau slug kategori..."
                       enterkeyhint="search" class="glass-input w-full h-10 pl-10 pr-4 !rounded-full text-[13px]">
            </form>
        </search>
    </div>

    {{-- TABEL KATEGORI DURIAN KACA --}}
    <div class="glass-card p-5 sm:p-6">
        <div tabindex="0" role="region" aria-label="Tabel daftar kategori durian" class="w-full overflow-x-auto">
            <table @class(['w-full text-left border-collapse', 'min-w-[740px]' => $categories->isNotEmpty()])>
                @if($categories->isNotEmpty())
                    <thead>
                        <tr class="border-b border-[#D7DDD0] text-[11.5px] font-bold text-[#556052] uppercase tracking-wider">
                            <th scope="col" class="py-3 px-3">Nama Kategori</th>
                            <th scope="col" class="py-3 px-3">Tarif / kg</th>
                            <th scope="col" class="py-3 px-3">Slug</th>
                            <th scope="col" class="py-3 px-3">Deskripsi</th>
                            <th scope="col" class="py-3 px-3 text-center">Produk</th>
                            <th scope="col" class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                @endif
                <tbody class="divide-y divide-[#D7DDD0]/70 text-[13.5px]">
                    @forelse ($categories as $c)
                        @php
                            $categoryPayload = [
                                'id' => $c->id,
                                'name' => $c->name,
                                'slug' => $c->slug,
                                'pricePerKg' => number_format($c->price_per_kg, 0, ',', '.'),
                                'description' => $c->description ?? '',
                            ];
                        @endphp
                        <tr class="hover:bg-white/55 transition-colors">
                            <td class="py-3.5 px-3 font-bold text-[#1B1E19]">{{ $c->name }}</td>
                            <td class="py-3.5 px-3 whitespace-nowrap">{{ numberToRupiah($c->price_per_kg) }}</td>
                            <td class="py-3.5 px-3">
                                <span class="px-3 py-1 rounded-full bg-white/80 border border-[#D7DDD0] font-mono text-[12px] text-[#3E473B]">
                                    {{ $c->slug }}
                                </span>
                            </td>
                            <td class="py-3.5 px-3 text-[#556052]">
                                <span class="block max-w-[240px] truncate">{{ $c->description ?: '—' }}</span>
                            </td>
                            <td class="py-3.5 px-3 text-center">
                                <span class="px-3 py-1 rounded-full text-[11.5px] font-bold {{ $c->products_count > 0 ? 'bg-[#DCEAD0] text-[#2C502E]' : 'bg-white/75 border border-[#D7DDD0] text-[#556052]' }}">
                                    {{ $c->products_count }} durian
                                </span>
                            </td>
                            <td class="py-3.5 px-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button" data-category='@json($categoryPayload)'
                                            aria-label="Ubah kategori {{ $c->name }}"
                                            class="pill-btn-dark h-8 px-4 text-[12px] cursor-pointer">
                                        Edit
                                    </button>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" class="inline" data-confirm="Apakah Anda yakin ingin menghapus kategori {{ $c->name }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Hapus kategori {{ $c->name }}"
                                                class="pill-btn-glass w-8 h-8 inline-flex items-center justify-center hover:text-[#B42318] cursor-pointer" title="Hapus Kategori">
                                            <span aria-hidden="true" class="material-symbols-outlined text-[16px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-[#556052]">{{ request()->filled('search') ? 'Tidak ada kategori yang cocok.' : 'Belum ada kategori.' }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($categories->hasPages())
            <div class="mt-5 pt-4 border-t border-[#D7DDD0]/70">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
</div>

{{-- NATIVE DIALOG DRAWER TAMBAH / UBAH KATEGORI --}}
<dialog id="categoryDialog" class="duren-drawer" closedby="any" aria-labelledby="categoryDrawerTitle">
    <div class="flex flex-col justify-between h-full w-full">
        <div class="p-6 border-b border-[#D7DDD0] flex items-center justify-between shrink-0">
            <div>
                <h1 class="text-[19px] font-extrabold text-[#1B1E19]" id="categoryDrawerTitle">Tambah Kategori</h1>
                <p class="text-[12.5px] text-[#556052] mt-0.5" id="categoryDrawerSubtitle">Isi nama kategori.</p>
            </div>
            <button aria-label="Tutup panel kategori" data-category-close type="button" class="pill-btn-glass w-9 h-9 flex items-center justify-center cursor-pointer">
                <span aria-hidden="true" class="material-symbols-outlined text-[19px]">close</span>
            </button>
        </div>

        <div class="p-6 overflow-y-auto flex-1">
            @if ($errors->any())
                <div role="alert" class="p-3.5 rounded-[14px] bg-[#FEE4E2] text-[#912018] text-[12.5px] mb-4">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="categoryForm" method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" id="categoryFormMethod" value="POST">
                <input type="hidden" name="_editing_id" id="categoryEditingId" value="">

                <div>
                    <label class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5" for="inputCategoryName">Nama Kategori</label>
                    <input class="glass-input w-full h-11 px-4 text-[13.5px]" id="inputCategoryName" name="name" placeholder="Contoh: Durian lokal" type="text" required autofocus>
                </div>

                <div>
                    <label class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5" for="inputCategoryRate">Tarif per kilogram (Rp)</label>
                    <input class="glass-input w-full h-11 px-4 text-[13.5px]" id="inputCategoryRate" name="price_per_kg" type="text" value="100.000" required>
                </div>

                <div>
                    <label class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5" for="inputCategorySlug">Slug URL</label>
                    <input class="glass-input w-full h-11 px-4 text-[13.5px] font-mono" id="inputCategorySlug" name="slug" placeholder="otomatis-dari-nama-kategori" type="text">
                    <p class="text-[11px] text-[#556052] mt-1">Kalau kosong, slug dibuat dari nama kategori.</p>
                </div>

                <div>
                    <label class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5" for="inputCategoryDescription">Deskripsi Kategori</label>
                    <textarea class="glass-input w-full p-3 text-[13.5px]" id="inputCategoryDescription" name="description" rows="4" placeholder="Jelaskan karakter rasa atau asal varietas dalam kategori ini..."></textarea>
                </div>
            </form>
        </div>

        <div class="p-5 border-t border-[#D7DDD0] flex items-center gap-3 shrink-0">
            <button type="button" data-category-close class="pill-btn-glass flex-1 h-11 text-[13px] cursor-pointer">Batal</button>
            <button type="submit" form="categoryForm" class="pill-btn-dark flex-1 h-11 text-[13px] cursor-pointer">Simpan Kategori</button>
        </div>
    </div>
</dialog>

@push('scripts')
<script>
    const categoryDialog = document.getElementById('categoryDialog');
    const categoryForm = document.getElementById('categoryForm');
    const categoryMethod = document.getElementById('categoryFormMethod');
    const categoryEditingId = document.getElementById('categoryEditingId');
    const inputCategoryName = document.getElementById('inputCategoryName');
    const inputCategorySlug = document.getElementById('inputCategorySlug');
    const inputCategoryDescription = document.getElementById('inputCategoryDescription');
    const inputCategoryRate = document.getElementById('inputCategoryRate');
    let slugManuallyEdited = false;

    function toSlug(text) {
        return String(text || '')
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
    }

    function openCategoryDrawer(data = null) {
        if (!categoryDialog) return;
        const item = data || {};

        if (item.id) {
            document.getElementById('categoryDrawerTitle').textContent = 'Ubah Kategori';
            document.getElementById('categoryDrawerSubtitle').textContent = 'Perbarui informasi pengelompokan durian.';
            categoryForm.action = '{{ url("/admin/kategori") }}/' + item.id;
            categoryMethod.value = 'PUT';
            categoryEditingId.value = item.id;
            slugManuallyEdited = true;
        } else {
            document.getElementById('categoryDrawerTitle').textContent = 'Tambah Kategori Baru';
            document.getElementById('categoryDrawerSubtitle').textContent = 'Isi nama kategori.';
            categoryForm.action = '{{ route("admin.categories.store") }}';
            categoryMethod.value = 'POST';
            categoryEditingId.value = '';
            slugManuallyEdited = Boolean(item.slug);
        }

        inputCategoryName.value = item.name || '';
        inputCategorySlug.value = item.slug || '';
        inputCategoryDescription.value = item.description || '';
        inputCategoryRate.value = item.pricePerKg || '100.000';

        categoryDialog.showModal();
    }

    function closeCategoryDrawer() {
        if (categoryDialog && categoryDialog.open) categoryDialog.close();
    }

    inputCategoryName?.addEventListener('input', () => {
        if (!slugManuallyEdited) {
            inputCategorySlug.value = toSlug(inputCategoryName.value);
        }
    });

    inputCategorySlug?.addEventListener('input', () => {
        slugManuallyEdited = inputCategorySlug.value.trim().length > 0;
    });

    document.querySelector('[data-category-create]')?.addEventListener('click', () => openCategoryDrawer());
    document.querySelectorAll('[data-category]').forEach((btn) => {
        btn.addEventListener('click', () => openCategoryDrawer(JSON.parse(btn.dataset.category)));
    });
    document.querySelectorAll('[data-category-close]').forEach((btn) => btn.addEventListener('click', closeCategoryDrawer));

    @if ($errors->any())
        @php
            $oldCategoryPayload = [
                'id' => old('_editing_id'),
                'name' => old('name', ''),
                'slug' => old('slug', ''),
                'description' => old('description', ''),
                'pricePerKg' => old('price_per_kg', '100000'),
            ];
        @endphp
        document.addEventListener('DOMContentLoaded', () => openCategoryDrawer(@json($oldCategoryPayload)));
    @endif
</script>
@endpush
@endsection
