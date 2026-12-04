{{-- The clay trend chart (design handoff README "Requests trend").
     data: an Alpine expression for { labels: [...], series: [{ label, values,
     color, fill?, fillOpacity? }] }. Hovering a month shows a dashed guide, a
     dot on each line and a glass tooltip.
     fill: the chart takes the height its container gives it instead of a
     fixed 250px (owner, 4 Dec: beside a long "Needs your action" list the
     fixed chart floated in an empty card). The container must give it a
     height, e.g. flex-1 in a flex column of fixed height.
--}}
@props(['data', 'label' => 'Trend chart', 'fill' => false])

<div x-data="clayTrend()" x-effect="draw({{ $data }})" @mouseleave="hide()" @if ($fill) data-fill @endif {{ $attributes->merge(['class' => $fill ? 'relative min-h-[240px]' : 'relative']) }}>
    <svg x-ref="svg" viewBox="0 0 600 250" @class(['overflow-visible', 'absolute inset-0 w-full h-full' => $fill, 'w-full h-auto' => ! $fill]) role="img" aria-label="{{ $label }}"></svg>
    <div
        x-show="tip" x-cloak
        class="absolute top-1 -translate-x-1/2 surface-glass-sm rounded-xl px-3 py-2 pointer-events-none whitespace-nowrap"
        :style="tip ? 'left:' + tip.left : ''"
    >
        <p class="font-mono text-[11px] text-ink-muted" x-text="tip?.label"></p>
        <p class="text-[12.5px] font-semibold text-ink-body" x-text="tip?.text"></p>
    </div>
</div>
