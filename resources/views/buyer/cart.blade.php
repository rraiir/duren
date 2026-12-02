@extends('layouts.app')

@section('title', 'Keranjang - DuREN')

@section('content')
<div class="flex flex-col mb-8 relative z-10">
    <h1 class="text-[40px] leading-[56px] font-bold text-[#1F261D] tracking-[-0.02em] mb-2">Keranjang</h1>
    <p class="text-[16px] text-[#6B7366]">Periksa pesanan durian Anda sebelum lanjut ke checkout.</p>
</div>

@if($cartItems->isEmpty())
    <div class="custom-card bg-white p-12 text-center max-w-xl mx-auto">
        <span class="material-symbols-outlined text-[48px] text-[#B7D7A8] mb-3">shopping_bag</span>
        <h2 class="text-[20px] font-semibold text-[#1F261D] mb-2">Keranjang Belanja Kosong</h2>
        <p class="text-[14px] text-[#6B7366] mb-6">Anda belum menambahkan durian ke keranjang.</p>
        <a href="{{ route('buyer.catalog') }}" class="inline-flex h-11 px-6 rounded-[14px] bg-[#F2D98A] hover:bg-[#ECDDA1] text-[#1F261D] font-semibold text-[14px] items-center justify-center gap-2 transition-colors shadow-xs">
            <span class="material-symbols-outlined text-[18px]">storefront</span>
            <span>Lihat Katalog Durian</span>
        </a>
    </div>
