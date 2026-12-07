@extends('layouts.app')

@section('title', 'Laporan Penjualan — DuREN Admin')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-[28px] sm:text-[32px] font-extrabold text-[#1B1E19] tracking-tight">Laporan Penjualan</h1>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @foreach(['all' => 'Semua Waktu', '30days' => '30 Hari', 'month' => 'Bulan Ini'] as $key => $label)
                <a href="{{ route('admin.reports', ['period' => $key]) }}"
                   class="px-4 py-2 rounded-full text-[12.5px] transition-colors {{ $period === $key ? 'bg-[#1B1E19] text-white font-bold' : 'pill-btn-glass font-semibold' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- 3 KARTU RINGKASAN --}}
    <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <x-card-stat
            :featured="true"
            title="Omzet Pesanan Selesai"
            :value="numberToRupiah($completedRevenue)"
            badgeText="Pendapatan Durian Selesai"
            icon="payments"
        />

        <x-card-stat
            title="Total Pesanan"
            :value="$totalOrdersCount . ' Transaksi'"
            :caption="$completedCount . ' Selesai • ' . $activeCount . ' Aktif • ' . $cancelledCount . ' Batal'"
            badgeClass="bg-[#DCEAD0] text-[#2C502E]"
            icon="shopping_bag"
        />

        <x-card-stat
            title="Buah Terjual"
            :value="$totalSoldQty . ' Buah'"
            caption="Pesanan valid (non-batal)"
            badgeClass="bg-[#DCEAD0] text-[#1B1E19]"
            icon="inventory_2"
        />
    </section>

    {{-- TABEL VARIAN TERLARIS --}}
    <section class="glass-card p-5 sm:p-6">
        <h2 class="font-bold text-[17px] text-[#1B1E19] mb-4">Varian Durian Terlaris</h2>
        <div tabindex="0" role="region" aria-label="Tabel produk terlaris" class="overflow-x-auto">
            <table @class(['w-full text-left border-collapse', 'min-w-[600px]' => $topProducts->isNotEmpty()])>
                @if($topProducts->isNotEmpty())
                    <thead>
                        <tr class="border-b border-[#D7DDD0] text-[11.5px] font-bold text-[#556052] uppercase tracking-wider">
                            <th scope="col" class="py-3 px-3">Varian</th>
                            <th scope="col" class="py-3 px-3">Tipe</th>
                            <th scope="col" class="py-3 px-3 text-right">Terjual</th>
                            <th scope="col" class="py-3 px-3 text-right">Total Nilai</th>
                        </tr>
                    </thead>
                @endif
                <tbody class="divide-y divide-[#D7DDD0]/70 text-[13.5px]">
                    @forelse($topProducts as $tp)
                        <tr class="hover:bg-white/55 transition-colors">
                            <td class="py-3 px-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $tp->photo_url }}" alt="{{ $tp->product_name }}" class="w-10 h-10 rounded-[10px] object-cover bg-white border border-[#D7DDD0] shrink-0">
                                    <span class="font-bold text-[#1B1E19]">{{ $tp->product_name }} ({{ number_format($tp->product_weight, 0, ',', '.') }} gr)</span>
                                </div>
                            </td>
                            <td class="py-3 px-3">
                                <x-badge-status :type="$tp->product_type" />
                            </td>
                            <td class="py-3 px-3 text-right font-semibold text-[#1B1E19]">{{ (int) $tp->total_qty }} buah</td>
                            <td class="py-3 px-3 text-right font-extrabold text-[#1B1E19]">{{ numberToRupiah((int) $tp->total_sales) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-[#556052]">Belum ada penjualan pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- TABEL RIWAYAT PESANAN --}}
    <section class="glass-card p-5 sm:p-6">
        <h2 class="font-bold text-[17px] text-[#1B1E19] mb-4">Riwayat Pesanan</h2>
        <div tabindex="0" role="region" aria-label="Tabel riwayat pesanan" class="overflow-x-auto">
            <table @class(['w-full text-left border-collapse', 'min-w-[680px]' => $reportOrders->isNotEmpty()])>
                @if($reportOrders->isNotEmpty())
                    <thead>
                        <tr class="border-b border-[#D7DDD0] text-[11.5px] font-bold text-[#556052] uppercase tracking-wider">
                            <th scope="col" class="py-3 px-3">Kode</th>
                            <th scope="col" class="py-3 px-3">Pembeli</th>
                            <th scope="col" class="py-3 px-3">Tanggal</th>
                            <th scope="col" class="py-3 px-3">Status</th>
                            <th scope="col" class="py-3 px-3 text-right">Total</th>
                        </tr>
                    </thead>
                @endif
                <tbody class="divide-y divide-[#D7DDD0]/70 text-[13.5px]">
                    @forelse($reportOrders as $ro)
                        <tr class="hover:bg-white/55 transition-colors">
                            <td class="py-3 px-3">
                                <a href="{{ route('admin.orders.show', $ro->code) }}" class="font-extrabold text-[#2C502E] hover:underline">{{ $ro->code }}</a>
                            </td>
                            <td class="py-3 px-3 font-medium text-[#1B1E19]">{{ $ro->user->name ?? '-' }}</td>
                            <td class="py-3 px-3 text-[12.5px] text-[#556052]">{{ $ro->created_at ? $ro->created_at->format('d M Y, H:i') . ' WIB' : '-' }}</td>
                            <td class="py-3 px-3"><x-badge-status :type="$ro->status" /></td>
                            <td class="py-3 px-3 text-right font-extrabold text-[#1B1E19]">{{ numberToRupiah($ro->total_price) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-[#556052]">Belum ada pesanan pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($reportOrders->hasPages())
            <div class="mt-5 pt-4 border-t border-[#D7DDD0]/70">
                {{ $reportOrders->links() }}
            </div>
        @endif
    </section>
</div>
@endsection
