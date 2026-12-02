@extends('layouts.app')

@section('title', 'Kelola Data Pembeli — DuREN Admin')

@section('content')
@php
    $currentFilter = request('filter');
@endphp

<div class="space-y-6">
    <div>
        <h1 class="text-[28px] sm:text-[32px] font-extrabold text-[#1B1E19] tracking-tight">Kelola Pembeli</h1>
        <p class="text-[13.5px] text-[#556052] mt-1">Lihat daftar akun pembeli terdaftar, ubah informasi, atau atur ulang kata sandi.</p>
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

    {{-- FILTER & PENCARIAN --}}
    <div class="glass-card p-4 sm:p-5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.buyers', array_filter(['search' => request('search')])) }}"
               class="px-4 py-2 rounded-full text-[12.5px] {{ empty($currentFilter) ? 'bg-[#1B1E19] text-white font-bold' : 'pill-btn-glass font-semibold' }}">
                Semua
            </a>
            <a href="{{ route('admin.buyers', array_filter(['filter' => 'aktif', 'search' => request('search')])) }}"
               class="px-4 py-2 rounded-full text-[12.5px] {{ $currentFilter === 'aktif' ? 'bg-[#1B1E19] text-white font-bold' : 'pill-btn-glass font-semibold' }}">
                Aktif
            </a>
            <a href="{{ route('admin.buyers', array_filter(['filter' => 'nonaktif', 'search' => request('search')])) }}"
               class="px-4 py-2 rounded-full text-[12.5px] {{ $currentFilter === 'nonaktif' ? 'bg-[#1B1E19] text-white font-bold' : 'pill-btn-glass font-semibold' }}">
                Nonaktif
            </a>
        </div>

        <form method="GET" action="{{ route('admin.buyers') }}" class="relative w-full sm:w-[300px]">
            @if(request('filter'))
                <input type="hidden" name="filter" value="{{ request('filter') }}">
            @endif
            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#556052] text-[19px]">search</span>
            <input name="search" type="text" value="{{ request('search') }}" placeholder="Cari nama atau no. WhatsApp..."
                   class="glass-input w-full h-10 pl-10 pr-4 !rounded-full text-[13px]">
        </form>
    </div>

    {{-- TABEL PEMBELI KACA --}}
    <div class="glass-card p-5 sm:p-6">
        <div tabindex="0" role="region" aria-label="Tabel daftar akun pembeli" class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[780px]">
                <thead>
                    <tr class="border-b border-[#D7DDD0] text-[11.5px] font-bold text-[#556052] uppercase tracking-wider">
                        <th scope="col" class="py-3 px-3">Pembeli</th>
                        <th scope="col" class="py-3 px-3">WhatsApp</th>
                        <th scope="col" class="py-3 px-3">Alamat</th>
                        <th scope="col" class="py-3 px-3 text-center">Transaksi</th>
                        <th scope="col" class="py-3 px-3 text-center">Status</th>
                        <th scope="col" class="py-3 px-3">Terdaftar</th>
                        <th scope="col" class="py-3 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D7DDD0]/70 text-[13.5px]">
                    @forelse ($buyers as $b)
                        @php
                            $buyerPayload = [
                                'id' => $b->id,
                                'name' => $b->name,
                                'phone' => $b->phone,
                                'address' => $b->address ?? '',
                                'is_active' => (bool) $b->is_active,
                            ];
                        @endphp
                        <tr class="hover:bg-white/55 transition-colors {{ ! $b->is_active ? 'opacity-70' : '' }}">
                            <td class="py-3.5 px-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ asset('images/avatar-buyer.jpg') }}" alt="{{ $b->name }}" class="w-9 h-9 rounded-full object-cover border border-white shrink-0">
                                    <span class="font-bold text-[#1B1E19]">{{ $b->name }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-3 font-mono font-semibold text-[#1B1E19]">{{ $b->phone }}</td>
                            <td class="py-3.5 px-3 text-[#3E473B]"><span class="block max-w-[200px] truncate">{{ $b->address ?: '-' }}</span></td>
                            <td class="py-3.5 px-3 text-center font-extrabold text-[#1B1E19]">{{ $b->orders_count ?? 0 }}</td>
                            <td class="py-3.5 px-3 text-center"><x-badge-status :type="$b->is_active ? 'aktif' : 'nonaktif'" /></td>
                            <td class="py-3.5 px-3 text-[#556052] text-[12.5px]">{{ $b->created_at ? $b->created_at->format('d M Y') : '-' }}</td>
                            <td class="py-3.5 px-3 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" data-buyer='@json($buyerPayload)' onclick="openBuyerDrawer(JSON.parse(this.dataset.buyer))"
                                            aria-label="Ubah data {{ $b->name }}" class="pill-btn-dark h-8 px-3.5 text-[11.5px] cursor-pointer">
                                        Edit
                                    </button>
                                    <button type="button" data-buyer='@json($buyerPayload)' onclick="openResetModal(JSON.parse(this.dataset.buyer))"
                                            aria-label="Reset password {{ $b->name }}" class="pill-btn-glass w-8 h-8 inline-flex items-center justify-center cursor-pointer" title="Reset Password">
                                        <span class="material-symbols-outlined text-[16px]">vpn_key</span>
                                    </button>
                                    <form method="POST" action="{{ route('admin.buyers.toggle', $b->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" aria-label="{{ $b->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }} {{ $b->name }}"
                                                class="pill-btn-glass w-8 h-8 inline-flex items-center justify-center cursor-pointer" title="{{ $b->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                            <span class="material-symbols-outlined text-[16px]">{{ $b->is_active ? 'person_off' : 'person' }}</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-[#556052]">
                                Belum ada akun pembeli yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- DRAWER EDIT PEMBELI --}}
