@props([
    'title',
    'value',
    'caption' => null,
    'badgeText' => null,
    'badgeClass' => 'bg-[#DCEAD0] text-[#1B1E19]',
    'featured' => false,
    'icon' => null,
])

@if($featured)
    <div class="glass-forest p-5 min-h-[136px] flex flex-col justify-between">
        <div class="flex items-center justify-between gap-2">
            <span class="text-[12.5px] font-semibold text-[#DCEAD0]">{!! $title !!}</span>
            @if($icon)
                <span class="material-symbols-outlined text-[#A8E832] text-[18px]">{{ $icon }}</span>
            @endif
        </div>
        <div class="mt-2">
            <p class="text-[26px] xl:text-[28px] leading-tight font-extrabold text-white tracking-tight">{{ $value }}</p>
            @if($badgeText || $caption)
                <span class="mt-2 inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-[#A8E832] text-[#1B1E19]">
                    {{ $badgeText ?? $caption }}
                </span>
            @endif
        </div>
    </div>
@else
    <div class="glass-card glass-card-hover p-5 min-h-[136px] flex flex-col justify-between">
        <div class="flex items-center justify-between gap-2">
            <span class="text-[12.5px] font-semibold text-[#556052]">{!! $title !!}</span>
            @if($icon)
                <div class="w-8 h-8 rounded-full bg-[#DCEAD0] flex items-center justify-center text-[#2C502E] shrink-0">
                    <span class="material-symbols-outlined text-[17px]">{{ $icon }}</span>
                </div>
            @endif
        </div>
        <div class="mt-2">
            <p class="text-[24px] xl:text-[26px] leading-tight font-extrabold text-[#1B1E19] tracking-tight">{{ $value }}</p>
            @if($badgeText || $caption)
                <span class="mt-2 inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold {{ $badgeClass }}">
                    {{ $badgeText ?? $caption }}
                </span>
            @endif
        </div>
    </div>
@endif
