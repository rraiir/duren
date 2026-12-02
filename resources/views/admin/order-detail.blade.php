@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->code . ' - DuREN')

@section('content')
@php
    $steps = [
        ['key' => 'waiting_payment', 'label' => 'Bayar', 'rank' => 1],
        ['key' => 'waiting_verification', 'label' => 'Verifikasi', 'rank' => 2],
        ['key' => 'waiting_shipping_fee', 'label' => 'Ongkir', 'rank' => 3],
        ['key' => 'processing', 'label' => 'Proses', 'rank' => 4],
        ['key' => 'shipped', 'label' => 'Kirim', 'rank' => 5],
        ['key' => 'completed', 'label' => 'Selesai', 'rank' => 6],
    ];
    $rankMap = [
        'waiting_price_approval' => 0,
        'waiting_payment' => 1,
        'payment_rejected' => 1,
        'waiting_verification' => 2,
        'waiting_shipping_fee' => 3,
        'processing' => 4,
        'shipped' => 5,
        'completed' => 6,
        'cancelled' => -1,
    ];
    $currentRank = $rankMap[$order->status] ?? 0;
    $hasProofFile = $order->proof_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($order->proof_path);
    $isProofPdf = $hasProofFile && str_ends_with(strtolower($order->proof_path), '.pdf');
@endphp

