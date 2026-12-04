@props(['title' => 'Dashboard', 'active' => 'dashboard'])
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} — Iriga LGU Administrative Portal</title>
    <link rel="icon" href="{{ asset('images/iriga/iriga-seal-64.png') }}">
    {{-- Loading screen: after the first page of a session, only the thin top bar (x-ui.loading-screen). --}}
    <script src="{{ asset('js/loading-boot.js') }}"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased">
    {{-- First on the page: a keyboard or screen-reader user jumps past the navigation (WCAG 2.4.1, 2026-10-17). --}}
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[200] focus:rounded-xl focus:bg-white focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-brand-700 focus:shadow-lg focus:outline-none focus:ring-4 focus:ring-brand-200">Skip to content</a>
    <x-ui.loading-screen />
    {{-- Iriga design (2026-12-02): a white sidebar the full height of the
         window, and beside it a white top bar over the neutral canvas where
         the page scrolls. The full-height shell stays (pop-ups and the Dokyu
         print path depend on it). --}}
    <div class="flex h-[calc(100vh/var(--irg-zoom))] overflow-hidden canvas-washed" x-data="{ collapsed: false, mobileOpen: false }">
        <x-admin.sidebar :active="$active" />
        <x-admin.my-profile />

        <div class="flex-1 flex flex-col min-w-0">
            <x-admin.topbar :title="$title" />

            <main id="main-content" tabindex="-1" class="focus:outline-none flex-1 overflow-y-auto scrollbar-thin px-4 pt-5 pb-8 sm:px-6 lg:px-8 lg:pt-6 lg:pb-10">
                {{-- TAB 08: no session -> the portal shows nothing but a way in.
                     Gated here, once, rather than in each of the admin pages. --}}
                <div x-show="!$store.session.account" x-cloak>
                    <x-admin.sign-in-required />
                </div>

                <div x-show="$store.session.account" x-cloak>
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    <x-ui.toast-container />
</body>
</html>
