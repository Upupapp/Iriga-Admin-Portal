{{-- A list that scrolls inside a card of fixed height, with a soft fade at the
     bottom while more is below (owner, 4 Dec: the dashboard's long lists made
     their row much taller than the cards beside them). Where the card is not
     given a height the area simply grows with its content and never scrolls.
     The fade is re-checked when the area resizes or its content changes; watch
     (an Alpine expression, e.g. "rows.length") adds a re-check on a change of
     state that neither catches. --}}
@props(['watch' => 'null'])

<div
    x-data="{ more: false, check() { const el = this.$el; this.more = el.scrollHeight - el.scrollTop - el.clientHeight > 4 } }"
    x-init="new ResizeObserver(() => check()).observe($el); new MutationObserver(() => $nextTick(() => check())).observe($el, { childList: true, subtree: true })"
    x-effect="{{ $watch }}; $nextTick(() => check())"
    @scroll.passive="check()"
    {{ $attributes->merge(['class' => 'relative min-h-0 overflow-y-auto scrollbar-thin']) }}
>
    {{ $slot }}
    <div x-show="more" x-transition.opacity aria-hidden="true" class="pointer-events-none sticky bottom-0 -mt-12 h-12 bg-gradient-to-t from-white to-transparent"></div>
</div>
