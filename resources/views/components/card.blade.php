@props([
    'judul' => null,
    'kelas' => '',
])

<div class="glass-card p-6 {{ $kelas }}">
    @if($judul)
        <div class="mb-4">
            <h2 class="text-[18px] leading-snug font-bold text-[#1B1E19]">{{ $judul }}</h2>
        </div>
    @endif
    <div>
        {{ $slot }}
    </div>
</div>
