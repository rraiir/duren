@extends('layouts.app')

@section('title', 'Laporan Penjualan - DuREN')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2">
        <div class="flex flex-col">
            <h1 class="text-[40px] leading-[56px] font-bold text-[#1F261D] tracking-[-0.02em]">Laporan Penjualan</h1>
            <p class="text-[16px] leading-[22px] text-[#6B7366] mt-1">Rekapitulasi transaksi, produk terlaris, dan omzet durian.</p>
        </div>

        <div class="flex items-center gap-2">
            @foreach(['all' => 'Semua Waktu', '30days' => '30 Hari', 'month' => 'Bulan Ini'] as $key => $label)
                <a href="{{ route('admin.reports', ['period' => $key]) }}" class="px-4 py-2 rounded-full text-[13px] transition-colors {{ $period === $key ? 'bg-[#E3F1DC] border border-[#B7D7A8] text-[#1F3318] font-semibold' : 'bg-white border border-[#E4E9DA] text-[#4A5246] hover:bg-[#F8FAF2] font-medium' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <x-card-stat
            title="Total Pesanan"
            value="{{ $totalOrdersCount }}"
            caption="{{ $completedCount }} Selesai • {{ $activeCount }} Aktif • {{ $cancelledCount }} Batal"
            icon="shopping_bag"
            iconBg="bg-[#E3F1DC]"
            iconColor="text-[#3F5B34]"
        />

        <x-card-stat
            title="Buah Terjual"
            value="{{ $topProducts->sum('total_qty') }}"
            caption="Pesanan valid (non-batal)"
            icon="inventory_2"
            iconBg="bg-[#FAF1CE]"
            iconColor="text-[#5C4A12]"
        />

        <x-card-stat
            title="Omzet Pesanan Selesai"
            value="{{ numberToRupiah($completedRevenue) }}"
            caption="Total harga buah selesai (tanpa ongkir)"
            badgeText="Durian Saja"
            badgeClass="bg-[#CDEBD9] border border-[#ABD9C0] text-[#14382A]"
        />
    </section>

    <section class="custom-card !p-6">
        <h2 class="text-[20px] font-semibold text-[#1F261D] mb-4">Varian Durian Terlaris</h2>
        <div tabindex="0" role="region" aria-label="Tabel produk terlaris" class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#E4E9DA] text-[12px] font-semibold text-[#6B7366] uppercase tracking-wider bg-[#F8FAF2]">
                        <th scope="col" class="py-3 px-4">Varian</th>
                        <th scope="col" class="py-3 px-4">Tipe</th>
                        <th scope="col" class="py-3 px-4 text-right">Terjual</th>
                        <th scope="col" class="py-3 px-4 text-right">Total Nilai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E4E9DA]">
                    @forelse($topProducts as $tp)
                        <tr>
                            <td class="py-3 px-4 font-semibold text-[14px] text-[#1F261D]">
                                {{ $tp->product->name ?? 'Durian' }} ({{ $tp->product->size ?? '-' }})
                            </td>
                            <td class="py-3 px-4">
                                @if($tp->product)
                                    <x-badge-status :type="$tp->product->type" />
                                @else
                                    -
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right text-[14px] text-[#1F261D] font-medium">{{ (int) $tp->total_qty }} buah</td>
                            <td class="py-3 px-4 text-right text-[14px] font-bold text-[#1F261D]">{{ numberToRupiah((int) $tp->total_sales) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-[14px] text-[#6B7366]">Belum ada data penjualan pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="custom-card !p-6">
        <h2 class="text-[20px] font-semibold text-[#1F261D] mb-4">Riwayat Pesanan</h2>
        <div tabindex="0" role="region" aria-label="Tabel riwayat pesanan" class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#E4E9DA] text-[12px] font-semibold text-[#6B7366] uppercase tracking-wider bg-[#F8FAF2]">
                        <th scope="col" class="py-3 px-4">Kode</th>
                        <th scope="col" class="py-3 px-4">Pembeli</th>
                        <th scope="col" class="py-3 px-4">Tanggal</th>
                        <th scope="col" class="py-3 px-4">Status</th>
                        <th scope="col" class="py-3 px-4 text-right">Total Buah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E4E9DA]">
                    @forelse($reportOrders as $ro)
                        <tr class="hover:bg-[#F8FAF2]">
                            <td class="py-3 px-4">
                                <a href="{{ route('admin.orders.show', $ro->code) }}" class="font-bold text-[14px] text-[#7A6420] hover:underline">
                                    {{ $ro->code }}
                                </a>
                            </td>
                            <td class="py-3 px-4 text-[14px] text-[#1F261D]">{{ $ro->user->name ?? '-' }}</td>
                            <td class="py-3 px-4 text-[13px] text-[#6B7366]">{{ $ro->created_at ? $ro->created_at->format('d M Y, H:i') . ' WIB' : '-' }}</td>
                            <td class="py-3 px-4"><x-badge-status :type="$ro->status" /></td>
                            <td class="py-3 px-4 text-right text-[14px] font-semibold text-[#1F261D]">{{ numberToRupiah($ro->total_price) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-[14px] text-[#6B7366]">Belum ada pesanan pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
