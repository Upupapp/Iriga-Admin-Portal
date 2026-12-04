@props([
    'label',
    'labelEn' => null,
    'value' => null,
    'icon' => null,       {{-- a Lucide icon name; without one, the object picks it --}}
    'color' => 'brand',   {{-- legacy: still accepted; picks the tone when `tone` is not given --}}
    'tone' => null,       {{-- brand | sky | deep | navy | violet | teal | gold | amber | rose --}}
    'object' => null,     {{-- people | document | tray | ring | stamp | calendar | flame | building | box | bell --}}
    'layout' => 'default',{{-- default (wide) | compact (6-up grids) --}}
    'sublabel' => null,
    'sublabelEn' => null,
    'trend' => null,
    'trendDirection' => 'up',
    'delay' => 0,
    'valueBind' => null,
    'sublabelBind' => null,
    'href' => null,
])

@php
    // Iriga KPI card, "F2" (owner, 2026-12-05, after a reference of gradient
    // cards): white into a clear tint of its tone, the label at the top and
    // the number at the bottom in the tone's deep colour, and a translucent
    // picture of what is counted in the bottom-right corner: people, a
    // document, papers waiting, a ring, a box, a calendar with today's date.
    // No note line (owner: "remove below texts"): sublabel / sublabelBind stay
    // accepted, so every call site still works, but are not shown.
    $toneMap = [
        'brand' => 'brand', 'light' => 'sky', 'deep' => 'deep', 'slate' => 'navy',
        'purple' => 'violet', 'green' => 'teal', 'gold' => 'gold', 'orange' => 'amber', 'red' => 'rose',
    ];
    $tone = $tone ?? ($toneMap[$color] ?? 'brand');
    $kpiTone = [
        'brand' => 'red', 'sky' => 'blue', 'deep' => 'maroon', 'navy' => 'ink', 'violet' => 'violet',
        'teal' => 'green', 'gold' => 'gold', 'amber' => 'orange', 'rose' => 'rose',
    ][$tone] ?? 'red';

    $objectIcon = [
        'people' => 'users', 'document' => 'file-text', 'tray' => 'inbox', 'ring' => 'hand-heart', 'stamp' => 'badge-check',
        'calendar' => 'calendar-days', 'flame' => 'flame', 'building' => 'building-2', 'box' => 'package', 'bell' => 'bell',
    ];
    $iconName = $icon ?: ($objectIcon[$object ?? 'document'] ?? 'file-text');

    // Which picture sits in the corner, from the icon.
    $art = match (true) {
        in_array($iconName, ['users', 'users-round', 'user', 'user-round-check', 'user-round-search', 'user-x', 'user-round-x', 'smile'], true) => 'people',
        in_array($iconName, ['file-text', 'clipboard-list', 'file-stack', 'file-clock', 'folder-open', 'receipt', 'pencil-line', 'badge-check'], true) => 'document',
        in_array($iconName, ['inbox', 'messages-square', 'message-square'], true) => 'papers',
        in_array($iconName, ['hand-heart', 'heart', 'circle-x', 'shield-check', 'shield-half', 'shield-x', 'timer', 'clock'], true) => 'ring',
        in_array($iconName, ['package-check', 'package', 'building-2', 'house', 'landmark', 'wallet', 'banknote'], true) => 'box',
        str_starts_with($iconName, 'calendar') => 'calendar',
        default => 'icon',
    };

    $compact = $layout === 'compact';
    $cardClass = 'kpi kpi-' . $kpiTone . ' group relative overflow-hidden isolate flex flex-col rounded-[20px] transition-[transform,box-shadow] duration-[220ms] hover:-translate-y-[2px] animate-fade-up '
        . ($compact ? 'min-h-[124px] p-[18px]' : 'min-h-[132px] px-5 pt-5 pb-[18px]');

    $tag = $href ? 'a' : 'div';
    $clickExpr = $attributes->get('@click') ?? $attributes->get('x-on:click');
    $needsKeyboard = ! $href && filled($clickExpr);
@endphp

<{{ $tag }}
    @if($href) href="{{ $href }}" @endif
    {{ $attributes->merge(['class' => $cardClass . ($href || $needsKeyboard ? ' cursor-pointer' : '')]) }}
    @if($needsKeyboard)
        tabindex="0"
        role="button"
        @keydown.enter.prevent="{{ $clickExpr }}"
        @keydown.space.prevent="{{ $clickExpr }}"
    @endif
    style="animation-delay: {{ $delay }}ms"
>
    {{-- The picture in the corner: translucent white shapes. --}}
    <x-ui.kpi-art :art="$art" :icon="$iconName" />
    <p class="kpi-title relative {{ $compact ? 'text-[13px]' : 'text-[13.5px]' }} font-bold leading-snug min-w-0 max-w-[85%]">
        <span class="min-w-0" x-text="$store.lang.current === 'en' ? @js($labelEn ?? $label) : @js($label)">{{ $label }}</span>
    </p>
    <div class="relative mt-auto pt-3 flex items-baseline gap-2 flex-wrap">
        {{-- compact: the number shrinks on phones, so a peso total like ₱2,340.00 stays inside its card --}}
        <p class="kpi-value {{ $compact ? 'text-[length:clamp(24px,6.6vw,36px)] sm:text-[36px] min-w-0 [overflow-wrap:anywhere]' : 'text-[40px]' }} font-extrabold tracking-[-.025em] leading-none tabular-nums" @if($valueBind) x-text="{{ $valueBind }}" @endif>{{ $value }}</p>
        @if($trend)
            <span class="kpi-icon inline-flex items-center gap-1 text-xs font-bold rounded-full px-2 py-0.5">
                <i data-lucide="{{ $trendDirection === 'up' ? 'trending-up' : 'trending-down' }}" class="w-3.5 h-3.5"></i>
                {{ $trend }}
            </span>
        @endif
    </div>
</{{ $tag }}>
