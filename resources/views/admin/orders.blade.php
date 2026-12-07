@extends('layouts.app')

@php
    $isVerifyPage = request()->is('admin/verifikasi-bayar*') || $activeFilter === 'verify';
@endphp

@section('title', ($isVerifyPage ? 'Verifikasi Bayar' : 'Pesanan') . ' — DuREN Admin')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-[28px] sm:text-[32px] font-extrabold text-[#1B1E19] tracking-tight">
            {{ $isVerifyPage ? 'Verifikasi Pembayaran QRIS' : 'Pesanan' }}
        </h1>
        <p class="text-[13.5px] text-[#556052] mt-1">
            {{ $isVerifyPage ? 'Cocokkan bukti bayar dengan mutasi QRIS.' : 'Cek tawaran, pembayaran, dan pengiriman.' }}
        </p>
    </div>

    {{-- FILTER BAR KACA --}}
    <div class="glass-card p-5 space-y-4">
        <search>
            <form method="GET" action="{{ $isVerifyPage ? route('admin.verification') : route('admin.orders') }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                @if(request('filter'))
                    <input type="hidden" name="filter" value="{{ request('filter') }}">
                @endif
                <div class="relative w-full sm:w-[300px]">
                    <label for="adminOrderSearch" class="sr-only">Cari kode atau nama pembeli</label>
                    <span aria-hidden="true" class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#556052] text-[19px]">search</span>
                    <input id="adminOrderSearch" name="search" type="search" value="{{ request('search') }}" placeholder="Cari kode atau nama pembeli..."
                           enterkeyhint="search" class="glass-input w-full h-10 pl-10 pr-4 !rounded-full text-[13px]">
                </div>

                <div class="flex items-center gap-2">
                    <label for="adminOrderType" class="sr-only">Filter tipe durian</label>
                    <select id="adminOrderType" name="type" class="glass-input h-10 px-4 !rounded-full text-[13px] font-semibold cursor-pointer">
                        <option value="">Semua Tipe</option>
                        <option value="ready" {{ request('type') === 'ready' ? 'selected' : '' }}>Ready Stock</option>
                        <option value="preorder" {{ request('type') === 'preorder' ? 'selected' : '' }}>Pre-Order</option>
                    </select>
                    <button type="submit" class="pill-btn-dark h-10 px-4 text-[12.5px] cursor-pointer">Filter</button>
                </div>
            </form>
        </search>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.orders', array_filter(['search' => request('search'), 'type' => request('type')])) }}"
               class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-[12px] {{ $activeFilter === 'all' && ! $isVerifyPage ? 'bg-[#1B1E19] text-white font-bold' : 'pill-btn-glass font-semibold' }}">
                <span>Semua</span>
                <span class="px-1.5 py-0.2 rounded-full bg-[#DCEAD0] text-[#2C502E] text-[10.5px] font-bold">{{ $counts['all'] ?? 0 }}</span>
            </a>

            @if(! $isVerifyPage)
                <a href="{{ route('admin.orders', array_filter(['filter' => 'nego', 'search' => request('search'), 'type' => request('type')])) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-[12px] {{ $activeFilter === 'nego' ? 'bg-[#1B1E19] text-white font-bold' : 'pill-btn-glass font-semibold' }}">
                    <span>Nego Harga</span>
                    <span class="px-1.5 rounded-full bg-[#FFF3C9] text-[#695212] text-[10.5px] font-bold">{{ $counts['nego'] ?? 0 }}</span>
                </a>
                <a href="{{ route('admin.orders', array_filter(['filter' => 'shipping', 'search' => request('search'), 'type' => request('type')])) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-[12px] {{ $activeFilter === 'shipping' ? 'bg-[#1B1E19] text-white font-bold' : 'pill-btn-glass font-semibold' }}">
                    <span>Tunggu Ongkir ({{ $counts['shipping'] ?? 0 }})</span>
                </a>
                <a href="{{ route('admin.orders', array_filter(['filter' => 'process', 'search' => request('search'), 'type' => request('type')])) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-[12px] {{ $activeFilter === 'process' ? 'bg-[#1B1E19] text-white font-bold' : 'pill-btn-glass font-semibold' }}">
                    <span>Diproses ({{ $counts['process'] ?? 0 }})</span>
                </a>
                <a href="{{ route('admin.orders', array_filter(['filter' => 'sent', 'search' => request('search'), 'type' => request('type')])) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-[12px] {{ $activeFilter === 'sent' ? 'bg-[#1B1E19] text-white font-bold' : 'pill-btn-glass font-semibold' }}">
                    <span>Dikirim ({{ $counts['sent'] ?? 0 }})</span>
                </a>
                <a href="{{ route('admin.orders', array_filter(['filter' => 'done', 'search' => request('search'), 'type' => request('type')])) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-[12px] {{ $activeFilter === 'done' ? 'bg-[#1B1E19] text-white font-bold' : 'pill-btn-glass font-semibold' }}">
                    <span>Selesai ({{ $counts['done'] ?? 0 }})</span>
                </a>
                <a href="{{ route('admin.orders', array_filter(['filter' => 'cancel', 'search' => request('search'), 'type' => request('type')])) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-[12px] {{ $activeFilter === 'cancel' ? 'bg-[#1B1E19] text-white font-bold' : 'pill-btn-glass font-semibold' }}">
                    <span>Batal ({{ $counts['cancel'] ?? 0 }})</span>
                </a>
            @endif
        </div>
    </div>

    {{-- TABEL PESANAN KACA --}}
    <div class="glass-card p-5 sm:p-6">
        <div tabindex="0" role="region" aria-label="Tabel daftar pesanan masuk" class="overflow-x-auto w-full">
            <table @class(['w-full text-left border-collapse', 'min-w-[920px]' => $orders->isNotEmpty()])>
                @if($orders->isNotEmpty())
                    <thead>
                        <tr class="border-b border-[#D7DDD0] text-[11.5px] font-bold text-[#556052] uppercase tracking-wider">
                            <th scope="col" class="py-3 px-3">Kode</th>
                            <th scope="col" class="py-3 px-3">Pembeli</th>
                            <th scope="col" class="py-3 px-3">Item</th>
                            <th scope="col" class="py-3 px-3">Total</th>
                            <th scope="col" class="py-3 px-3">Tipe</th>
                            <th scope="col" class="py-3 px-3">Status</th>
                            <th scope="col" class="py-3 px-3">Batas / Catatan</th>
                            <th scope="col" class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                @endif
                <tbody class="divide-y divide-[#D7DDD0]/70 text-[13.5px]">
                    @forelse ($orders as $order)
                        @php
                            $itemSummaries = $order->orderItems->map(fn ($item) => ($item->product->name ?? 'Durian') . ' ' . ($item->product?->formatted_weight ?? '') . ' ×' . $item->quantity)->join(', ');
                        @endphp
                        <tr class="hover:bg-white/55 transition-colors">
                            <td class="py-3.5 px-3 font-extrabold text-[#1B1E19]">{{ $order->code }}</td>
                            <td class="py-3.5 px-3">
                                <div class="flex items-center gap-2.5">
                                    <span aria-hidden="true" class="w-8 h-8 inline-flex items-center justify-center rounded-full bg-[#DCEAD0] text-[#2C502E] shrink-0">
                                        <span class="material-symbols-outlined text-[18px]">person</span>
                                    </span>
                                    <span class="font-semibold text-[#1B1E19]">{{ $order->user->name ?? 'Pembeli' }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-3 text-[#3E473B]">
                                <span class="block max-w-[220px] truncate" title="{{ $itemSummaries }}">{{ $itemSummaries }}</span>
                            </td>
                            <td class="py-3.5 px-3 font-extrabold text-[#1B1E19]">
                                {{ numberToRupiah($order->total_price) }}
                                @if($order->negotiation_status === 'pending')
                                    <span class="block text-[11px] text-[#695212] font-semibold">Tawaran Nego</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-3"><x-badge-status :type="$order->type" /></td>
                            <td class="py-3.5 px-3"><x-badge-status :type="$order->status" /></td>
                            <td class="py-3.5 px-3 font-mono text-[12px] text-[#556052]">
                                @if($order->status === 'waiting_payment')
                                    <span class="font-bold text-[#B42318]">{{ $order->pay_deadline ? $order->pay_deadline->format('H:i') . ' WIB' : '-' }}</span>
                                @elseif($order->status === 'waiting_price_approval')
                                    <span class="text-[#695212] font-sans font-bold">Perlu Approval</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="py-3.5 px-3 text-right">
                                @if($order->status === 'waiting_price_approval' || $order->negotiation_status === 'pending')
                                    <div class="inline-flex items-center gap-1.5">
                                        <form method="POST" action="{{ route('admin.orders.nego.approve', $order->code) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 rounded-full bg-[#DCEAD0] hover:bg-[#C5D8BC] text-[#2C502E] text-[11.5px] font-bold cursor-pointer">Setujui</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.orders.nego.reject', $order->code) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 rounded-full bg-[#FEE4E2] text-[#912018] text-[11.5px] font-bold cursor-pointer">Tolak</button>
                                        </form>
                                        <a href="{{ route('admin.orders.show', $order->code) }}" class="pill-btn-glass w-8 h-8 inline-flex items-center justify-center">
                                            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                                        </a>
                                    </div>
                                @else
                                    <a href="{{ route('admin.orders.show', $order->code) }}" class="pill-btn-dark h-8 px-4 text-[12px] inline-flex items-center gap-1">
                                        <span>Kelola</span>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-[#556052]">{{ request()->filled('search') || $activeFilter !== 'all' ? 'Tidak ada pesanan yang cocok.' : 'Belum ada pesanan.' }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
