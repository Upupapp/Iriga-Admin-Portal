@props(['message' => 'Loading your workspace', 'idle' => false, 'intro' => false])
{{-- Loading screen (owner, 2026-12-03; richer the same day: "too plain").

     The full splash covers the page the first time the portal opens in a
     browser session (and right after signing in): Castilla crimson with a red
     and a gold glow drifting behind, the town hall sketch faint along the
     bottom; the seal on a glowing white disc inside a turning gold ring and a
     dashed ring turning the other way, three dots in the seal's colours
     circling it; the municipality, the portal's name, a shimmering gold bar
     and status lines that take turns; the seal stripe sliding along the
     bottom. resources/js/app.js lifts it once Alpine has drawn the page (no
     sooner than about a second) and remembers that the session has booted;
     after that, moving between screens shows only the thin bar along the top
     (.cst-topbar).

     Plain markup and CSS, so it paints and moves before any script runs; a
     CSS failsafe hides it after 8 seconds even if no script ever does. `idle`
     renders it hidden, for a page that raises it itself (sign-in, on success).
     `intro` (the sign-in page, owner 2026-12-03): it plays when the portal
     opens, before the sign-in form shows, once per browser session.
     Hidden when printing; still with reduced motion. --}}
<div id="cst-splash" @class(['cst-splash', 'is-idle' => $idle, 'is-intro' => $intro]) role="status" aria-live="polite">
    <div class="cst-splash__glow cst-splash__glow--gold" aria-hidden="true"></div>
    <div class="cst-splash__glow cst-splash__glow--red" aria-hidden="true"></div>
    <img src="{{ asset('images/castilla/castilla-hall-sketch.png') }}" alt="" class="cst-splash__sketch" aria-hidden="true">

    <div class="cst-splash__inner">
        <div class="cst-splash__mark">
            <svg class="cst-splash__ring" viewBox="0 0 160 160" aria-hidden="true">
                <circle class="cst-splash__track" cx="80" cy="80" r="74" />
                <circle class="cst-splash__arc" cx="80" cy="80" r="74" />
                <circle class="cst-splash__dash" cx="80" cy="80" r="64" />
            </svg>
            <div class="cst-splash__orbit" aria-hidden="true"><i></i><i></i><i></i></div>
            <div class="cst-splash__disc">
                <img src="{{ asset('images/castilla/castilla-seal-128.png') }}" alt="" class="cst-splash__seal" width="96" height="96">
            </div>
        </div>

        <p class="cst-splash__eyebrow">Municipality of Castilla · Sorsogon</p>
        <p class="cst-splash__name">Castilla LGU</p>
        <p class="cst-splash__sub">Administrative Portal</p>

        <div class="cst-splash__bar" aria-hidden="true"><span></span></div>
        <p class="cst-splash__msg">
            <span data-splash-message>{{ $message }}</span>
            <span aria-hidden="true">Preparing Dokyu and Tulong</span>
            <span aria-hidden="true">Syncing 34 barangays</span>
            <span aria-hidden="true">Getting Sakuna ready</span>
        </p>
    </div>
    <div class="cst-splash__stripe" aria-hidden="true"></div>
</div>
<div class="cst-topbar" aria-hidden="true"><span></span></div>
