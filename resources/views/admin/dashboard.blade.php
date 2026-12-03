@extends('layouts.app')

@section('title', 'Dashboard Operasional — DuREN Admin')

@section('content')
<div class="space-y-6">
    {{-- HEADER ROW (MATCH FIGMA DESKTOP 09 ADMIN PORTAL) --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-[28px] sm:text-[32px] font-extrabold text-[#1B1E19] tracking-tight">
                Dashboard Operasional {{ $namaSistem ?? 'DuREN' }}
            </h1>
            <p class="text-[13.5px] text-[#556052] mt-1">
                Ringkasan penjualan durian utuh, verifikasi pembayaran QRIS, stok, dan pengiriman hari ini.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <span class="pill-btn-glass px-4 py-2 text-[12.5px] font-semibold text-[#1B1E19]">
                {{ now()->locale('id')->isoFormat('MMMM YYYY') }}
            </span>
            <a href="{{ route('admin.durian.index') }}" class="pill-btn-dark h-10 px-5 text-[12.5px] inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[17px]">add</span>
                <span>Kelola Durian</span>
            </a>
        </div>
    </div>

    {{-- 4 KARTU KPI (1 HUTAN KACA GELAP UNGGULAN + 3 KACA TERANG) --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <x-card-stat
            :featured="true"
            title="Omzet Bulan Ini"
            :value="numberToRupiah($monthlyRevenue)"
            badgeText="Pesanan Selesai"
            icon="payments"
        />

        <x-card-stat
            title="Perlu Verifikasi"
            :value="$needVerifyCount . ' Pesanan'"
            badgeText="Bukti QRIS Masuk"
            badgeClass="bg-[#FFF3C9] text-[#695212]"
            icon="fact_check"
        />

        <x-card-stat
            title="Pesanan Aktif"
            :value="$activeOrdersCount . ' Paket'"
            badgeText="Sedang Diproses / Kirim"
            badgeClass="bg-[#DCEAD0] text-[#2C502E]"
            icon="local_shipping"
        />

        <x-card-stat
            title="Stok Ready Aktif"
            :value="$readyStockCount . ' Buah'"
            badgeText="Siap Jual Hari Ini"
            badgeClass="bg-[#DCEAD0] text-[#1B1E19]"
            icon="inventory_2"
        />
    </section>

    {{-- BARIS TENGAH: GRAFIK TREN HARIAN (7 COLS) + AKSES CEPAT (5 COLS) --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        {{-- Tren Pesanan Masuk 5 Hari Terakhir --}}
        <div class="lg:col-span-7 glass-card p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-1">
                    <h2 class="font-bold text-[17px] text-[#1B1E19]">Tren Pesanan Masuk</h2>
                    <span class="px-3 py-1 rounded-full bg-white/80 border border-[#D7DDD0] text-[11.5px] font-bold text-[#2C502E]">5 Hari Terakhir</span>
                </div>
                <p class="text-[12.5px] text-[#556052] mb-6">Volume transaksi harian yang tercatat oleh sistem.</p>

                <div class="h-[168px] flex items-end justify-around gap-3 px-2 pt-4">
                    @php($maxTrend = max(1, collect($dailyTrend ?? [])->max('count') ?? 1))
                    @foreach(($dailyTrend ?? []) as $day)
                        @php($barHeight = $day['count'] > 0 ? max(24, (int) round(($day['count'] / $maxTrend) * 124)) : 14)
                        <div class="flex flex-col items-center gap-2 flex-1 max-w-[54px]">
                            <span class="text-[11.5px] {{ $day['is_today'] ? 'font-extrabold text-[#1B1E19]' : 'font-semibold text-[#556052]' }}">{{ $day['count'] }}</span>
                            <div class="w-10 rounded-[12px] overflow-hidden relative {{ $day['is_today'] ? 'bg-[#2C502E]' : ($day['count'] > 0 ? 'bg-[#C5D8BC]' : 'bg-[#DCEAD0]/70') }}" style="height: {{ $barHeight }}px;">
                                @if($day['is_today'])
                                    <div class="w-full h-3 bg-[#A8E832] rounded-full"></div>
                                @endif
                            </div>
                            <span class="text-[11.5px] {{ $day['is_today'] ? 'font-extrabold text-[#1B1E19]' : 'font-medium text-[#556052]' }}">{{ $day['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-4 mt-5 border-t border-[#D7DDD0] flex items-center justify-between text-[12px] text-[#556052]">
                <span>Pembaruan data otomatis</span>
                <span class="font-bold text-[#1B1E19]">{{ now()->format('H:i') }} WIB</span>
            </div>
        </div>

        {{-- Shortcut Operasional + Foto Asli --}}
        <div class="lg:col-span-5 glass-card p-6 flex flex-col justify-between">
            <div>
                <h2 class="font-bold text-[17px] text-[#1B1E19] mb-4">Pintasan Manajemen</h2>
                <div class="space-y-3">
                    <a href="{{ route('admin.durian.index') }}" class="glass-card-inset p-3 flex items-center gap-3.5 hover:bg-white transition-colors group">
                        <img src="{{ asset('images/durian/montong-parigi.jpg') }}" alt="Durian" class="w-11 h-11 rounded-[12px] object-cover border border-[#D7DDD0] shrink-0">
                        <div class="min-w-0 flex-1">
                            <p class="font-bold text-[13.5px] text-[#1B1E19] group-hover:text-[#2C502E]">Katalog &amp; Stok Durian</p>
                            <p class="text-[11.5px] text-[#556052]">Atur varian, berat estimasi, harga &amp; PO</p>
                        </div>
                        <span class="material-symbols-outlined text-[18px] text-[#556052]">chevron_right</span>
                    </a>

                    <a href="{{ route('admin.verification') }}" class="glass-card-inset p-3 flex items-center gap-3.5 hover:bg-white transition-colors group">
                        <div class="w-11 h-11 rounded-[12px] bg-[#2C502E] text-[#A8E832] flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[20px]">fact_check</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="font-bold text-[13.5px] text-[#1B1E19] group-hover:text-[#2C502E]">Verifikasi Bukti QRIS</p>
                            <p class="text-[11.5px] text-[#556052]">{{ $needVerifyCount }} transaksi menunggu cek mutasi</p>
                        </div>
                        <span class="material-symbols-outlined text-[18px] text-[#556052]">chevron_right</span>
                    </a>

                    <a href="{{ route('admin.articles.index') }}" class="glass-card-inset p-3 flex items-center gap-3.5 hover:bg-white transition-colors group">
                        <img src="{{ asset('images/articles/artikel-memilih-matang.jpg') }}" alt="Artikel" class="w-11 h-11 rounded-[12px] object-cover border border-[#D7DDD0] shrink-0">
                        <div class="min-w-0 flex-1">
                            <p class="font-bold text-[13.5px] text-[#1B1E19] group-hover:text-[#2C502E]">Artikel &amp; Edukasi</p>
                            <p class="text-[11.5px] text-[#556052]">Publikasi tips memilih &amp; garansi buah</p>
                        </div>
                        <span class="material-symbols-outlined text-[18px] text-[#556052]">chevron_right</span>
                    </a>
                </div>
            </div>

            <a href="{{ route('admin.reports') }}" class="pill-btn-glass w-full h-10 mt-4 text-[12.5px] text-[#2C502E] flex items-center justify-center gap-1.5">
                <span>Buka Laporan Penjualan</span>
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </div>
    </section>

    {{-- TABEL PESANAN TERBARU --}}
    <section class="glass-card p-6">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <h2 class="font-bold text-[17px] text-[#1B1E19]">Pesanan Terbaru Perlu Dipantau</h2>
            <a href="{{ route('admin.orders') }}" class="px-4 py-1.5 rounded-full bg-[#DCEAD0] hover:bg-[#C5D8BC] text-[#2C502E] text-[12px] font-bold transition-colors">
                Lihat Semua Transaksi →
            </a>
        </div>

        <div tabindex="0" role="region" aria-label="Pesanan terbaru" class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[680px]">
                <thead>
                    <tr class="border-b border-[#D7DDD0] text-[11.5px] font-bold text-[#556052] uppercase tracking-wider">
                        <th scope="col" class="py-3 px-3">Kode Pesanan</th>
                        <th scope="col" class="py-3 px-3">Pembeli</th>
                        <th scope="col" class="py-3 px-3">Diperbarui</th>
                        <th scope="col" class="py-3 px-3">Total</th>
                        <th scope="col" class="py-3 px-3">Status</th>
                        <th scope="col" class="py-3 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D7DDD0]/70 text-[13.5px]">
                    @forelse ($recentOrders as $ro)
                        <tr class="hover:bg-white/55 transition-colors">
                            <td class="py-3.5 px-3 font-bold text-[#1B1E19]">{{ $ro->code }}</td>
                            <td class="py-3.5 px-3 text-[#3E473B] font-medium">{{ $ro->user->name ?? 'Pembeli' }}</td>
                            <td class="py-3.5 px-3 text-[#556052] text-[12.5px]">{{ $ro->updated_at ? $ro->updated_at->diffForHumans() : '-' }}</td>
                            <td class="py-3.5 px-3 font-extrabold text-[#1B1E19]">{{ numberToRupiah($ro->total_price) }}</td>
                            <td class="py-3.5 px-3"><x-badge-status :type="$ro->status" /></td>
                            <td class="py-3.5 px-3 text-right">
                                <a href="{{ route('admin.orders.show', $ro->code) }}" class="pill-btn-glass px-3.5 py-1.5 text-[12px] inline-flex items-center">
                                    Periksa →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-[#556052]">
                                Belum ada transaksi pesanan masuk. Pesanan baru akan tampil otomatis di sini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
