@props(['photo' => 'mt-iriga', 'position' => 'center', 'bind' => null, 'hero' => false])
{{-- The Iriga banner look (owner, 2026-12-04: option N, "Blue duotone photo",
     with the orange as a gradient rather than a shape, and faded white dots).

     Behind a banner's content, in this order: one of the city's photos as an
     Iriga-blue duotone (public/images/iriga/banner-{photo}.jpg: mt-iriga,
     rice-fields, plaza-city-hall, church, grotto); a navy shade from the left
     so white text reads; an orange glow rising from the bottom-right corner;
     a halftone of white dots fading in the top-right corner. Pure decoration:
     aria-hidden, no pointer events, hidden in print. The banner needs
     `isolate` and `overflow-hidden` (.hero-banner and .banner-dark have them).

     `bind` takes an Alpine expression for the photo's key, for banners drawn
     in a loop (the directory cards). `hero` is the dashboard greeting: the
     photo loads at once and the shade turns vertical on a phone. --}}
<img
    src="{{ asset('images/iriga/banner-'.$photo.'.jpg') }}"
    @if ($bind) :src="'{{ asset('images/iriga') }}/banner-' + ({{ $bind }}) + '.jpg'" @endif
    alt=""
    aria-hidden="true"
    decoding="async"
    @if ($hero) fetchpriority="high" @else loading="lazy" @endif
    class="iriga-photo print:hidden"
    style="object-position: {{ $position }}"
>
<span @class(['iriga-shade print:hidden', 'iriga-shade--hero' => $hero]) aria-hidden="true"></span>
<span class="iriga-glow print:hidden" aria-hidden="true"></span>
<svg class="iriga-dots print:hidden" viewBox="0 0 228 96" preserveAspectRatio="xMaxYMin meet" aria-hidden="true" focusable="false">
    <g fill="#ffffff">
        @for ($r = 0; $r < 8; $r++)
            @for ($c = 0; $c < 19; $c++)
                @php $k = 1 - ($r + (18 - $c)) / 24; @endphp
                @if ($k > 0.12)
                    <circle cx="{{ 6 + $c * 12 }}" cy="{{ 6 + $r * 12 }}" r="{{ number_format(2.3 * $k + 0.4, 2) }}" opacity="{{ number_format(0.42 * $k, 2) }}" />
                @endif
            @endfor
        @endfor
    </g>
</svg>
