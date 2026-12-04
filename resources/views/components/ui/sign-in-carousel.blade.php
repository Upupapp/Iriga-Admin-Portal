{{--
    The sign-in panel's carousel (owner's pick, 2026-12-05: option B, "portal
    highlights"): the city's five photos, each with a line on what the portal
    does. A slide runs 7 s: its dot fills while it runs, and the fill ending
    moves on. It waits for the opening screen to lift; hovering or focusing the
    panel, or the pause button, holds it (WCAG 2.2.2); with reduced motion it
    never moves by itself. Shown from lg up, beside the sign-in form.
--}}
@php
    $slides = [
        ['photo' => 'mt-iriga', 'place' => 'Mt. Iriga', 'pos' => 'center 45%',
            'eyebrow' => 'LGU Administrative Portal', 'title' => 'Every service, record and response of Iriga, in one place.',
            'body' => "Documents, assistance, constituents, disaster response and the city's news, for the people who serve its 36 barangays."],
        ['photo' => 'plaza-city-hall', 'place' => 'Plaza Rizal and the City Hall', 'pos' => 'center 40%',
            'eyebrow' => 'Dokyu · Document requests', 'title' => 'Documents requested online, released from City Hall.',
            'body' => 'Every certificate moves from submitted to released, with each check on record.'],
        ['photo' => 'church', 'place' => 'San Antonio de Padua Church', 'pos' => 'center 35%',
            'eyebrow' => 'Tulong · Assistance', 'title' => 'Assistance that reaches the family who asked.',
            'body' => 'Each case screened, assessed and released, step by step, by the CSWDO.'],
        ['photo' => 'rice-fields', 'place' => 'The rice fields below Mt. Iriga', 'pos' => 'center 55%',
            'eyebrow' => 'Constituents · Registry', 'title' => 'One registry for all 36 barangays.',
            'body' => 'Households, families and residents, profiled and kept up to date.'],
        ['photo' => 'grotto', 'place' => 'The Grotto', 'pos' => 'center 45%',
            'eyebrow' => 'Sakuna · Disaster response', 'title' => 'Ready before the storm.',
            'body' => 'Alerts, evacuation centres, relief and reports for the CDRRMO.'],
    ];
    $n = count($slides);
    // Upright crops (photo-*-portrait.jpg, and a 960 wide copy) fit the tall panel sharply.
    $src = fn ($p) => asset("images/iriga/photo-{$p}-portrait.jpg");
    $srcset = fn ($p) => collect(["photo-{$p}-portrait-960.jpg", "photo-{$p}-portrait.jpg"])
        ->map(fn ($f) => asset("images/iriga/{$f}").' '.(@getimagesize(public_path("images/iriga/{$f}"))[0] ?? 960).'w')
        ->implode(', ');
