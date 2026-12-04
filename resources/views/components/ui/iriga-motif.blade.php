@props(['variant' => 'dark', 'mountain' => false, 'left' => false])
{{-- The City of Iriga banner motif (owner, 2026-12-04: "redesign banners",
     after the Iriga @58 banner): sweeping blue and orange bands along the
     bottom, a halftone of orange dots in the corner and, if asked, Mt. Iriga
     faint behind. Pure decoration: aria-hidden, no pointer events, drawn
     behind the banner's content (the banner needs `isolate`). It keeps its
     shape and sits at the right and the bottom, so a wide or a narrow banner
     shows more or less of it. `light` on white (the dashboard greeting),
     `dark` on Iriga blue (the record and document headers). --}}
@php
    $light = $variant === 'light';
    $band1 = $light ? '#0050c8' : '#4c86f0';
    $band1Opacity = $light ? '1' : '.75';
    $band2 = '#fc7800';
    $line = $light ? '#0060e4' : '#ffffff';
    $lineOpacity = $light ? '.35' : '.4';
    $dot = $light ? '#fc7800' : '#ff8a1f';
    $dotOpacity = $light ? '.5' : '.5';
    $peak = $light ? '#1f2430' : '#ffffff';
    $peakOpacity = $light ? '.07' : '.08';
@endphp
<svg {{ $attributes->merge(['class' => 'iriga-motif print:hidden']) }} viewBox="0 0 640 200" preserveAspectRatio="xMaxYMax meet" aria-hidden="true" focusable="false">
    @if ($mountain)
        <path d="M150 200 C 250 175, 330 110, 418 44 L 426 38 L 436 47 L 446 40 L 456 46 C 520 92, 580 128, 640 146 L 640 200 Z" fill="{{ $peak }}" opacity="{{ $peakOpacity }}" />
    @endif
    <g fill="{{ $dot }}" opacity="{{ $dotOpacity }}">
        @for ($r = 0; $r < 8; $r++)
            @for ($c = 0; $c < 13; $c++)
                @php $size = 3.4 * (1 - ($r + (12 - $c)) / 20); @endphp
                @if ($size > 0.5)
                    <circle cx="{{ 484 + $c * 12 }}" cy="{{ 14 + $r * 12 }}" r="{{ number_format($size, 2) }}" />
                @endif
            @endfor
        @endfor
    </g>
    @if ($light)
        <path d="M60 200 C 260 196, 460 160, 640 96 L 640 132 C 470 186, 280 206, 60 200 Z" fill="{{ $band1 }}" opacity="{{ $band1Opacity }}" />
        <path d="M180 200 C 360 196, 520 170, 640 128 L 640 152 C 540 186, 380 206, 180 200 Z" fill="{{ $band2 }}" />
        <path d="M0 190 C 240 186, 440 152, 640 70" fill="none" stroke="{{ $line }}" stroke-width="2" stroke-linecap="round" opacity="{{ $lineOpacity }}" />
    @else
        {{-- On a dark header the bands stay in the bottom third, clear of its text. --}}
        <path d="M140 200 C 330 198, 500 178, 640 128 L 640 156 C 520 192, 360 204, 140 200 Z" fill="{{ $band1 }}" opacity="{{ $band1Opacity }}" />
        <path d="M280 200 C 430 199, 550 186, 640 158 L 640 178 C 560 197, 450 203, 280 200 Z" fill="{{ $band2 }}" />
        <path d="M60 196 C 290 192, 480 170, 640 112" fill="none" stroke="{{ $line }}" stroke-width="1.5" stroke-linecap="round" opacity="{{ $lineOpacity }}" />
    @endif
</svg>
@if ($left)
    <svg class="iriga-motif-left print:hidden" viewBox="0 0 320 60" preserveAspectRatio="xMinYMax meet" aria-hidden="true" focusable="false">
        <path d="M0 22 C 90 40, 200 54, 320 60 L 0 60 Z" fill="{{ $band1 }}" opacity="{{ $band1Opacity }}" />
        <path d="M0 40 C 80 52, 170 58, 250 60 L 0 60 Z" fill="{{ $band2 }}" />
    </svg>
@endif
