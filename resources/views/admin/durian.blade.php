@extends('layouts.app')

@section('title', 'Katalog durian — DuREN Admin')

@section('content')
@php
    $currentFilter = request('filter');
@endphp

<div class="space-y-6">
    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-[28px] sm:text-[32px] font-extrabold text-[#1B1E19] tracking-tight">Katalog durian</h1>
        </div>
        <button id="btnOpenDrawer" type="button" data-durian-create class="pill-btn-dark h-11 px-6 text-[13px] inline-flex items-center gap-1.5 self-start sm:self-auto cursor-pointer">
            <span aria-hidden="true" class="material-symbols-outlined text-[18px]">add</span>
            <span>Tambah Durian Baru</span>
        </button>
    </div>

    @if ($errors->any())
        <div role="alert" class="p-4 rounded-[20px] bg-[#FEE4E2]/90 border border-white text-[#912018] text-[13px]">
            <p class="font-bold mb-1">Periksa kembali data durian:</p>
            <ul class="list-disc list-inside space-y-0.5 text-[12px]">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FILTER & PENCARIAN --}}
    <div class="glass-card p-4 sm:p-5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.durian.index', array_filter(['search' => request('search')])) }}"
               class="px-4 py-2 rounded-full text-[12.5px] transition-colors {{ empty($currentFilter) ? 'bg-[#1B1E19] text-white font-bold' : 'pill-btn-glass font-semibold' }}">
                Semua ({{ $products->total() }})
            </a>
            <a href="{{ route('admin.durian.index', array_filter(['filter' => 'available', 'search' => request('search')])) }}"
               class="px-4 py-2 rounded-full text-[12.5px] transition-colors {{ $currentFilter === 'available' ? 'bg-[#1B1E19] text-white font-bold' : 'pill-btn-glass font-semibold' }}">
                Tersedia
            </a>
            <a href="{{ route('admin.durian.index', array_filter(['filter' => 'sold-out', 'search' => request('search')])) }}"
               class="px-4 py-2 rounded-full text-[12.5px] transition-colors {{ $currentFilter === 'sold-out' ? 'bg-[#1B1E19] text-white font-bold' : 'pill-btn-glass font-semibold' }}">
                Habis
            </a>
            <a href="{{ route('admin.durian.index', array_filter(['filter' => 'inactive', 'search' => request('search')])) }}"
               class="px-4 py-2 rounded-full text-[12.5px] transition-colors {{ $currentFilter === 'inactive' ? 'bg-[#1B1E19] text-white font-bold' : 'pill-btn-glass font-semibold' }}">
                Nonaktif
            </a>
        </div>

        <search class="w-full sm:w-[290px]">
            <form method="GET" action="{{ route('admin.durian.index') }}" class="relative w-full">
                @if(request('filter'))
                    <input type="hidden" name="filter" value="{{ request('filter') }}">
                @endif
                <label for="adminDurianSearch" class="sr-only">Cari nama varian durian</label>
                <span aria-hidden="true" class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#556052] text-[19px]">search</span>
                <input id="adminDurianSearch" name="search" type="search" value="{{ request('search') }}" placeholder="Cari nama varian..."
                       enterkeyhint="search" class="glass-input w-full h-10 pl-10 pr-4 !rounded-full text-[13px]">
            </form>
        </search>
    </div>

    {{-- TABEL DURIAN KACA (DENGAN THUMBNAIL FOTO ASLI) --}}
    <div class="glass-card p-5 sm:p-6">
        <div tabindex="0" role="region" aria-label="Tabel daftar varian durian" class="w-full overflow-x-auto">
            <table @class(['w-full text-left border-collapse', 'min-w-[720px]' => $products->isNotEmpty()])>
                @if($products->isNotEmpty())
                    <thead>
                        <tr class="border-b border-[#D7DDD0] text-[11px] font-bold text-[#556052] uppercase tracking-wider">
                            <th scope="col" class="py-3 px-2.5">Buah &amp; Berat</th>
                            <th scope="col" class="py-3 px-2.5">Kategori</th>
                            <th scope="col" class="py-3 px-2.5">Tipe</th>
                            <th scope="col" class="py-3 px-2.5">Harga / kg</th>
                            <th scope="col" class="py-3 px-2.5">Harga buah</th>
                            <th scope="col" class="py-3 px-2.5">Status</th>
                            <th scope="col" class="py-3 px-2.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                @endif
                <tbody class="divide-y divide-[#D7DDD0]/70 text-[13px]">
                    @forelse ($products as $p)
                        @php
                            $productPayload = [
                                'id' => $p->id,
                                'category_id' => $p->category_id,
                                'name' => $p->name,
                                'weight' => $p->est_weight_gram,
                                'pricePerKg' => number_format($p->price_per_kg, 0, ',', '.'),
                                'canEdit' => $p->order_items_count === 0,
                                'description' => $p->description ?? '',
                                'is_active' => (bool) $p->is_active,
                            ];
                        @endphp
                        <tr class="hover:bg-white/55 transition-colors {{ ! $p->is_active ? 'opacity-70' : '' }}">
                            <td class="py-3 px-2.5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $p->photo_url }}" alt="{{ $p->name }}" class="w-11 h-11 rounded-[12px] object-cover bg-white border border-[#D7DDD0] shrink-0">
                                    <div class="min-w-0">
                                        <p class="font-bold text-[#1B1E19] leading-snug">{{ $p->name }} ({{ $p->formatted_weight }})</p>
                                        <p class="text-[11.5px] text-[#556052]">Berat timbang</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-2.5">
                                <span class="inline-block px-2.5 py-1 rounded-full bg-white/80 border border-[#D7DDD0] text-[11px] font-semibold text-[#3E473B] leading-tight">
                                    {{ $p->category?->name ?? 'Tanpa Kategori' }}
                                </span>
                            </td>
                            <td class="py-3 px-2.5"><x-badge-status :type="$p->type" /></td>
                            <td class="py-3 px-2.5 whitespace-nowrap">{{ numberToRupiah($p->price_per_kg) }}</td>
                            <td class="py-3 px-2.5 whitespace-nowrap">
                                <span class="font-extrabold text-[#1B1E19]">{{ numberToRupiah($p->price) }}</span>
                            </td>
                            <td class="py-3 px-2.5">
                                @if(! $p->is_weight_confirmed)
                                    <span class="px-2.5 py-1 rounded-full bg-[#FFF3C9] text-[#695212] text-[11px] font-bold">Perlu timbang ulang</span>
                                @else
                                    @if($p->is_active && $p->stock <= 0)
                                        <span>Habis</span>
                                    @else
                                        <x-badge-status :type="$p->is_active ? 'active' : 'inactive'" />
                                    @endif
                                @endif
                            </td>
                            <td class="py-3 px-2.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" @disabled(!$productPayload['canEdit']) @if($productPayload['canEdit']) data-durian='@json($productPayload)' @endif
                                            aria-label="Ubah {{ $p->name }} {{ $p->formatted_weight }}"
                                            class="pill-btn-dark h-8 px-3 text-[11.5px] {{ $productPayload['canEdit'] ? 'cursor-pointer' : 'cursor-not-allowed opacity-50' }}">
                                        {{ $productPayload['canEdit'] ? 'Edit' : 'Sudah dipesan' }}
                                    </button>
                                    @if($p->is_weight_confirmed)
                                    <form method="POST" action="{{ route('admin.durian.toggle', $p->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" aria-label="{{ $p->is_active ? 'Nonaktifkan' : 'Aktifkan' }} {{ $p->name }}"
                                                class="pill-btn-glass h-8 px-3 text-[11.5px] cursor-pointer">
                                            {{ $p->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    @endif
                                    <form method="POST" action="{{ route('admin.durian.destroy', $p->id) }}" class="inline" data-confirm="Apakah Anda yakin ingin menghapus durian {{ $p->name }} ({{ $p->formatted_weight }})?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Hapus {{ $p->name }} {{ $p->formatted_weight }}"
                                                class="pill-btn-glass w-8 h-8 inline-flex items-center justify-center hover:text-[#B42318] cursor-pointer" title="Hapus Durian">
                                            <span aria-hidden="true" class="material-symbols-outlined text-[16px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-[#556052]">{{ request()->filled('search') || $currentFilter ? 'Tidak ada durian yang cocok.' : 'Belum ada durian.' }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="mt-5 pt-4 border-t border-[#D7DDD0]/70">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>

{{-- NATIVE DIALOG DRAWER TAMBAH / UBAH DURIAN --}}
<dialog id="durianDialog" class="duren-drawer" closedby="any" aria-labelledby="drawerTitle">
    <div class="flex flex-col justify-between h-full w-full">
        <div class="p-6 border-b border-[#D7DDD0] flex items-center justify-between shrink-0">
            <div>
                <h1 class="text-[19px] font-extrabold text-[#1B1E19]" id="drawerTitle">Tambah Durian</h1>
                <p class="text-[12.5px] text-[#556052] mt-0.5" id="drawerSubtitle">Isi data varian durian baru.</p>
            </div>
            <button aria-label="Tutup panel" data-durian-close type="button" class="pill-btn-glass w-9 h-9 flex items-center justify-center cursor-pointer">
                <span aria-hidden="true" class="material-symbols-outlined text-[19px]">close</span>
            </button>
        </div>

        <div class="p-6 overflow-y-auto flex-1">
            @if ($errors->any())
                <div class="p-3.5 rounded-[14px] bg-[#FEE4E2] text-[#912018] text-[12.5px] mb-4">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="durianForm" method="POST" action="{{ route('admin.durian.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" id="durianFormMethod" value="POST">
                <input type="hidden" name="_editing_id" id="durianEditingId" value="">
                <input type="hidden" name="is_active" id="inputActiveHidden" value="1">

                <div>
                    <label class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5" for="inputCategory">Kategori Durian</label>
                    <select class="glass-input w-full h-11 px-4 text-[13.5px]" id="inputCategory" name="category_id" required>
                        <option value="" disabled>Pilih kategori durian...</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" data-price-per-kg="{{ $category->price_per_kg }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5" for="inputWeight">Berat timbang (gram)</label>
                        <input class="glass-input w-full h-11 px-4 text-[13.5px]" id="inputWeight" name="est_weight_gram" type="number" min="100" max="10000" value="1800" required>
                    </div>
                    <div class="flex flex-col justify-center rounded-[14px] bg-[#DCEAD0]/60 px-3">
                        <span class="text-[11px] font-semibold text-[#556052]">Stok per data</span>
                        <span class="text-[13px] font-bold text-[#2C502E]">1 buah</span>
                    </div>
                </div>

                <div>
                    <p class="text-[12.5px] font-bold text-[#3E473B]">Tarif jenis ini: <span id="pricePerKgDisplay">Rp 100.000 / kg</span></p>
                    <p class="mt-2 text-[12px] text-[#556052]">Harga buah: <output id="pricePreview" class="font-bold text-[#2C502E]">Rp 180.000</output></p>
                </div>

                <div>
                    <label class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5" for="inputDescription">Deskripsi Karakter Durian</label>
                    <textarea class="glass-input w-full p-3 text-[13.5px]" id="inputDescription" name="description" rows="3" placeholder="Jelaskan rasa, tekstur daging, dan aroma..."></textarea>
                </div>

                <div class="pt-2 flex items-center justify-between">
                    <div>
                        <span class="block text-[13px] font-bold text-[#1B1E19]">Status Produk</span>
                        <span class="text-[11.5px] text-[#556052]">Tampilkan di katalog pembeli</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span id="switchStatusLabel" class="text-[12px] font-bold text-[#2C502E]">Aktif</span>
                        <button id="btnToggleActive" type="button" role="switch" aria-checked="true" aria-label="Toggle status aktif produk" class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent bg-[#2C502E] transition-colors">
                            <span id="switchKnob" class="translate-x-5 inline-block h-5 w-5 rounded-full bg-white shadow-xs transition-transform"></span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="p-5 border-t border-[#D7DDD0] flex items-center gap-3 shrink-0">
            <button type="button" data-durian-close class="pill-btn-glass flex-1 h-11 text-[13px] cursor-pointer">Batal</button>
            <button type="submit" form="durianForm" class="pill-btn-dark flex-1 h-11 text-[13px] cursor-pointer">Simpan Durian</button>
        </div>
    </div>
</dialog>

@push('scripts')
<script>
    const durianDialog = document.getElementById('durianDialog');
    let currentActive = true;

    function openDrawer(data = null) {
        if (!durianDialog) return;
        const item = data || {};
        const form = document.getElementById('durianForm');
        const methodInput = document.getElementById('durianFormMethod');

        if (item.id) {
            document.getElementById('drawerTitle').textContent = 'Ubah Durian';
            document.getElementById('drawerSubtitle').textContent = 'Perbarui informasi varian durian.';
            form.action = '{{ url("/admin/durian") }}/' + item.id;
            methodInput.value = 'PUT';
            document.getElementById('durianEditingId').value = item.id;
        } else {
            document.getElementById('drawerTitle').textContent = 'Tambah Durian Baru';
            document.getElementById('drawerSubtitle').textContent = 'Isi data varian durian untuk katalog.';
            form.action = '{{ route("admin.durian.store") }}';
            methodInput.value = 'POST';
            document.getElementById('durianEditingId').value = '';
        }

        const categorySelect = document.getElementById('inputCategory');
        if (categorySelect) {
            if (item.category_id) {
                categorySelect.value = String(item.category_id);
            } else if (categorySelect.options.length > 1) {
                categorySelect.selectedIndex = 1;
            }
        }
        document.getElementById('inputWeight').value = item.weight || '1800';
        document.getElementById('inputDescription').value = item.description || '';

        setActiveStatus(item.is_active !== undefined ? Boolean(item.is_active) : true);
        updatePricePreview();

        durianDialog.showModal();
    }

    function closeDrawer() {
        if (durianDialog && durianDialog.open) durianDialog.close();
    }

    function updatePricePreview() {
        const weight = Number(document.getElementById('inputWeight').value || 0);
        const selectedCategory = document.getElementById('inputCategory').selectedOptions[0];
        const rate = Number(selectedCategory?.dataset.pricePerKg || 0);
        document.getElementById('pricePerKgDisplay').textContent = new Intl.NumberFormat('id-ID', {
            style: 'currency', currency: 'IDR', maximumFractionDigits: 0,
        }).format(rate) + ' / kg';
        document.getElementById('pricePreview').textContent = new Intl.NumberFormat('id-ID', {
            style: 'currency', currency: 'IDR', maximumFractionDigits: 0,
        }).format(Math.round(weight * rate / 1000));
    }

    function setActiveStatus(active) {
        currentActive = active;
        document.getElementById('inputActiveHidden').value = currentActive ? '1' : '0';
        const knob = document.getElementById('switchKnob');
        const btn = document.getElementById('btnToggleActive');
        const label = document.getElementById('switchStatusLabel');
        btn.setAttribute('aria-checked', String(currentActive));

        if (currentActive) {
            knob.className = 'translate-x-5 inline-block h-5 w-5 rounded-full bg-white shadow-xs transition-transform';
            btn.className = 'relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent bg-[#2C502E] transition-colors';
            label.textContent = 'Aktif';
        } else {
            knob.className = 'translate-x-0 inline-block h-5 w-5 rounded-full bg-[#556052] shadow-xs transition-transform';
            btn.className = 'relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent bg-[#D7DDD0] transition-colors';
            label.textContent = 'Nonaktif';
        }
    }

    document.querySelector('[data-durian-create]')?.addEventListener('click', () => openDrawer());
    document.querySelectorAll('[data-durian]').forEach((btn) => {
        btn.addEventListener('click', () => openDrawer(JSON.parse(btn.dataset.durian)));
    });
    document.querySelectorAll('[data-durian-close]').forEach((btn) => btn.addEventListener('click', closeDrawer));
    document.getElementById('btnToggleActive')?.addEventListener('click', () => setActiveStatus(!currentActive));
    document.getElementById('inputWeight')?.addEventListener('input', updatePricePreview);
    document.getElementById('inputCategory')?.addEventListener('change', updatePricePreview);

    @if ($errors->any())
        @php
            $oldDurianPayload = [
                'id' => old('_editing_id'),
                'category_id' => old('category_id', ''),
                'weight' => old('est_weight_gram', '1800'),
                'description' => old('description', ''),
                'is_active' => (bool) old('is_active', 1),
            ];
        @endphp
        document.addEventListener('DOMContentLoaded', () => openDrawer(@json($oldDurianPayload)));
    @endif
</script>
@endpush
@endsection
