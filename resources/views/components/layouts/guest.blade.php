@props(['title' => 'Welcome', 'image' => 'castilla-town-hall-front.jpg', 'fullscreen' => false, 'langSwitch' => true, 'bare' => false, 'intro' => false])
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} — Castilla LGU Administrative Portal</title>
    <link rel="icon" href="{{ asset('images/castilla/castilla-seal-64.png') }}">
    <script src="{{ asset('js/loading-boot.js') }}"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased {{ $fullscreen ? 'overflow-hidden' : '' }}">
    {{-- First on the page: a keyboard or screen-reader user jumps past the navigation (WCAG 2.4.1, 2026-10-17). --}}
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[200] focus:rounded-xl focus:bg-white focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-brand-700 focus:shadow-lg focus:outline-none focus:ring-4 focus:ring-brand-200"><span x-text="$store.lang.current === 'en' ? 'Skip to content' : 'Lumaktaw sa nilalaman'">Lumaktaw sa nilalaman</span></a>
    {{-- With `intro` (sign-in): plays first when the portal opens, then shows the form;
         otherwise hidden. Either way the sign-in raises it on success, before the dashboard. --}}
    @if ($intro)
        <x-ui.loading-screen intro message="Opening the portal" />
    @else
        <x-ui.loading-screen idle message="Signing you in" />
    @endif
    <div class="{{ $fullscreen ? 'h-screen overflow-hidden' : 'min-h-screen' }} flex">
        {{-- Castilla design (2026-12-02; photo 2026-12-03): the front of the town
             hall by day, kept clear in the middle so its sign reads; a dark shade
             at the top behind the seal and name, a deep red one at the bottom
             behind the tagline; the seal's colours as a rule along the bottom. --}}
        <div class="hidden lg:flex lg:w-[48%] relative overflow-hidden shrink-0 bg-[#2a070d]">
            {{-- HD (2026-12-03): the town hall photo was upscaled 4x (Real-ESRGAN) to
                 1920x2560, with 1440 and 960 wide copies beside it; the browser takes
                 the one that is sharp for the panel's size and the screen's density
                 (and the smallest on a phone, where the panel is hidden). --}}
            @php
                $photoBase = pathinfo($image, PATHINFO_FILENAME);
                $photoSet = collect([960, 1440])
                    ->filter(fn ($w) => is_file(public_path("images/castilla/{$photoBase}-{$w}.jpg")))
                    ->map(fn ($w) => asset("images/castilla/{$photoBase}-{$w}.jpg")." {$w}w");
                $photoSrcset = $photoSet->isEmpty() ? null : $photoSet->push(asset('images/castilla/'.$image).' 1920w')->implode(', ');
            @endphp
            <img
                src="{{ asset('images/castilla/' . $image) }}"
                @if ($photoSrcset) srcset="{{ $photoSrcset }}" sizes="(min-width: 1024px) 48vw, 1px" @endif
                alt="Castilla Town Hall"
                decoding="async"
                fetchpriority="high"
                class="absolute inset-0 w-full h-full object-cover object-[center_35%]"
            >
            <div class="absolute inset-x-0 top-0 h-48 bg-gradient-to-b from-black/60 to-transparent" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#2a070d] from-0% via-[#5c111d]/85 via-28% to-transparent to-52%" aria-hidden="true"></div>
            <div class="absolute inset-x-0 bottom-0 h-1.5 seal-stripe" aria-hidden="true"></div>

            <div class="relative z-10 flex flex-col justify-between p-12 text-white w-full">
                <div class="flex items-center justify-between animate-fade-up">
                    <div class="flex items-center gap-3.5">
                        <img src="{{ asset('images/castilla/castilla-seal-128.png') }}" class="w-14 h-14 rounded-full bg-white/95 p-[3px] shadow-[0_4px_14px_rgb(0_0_0/.35)]" alt="Municipal Seal">
                        <div>
                            <p class="font-extrabold text-[17px] leading-tight">Municipality of Castilla</p>
                            <p class="text-[13px] text-white/70">Province of Sorsogon</p>
                        </div>
                    </div>
                </div>

                {{-- The tagline and chips sit together at the bottom, so the town
                     hall's seal and sign stay clear in the middle of the photo. --}}
                <div class="space-y-7">
                <div class="animate-fade-up" style="animation-delay: 100ms">
                    <p class="text-[12px] font-bold uppercase tracking-[.14em] text-gold-300">LGU Administrative Portal</p>
                    <p class="mt-3 text-[30px] font-extrabold leading-[1.15] tracking-[-.02em] max-w-lg [text-shadow:0_2px_16px_rgb(0_0_0/.45)]">Every service, record and response of Castilla, in one place.</p>
                    <p class="text-white/80 text-[15px] mt-3 max-w-md leading-relaxed">Documents, assistance, constituents, disaster response and the municipality's news, for the people who serve its 34 barangays.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2 text-[12px] font-semibold text-white/80 animate-fade-up" style="animation-delay: 200ms">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 border border-white/15 px-3 py-1.5"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-gold-300"></i>34 Barangays</span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 border border-white/15 px-3 py-1.5"><i data-lucide="landmark" class="w-3.5 h-3.5 text-gold-300"></i>Sorsogon, Bicol Region</span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 border border-white/15 px-3 py-1.5"><i data-lucide="shield-check" class="w-3.5 h-3.5 text-gold-300"></i>Authorized personnel only</span>
                </div>
                </div>
            </div>
        </div>

        {{-- bare (sign-in): the content sits directly on a white panel that fills the space; on a phone it is the whole screen.
             Otherwise (/verify, not found): a white card over the neutral canvas. --}}
        {{-- With the language switch, the top padding clears it (top-4/6 + its 44px height) so the content never slides under it. --}}
        <div class="relative flex-1 flex items-center justify-center {{ $bare ? 'px-6 py-16 sm:px-12 lg:px-16 bg-white' : 'p-5 sm:p-8 canvas-washed' }} {{ $langSwitch ? 'pt-20 sm:pt-24' : '' }} {{ $fullscreen ? 'h-full overflow-hidden' : '' }}">
            @if ($bare)
                <div class="absolute inset-x-0 top-0 h-1.5 seal-stripe lg:hidden" aria-hidden="true"></div>
            @endif

            @if ($langSwitch)
                {{-- Choose the language before signing in (live test 2026-10-07,
                     UX-6): the only switch used to be in Settings, after sign-in. --}}
                <div class="absolute top-4 right-4 sm:top-6 sm:right-6 z-10 inline-flex p-1 rounded-2xl surface-pressed-sm text-[13px] font-semibold" role="group" aria-label="Wika / Language">
                    <button type="button" @click="$store.lang.set('fil')" :aria-pressed="$store.lang.current !== 'en'"
                        :class="$store.lang.current !== 'en' ? 'bg-white/85 text-brand-600 font-bold shadow-[0_1px_2px_rgb(31_36_48/.08)]' : 'text-ink-muted hover:text-ink'" class="px-3.5 py-2 rounded-xl transition-all duration-200">Filipino</button>
                    <button type="button" @click="$store.lang.set('en')" :aria-pressed="$store.lang.current === 'en'"
                        :class="$store.lang.current === 'en' ? 'bg-white/85 text-brand-600 font-bold shadow-[0_1px_2px_rgb(31_36_48/.08)]' : 'text-ink-muted hover:text-ink'" class="px-3.5 py-2 rounded-xl transition-all duration-200">English</button>
                </div>
            @endif
            <main id="main-content" tabindex="-1" class="focus:outline-none w-full animate-fade-up {{ $bare ? 'max-w-[400px]' : 'max-w-md surface-glass rounded-[16px] shadow-[0_18px_50px_-20px_rgb(20_20_40/.25)] p-7 sm:p-9' }} {{ $fullscreen ? 'max-h-full overflow-y-auto scrollbar-thin' : '' }}">
                {{ $slot }}
            </main>
            @isset($footer)
                <div class="absolute inset-x-0 bottom-0 px-6 sm:px-12 lg:px-16 py-5 text-[12px] text-ink-muted">{{ $footer }}</div>
            @endisset
        </div>
    </div>

    <x-ui.toast-container />
</body>
</html>
