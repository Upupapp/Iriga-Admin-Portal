@props(['href' => '#', 'icon', 'label', 'labelEn' => null, 'active' => false, 'badge' => null, 'badgeBind' => null, 'badgeTitle' => null, 'dense' => false, 'moduleKey' => null, 'showIf' => null])

{{-- Castilla design: 40px items, charcoal-grey at rest; the open page in a
     light red with a red rail on its left. `dense` is still accepted; every
     sidebar item has the same size. --}}
<a
    href="{{ $href }}"
    @if($active) aria-current="page" @endif
    class="group relative flex items-center gap-3 min-h-[38px] px-3 rounded-[10px] text-[14px] transition-[background-color,color,transform] duration-200
        {{ $active ? 'bg-brand-50 text-brand-700 font-bold' : 'text-sidebar-text font-semibold hover:bg-well hover:text-ink hover:translate-x-[2px]' }}"
    :class="collapsed && 'lg:justify-center lg:px-0'"
    :title="collapsed ? (($store.lang.current === 'en' ? @js($labelEn ?? $label) : @js($label))) : ''"
    @if($showIf) x-show="{{ $showIf }}" x-cloak @elseif($moduleKey) x-show="$store.session.can('{{ $moduleKey }}')" x-cloak @endif
>
    @if($active)
        <span class="absolute left-0 top-2 bottom-2 w-[3px] rounded-r-full bg-brand-600" aria-hidden="true"></span>
    @endif
    <i data-lucide="{{ $icon }}" class="w-[18px] h-[18px] shrink-0 {{ $active ? 'text-brand-600' : 'text-sidebar-muted group-hover:text-ink' }} transition-colors"></i>
    <span x-show="!collapsed" x-transition.opacity.duration.150ms class="truncate" x-text="$store.lang.current === 'en' ? @js($labelEn ?? $label) : @js($label)">{{ $label }}</span>
    {{-- badgeBind: a live count (an Alpine expression), hidden while it is
         unknown or zero. --}}
    @if($badgeBind)
        <span x-show="!collapsed && {{ $badgeBind }}" x-cloak x-text="{{ $badgeBind }}" @if($badgeTitle) :title="{{ $badgeTitle }}" :aria-label="{{ $badgeTitle }}" @endif class="ml-auto min-w-[22px] h-[20px] px-1.5 rounded-full bg-brand-600 text-white text-[11px] leading-none font-extrabold grid place-items-center"></span>
    @elseif($badge)
        <span x-show="!collapsed" class="ml-auto min-w-[22px] h-[20px] px-1.5 rounded-full bg-brand-600 text-white text-[11px] leading-none font-extrabold grid place-items-center">{{ $badge }}</span>
    @endif
</a>
