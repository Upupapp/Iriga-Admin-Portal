{{-- The clay trend chart (design handoff README "Requests trend").
     data: an Alpine expression for { labels: [...], series: [{ label, values,
     color, fill?, fillOpacity? }] }. Hovering a month shows a dashed guide, a
     dot on each line and a glass tooltip.
     fill: the chart takes the height its container gives it instead of a
     fixed 250px (owner, 4 Dec: beside a long "Needs your action" list the
     fixed chart floated in an empty card). The container must give it a
     height, e.g. flex-1 in a flex column of fixed height.
     Style (owner's reference, 2026-12-05): thin lines over a soft fill, light
     solid grid, and for the hovered month a tinted column behind the lines, a
     dot on each line and a dark tooltip just above the highest one. At rest
     nothing is picked out (owner, 2026-12-05: the clear chart first).
--}}
@props(['data', 'label' => 'Trend chart', 'fill' => false])

<div x-data="clayTrend()" x-effect="draw({{ $data }})" @mouseleave="hide()" @if ($fill) data-fill @endif {{ $attributes->merge(['class' => $fill ? 'relative min-h-[240px]' : 'relative']) }}>
    <svg x-ref="svg" viewBox="0 0 600 250" @class(['overflow-visible', 'absolute inset-0 w-full h-full' => $fill, 'w-full h-auto' => ! $fill]) role="img" aria-label="{{ $label }}"></svg>
    <div
        x-show="tip" x-cloak
        class="absolute -translate-x-1/2 -translate-y-[calc(100%+14px)] rounded-lg bg-ink px-3 py-1.5 text-center shadow-[0_8px_20px_-8px_rgb(31_36_48/.55)] pointer-events-none whitespace-nowrap transition-[left,top] duration-200 ease-out"
        :style="tip ? 'left:' + tip.left + ';top:' + tip.top : ''"
    >
        <p class="text-[12.5px] font-bold text-white" x-text="tip?.text"></p>
        <p class="text-[11px] text-white/65" x-text="tip?.label"></p>
        <span class="absolute left-1/2 -bottom-1 w-2.5 h-2.5 -translate-x-1/2 rotate-45 bg-ink rounded-[2px]" aria-hidden="true"></span>
    </div>
</div>
