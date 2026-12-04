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
    // Castilla KPI card, "Option F" (owner, 2026-12-03): a card washed in its
    // tone (soft tint into white, a border in the tone), a small icon in the
    // tone beside the label on one line, the number large in the tone's deep
    // ink, and the icon again, large and faint, in the bottom-right corner.
    // No note line under the number (owner: "remove the last row texts in all
    // cards"): sublabel / sublabelBind stay accepted, so every call site still
    // works, but are no longer shown. Tones keep their old names.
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

    $compact = $layout === 'compact';
    $cardClass = 'kpi kpi-' . $kpiTone . ' group relative overflow-hidden isolate flex flex-col rounded-[16px] transition-[transform,box-shadow,border-color] duration-[220ms] hover:-translate-y-[2px] animate-fade-up '
        . ($compact ? 'gap-3 min-h-[112px] p-4 pb-[18px]' : 'gap-3.5 min-h-[118px] px-5 pt-[18px] pb-5');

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
    {{-- The icon again, large and faint, in the corner. --}}
    <span aria-hidden="true" class="kpi-mark pointer-events-none absolute -right-4 -bottom-5 -z-10 transition-transform duration-[300ms] group-hover:scale-110 group-hover:-rotate-6">
        <i data-lucide="{{ $iconName }}" class="{{ $compact ? 'w-20 h-20' : 'w-24 h-24' }}"></i>
    </span>
    <p class="kpi-title flex items-center gap-2 {{ $compact ? 'text-[12px]' : 'text-[12.5px]' }} font-semibold leading-snug text-ink-muted min-w-0">
        <i data-lucide="{{ $iconName }}" aria-hidden="true" class="kpi-glyph w-4 h-4 shrink-0"></i>
        <span class="min-w-0" x-text="$store.lang.current === 'en' ? @js($labelEn ?? $label) : @js($label)">{{ $label }}</span>
    </p>
    <div class="flex items-baseline gap-2 flex-wrap {{ $compact ? 'mt-auto' : '' }}">
        {{-- compact: the number shrinks on phones, so a peso total like ₱2,340.00 stays inside its card --}}
        <p class="kpi-value {{ $compact ? 'text-[length:clamp(22px,6.4vw,32px)] sm:text-[32px] min-w-0 [overflow-wrap:anywhere]' : 'text-[38px]' }} font-extrabold tracking-[-.025em] leading-none tabular-nums" @if($valueBind) x-text="{{ $valueBind }}" @endif>{{ $value }}</p>
        @if($trend)
            <span class="inline-flex items-center gap-1 text-xs font-bold rounded-full px-2 py-0.5 kpi-icon">
                <i data-lucide="{{ $trendDirection === 'up' ? 'trending-up' : 'trending-down' }}" class="w-3.5 h-3.5"></i>
                {{ $trend }}
            </span>
        @endif
    </div>
</{{ $tag }}>