<dialog id="buyerDialog" class="duren-drawer" closedby="any" aria-labelledby="drawer-title">
    <div class="w-full h-full p-6 sm:p-8 flex flex-col justify-between">
        <div class="flex items-center justify-between pb-4 border-b border-[#D7DDD0] shrink-0">
            <div>
                <h2 class="text-[19px] font-extrabold text-[#1B1E19]" id="drawer-title">Ubah Data Pembeli</h2>
                <p class="text-[12.5px] text-[#556052] mt-0.5">Perbarui nama, WhatsApp, alamat, atau status akun.</p>
            </div>
            <button aria-label="Tutup panel pembeli" onclick="closeBuyerDrawer()" type="button" class="pill-btn-glass w-9 h-9 flex items-center justify-center cursor-pointer">
                <span class="material-symbols-outlined text-[19px]">close</span>
            </button>
        </div>

        <form id="buyerEditForm" method="POST" action="" class="flex-1 flex flex-col justify-between overflow-hidden">
            @csrf
            <input type="hidden" name="_method" value="PUT">
            <input type="hidden" name="is_active" id="inputBuyerActiveHidden" value="1">

            <div class="flex-1 overflow-y-auto py-5 space-y-4">
                <div>
                    <label class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5" for="edit-name">Nama Lengkap</label>
                    <input class="glass-input w-full h-11 px-4 text-[13.5px]" id="edit-name" name="name" type="text" autocomplete="name" required>
                </div>

                <div>
                    <label class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5" for="edit-phone">Nomor WhatsApp</label>
                    <input class="glass-input w-full h-11 px-4 text-[13.5px] font-mono" id="edit-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required>
                </div>

                <div>
                    <label class="block text-[12.5px] font-bold text-[#3E473B] mb-1.5" for="edit-address">Alamat Lengkap</label>
                    <textarea class="glass-input w-full p-3 text-[13.5px]" id="edit-address" name="address" rows="3"></textarea>
                </div>

                <div class="pt-3 border-t border-[#D7DDD0] flex items-center justify-between">
                    <div>
                        <span class="text-[13px] font-bold text-[#1B1E19] block">Status Akun</span>
                        <span class="text-[11.5px] text-[#556052]">Izinkan pembeli login</span>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input aria-label="Status aktif akun pembeli" class="sr-only peer" id="edit-status" type="checkbox" onchange="document.getElementById('inputBuyerActiveHidden').value = this.checked ? '1' : '0'">
                        <div class="w-11 h-6 bg-[#D7DDD0] rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#2C502E]"></div>
                    </label>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-[#D7DDD0] shrink-0">
                <button class="pill-btn-glass flex-1 h-11 text-[13px] cursor-pointer" onclick="closeBuyerDrawer()" type="button">Batal</button>
                <button class="pill-btn-dark flex-1 h-11 text-[13px] cursor-pointer" type="submit">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</dialog>

{{-- MODAL RESET PASSWORD --}}
<dialog id="resetModal" class="duren-modal" closedby="any" aria-labelledby="resetModalTitle">
    <div class="p-6 w-full">
        <form id="resetPasswordForm" method="POST" action="">
            @csrf
            <div class="flex items-center justify-between pb-3 border-b border-[#D7DDD0]">
                <h3 id="resetModalTitle" class="text-[17px] font-extrabold text-[#1B1E19]">Reset Password Pembeli</h3>
                <button aria-label="Tutup dialog" type="button" onclick="closeResetModal()" class="pill-btn-glass w-8 h-8 flex items-center justify-center cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>
            <div class="py-4 space-y-3">
                <p class="text-[13.5px] text-[#3E473B]">
                    Atur password sementara untuk <strong id="modal-buyer-name" class="text-[#1B1E19]"></strong> (<span id="modal-buyer-phone" class="font-mono text-[12.5px]"></span>).
                </p>
                <div>
                    <label for="modal-new-password" class="block text-[12.5px] font-bold text-[#3E473B] mb-1">Password Baru</label>
                    <input type="text" id="modal-new-password" name="new_password" value="duren12345" autocomplete="new-password" class="glass-input w-full h-11 px-3 font-mono text-[13.5px]" required minlength="8">
                </div>
            </div>
            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-[#D7DDD0]">
                <button type="button" onclick="closeResetModal()" class="pill-btn-glass h-10 px-4 text-[12.5px] cursor-pointer">Batal</button>
                <button type="submit" class="pill-btn-dark h-10 px-5 text-[12.5px] cursor-pointer">Simpan Password</button>
            </div>
        </form>
    </div>
</dialog>

@push('scripts')
<script>
    const buyerDialog = document.getElementById('buyerDialog');
    const resetDialog = document.getElementById('resetModal');

    function openBuyerDrawer(buyer) {
        if (!buyerDialog) return;
        const form = document.getElementById('buyerEditForm');
        form.action = '{{ url("/admin/pembeli") }}/' + buyer.id;
        document.getElementById('edit-name').value = buyer.name || '';
        document.getElementById('edit-phone').value = buyer.phone || '';
        document.getElementById('edit-address').value = buyer.address || '';
        document.getElementById('edit-status').checked = Boolean(buyer.is_active);
        document.getElementById('inputBuyerActiveHidden').value = buyer.is_active ? '1' : '0';
        buyerDialog.showModal();
    }

    function closeBuyerDrawer() {
        if (buyerDialog && buyerDialog.open) buyerDialog.close();
    }

    function openResetModal(buyer) {
        if (!resetDialog) return;
        document.getElementById('modal-buyer-name').textContent = buyer.name || '';
        document.getElementById('modal-buyer-phone').textContent = buyer.phone || '';
        document.getElementById('resetPasswordForm').action = '{{ url("/admin/pembeli") }}/' + buyer.id + '/reset-password';
        resetDialog.showModal();
    }

    function closeResetModal() {
        if (resetDialog && resetDialog.open) resetDialog.close();
    }
</script>
@endpush
@endsection
