@props(['active' => 'dashboard'])

<div
    x-show="mobileOpen"
    x-transition.opacity
    x-cloak
    @click="mobileOpen = false"
    class="fixed inset-0 bg-navy-950/50 z-40 lg:hidden"
    role="button"
    tabindex="0"
    @keydown.enter.prevent="mobileOpen = false"
    @keydown.space.prevent="mobileOpen = false"></div>

{{-- Castilla design (2026-12-02): a white sidebar the full height of the
     window, the seal's three colours as a rule along its top, navigation in
     named groups with a red rail on the open page, and the signed-in account
     at the foot. The phone drawer slides over the page. --}}
@php
    // The Dokyu and Tulong badges count what each page's "Needs Action" card
    // counts, from the same lists.
    $needsAction = [
        'dokyu' => (require base_path('resources/data/admin/document-requests.php'))['actionStatuses'],
        'tulong' => (require base_path('resources/data/admin/assistance-requests.php'))['actionStatuses'],
    ];
    $group = 'block px-3 pt-3 pb-1 text-[10.5px] font-bold uppercase tracking-[.1em] text-sidebar-label';
@endphp
<aside
    x-init="$store.queueCounts.load('admin', @js($needsAction))"
    class="fixed lg:static inset-y-0 left-0 z-50 flex flex-col sidebar-glass h-full shrink-0 w-[264px] transition-[transform,width] duration-[260ms] ease-standard -translate-x-full lg:translate-x-0"
    :class="[collapsed ? 'lg:w-[78px]' : 'lg:w-[264px]', mobileOpen ? 'translate-x-0 shadow-float' : '-translate-x-full']"