@endphp
<section
    x-data="{
        i: 0, n: {{ $n }}, hold: false, paused: false,
        waiting: !!document.querySelector('#irg-splash.is-intro:not(.is-done)'),
        still: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
        places: {{ Js::from(array_column($slides, 'place')) }},
        init() {
            const go = () => { this.waiting = false };
            window.addEventListener('irg:splash-done', go, { once: true });
            setTimeout(go, 6000);
        },
        go(k) { this.i = (k + this.n) % this.n },
        get running() { return !this.still && !this.paused && !this.hold && !this.waiting },
        ended(k) { if (this.i === k && this.running) this.go(k + 1) },
    }"
    @mouseenter="hold = true" @mouseleave="hold = false" @focusin="hold = true" @focusout="hold = false"
    aria-roledescription="carousel" aria-label="The Iriga LGU Administrative Portal"
    class="sic absolute inset-0 isolate overflow-hidden text-white">

    {{-- The photos, stacked: the one on show fades in over the last. The first
         is on from the server, so it shows before Alpine starts; the object
         form of :class is what takes `is-on` off it again. --}}
    @foreach ($slides as $k => $s)
        <img src="{{ $src($s['photo']) }}" srcset="{{ $srcset($s['photo']) }}" sizes="(min-width: 1024px) 48vw, 1px" alt=""
            @if ($k === 0) fetchpriority="high" @else loading="lazy" @endif decoding="async"
            @class(['sic-photo', 'is-on' => $k === 0]) :class="{ 'is-on': i === {{ $k }} }" style="object-position: {{ $s['pos'] }}">
    @endforeach
    <div class="absolute inset-x-0 top-0 h-48 bg-gradient-to-b from-black/60 to-transparent" aria-hidden="true"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-[#000c2e] from-0% via-[#001a5c]/85 via-28% to-transparent to-55%" aria-hidden="true"></div>
    <div class="absolute inset-x-0 bottom-0 h-1.5 seal-stripe" aria-hidden="true"></div>

    <div class="relative z-10 flex flex-col justify-between h-full p-12">
        <div class="flex items-center gap-3.5 animate-fade-up">
            <img src="{{ asset('images/iriga/iriga-seal-128.png') }}" class="w-14 h-14 rounded-full bg-white/95 p-[3px] shadow-[0_4px_14px_rgb(0_0_0/.35)]" alt="City Seal">
            <div>
                <p class="font-extrabold text-[17px] leading-tight">City of Iriga</p>
                <p class="text-[13px] text-white/70">Province of Camarines Sur</p>
            </div>
        </div>

        <div class="space-y-6 animate-fade-up" style="animation-delay: 100ms">
            {{-- The words change with the photo. --}}
            <div class="relative min-h-[178px]">
                @foreach ($slides as $k => $s)
                    <div @class(['sic-copy', 'is-on' => $k === 0]) :class="{ 'is-on': i === {{ $k }} }" :aria-hidden="i !== {{ $k }}"
                        role="group" aria-roledescription="slide" aria-label="{{ $k + 1 }} of {{ $n }}">
                        <p class="text-[12px] font-bold uppercase tracking-[.14em] text-gold-300">{{ $s['eyebrow'] }}</p>
                        <p class="mt-3 text-[30px] font-extrabold leading-[1.15] tracking-[-.02em] max-w-lg [text-shadow:0_2px_16px_rgb(0_0_0/.45)]">{{ $s['title'] }}</p>
                        <p class="text-white/80 text-[15px] mt-3 max-w-md leading-relaxed">{{ $s['body'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center gap-1.5">
                    @foreach ($slides as $k => $s)
                        <button type="button" @click="go({{ $k }})" @class(['sic-dot', 'is-on' => $k === 0]) :class="{ 'is-on': i === {{ $k }} }"
                            :aria-current="i === {{ $k }}" aria-label="Slide {{ $k + 1 }} of {{ $n }}: {{ $s['eyebrow'] }}">
                            <span class="sic-fill" :class="{ 'is-run': i === {{ $k }}, 'is-held': !running }" @animationend="ended({{ $k }})"></span>
                        </button>
                    @endforeach
                </div>
                <p class="flex-1 min-w-0 truncate text-[12px] text-white/65">
                    <i data-lucide="map-pin" class="inline w-3 h-3 -mt-0.5 mr-1 text-gold-300"></i><span x-text="places[i]">{{ $slides[0]['place'] }}</span>
                </p>
                <button type="button" @click="go(i - 1)" class="sic-round" aria-label="Previous slide"><i data-lucide="chevron-left" class="w-4 h-4"></i></button>
                <button type="button" @click="go(i + 1)" class="sic-round" aria-label="Next slide"><i data-lucide="chevron-right" class="w-4 h-4"></i></button>
                <button type="button" @click="paused = !paused" class="sic-round" :aria-label="paused ? 'Play the slides' : 'Pause the slides'" :aria-pressed="paused" x-show="!still">
                    <i data-lucide="pause" class="w-4 h-4" x-show="!paused"></i><i data-lucide="play" class="w-4 h-4" x-show="paused" x-cloak></i>
                </button>
            </div>
        </div>
    </div>
</section>
