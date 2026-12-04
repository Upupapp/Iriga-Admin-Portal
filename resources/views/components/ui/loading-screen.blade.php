@props(['message' => 'Loading your workspace', 'idle' => false, 'intro' => false])
{{-- Loading screen (owner, 2026-12-03; richer the same day: "too plain").

     The full splash covers the page the first time the portal opens in a
     browser session (and right after signing in): Mt. Iriga as an Iriga-blue
     duotone photo (owner, 2026-12-04), shaded, with two glows drifting over it; the seal on a glowing white disc inside a turning gold ring and a
     dashed ring turning the other way, three dots in the seal's colours
     circling it; the city, the portal's name, a shimmering gold bar
     and status lines that take turns; the seal stripe sliding along the
     bottom. resources/js/app.js lifts it once Alpine has drawn the page (no
     sooner than about a second) and remembers that the session has booted;
     after that, moving between screens shows only the thin bar along the top
     (.irg-topbar).

     Plain markup and CSS, so it paints and moves before any script runs; a
     CSS failsafe hides it after 8 seconds even if no script ever does. `idle`
     renders it hidden, for a page that raises it itself (sign-in, on success).
     `intro` (the sign-in page, owner 2026-12-03): it plays when the portal
     opens, before the sign-in form shows, once per browser session.
     Hidden when printing; still with reduced motion. --}}
<div id="irg-splash" @class(['irg-splash', 'is-idle' => $idle, 'is-intro' => $intro]) role="status" aria-live="polite">
    <img src="{{ asset('images/iriga/banner-mt-iriga.jpg') }}" alt="" class="irg-splash__photo" aria-hidden="true" decoding="async" fetchpriority="high">
    <div class="irg-splash__glow irg-splash__glow--gold" aria-hidden="true"></div>
    <div class="irg-splash__glow irg-splash__glow--red" aria-hidden="true"></div>

    <div class="irg-splash__inner">
        <div class="irg-splash__mark">
            <svg class="irg-splash__ring" viewBox="0 0 160 160" aria-hidden="true">
                <circle class="irg-splash__track" cx="80" cy="80" r="74" />
                <circle class="irg-splash__arc" cx="80" cy="80" r="74" />
                <circle class="irg-splash__dash" cx="80" cy="80" r="64" />
            </svg>
            <div class="irg-splash__orbit" aria-hidden="true"><i></i><i></i><i></i></div>
            <div class="irg-splash__disc">
                <img src="{{ asset('images/iriga/iriga-seal-128.png') }}" alt="" class="irg-splash__seal" width="96" height="96">
            </div>
        </div>

        <p class="irg-splash__eyebrow">City of Iriga · Camarines Sur</p>
        <p class="irg-splash__name">Iriga LGU</p>
        <p class="irg-splash__sub">Administrative Portal</p>

        <div class="irg-splash__bar" aria-hidden="true"><span></span></div>
        <p class="irg-splash__msg">
            <span data-splash-message>{{ $message }}</span>
            <span aria-hidden="true">Preparing Dokyu and Tulong</span>
            <span aria-hidden="true">Syncing 36 barangays</span>
            <span aria-hidden="true">Getting Sakuna ready</span>
        </p>
    </div>
    <div class="irg-splash__stripe" aria-hidden="true"></div>
</div>
<div class="irg-topbar" aria-hidden="true"><span></span></div>