>
    <div class="seal-stripe h-1 shrink-0" aria-hidden="true"></div>

    <div class="flex items-center gap-3 px-4 pt-4 pb-3 shrink-0" :class="collapsed && 'lg:justify-center lg:px-0'">
        <img
            src="{{ asset('images/castilla/castilla-seal-128.png') }}"
            alt="Municipality of Castilla Seal"
            class="w-11 h-11 rounded-full object-contain shrink-0 drop-shadow-[0_2px_4px_rgb(134_22_39/.25)]"
        >
        <div x-show="!collapsed" x-transition.opacity.duration.150ms class="min-w-0">
            <p class="text-[17px] font-extrabold leading-tight tracking-[-.01em] text-ink truncate" data-brand-name>Castilla LGU</p>
            <p class="text-[11px] font-bold uppercase tracking-[.09em] text-brand-700 truncate">Administrative Portal</p>
        </div>
        <button aria-label="Close" @click="mobileOpen = false" class="ml-auto lg:hidden w-9 h-9 rounded-[10px] grid place-items-center text-ink-muted hover:bg-well hover:text-ink">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
    </div>

    <nav class="flex-1 overflow-y-auto scrollbar-thin px-3 pb-3 space-y-[2px]" aria-label="Main">
        <span class="{{ $group }}" x-show="!collapsed">Overview</span>
        <x-ui.nav-item dense :href="route('admin.dashboard')" icon="layout-dashboard" label="Dashboard" :active="$active === 'dashboard'" />

        <span class="{{ $group }}" x-show="!collapsed && ($store.session.can('dokyu') || $store.session.can('tulong') || $store.session.can('payments') || $store.session.canPerm('appt_bookings', 'view') || $store.session.canPerm('appt_schedules', 'view'))" x-cloak>Services</span>
        <div x-show="collapsed" class="mx-3 my-2 border-t border-line" aria-hidden="true"></div>
        <x-ui.nav-item dense :href="route('admin.document-requests')" icon="file-text" label="Dokyu" badgeBind="$store.queueCounts.dokyu" badgeTitle="$store.queueCounts.needsAction($store.queueCounts.dokyu)" :active="$active === 'document-requests'" moduleKey="dokyu" />
        <x-ui.nav-item dense :href="route('admin.assistance-requests')" icon="hand-heart" label="Tulong" badgeBind="$store.queueCounts.tulong" badgeTitle="$store.queueCounts.needsAction($store.queueCounts.tulong)" :active="$active === 'assistance-requests'" moduleKey="tulong" />
        {{-- Its own entry, for whoever runs bookings or schedules. --}}
        <x-ui.nav-item dense :href="route('admin.appointments')" icon="calendar-clock" label="Appointments" :active="$active === 'appointments'"
            showIf="$store.session.canPerm('appt_bookings', 'view') || $store.session.canPerm('appt_schedules', 'view')" />
        <x-ui.nav-item dense :href="route('admin.payments')" icon="receipt" label="Payments" :active="$active === 'payments'" moduleKey="payments" />

        <span class="{{ $group }}" x-show="!collapsed && ($store.session.can('constituents') || $store.session.can('papeles'))" x-cloak>Records</span>
        <div x-show="collapsed" class="mx-3 my-2 border-t border-line" aria-hidden="true"></div>
        <x-ui.nav-item dense :href="route('admin.constituents')" icon="users" label="Constituents" :active="$active === 'constituents'" moduleKey="constituents" />
        <x-ui.nav-item dense :href="route('admin.papeles')" icon="folder-open" label="Papeles" :active="$active === 'papeles'" moduleKey="papeles" />

        <span class="{{ $group }}" x-show="!collapsed && ($store.session.can('sakuna') || ($store.session.can('communications') && ['comm_news','comm_banners','comm_events','comm_directory'].some((s) => $store.session.canPerm(s, 'view'))))" x-cloak>Operations</span>
        <div x-show="collapsed" class="mx-3 my-2 border-t border-line" aria-hidden="true"></div>
        <x-ui.nav-item dense :href="route('admin.sakuna')" icon="shield-alert" label="Sakuna" :active="$active === 'sakuna'" moduleKey="sakuna" />
        {{-- One entry: the Blotter is a tab of Balita (the directory is
             Settings > Direktoryo). Shown to a role holding any of Balita's tabs. --}}
        <x-ui.nav-item dense :href="route('admin.communications')" icon="megaphone" label="Balita" :active="$active === 'communications'"
            showIf="$store.session.can('communications') && ['comm_news','comm_banners','comm_events','comm_directory'].some((s) => $store.session.canPerm(s, 'view'))" />

        <span class="{{ $group }}" x-show="!collapsed">Administration</span>
        <div x-show="collapsed" class="mx-3 my-2 border-t border-line" aria-hidden="true"></div>
        <x-ui.nav-item dense :href="route('admin.reports')" icon="file-chart-column" label="Reports & Analytics" :active="$active === 'reports'" moduleKey="reports" />
        <x-ui.nav-item dense :href="route('admin.users')" icon="user-cog" label="User Management" :active="$active === 'users'" moduleKey="user_management" />
        <x-ui.nav-item dense :href="route('admin.internal-forms')" icon="clipboard-list" label="Internal Forms" :active="$active === 'internal-forms'" />
        {{-- Settings, with its Feedback and Audit Logs tabs, is in the
             account menu at the top right. --}}
    </nav>

    <div class="px-3 py-3 border-t border-line shrink-0 hidden lg:block">
        {{-- No account card here (owner, 2026-12-02): the name, role and scope are
             in the top bar's account menu. --}}
        <button
            @click="collapsed = !collapsed"
            class="w-full h-10 hidden lg:flex items-center justify-center gap-2 rounded-[10px] text-[13px] font-semibold text-ink-muted hover:text-ink hover:bg-well transition-colors"
        >
            <i data-lucide="panel-left-close" class="w-4 h-4 transition-transform duration-[160ms] ease-standard" :class="collapsed && 'rotate-180'"></i>
            <span x-show="!collapsed">Collapse</span>
        </button>
    </div>
</aside>
