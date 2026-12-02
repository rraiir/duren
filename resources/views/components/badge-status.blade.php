@props([
    'type' => 'default',
    'label' => null,
])

@php
    $classes = match(strtolower($type)) {
        'waiting_price_approval', 'menunggu approval harga', 'menunggu approval admin', 'nego' => 'bg-[#FAF1CE] text-[#6B5716] border border-[#E5D596]',
        'waiting_verification', 'perlu verifikasi', 'menunggu verifikasi' => 'bg-[#FBEFB5] text-[#5C4A12] border border-[#E6D68A]',
        'waiting_payment', 'menunggu pembayaran' => 'bg-[#FFF3C9] text-[#695212] border border-[#E8DA98]',
        'waiting_shipping_fee', 'menunggu ongkir' => 'bg-[#FAF1CE] text-[#6B5716] border border-[#E5D596]',
        'processing', 'diproses' => 'bg-[#DCEAD0] text-[#1B1E19] border border-[#C1D8B2]',
        'shipped', 'dikirim', 'sedang diantar' => 'bg-[#DCEAD0] text-[#2C502E] border border-[#B7D7A8]',
        'completed', 'selesai' => 'bg-[#D6ECD9] text-[#1B3A23] border border-[#B0D9B7]',
        'cancelled', 'batal', 'pembayaran ditolak' => 'bg-[#FEE4E2] text-[#912018] border border-[#FECDCA]',
        'ready', 'ready stock' => 'bg-[#DCEAD0] text-[#2C502E] border border-[#C1D8B2]',
        'preorder', 'pre-order' => 'bg-[#FBEFB5] text-[#5C4A12] border border-[#E6D68A]',
        'active', 'aktif', 'terbit', 'published' => 'bg-[#DCEAD0] text-[#2C502E] border border-[#C1D8B2]',
        'inactive', 'nonaktif' => 'bg-white/75 text-[#556052] border border-[#D7DDD0]',
        'draft' => 'bg-[#FBEFB5] text-[#5C4A12] border border-[#E6D68A]',
        'menipis' => 'bg-[#FEE4E2] text-[#912018] border border-[#FECDCA]',
        'habis' => 'bg-white/75 text-[#B42318] border border-[#FECDCA]',
        default => 'bg-white/75 text-[#3E473B] border border-[#D7DDD0]',
    };

    $displayLabel = $label ?? $slot->toHtml();
    if (empty($displayLabel)) {
        $displayLabel = match(strtolower($type)) {
            'waiting_price_approval' => 'Menunggu Approval Harga',
            'waiting_verification' => 'Menunggu Verifikasi',
            'waiting_payment' => 'Menunggu Pembayaran',
            'waiting_shipping_fee' => 'Menunggu Ongkir',
            'processing' => 'Diproses',
            'shipped' => 'Dikirim',
            'completed' => 'Selesai',
            'cancelled' => 'Batal',
            'ready' => 'Ready Stock',
            'preorder' => 'Pre-Order',
            'active' => 'Aktif',
            'inactive' => 'Nonaktif',
            'terbit', 'published' => 'Terbit',
            'draft' => 'Draft',
            'menipis' => 'Menipis',
            'habis' => 'Habis',
            default => ucfirst($type),
        };
    }
@endphp

<span class="inline-flex items-center px-3 py-1 rounded-full text-[11.5px] font-semibold whitespace-nowrap {{ $classes }}">
    {{ $displayLabel }}
</span>