@else
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 relative z-10 items-start">
        <section class="lg:col-span-8 flex flex-col space-y-4">
            <div class="custom-card flex flex-col bg-white">
                <div class="flex items-center justify-between pb-5 border-b border-[#E4E9DA]">
                    <div class="flex items-center space-x-2.5">
                        <span class="material-symbols-outlined text-[#3F5B34] text-[22px]">shopping_bag</span>
                        <h2 class="text-[20px] font-semibold text-[#1F261D]">Item Keranjang</h2>
                    </div>
                    <span class="text-[14px] text-[#4A5246]">Total: <strong class="text-[#1F261D] font-semibold">{{ $cartItems->sum('quantity') }} buah</strong></span>
                </div>

                <div class="mt-5 p-4 rounded-[14px] bg-[#FAF1CE] border border-[#ECDDA1] flex items-start space-x-3">
                    <span class="material-symbols-outlined text-[#7A6420] text-[20px] shrink-0 mt-0.5">info</span>
                    <p class="text-[13px] text-[#5C4A12] font-medium leading-relaxed">
                        Klik 2 kali pada kartu durian untuk membuka halaman detail varian atau mengajukan penawaran harga.
                    </p>
                </div>

                <div class="mt-5 space-y-4">
                    @foreach($cartItems as $item)
                        @php($product = $item->product)
                        <article class="p-4 rounded-[14px] bg-[#F8FAF2] border border-[#E4E9DA] flex flex-col md:flex-row md:items-center justify-between gap-4 transition-all hover:border-[#B7D7A8] cursor-pointer" ondblclick="window.location='{{ route('buyer.product.show', $product->id) }}'" title="Klik 2 kali untuk melihat detail durian">
                            <div class="flex items-center space-x-4 min-w-0">
                                <div class="w-14 h-14 rounded-2xl {{ $product->size === 'M' ? 'bg-[#FBEFB5] border border-[#ECDDA1] text-[#7A6420]' : 'bg-[#E3F1DC] text-[#4E6B43]' }} flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[28px]">eco</span>
                                </div>
                                <div class="flex flex-col min-w-0">
                                    <div class="flex items-center space-x-2 flex-wrap gap-y-1">
                                        <a href="{{ route('buyer.product.show', $product->id) }}" class="text-[16px] font-semibold text-[#1F261D] hover:text-[#7A6420] transition-colors">
                                            {{ $product->name }}
                                        </a>
                                        <span class="px-2.5 py-0.5 rounded-full bg-[#E8F3E1] border border-[#CFE6C5] text-[12px] font-bold text-[#1F3318]">
                                            {{ $product->size }}
                                        </span>
                                        <x-badge-status :type="$product->type" />
                                    </div>
                                    <div class="flex items-center space-x-2 mt-1">
                                        <span class="text-[14px] text-[#4A5246]">Est. {{ number_format($product->est_weight_gram / 1000, 1, ',', '.') }} kg</span>
                                        <span class="text-[#7A8275] text-[12px]">•</span>
                                        <span class="text-[14px] text-[#6B7366]">{{ numberToRupiah($product->price) }} / buah</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between md:justify-end space-x-4 pt-3 md:pt-0 border-t md:border-t-0 border-[#E4E9DA]" onclick="event.stopPropagation()">
                                <div class="flex items-center bg-white border border-[#E4E9DA] rounded-lg p-0.5">
                                    <form action="{{ route('buyer.cart.update', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="quantity" value="{{ max(0, $item->quantity - 1) }}">
                                        <button type="submit" aria-label="Kurangi jumlah {{ $product->name }}" class="w-8 h-8 rounded-md flex items-center justify-center text-[#4A5246] hover:bg-[#F8FAF2] transition-colors cursor-pointer">
                                            <span class="material-symbols-outlined text-[16px]">remove</span>
                                        </button>
                                    </form>
                                    <span class="w-8 text-center text-[14px] font-semibold text-[#1F261D]">{{ $item->quantity }}</span>
                                    <form action="{{ route('buyer.cart.update', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="quantity" value="{{ $item->quantity + 1 }}">
                                        <button type="submit" aria-label="Tambah jumlah {{ $product->name }}" class="w-8 h-8 rounded-md flex items-center justify-center text-[#4A5246] hover:bg-[#F8FAF2] transition-colors cursor-pointer">
                                            <span class="material-symbols-outlined text-[16px]">add</span>
                                        </button>
                                    </form>
                                </div>

                                <div class="text-right min-w-[115px]">
                                    <div class="text-[17px] font-bold text-[#1F261D]">
                                        {{ numberToRupiah($product->price * $item->quantity) }}
                                    </div>
                                </div>

                                <form action="{{ route('buyer.cart.destroy', $item->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="Hapus {{ $product->name }} dari keranjang" class="w-9 h-9 rounded-xl flex items-center justify-center text-[#6B7366] hover:text-[#BA1A1A] hover:bg-white transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[20px]">delete</span>
                                    </button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <aside class="lg:col-span-4 custom-card p-6 flex flex-col justify-between sticky top-28 bg-white">
            <div>
                <h2 class="text-[20px] font-semibold text-[#1F261D] mb-5">Ringkasan Pesanan</h2>

                <div class="space-y-3 pb-5 border-b border-[#E4E9DA]">
                    <div class="flex items-center justify-between text-[14px]">
                        <span class="text-[#4A5246]">Total Jumlah</span>
                        <span class="font-semibold text-[#1F261D]">{{ $cartItems->sum('quantity') }} buah</span>
                    </div>
                    <div class="flex items-center justify-between text-[14px]">
                        <span class="text-[#4A5246]">Total Harga Durian</span>
                        <span class="font-bold text-[18px] text-[#1F261D]">{{ numberToRupiah($subtotal) }}</span>
                    </div>
                </div>

                <div class="py-4 text-[12px] text-[#6B7366] leading-relaxed">
                    <div class="flex items-center gap-2 mb-1 text-[#1F261D] font-medium">
                        <span class="material-symbols-outlined text-[16px] text-[#7A6420]">local_shipping</span>
                        <span>Ongkos Kirim Dikonfirmasi Nanti</span>
                    </div>
                    Ongkos kirim akan dihitung oleh Admin berdasarkan jarak lokasi dan dikonfirmasikan via WhatsApp setelah pembayaran buah diverifikasi.
                </div>
            </div>

            <div class="pt-4 border-t border-[#E4E9DA]">
                <a href="{{ route('buyer.checkout', ['from_cart' => 1]) }}" class="w-full h-12 rounded-[14px] bg-[#F2D98A] hover:bg-[#ECDDA1] text-[#1F261D] font-semibold text-[14px] flex items-center justify-center gap-2 transition-all shadow-sm">
                    <span>Lanjut ke Checkout</span>
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </a>
            </div>
        </aside>
    </div>
@endif
@endsection