<div class="flex flex-col w-full relative space-y-6">
    <div class="relative z-10 flex flex-col gap-3">
        <a class="inline-flex items-center gap-2 text-[14px] leading-[20px] font-medium text-[#4A5246] hover:text-[#1F3318] transition-colors w-fit cursor-pointer" href="{{ route('admin.orders') }}">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            <span>Kembali ke Pesanan</span>
        </a>
        <div class="flex items-center gap-4 flex-wrap">
            <h1 class="text-[40px] leading-[56px] font-bold text-[#1F261D] tracking-[-0.02em]">
                Pesanan {{ $order->code }}
            </h1>
            <x-badge-status :type="$order->status" />
        </div>
        <div class="flex items-center gap-4 flex-wrap text-[#6B7366] text-[14px]">
            <x-badge-status :type="$order->type" />
            <span class="w-1.5 h-1.5 rounded-full bg-[#E4E9DA]"></span>
            <span class="flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px] text-[#6B7366]">schedule</span>
                <span>Dibuat {{ $order->created_at ? $order->created_at->format('d M Y, H:i') . ' WIB' : '-' }}</span>
            </span>
            @if($order->pay_deadline)
                <span class="w-1.5 h-1.5 rounded-full bg-[#E4E9DA]"></span>
                <span class="flex items-center gap-1 text-[#4A5246]">
                    <span class="material-symbols-outlined text-[16px] text-[#6B7366]">timer</span>
                    <span>Batas bayar {{ $order->pay_deadline->format('H:i') }} WIB</span>
                </span>
            @endif
        </div>
    </div>

    <div class="relative z-10 grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2 flex flex-col gap-6">
            @if($order->status === 'waiting_price_approval' || $order->negotiation_status === 'pending')
                <section class="custom-card flex flex-col gap-5 bg-[#FFF9E6] border border-[#ECDDA1] p-6 rounded-[16px] shadow-xs">
                    <div class="flex items-center justify-between flex-wrap gap-2">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-[#FAF1CE] flex items-center justify-center text-[#7A6420]">
                                <span class="material-symbols-outlined text-[24px]">handshake</span>
                            </div>
                            <div>
                                <h2 class="text-[18px] font-bold text-[#1F261D]">Pengajuan Tawaran Harga (inDrive)</h2>
                                <p class="text-[13px] text-[#5C4A12]">Pembeli mengajukan penawaran harga untuk pesanan ini.</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-[#FAF1CE] text-[#5C4A12] border border-[#ECDDA1] text-[12px] font-bold">
                            Menunggu Approval
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-[12px] bg-white border border-[#E4E9DA]">
                        <div>
                            <span class="text-[12px] text-[#6B7366]">Total Harga Normal Katalog</span>
                            <p class="text-[16px] font-semibold text-[#1F261D] line-through">
                                {{ numberToRupiah($order->orderItems->sum(fn($i) => ($i->product->price ?? 0) * $i->quantity)) }}
                            </p>
                        </div>
                        <div>
                            <span class="text-[12px] text-[#6B7366]">Harga yang Ditawar Pembeli</span>
                            <p class="text-[20px] font-bold text-[#1F3318]">
                                {{ numberToRupiah($order->proposed_price ?? $order->total_price) }}
                            </p>
                        </div>
                    </div>

                    @if($order->negotiation_note)
                        <p class="text-[13px] text-[#5C4A12] bg-white/80 p-3 rounded-[10px] border border-[#ECDDA1]">
                            Catatan pembeli: "{{ $order->negotiation_note }}"
                        </p>
                    @endif

                    <div class="flex items-center gap-3 pt-2 flex-wrap">
                        <form method="POST" action="{{ route('admin.orders.nego.approve', $order->code) }}" class="inline">
                            @csrf
                            <button type="submit" class="h-11 px-6 rounded-[14px] bg-[#E3F1DC] hover:bg-[#CFE6C5] text-[#1F3318] text-[14px] font-semibold flex items-center gap-2 shadow-xs transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                                <span>Setujui Tawaran Harga</span>
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.orders.nego.reject', $order->code) }}" class="inline">
                            @csrf
                            <button type="submit" class="h-11 px-5 rounded-[14px] bg-[#FBDDC6] hover:bg-[#F8CBB0] text-[#8C4A1A] text-[14px] font-semibold flex items-center gap-2 shadow-xs transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-[18px]">cancel</span>
                                <span>Tolak Tawaran</span>
                            </button>
                        </form>
                    </div>
                </section>
            @endif

            <section class="custom-card flex flex-col gap-6 bg-[#F8FAF2]">
                <div class="flex items-center justify-between">
                    <h2 class="text-[20px] font-semibold text-[#1F261D]">Alur Status</h2>
                    <span class="text-[12px] text-[#1F3318] font-semibold bg-[#E3F1DC] border border-[#B7D7A8] px-3 py-1 rounded-full">
                        @if($order->status === 'cancelled')
                            Dibatalkan
                        @elseif($currentRank === 0)
                            Menunggu Nego
                        @else
                            Tahap {{ $currentRank }} dari 6
                        @endif
                    </span>
                </div>

                <div class="flex items-center justify-between w-full overflow-x-auto py-3 px-4 rounded-[14px] bg-white border border-[#E4E9DA] shadow-xs">
                    @foreach($steps as $idx => $step)
                        @php
                            $isDone = $currentRank > $step['rank'] || ($order->status === 'completed' && $step['rank'] === 6);
                            $isActive = !$isDone && $currentRank === $step['rank'];
                        @endphp
                        <div class="flex flex-col items-center gap-1 min-w-[64px]">
                            @if($isDone)
                                <div class="w-9 h-9 rounded-full bg-[#B7D7A8] text-[#1F3318] flex items-center justify-center shadow-xs">
                                    <span class="material-symbols-outlined text-[20px] font-bold">check</span>
                                </div>
                                <span class="text-[13px] text-[#1F3318] font-semibold">{{ $step['label'] }}</span>
                            @elseif($isActive)
                                <div class="w-9 h-9 rounded-full bg-[#F2D98A] text-[#5C4A12] flex items-center justify-center font-bold text-[15px] shadow-xs border border-[#ECDDA1]">
                                    {{ $step['rank'] }}
                                </div>
                                <span class="text-[13px] text-[#5C4A12] font-bold">{{ $step['label'] }}</span>
                            @else
                                <div class="w-9 h-9 rounded-full bg-white border border-[#E4E9DA] text-[#6B7366] flex items-center justify-center text-[12px] font-medium shadow-xs">
                                    {{ $step['rank'] }}
                                </div>
                                <span class="text-[13px] text-[#6B7366]">{{ $step['label'] }}</span>
                            @endif
                        </div>
                        @if($idx < count($steps) - 1)
                            <div class="flex-1 h-[2px] {{ $currentRank > $step['rank'] ? 'bg-[#B7D7A8]' : 'bg-[#E4E9DA]' }} mx-2 min-w-[16px] rounded-full"></div>
                        @endif
                    @endforeach
                </div>
            </section>

            <section class="custom-card flex flex-col gap-6">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <h2 class="text-[20px] font-semibold text-[#1F261D]">Bukti Pembayaran</h2>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FAF1CE] border border-[#ECDDA1] text-[#5C4A12] text-[12px] font-medium">
                        <span class="material-symbols-outlined text-[16px]">info</span>
                        <span>Cek mutasi rekening secara manual</span>
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row gap-6 items-start">
                    <div class="w-full sm:w-[260px] h-[240px] shrink-0 rounded-[14px] bg-[#F1F5E8] border border-dashed border-[#E4E9DA] flex flex-col items-center justify-center p-4 text-center overflow-hidden">
                        @if($hasProofFile && !$isProofPdf)
                            <a href="{{ asset('storage/' . $order->proof_path) }}" target="_blank" class="w-full h-full flex items-center justify-center">
                                <img src="{{ asset('storage/' . $order->proof_path) }}" alt="Bukti transfer {{ $order->code }}" class="max-h-full max-w-full object-contain rounded-[10px]">
                            </a>
                        @elseif($isProofPdf)
                            <a href="{{ asset('storage/' . $order->proof_path) }}" target="_blank" class="flex flex-col items-center gap-2 text-[#1F3318] font-semibold text-[13px]">
                                <span class="material-symbols-outlined text-[42px] text-[#4E6B43]">picture_as_pdf</span>
                                <span>Buka File Bukti (PDF)</span>
                            </a>
                        @else
                            <div class="w-16 h-16 rounded-full bg-white flex items-center justify-center mb-3 text-[#7A8275] shadow-xs">
                                <span class="material-symbols-outlined text-[36px]">receipt_long</span>
                            </div>
                            <span class="text-[14px] font-medium text-[#4A5246]">
                                {{ $order->proof_upload_count > 0 ? 'File bukti: ' . basename((string) $order->proof_path) : 'Belum ada bukti diunggah' }}
                            </span>
                        @endif
                    </div>

                    <div class="flex flex-col justify-between h-full w-full gap-4 py-1">
                        <div class="flex flex-col gap-1">
                            <span class="text-[12px] text-[#6B7366]">Waktu Verifikasi / Pembaruan</span>
                            <p class="text-[15px] font-semibold text-[#1F261D]">
                                {{ $order->verified_at ? 'Diverifikasi ' . $order->verified_at->format('d M Y, H:i') . ' WIB' : ($order->updated_at ? $order->updated_at->format('d M Y, H:i') . ' WIB' : '-') }}
                            </p>
                        </div>
                        <div class="flex flex-col gap-1">
                            <span class="text-[12px] text-[#6B7366]">Riwayat Bukti</span>
                            <p class="text-[16px] font-semibold text-[#1F261D]">Unggahan ke-{{ $order->proof_upload_count }} dari {{ \App\Models\Order::MAX_PROOF_UPLOADS }}</p>
                        </div>
                        <div class="p-4 rounded-[14px] bg-[#F8FAF2] border border-[#E4E9DA] flex flex-col gap-1">
                            <span class="text-[12px] text-[#6B7366]">Total Tagihan Durian</span>
                            <p class="text-[20px] text-[#1F261D] font-bold">{{ numberToRupiah($order->total_price) }}</p>
                            <p class="text-[12px] text-[#6B7366] flex items-center gap-1 mt-0.5">
                                <span class="material-symbols-outlined text-[14px] text-[#7A6420]">verified</span>
                                <span>Cocokkan dengan mutasi QRIS sebelum verifikasi.</span>
                            </p>
                        </div>
                    </div>
                </div>

                @if($order->status === 'waiting_verification')
                    <form method="POST" action="{{ route('admin.orders.verify', $order->code) }}" class="space-y-4 pt-2 border-t border-[#E4E9DA]">
                        @csrf
                        <div class="flex flex-col gap-2">
                            <label class="text-[14px] font-medium text-[#4A5246] flex items-center justify-between" for="reject-reason">
                                <span>Alasan penolakan <span class="text-[#BA1A1A] font-normal">(wajib diisi jika menolak)</span></span>
                                <span class="text-[12px] text-[#6B7366]">Maks 255 karakter</span>
                            </label>
                            <textarea name="reject_reason" id="reject-reason" rows="2" maxlength="255" placeholder="Contoh: Bukti buram atau nominal transfer kurang..." class="w-full rounded-[12px] border border-[#E4E9DA] p-3 text-[#1F261D] text-[14px] placeholder-[#7A8275] focus:outline-none focus:border-[#F2D98A] bg-white resize-none transition-colors">{{ old('reject_reason') }}</textarea>
                        </div>

                        <div class="flex items-center gap-3 flex-wrap">
                            <button type="submit" name="action" value="accept" class="h-11 px-6 rounded-[14px] bg-[#F2D98A] hover:bg-[#ebd07d] text-[#5C4A12] text-[14px] font-semibold flex items-center gap-2 transition-colors shadow-sm cursor-pointer">
                                <span class="material-symbols-outlined text-[18px]">check</span>
                                <span>Terima Pembayaran</span>
                            </button>
                            <button type="submit" name="action" value="reject" class="h-11 px-5 rounded-[14px] bg-white border border-[#E4E9DA] hover:bg-[#FBDDC6] hover:border-[#EFC3A3] text-[#BA1A1A] text-[14px] font-semibold flex items-center gap-2 transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-[18px]">close</span>
                                <span>Tolak Bukti</span>
                            </button>
                        </div>
                    </form>
                @endif
            </section>

            <section class="custom-card flex flex-col gap-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-[20px] font-semibold text-[#1F261D]">Item Pesanan</h2>
                    <span class="text-[12px] text-[#6B7366]">{{ $order->orderItems->sum('quantity') }} Durian Utuh</span>
                </div>

                <div tabindex="0" role="region" aria-label="Daftar item pesanan {{ $order->code }}" class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#F8FAF2] text-[#6B7366] text-[12px] font-medium uppercase tracking-wider">
                                <th scope="col" class="px-4 py-3 rounded-l-[10px]">Item</th>
                                <th scope="col" class="px-4 py-3 text-center">Jumlah</th>
                                <th scope="col" class="px-4 py-3 text-right">Harga</th>
                                <th scope="col" class="px-4 py-3 text-right rounded-r-[10px]">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E4E9DA]">
                            @foreach($order->orderItems as $item)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-[12px] bg-[#E3F1DC] flex items-center justify-center shrink-0">
                                                <span class="material-symbols-outlined text-[#4E6B43] text-[20px]">nutrition</span>
                                            </div>
                                            <div>
                                                <span class="text-[14px] font-semibold text-[#1F261D] block">
                                                    {{ $item->product->name ?? 'Durian' }} ({{ $item->product->size ?? '-' }})
                                                </span>
                                                <span class="text-[12px] text-[#6B7366]">
                                                    Est. {{ number_format(($item->product->est_weight_gram ?? 2500) / 1000, 1, ',', '.') }} kg
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center text-[14px] text-[#1F261D]">{{ $item->quantity }}</td>
                                    <td class="px-4 py-3 text-right text-[14px] text-[#4A5246]">{{ numberToRupiah($item->price_at_purchase) }}</td>
                                    <td class="px-4 py-3 text-right text-[14px] font-semibold text-[#1F261D]">{{ numberToRupiah($item->price_at_purchase * $item->quantity) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="px-4 pt-4 text-[18px] font-semibold text-[#1F261D]">Total Tagihan Durian</td>
                                <td class="px-4 pt-4 text-right text-[20px] font-bold text-[#1F261D]">{{ numberToRupiah($order->total_price) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="p-3.5 rounded-[10px] bg-[#F8FAF2] flex items-start gap-2.5 text-[#6B7366] text-[13px]">
                    <span class="material-symbols-outlined text-[18px] text-[#4A5246] shrink-0 mt-0.5">info</span>
                    <span>Ongkir tidak termasuk dalam tagihan ini, dikonfirmasi dan ditagih terpisah lewat WhatsApp.</span>
                </div>
            </section>
        </div>

        <div class="flex flex-col gap-6">
            <section class="custom-card flex flex-col gap-5">
                <h2 class="text-[20px] font-semibold text-[#1F261D]">Pembeli</h2>
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-[#E3F1DC] text-[#3F5B34] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[24px]">person</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-[16px] font-bold text-[#1F261D]">{{ $order->user->name ?? 'Pembeli' }}</span>
                        <span class="text-[14px] text-[#6B7366]">{{ $order->user->phone ?? '-' }}</span>
                    </div>
                </div>
                @if($order->user?->phone)
                    <a class="h-11 px-4 rounded-[14px] bg-[#E3F1DC] hover:bg-[#cfe6c5] text-[#1F3318] text-[14px] font-semibold flex items-center justify-center gap-2 transition-colors w-full cursor-pointer" href="https://wa.me/{{ normalizePhoneNumber($order->user->phone) }}?text={{ urlencode('Halo ' . ($order->user->name ?? '') . ', terkait pesanan DuREN ' . $order->code) }}" rel="noopener noreferrer" target="_blank">
                        <span class="material-symbols-outlined text-[20px]">chat</span>
                        <span>Chat WhatsApp</span>
                    </a>
                @endif
                <div class="h-[1px] bg-[#E4E9DA] w-full"></div>
                <div class="flex flex-col gap-2">
                    <span class="text-[12px] text-[#6B7366] font-medium">Alamat Pengiriman</span>
                    <p class="text-[14px] text-[#1F261D] leading-relaxed">{{ $order->shipping_address }}</p>
                </div>
            </section>

            <section class="custom-card flex flex-col gap-5">
                <h2 class="text-[20px] font-semibold text-[#1F261D]">Pengiriman</h2>

                @if($order->status === 'waiting_shipping_fee')
                    <form method="POST" action="{{ route('admin.orders.shipping-fee', $order->code) }}">
                        @csrf
                        <button type="submit" class="h-11 px-4 rounded-[14px] bg-[#E3F1DC] hover:bg-[#CFE6C5] text-[#1F3318] text-[14px] font-semibold w-full flex items-center justify-center gap-2 transition-colors cursor-pointer">
                            <span class="material-symbols-outlined text-[18px]">payments</span>
                            <span>Tandai Ongkir Lunas</span>
                        </button>
                    </form>
                @elseif($order->shipping_fee_paid_at)
                    <div class="p-3 rounded-[12px] bg-[#E8F3E1] text-[#1F3318] text-[13px] font-medium flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">check_circle</span>
                        <span>Ongkir lunas ({{ $order->shipping_fee_paid_at->format('d M Y, H:i') }} WIB)</span>
                    </div>
                @else
                    <span class="text-[12px] text-[#6B7366] flex items-center gap-1">
                        <span class="material-symbols-outlined text-[15px]">lock</span>
                        <span>Tombol ongkir aktif setelah bukti QRIS diterima</span>
                    </span>
                @endif

                @if(in_array($order->status, ['waiting_shipping_fee', 'processing', 'shipped'], true))
                    <form method="POST" action="{{ route('admin.orders.shipping', $order->code) }}" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[14px] font-medium text-[#4A5246]" for="courier-name">Nama Kurir</label>
                            <input class="h-11 px-3.5 rounded-[12px] border border-[#E4E9DA] text-[#1F261D] text-[14px] focus:outline-none focus:border-[#B7D7A8] bg-white transition-colors" id="courier-name" name="courier_name" placeholder="Contoh: Lalamove, Paxel, GoSend" type="text" value="{{ old('courier_name', $order->courier_name) }}" required>
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[14px] font-medium text-[#4A5246]" for="tracking-num">Nomor Resi / Pelacakan</label>
                            <input class="h-11 px-3.5 rounded-[12px] border border-[#E4E9DA] text-[#1F261D] text-[14px] focus:outline-none focus:border-[#B7D7A8] bg-white transition-colors" id="tracking-num" name="tracking_number" placeholder="Masukkan resi atau link tracking" type="text" value="{{ old('tracking_number', $order->tracking_number) }}" required>
                        </div>
                        <button class="h-11 px-4 rounded-[14px] bg-[#F2D98A] hover:bg-[#ebd07d] text-[#1F261D] text-[14px] font-semibold w-full transition-colors shadow-sm cursor-pointer" type="submit">
                            Simpan Pengiriman &amp; Kirim
                        </button>
                    </form>
                @elseif($order->courier_name || $order->tracking_number)
                    <div class="space-y-2 text-[13px]">
                        <div class="flex justify-between">
                            <span class="text-[#6B7366]">Kurir:</span>
                            <span class="font-semibold text-[#1F261D]">{{ $order->courier_name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[#6B7366]">Resi:</span>
                            <span class="font-mono font-bold text-[#1F261D]">{{ $order->tracking_number }}</span>
                        </div>
                    </div>
                @endif

                @if(!in_array($order->status, ['completed', 'cancelled'], true))
                    <form method="POST" action="{{ route('admin.orders.cancel', $order->code) }}" onsubmit="return confirm('Batalkan pesanan {{ $order->code }} dan kembalikan stok ready?');" class="pt-2 border-t border-[#E4E9DA]">
                        @csrf
                        <button class="w-full text-[14px] font-semibold text-[#BA1A1A] hover:underline flex items-center justify-center gap-1.5 pt-1 cursor-pointer" type="submit">
                            <span class="material-symbols-outlined text-[18px]">cancel</span>
                            <span>Batalkan Pesanan</span>
                        </button>
                    </form>
                @endif
            </section>
        </div>
    </div>
</div>
@endsection
