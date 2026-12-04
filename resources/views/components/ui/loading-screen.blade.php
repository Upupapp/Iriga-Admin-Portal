@props(['message' => 'Loading your workspace', 'idle' => false, 'intro' => false])
{{-- Opening screen (owner's pick, 2026-12-05: option H, "the city's own style").

     In the look of the city's own IRIGA @58 banner: white, Mt. Iriga faint in
     grey behind, sweeping blue-and-orange swooshes from the bottom-left and
     top-right corners, blue halftone dots top-left and orange bottom-right; a
     bold orange IRIGA (blue edge) beside the seal in a blue and orange ring,
     "LGU Administrative Portal", a blue-to-orange bar that fills, and status
     lines that take turns.

     It covers the page for about four seconds (owner, 2026-12-05) every time
     the sign-in page loads, the first time another page opens in a browser
     session, whenever a page is reloaded, and right after signing in;
     resources/js/app.js lifts it. Moving between screens shows only the thin
     bar along the top (.irg-topbar). Plain markup
     and CSS, so it paints and moves before any script runs; a CSS failsafe
     hides it after 8 seconds even if no script ever does. `idle` renders it
     hidden, for a page that raises it itself (sign-in, on success). `intro`
     (the sign-in page): it plays before the sign-in form, on every load.
     Hidden when printing; still with reduced motion. --}}
<div id="irg-splash" @class(['irg-splash', 'is-idle' => $idle, 'is-intro' => $intro]) role="status" aria-live="polite">
    <img src="{{ asset('images/iriga/photo-mt-iriga.jpg') }}" alt="" class="irg-splash__mtn" aria-hidden="true" decoding="async">
    <svg class="irg-splash__tone irg-splash__tone--blue" viewBox="0 0 252 168" aria-hidden="true" focusable="false"><g fill="#0050c8">@for ($r = 0; $r < 12; $r++) @for ($c = 0; $c < 18; $c++) @php $k = 1 - ($r + $c) / 24; @endphp @if ($k > 0.06)<circle cx="{{ 7 + $c * 14 }}" cy="{{ 7 + $r * 14 }}" r="{{ number_format(4.6 * $k + .4, 2) }}" opacity="{{ number_format(.25 + .6 * $k, 2) }}" />@endif @endfor @endfor</g></svg>
    <svg class="irg-splash__tone irg-splash__tone--orange" viewBox="0 0 252 168" aria-hidden="true" focusable="false"><g fill="#fc7800">@for ($r = 0; $r < 12; $r++) @for ($c = 0; $c < 18; $c++) @php $k = 1 - (11 - $r + 17 - $c) / 24; @endphp @if ($k > 0.06)<circle cx="{{ 7 + $c * 14 }}" cy="{{ 7 + $r * 14 }}" r="{{ number_format(4.6 * $k + .4, 2) }}" opacity="{{ number_format(.25 + .6 * $k, 2) }}" />@endif @endfor @endfor</g></svg>
    <svg class="irg-splash__swoosh irg-splash__swoosh--bl" viewBox="0 0 700 520" aria-hidden="true" focusable="false">
        <defs>
            <linearGradient id="irg-splash-blue" x1="0" y1="1" x2="1" y2="0"><stop offset="0" stop-color="#003ca8"/><stop offset="1" stop-color="#2f78e8"/></linearGradient>
            <linearGradient id="irg-splash-orange" x1="0" y1="1" x2="1" y2="0"><stop offset="0" stop-color="#e05a00"/><stop offset="1" stop-color="#ffab5c"/></linearGradient>
        </defs>
        <path d="M0 150 C 60 330 250 470 700 520 L 0 520 Z" fill="url(#irg-splash-blue)"/>
        <path d="M0 96 C 70 300 270 440 640 500 C 300 470 90 360 0 190 Z" fill="url(#irg-splash-orange)"/>
        <path d="M0 60 C 90 260 280 400 560 470" fill="none" stroke="#0050c8" stroke-width="3" opacity=".55"/>
    </svg>
    <svg class="irg-splash__swoosh irg-splash__swoosh--tr" viewBox="0 0 700 520" aria-hidden="true" focusable="false">
        <path d="M700 370 C 640 190 450 50 0 0 L 700 0 Z" fill="url(#irg-splash-orange)"/>
        <path d="M700 424 C 630 220 430 80 60 20 C 400 50 610 160 700 330 Z" fill="url(#irg-splash-blue)"/>
    </svg>

    <div class="irg-splash__inner">
        <div class="irg-splash__lockup">
            <p class="irg-splash__word">IRIGA</p>
            <div class="irg-splash__seal"><img src="{{ asset('images/iriga/iriga-seal-128.png') }}" alt="City of Iriga seal" width="132" height="132"></div>
        </div>
        <p class="irg-splash__sub">LGU Administrative Portal</p>
        <p class="irg-splash__tag">City of Iriga · Camarines Sur</p>
        <div class="irg-splash__bar" aria-hidden="true"><span></span></div>
        <p class="irg-splash__msg">
            <span data-splash-message>{{ $message }}</span>
            <span aria-hidden="true">Preparing Dokyu and Tulong</span>
            <span aria-hidden="true">Syncing 36 barangays</span>
            <span aria-hidden="true">Getting Sakuna ready</span>
        </p>
    </div>
</div>
<div class="irg-topbar" aria-hidden="true"><span></span></div>
