@extends('layouts.app')

@section('title', 'Keranjang Belanja — DuREN')

@section('content')
<div class="mb-6">
    <h1 class="text-[28px] sm:text-[34px] font-extrabold text-[#1B1E19] tracking-tight">
        Keranjang ({{ $cartItems->sum('quantity') }} item)
    </h1>
    <p class="text-[14px] text-[#556052] mt-1">Cek jumlah buah sebelum lanjut ke checkout.</p>
</div>

@if($cartItems->isEmpty())
    <div class="glass-card p-12 text-center max-w-lg mx-auto">
        <span class="material-symbols-outlined text-[48px] text-[#2C502E] mb-3">shopping_bag</span>
        <h2 class="text-[20px] font-bold text-[#1B1E19]">Keranjang kosong</h2>
        <p class="text-[13.5px] text-[#556052] mt-1.5 mb-6">Pilih durian dari katalog untuk mulai belanja.</p>
        <a href="{{ route('buyer.catalog') }}" class="pill-btn-dark h-11 px-6 text-[13.5px] inline-flex items-center gap-2">
            <span>Lihat Katalog Durian</span>
            <span class="material-symbols-outlined text-[17px]">arrow_forward</span>
        </a>
    </div>
@else
    @if($unavailableCartItems->isNotEmpty())
        <div role="alert" class="mb-5 rounded-2xl border border-[#F0C36D] bg-[#FFF6D8] p-4 text-[13.5px] text-[#6B4E00]">
            Ada buah yang sudah dibeli pembeli lain atau tidak tersedia. Hapus dari keranjang sebelum lanjut, atau pilih buah lain dari katalog.
        </div>
    @endif
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- KIRI: DAFTAR ITEM KERANJANG (MATCH FIGMA DESKTOP 04) --}}
        <section class="lg:col-span-8 glass-card p-4 sm:p-6 divide-y divide-[#D7DDD0]/80">
            @foreach($cartItems as $item)
                @php($product = $item->product)
                <article class="py-4 first:pt-1 last:pb-1 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4 min-w-0">
                        <a href="{{ route('buyer.product.show', $product->id) }}" class="w-20 h-20 rounded-[18px] glass-card-inset overflow-hidden shrink-0 block">
                            <img src="{{ $product->photo_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        </a>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                <span class="px-2.5 py-0.5 rounded-full bg-white border border-[#D7DDD0] text-[11px] font-bold text-[#1B1E19]">
                                    Berat timbang {{ $product->formatted_weight }}
                                </span>
                                <x-badge-status :type="$product->type" />
                                @if($unavailableCartItems->contains('id', $item->id))
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#FCE5E2] text-[11px] font-bold text-[#9E261D]">Buah ini sudah habis atau tidak tersedia.</span>
                                @endif
                            </div>
                            <a href="{{ route('buyer.product.show', $product->id) }}" class="font-bold text-[16px] text-[#1B1E19] hover:text-[#2C502E] block truncate">
                                {{ $product->name }}
                            </a>
                            <p class="font-extrabold text-[15px] text-[#2C502E] mt-0.5">
                                {{ numberToRupiah($product->price * $item->quantity) }}
                                <span class="text-[12px] font-normal text-[#556052]">({{ numberToRupiah($product->price_per_kg) }} / kg)</span>
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between sm:justify-end gap-3">
                        @if($product->stock <= 1)
                            <span class="text-[12.5px] font-semibold text-[#556052]">{{ $item->quantity }} buah</span>
                        @else
                        <div class="inline-flex items-center gap-1 bg-white/85 border border-[#D7DDD0] rounded-full px-1.5 py-1">
                            <form action="{{ route('buyer.cart.update', $item->id) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="quantity" value="{{ max(0, $item->quantity - 1) }}">
                                <button type="submit" aria-label="Kurangi {{ $product->name }}" class="w-7 h-7 rounded-full hover:bg-[#F1F3EC] flex items-center justify-center text-[#1B1E19] cursor-pointer">
                                    <span class="material-symbols-outlined text-[16px]">remove</span>
                                </button>
                            </form>
                            <span class="w-7 text-center text-[13.5px] font-bold text-[#1B1E19]">{{ $item->quantity }}</span>
                            <form action="{{ route('buyer.cart.update', $item->id) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="quantity" value="{{ $item->quantity + 1 }}">
                                <button type="submit" aria-label="Tambah {{ $product->name }}" class="w-7 h-7 rounded-full hover:bg-[#F1F3EC] flex items-center justify-center text-[#1B1E19] cursor-pointer">
                                    <span class="material-symbols-outlined text-[16px]">add</span>
                                </button>
                            </form>
                        </div>
                        @endif

                        <form action="{{ route('buyer.cart.destroy', $item->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" aria-label="Hapus {{ $product->name }} dari keranjang" class="w-9 h-9 rounded-full bg-white/80 border border-[#D7DDD0] hover:border-[#B42318] text-[#556052] hover:text-[#B42318] flex items-center justify-center transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </section>

        {{-- KANAN: KARTU RINGKASAN STICKY --}}
        <aside class="lg:col-span-4 glass-card p-6 lg:sticky lg:top-28 space-y-5">
            <h2 class="font-bold text-[18px] text-[#1B1E19]">Ringkasan Belanja</h2>

            <div class="space-y-3 text-[13.5px] pb-4 border-b border-[#D7DDD0]">
                <div class="flex items-center justify-between">
                    <span class="text-[#556052]">Subtotal ({{ $availableCartItems->sum('quantity') }} buah)</span>
                    <span class="font-bold text-[#1B1E19]">{{ numberToRupiah($subtotal) }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[#556052]">Ongkos Kirim</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#DCEAD0] text-[#2C502E] text-[11px] font-bold">Konfirmasi WA</span>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <span class="font-bold text-[15px] text-[#1B1E19]">Total Tagihan</span>
                <span class="font-extrabold text-[22px] text-[#1B1E19]">{{ numberToRupiah($subtotal) }}</span>
            </div>

            @if($unavailableCartItems->isEmpty())
                <a href="{{ route('buyer.checkout', ['from_cart' => 1]) }}" class="pill-btn-dark w-full h-[50px] text-[14px] flex items-center justify-center gap-2">
                    <span>Lanjut Pembayaran</span>
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </a>
            @else
                <button type="button" disabled class="pill-btn-dark w-full h-[50px] text-[14px] flex items-center justify-center gap-2 opacity-50 cursor-not-allowed">
                    <span>Hapus buah yang tidak tersedia</span>
                </button>
            @endif

            <a href="{{ route('buyer.catalog') }}" class="block text-center text-[13px] font-bold text-[#2C502E] hover:underline">
                Tambah Varian Lain
            </a>
        </aside>
    </div>
@endif
@endsection
