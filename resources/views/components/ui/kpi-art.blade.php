{{-- The picture in a KPI card's bottom-right corner (owner's reference,
     2026-12-05, "F2"): soft, translucent shapes in the card's tone
     (currentColor, set by .kpi-art) that say what is counted.
     art: people | document | papers | ring | box | calendar | icon (a tilted
     tile with the card's own icon). Purely decorative. --}}
@props(['art' => 'icon', 'icon' => 'file-text'])

<span aria-hidden="true" class="kpi-art pointer-events-none absolute right-0 bottom-0 w-[150px] h-[118px] -z-10 transition-transform duration-[400ms] ease-out group-hover:scale-[1.06] group-hover:-translate-y-0.5 origin-bottom-right">
    @if ($art === 'icon')
        <span class="absolute right-[-10px] bottom-[-26px] w-[120px] h-[120px] rounded-full bg-current opacity-[.12]"></span>
        <span class="absolute right-[18px] bottom-[-8px] w-[84px] h-[84px] rounded-[22px] bg-[color-mix(in_srgb,currentColor_26%,transparent)] ring-1 ring-[color-mix(in_srgb,currentColor_35%,transparent)] rotate-[-12deg] grid place-items-center">
            <i data-lucide="{{ $icon }}" class="w-10 h-10 opacity-80" stroke-width="1.75"></i>
        </span>
    @else
        <svg viewBox="0 0 150 118" class="absolute inset-0 w-full h-full overflow-visible" fill="currentColor">
            @switch($art)
                @case('people')
                    <circle cx="66" cy="58" r="18" fill-opacity="0.27"/>
                    <circle cx="60" cy="122" r="36" fill-opacity="0.22"/>
                    <circle cx="140" cy="46" r="22" fill-opacity="0.24"/>
                    <circle cx="108" cy="40" r="26" fill-opacity="0.41"/>
                    <circle cx="114" cy="128" r="50" fill-opacity="0.34"/>
                    @break
                @case('document')
                    <rect x="78" y="22" width="84" height="104" rx="13" fill-opacity="0.20" transform="rotate(8 120 74)"/>
                    <g transform="rotate(-9 100 76)">
                        <rect x="52" y="26" width="86" height="108" rx="13" fill-opacity="0.37" stroke="currentColor" stroke-opacity="0.51"/>
                        <rect x="68" y="50" width="50" height="8" rx="4" fill-opacity="0.90"/>
                        <rect x="68" y="66" width="36" height="8" rx="4" fill-opacity="0.68"/>
                        <rect x="68" y="82" width="44" height="8" rx="4" fill-opacity="0.51"/>
                    </g>
                    @break
                @case('papers')
                    <rect x="70" y="18" width="80" height="96" rx="13" fill-opacity="0.24" transform="rotate(10 110 66)"/>
                    <g transform="rotate(-7 92 80)">
                        <rect x="44" y="34" width="84" height="100" rx="13" fill-opacity="0.41" stroke="currentColor" stroke-opacity="0.48"/>
                        <rect x="60" y="56" width="52" height="8" rx="4" fill-opacity="0.90"/>
                        <rect x="60" y="72" width="38" height="8" rx="4" fill-opacity="0.68"/>
                    </g>
                    @break
                @case('ring')
                    <circle cx="112" cy="104" r="62" fill="none" stroke="currentColor" stroke-opacity="0.24" stroke-width="22"/>
                    <circle cx="112" cy="104" r="62" fill="none" stroke="currentColor" stroke-opacity="0.51" stroke-width="22" stroke-dasharray="120 400" stroke-linecap="round" transform="rotate(-150 112 104)"/>
                    <circle cx="112" cy="104" r="32" fill="none" stroke="currentColor" stroke-opacity="0.65" stroke-width="2"/>
                    @break
                @case('box')
                    <rect x="78" y="26" width="58" height="48" rx="13" fill-opacity="0.41" stroke="currentColor" stroke-opacity="0.48"/>
                    <rect x="98" y="72" width="18" height="14" fill-opacity="0.27"/>
                    <rect x="52" y="84" width="118" height="62" rx="15" fill-opacity="0.31"/>
                    <rect x="92" y="42" width="30" height="7" rx="3.5" fill-opacity="0.85"/>
                    @break
                @case('calendar')
                    <g transform="rotate(-8 106 80)">
                        <rect x="56" y="34" width="100" height="98" rx="17" fill-opacity="0.37" stroke="currentColor" stroke-opacity="0.48"/>
                        <rect x="56" y="34" width="100" height="26" rx="13" fill-opacity="0.27"/>
                        <rect x="78" y="22" width="9" height="24" rx="4.5" fill-opacity="0.90"/>
                        <rect x="124" y="22" width="9" height="24" rx="4.5" fill-opacity="0.90"/>
                        <text x="106" y="114" text-anchor="middle" font-size="42" font-weight="800" fill-opacity="0.85" x-data x-text="new Date().getDate()"></text>
                    </g>
                    @break
            @endswitch
        </svg>
    @endif
</span>
