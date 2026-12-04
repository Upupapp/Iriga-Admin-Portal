@props(['icon' => 'inbox', 'title' => 'Nothing here yet', 'description' => null, 'photo' => 'auto'])
{{-- An empty list. Since 2026-12-04 (owner: the city's photos throughout) it
     shows one of Iriga's photos as a small framed picture with the icon on a
     white disc at its corner. `photo` names one (mt-iriga, rice-fields,
     plaza-city-hall, church, grotto); `auto` picks one from the title, so the
     same list always shows the same place; `none` keeps the plain icon tile. --}}
@php
    $photos = ['mt-iriga', 'rice-fields', 'plaza-city-hall', 'church', 'grotto'];
    $pick = $photo === 'auto' ? $photos[crc32((string) $title) % count($photos)] : $photo;
@endphp
<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center text-center py-14 px-6 animate-fade-in']) }}>
    @if ($pick && $pick !== 'none' && in_array($pick, $photos, true))
        <div class="relative mb-5" aria-hidden="true">
            <img src="{{ asset('images/iriga/photo-'.$pick.'.jpg') }}" alt="" loading="lazy" decoding="async"
                 class="w-[148px] h-[96px] rounded-[14px] object-cover shadow-[0_10px_22px_-12px_rgb(0_20_60/.55)] ring-1 ring-black/5">
            <span class="absolute -right-3 -bottom-3 w-10 h-10 rounded-full bg-white shadow-[0_4px_12px_rgb(0_20_60/.18)] ring-1 ring-line grid place-items-center">
                <i data-lucide="{{ $icon }}" class="w-[18px] h-[18px] text-brand-600"></i>
            </span>
        </div>
    @else
        <div class="w-16 h-16 rounded-[14px] surface-pressed flex items-center justify-center mb-4" aria-hidden="true">
            <i data-lucide="{{ $icon }}" class="w-7 h-7 text-ink-muted"></i>
        </div>
    @endif
    <h3 class="text-sm font-bold text-ink">{{ $title }}</h3>
    @if($description)
        <p class="text-sm text-ink-muted mt-1 max-w-sm">{{ $description }}</p>
    @endif
    @if(isset($slot) && trim((string) $slot) !== '')
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
