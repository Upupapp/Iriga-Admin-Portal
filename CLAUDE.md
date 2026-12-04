# Iriga Admin Portal — Project Constitution

This repository is the **Administrative Portal only** for the City of
Iriga, Camarines Sur. It was duplicated on 2026-12-04 from the Castilla Admin
Portal (`Upupapp/Castilla-Admin-Portal`, commit 107abc0), itself built from the
Esperanza portal, and renamed for Iriga the same day: the same flows, KPI cards
and chart types, with Iriga's own name, seal, colours and data (a city of 36
barangays, `config/iriga.php`). Nothing should read as Castilla or Esperanza;
a leftover Castilla or Esperanza name, place or colour is a defect. Iriga is a
**city**, so offices are City offices (CDRRMO, CSWDO, City Treasurer's Office,
Sangguniang Panlungsod). The national PSA forms keep their own name, "Municipal
Form No.".

## Visual identity (Iriga)

Taken from the City of Iriga's seal and its orange-and-blue identity:

- **Iriga blue** `--color-brand-600` `#0050c8` (700 `#003ca8`, 50 `#f2f7ff`)
  for primary buttons, active navigation, links and the hero banner.
- **Iriga orange** `--color-gold-500` `#fc7800` (the variables keep the name
  gold-*) for accents: the hero's rule, the scope pill, eyebrow text on dark,
  the second band of the stripe, the second chart series.
- **Charcoal** `--color-navy-*` (now neutral, 900 `#1f2430`) and neutral greys
  for ink, lines and surfaces; the page canvas is `#f4f5f7`.
- The **stripe** (blue, then orange: `.seal-stripe`) tops the sidebar and the
  sign-in panel.
- **Gothic A1** (bundled in `resources/fonts/gothic-a1/`, no Google Fonts) for
  all text.
- Flat white surfaces with a 1px `--color-line` border (`.surface-glass`),
  radii of 10 to 16px, neutral shadows. No glass blur.
- KPI cards (`x-ui.stat-card`, owner's pick 2026-12-05: "F2") go from white
  into a clear tint of their tone, with the label at the top and the number at
  the bottom in the tone's deep colour, and a translucent picture of what is
  counted (`x-ui.kpi-art`: people, a document, papers, a ring, a box, a
  calendar) in the corner (`.kpi`, `.kpi-{tone}`). No note line under the
  number: `sublabel` is accepted but not shown.
- Chart series use `CLAY_PALETTE` in `resources/js/app.js`, led by blue,
  orange and charcoal.
- **Banners** (owner's pick, 2026-12-04: option N): one of the city's photos
  as an Iriga-blue duotone, a navy shade from the left for the white text, an
  orange glow (a gradient, never a shape) from the bottom-right corner and
  faded white dots in the top-right corner, all drawn by `x-ui.iriga-motif`.
  The dashboard greeting is `.hero-banner` (Mt. Iriga, no seal card: the owner
  removed it); every dark header (Papeles, the record windows, the invoice and
  receipt, the submitted application, the directory cards, the Sakuna header)
  is `.banner-dark`. A new banner or header uses these, never a gradient or
  shape of its own.
- **Photos** (the owner's, 2026-12-04): Mt. Iriga, the rice fields below it,
  Plaza Rizal and the City Hall, San Antonio de Padua Church and the Grotto, in
  `public/images/iriga/`: `photo-*.jpg` (natural, 1280 px: posts, events,
  site content, empty states), `banner-*.jpg` (the blue duotones) and
  `photo-*-portrait*.jpg` (upright crops for the sign-in panel). The opening
  screen (`x-ui.loading-screen`, owner's pick 2026-12-05: option H) is in the
  city's own IRIGA @58 banner style: white, Mt. Iriga faint in grey, blue and
  orange swooshes from two corners, halftone dots, a bold orange IRIGA beside
  the seal; it runs 4 seconds, on every load of the sign-in page and on any
  reload (moving between screens shows only the thin top bar); `x-ui.empty-state` shows a small framed photo (`photo`
  prop, `auto` by title, `none` for the plain icon). The sign-in panel is a
  carousel (owner's pick, 2026-12-05: option B, `x-ui.sign-in-carousel`): the
  five photos, each with a line on what the portal does (Dokyu, Tulong,
  Constituents, Sakuna), 7 s a slide, with dots, arrows and a pause button;
  it waits for the opening screen and holds on hover or focus. They look like Wikimedia
  Commons photos: credit the photographers before the portal goes public.
- Seal: `public/images/iriga/` (the City of Iriga seal at 64, 128 and 512 px).
- **Page scale** (owner, 2026-12-05: "it was at 80%"): from 1024px wide the
  whole portal is drawn at 80% (`html { zoom }` in `resources/css/app.css`),
  as the browser draws it at 80% zoom; phones, tablets and print stay at 100%,
  and a PDF capture draws at 100%. Viewport units are zoomed too, so a height
  in vh is written `calc(Nvh/var(--irg-zoom))` (never `h-screen`), and script
  that turns `getBoundingClientRect()` or pointer coordinates into CSS lengths
  divides them by `pageZoom()` (`resources/js/page-zoom.js`; `irigaZoom()` in
  inline Alpine).

Keep new screens inside this system. Settings › Branding can still swap the
brand colour at runtime; `Iriga Blue` is the default.

There is **no citizen portal** and no public website in this repo. The only
non-admin page kept is `/verify`, the public check that an issued document's
QR code opens.

There is no backend yet. With `VITE_DEMO_MODE=true` (the default, in `.env`
and `netlify.toml`) every API call is answered in the browser by
`resources/js/api/demo/` (one module per area, sample data kept in
localStorage), so every screen is clickable with no server. A future backend is
a separate repository; this repo talks to it only over HTTP via
`VITE_API_BASE_URL`.

## Hard rule: frontend only

Never generate: Controllers (beyond a bare `Route::view`/closure to return a
Blade view), Models, Migrations, Seeders, APIs, business logic, DB queries,
auth logic, authorization logic, or middleware.

Use realistic mock data and frontend-only interactions. Build everything so
it is *backend-ready* in shape (predictable prop/data structures, clear
seams) but contains no real backend code.

## Tech stack

- Laravel 12 (routes/views only, per the rule above)
- Blade templates + Blade components
- TailwindCSS
- Alpine.js
- Lucide icons
- Chart.js or ApexCharts for charts
- Vite

## Design philosophy — non-negotiable

Every screen must feel like a premium SaaS product adapted for government:
modern, minimal, elegant, professional, fast, citizen-centered,
enterprise-grade, accessible, clean, trustworthy. No static-looking pages,
no Bootstrap-like layouts, no clutter, no outdated gov-UI look.

Default to including (don't wait to be asked):
smooth page transitions, micro-interactions, hover/active states, skeleton
loaders, shimmer effects, animated charts, beautiful empty states, animated
notifications, smooth dropdowns/sidebars/modals, progress indicators,
floating action buttons where appropriate, soft shadows, generous/premium
spacing, sparing gradients, responsive transitions, smooth scrolling. Every
interaction gets immediate visual feedback.

## Standard workflows

- **Document Requests (Dokyu)**: Citizen (Select Service → Fill Form → Submit) → Admin (Submitted → Under Verification → Approved → Mark to Release → Released), with a correction branch (Under Verification → Under Review → Resubmitted → back into verification) and a terminal Rejected outcome — see PROCESS_TAB_FLOW.txt PART 1 for the full transition rules.
- **Citizen Assistance (Tulong)**: its own case-management lifecycle (Submitted → Initial Screening → Assessment → For Approval → Assistance Processing → Ready for Release → Completed), with Needs Requirements / Returned for Reassessment side states and terminal Rejected/Cancelled outcomes — see PROCESS_TAB_FLOW.txt PART 2 for the full transition rules.
- **Announcements**: Draft → Review → Publish → Archive

## Universal status system

Reuse exactly these names everywhere — never invent new ones. `x-ui.badge`
renders all nineteen, and they fall on **three separate axes**. Do not mix them.

**1. Request lifecycle (15).** The state of a Dokyu or Tulong request:

Draft, Submitted, Pending Review, Under Verification, Assigned, Processing,
Under Review, Resubmitted, Approved, Rejected, Mark to Release, Released,
Completed, Cancelled, Archived.

Documented exception: Tulong (citizen assistance requests) deliberately runs
its own extended, case-management-specific status vocabulary instead of this
list — see PROCESS_TAB_FLOW.txt PART 2 for the full lifecycle and rationale.
Dokyu and all other services still follow the list above unchanged.

**2. Account access tier (2).** The state of an ACCOUNT — never of a request,
and never of a record:

Verified, Unverified.

This is the tier that gates service access: only a `Verified` account gets full
Dokyu/Tulong access. It is binary on purpose — an account either may transact or
may not.

**3. Record verification ladder (4).** How well a CONSTITUENT RECORD is
evidenced — an individual, family or household. Never an account, never a
request:

Unverified → For Validation → Partially Verified → Verified.

Ruled 2026-08-30 (B-022). Axis 2 previously claimed to cover records as well as
accounts and listed only two values, while the `verification` field in
`config/iriga_constituents.php` carries four:

    Verified 36 · Partially Verified 33 · Unverified 15 · For Validation 3

`Partially Verified` is the second most common value in that file. Neither it
nor `For Validation` was listed or styled, and `x-ui.badge` resolved an unlisted
label to **Draft's** styling — so the label read correctly while the colour said
"inactive". A missing vocabulary entry looked like a styling nit rather than a
data defect. Both are now styled, and an unlisted status gets a distinct neutral
treatment plus a `data-unknown-status` marker instead of impersonating Draft.

**Do not collapse axes 2 and 3.** They share two words and mean different
things: an account is Verified when it may transact; a record is Verified when
its evidence is complete. A record can be `Partially Verified` while its owner's
account is plainly `Unverified`. Collapsing them is the same mistake as
collapsing the tier with the lifecycle, one level down — and it is how the
mobile app ended up degrading `Verified` to `Draft` and locking citizens out of
Dokyu.

### Why these axes exist

Both verification axes were absent from this list until 2026-08-30, and the list
is what every other codebase builds its enum from — none of them can see this
repo's Blade or its fixtures. The omission has already cost two clients:

- the **mobile app** built an enum from the 15, had no `Verified`, silently
  degraded it to `Draft`, and locked verified citizens out of Dokyu;
- the **backend** built `Status::ALL` from the same 15, ended up with no access
  tier at all, and accepted requests from citizens this UI refuses — a client
  stricter than the server, about who may request a government document.

The two axes were then added as one, which was still wrong: a single
Verified/Unverified pair cannot describe both `access_level` on an account and
`verification` on a constituent record, because the record field carries four
values and the account field two. Splitting them into axes 2 and 3 is the
correction, and the paragraph above about not collapsing them is the rule that
came out of it.

**Never set a request's status to `Verified`.** A request that has passed
verification is `Approved`. `Verified` describes either an ACCOUNT (axis 2, may
transact) or a RECORD (axis 3, evidence complete) — never a request.

The ACCOUNT tier gates service access. **It is the server's field to own.** Deriving it in a Blade
view (as `admin/constituents.blade.php` still does) means every client
re-derives it, and two of two got it wrong; read it from the API's
`access_level` once that is wired.

**Now in the contract (verified 2026-08-30, backend `de7b449`).** The backend's
owner ruled B-035 and published both record axes on
`GET /api/v1/admin/residents` and `/admin/households`:

    status         Active | Under Review                                    (axis 3a, activity)
    verification   Unverified | For Validation | Partially Verified | Verified  (axis 3, ladder)

Contract field names, not renamed — the collision with the request lifecycle is
handled by pinning the closed sets on both sides, which is what axis 3 and
`ModuleVocabularyTest` do here.

**Still derived in Blade, and that is not yet a defect to fix.** The fields exist
in the CONTRACT; there is no reachable endpoint for a static export to call
(`VITE_API_BASE_URL` is still a placeholder, and production is flat files on a
CDN). So `admin/constituents.blade.php` continues to derive `access_level`, and
switching it is a one-line change per view — TAB 04 gave each view a single data
seam — the moment an API is actually deployed. It belongs with TAB 06's adoption,
for the same reason: wiring a read to an endpoint that does not answer replaces
working data with a guaranteed failure.

### Module-local vocabularies — ruled 2026-08-30 (B-018)

The three axes above govern **requests, accounts and records**. They are not the
only enumerated values in the platform, and "never invent new ones" was never
meant to forbid a module from having its own vocabulary for its own domain —
read that way it would make a data-quality queue illegal.

The Constituents module has three, measured from
`config/iriga_constituents.php`. They are **closed sets too**: add a value
here before using it, exactly as with the axes above.

| Vocabulary | Values | Used by |
| --- | --- | --- |
| **Record activity** | Active · Under Review | `households[].status`, `families[].status`, `individuals[].status` |
| **Profiling coverage** | Not Started (Re-visit Required) · In Progress · Needs Follow-up · Complete | `barangayCoverage[].status` |
| **Issue triage** | Open · In Review · Resolved | `dataQualityIssues[].status`, `individuals[].incident_reports[].status` |
| **Identity verification** (2026-10-09) | Pending · In Progress · Verified · Failed · Requires Review · Revoked | `identity_status` on a citizen account, `identity.status` from `GET /citizen/verification/id` and `GET /admin/citizens/{accountNo}` (backend `CitizenAccount::IDENTITY_STATUSES`) |
| **Sakuna casualty case** (2026-10-30; injured, 2026-11-14) | Missing · Found safe · Found injured · Found deceased · Injured · Died of injuries · Deceased · Unidentified · Identified · Closed; validation For validation · Validated; category dead · injured · missing · safe | a person on the Casualties tab (`sakuna_incident_persons`) |

**Identity verification is not residency.** It says whether the person is who
their ID says (an automated Didit check of the document, the selfie against the
ID's photo, and the selfie's liveness - or an officer, by hand, with a reason).
Residency is still the account `status` the officer decides. An officer can
revoke a verified identity (with a reason); that drops `access_level` to
Unverified without touching `status`, and only an officer restores it. Its
`Verified` is not axis 2's or axis 3's: render it through its own class map
(`identityPillClass` / `identityPill`), never `x-ui.badge`.

Where the ID and selfie are captured is the server's `capture` (on
`GET /citizen/verification/id`): `hosted` sends the resident to Didit's page
(`POST /citizen/verification/session`, `platform: web`) and, back on
`/citizen/profile?verification=done`, asks the server to read the result
(`.../session/{id}/sync`); `own` keeps the portal's form with the live-camera
selfie. The portal never decides the outcome from the redirect itself.

Nested REQUEST rows are not module-local and do use the lifecycle:
`individuals[].document_requests[].status`, `.assistance_requests[].status` and
`.services[].status` all draw from the 15.

**Two name collisions to know about, because both look like typos and are not:**

- `In Review` (issue triage) is **not** `Under Review` (request lifecycle). One
  is a data-quality ticket being worked; the other is a citizen's request needing
  correction.
- `Under Review` appears in BOTH the request lifecycle and record activity. On
  `individuals[].status` it means the record is being checked — currently one
  resident, RES-2026-031, whose `verification` is `Unverified`. That is
  coherent, but if a client builds one enum for "status" across both it will
  merge two unrelated meanings.

None of these values reaches `x-ui.badge`: every badge call site passes a
literal canonical status, and these render through their own class maps. If one
is ever routed through the badge it will render with the unknown-status
treatment and a `data-unknown-status` marker rather than silently borrowing
Draft's grey — which is the point of that change.

`tests/Feature/StatusVocabularyTest.php` asserts that this list, `x-ui.badge`
and the actual constituent DATA all agree, that axes 2 and 3 keep sharing exactly
`Verified` and `Unverified`, and that every module-local vocabulary above matches
the values actually present in the fixtures — so neither a drift, a well-meaning
merge, nor a quietly invented fourth coverage state can pass unnoticed.

## Component architecture

Always build reusable Blade components — never duplicate UI. Expected
component library: buttons, cards, tables, forms, inputs, status badges,
modals, drawers, sidebars, topbars, breadcrumbs, charts, statistic cards,
notifications, empty states, skeleton loaders, pagination, search.

Before writing new markup: check whether an existing component covers it,
extend existing layouts, follow established naming conventions, keep
folders organized, refactor rather than duplicate.

## Mock data

Always realistic Philippine LGU content: Filipino names, real Iriga,
Camarines Sur barangays (see `config/iriga.php`), realistic announcements/
document requests/citizen data. No Lorem Ipsum unless explicitly requested.

**Official data (the owner's research, 2026-12-04).** These are real, from the
City Government's own directory and the PSA, and are not to be replaced with
sample values:

- the 36 barangays, spelled and ordered as the city writes them (`Sta.`/`Sto.`,
  `Del Rosario (Banao)`), in `config/iriga.php`;
- the Mayor, Vice Mayor, ten councilors, ex-officio members and appointive
  officials (`config/iriga.php` `officials`);
- the 36 Punong Barangays (`config/iriga_barangay_documents.php`);
- each office's phone and email (`OFFICES` in `resources/js/api/demo/modules/admin.js`)
  and the hotlines (CDRRMO, the four hospitals; `config/iriga.php` `hotlines`).

What the city has not published stays **empty (null), never made up**: which
barangays are poblacion, department heads, barangay secretaries, barangay
phone numbers, a local 911, and the PNP and BFP stations' numbers (only
third-party sources so far). The HRMO email is published as `chrmoiriga@gmail`,
which looks cut short, so it is left out until the office confirms it. Emails
are the ones published (mostly Gmail and Yahoo): never assume an
`@iriga.gov.ph` address for an office. The staff accounts in User Management
are the demo's sample sign-ins, not the real office staff.

## Development process for every task

1. Understand the feature.
2. Reuse existing layouts/components before creating new ones.
3. Build modular, scalable code.
4. Add modern interactions by default (see design philosophy above).
5. Make it responsive.
6. Use realistic mock data.
7. Keep visual consistency with what's already built.
8. Keep it structured so backend integration later is straightforward.

Never redesign existing patterns unless the user explicitly instructs it. (The
Castilla redesign of 2026-12-02 and the Iriga renaming of 2026-12-04 were
such instructions; they changed the look, names and data, not the flows,
cards or chart types.)

## Output bar

Every deliverable: production-ready, enterprise-grade, responsive,
accessible, beautiful, modern, premium, interactive, modular, scalable,
backend-ready, frontend-only.

## Administrative Portal structure

Dashboard · Appointments · Document Requests (Dokyu) · Assistance Requests
(Tulong) · Payments · Constituents (registry, profiling, data quality) · Papeles ·
Communications (Balita) · Reports & Analytics · User Management (personnel,
roles, permissions, departments) · Internal Forms · Sakuna · Settings.

Sign-in (`/` and `/admin/login`) is the only entry. Admin accounts are
provisioned internally; there is no registration.

## Language

The Administrative Portal is English-only (owner decision, inherited from
the Esperanza portal). Do not add a language toggle to the admin topbar.


## Demo mode

- `resources/js/api/client.js` swaps axios's adapter for
  `resources/js/api/demo/index.js` when `VITE_DEMO_MODE=true`.
- `resources/js/api/demo/fixtures.json` is generated from `config/iriga*.php`
  and `resources/data/admin/*.php`: after editing those, run
  `php scripts/demo-fixtures.php`, then `npm run build`.
- An API path the demo does not model answers a GET with an empty list and logs
  `[demo api] not modelled` at console.debug (Verbose) level. A new screen that
  reads a new endpoint needs a handler in the matching `modules/*.js`.
- `config/iriga.php` carries the city's profile: the officials and hotlines
  are official (see Mock data), the barangay populations and map points are
  sample values.
- Sample volumes (owner, 2026-12-05: "add data ... to visualize the system
  clearly"): about 120 households and 340 residents, 190 Dokyu requests and
  135 Tulong cases over the year (closed ones mostly in the last six months,
  `closedAge` in `core.js`), a year of closed Sakuna incidents and Balita
  posts. Storage prefix `iriga_demo_v4:`: bump it whenever the seeds change,
  or browsers keep the old data. Keep the whole store under about 2.5 million
  characters (localStorage quota).

## Deploying

A push to `main` can deploy (Netlify, `netlify.toml`): `export.php` renders
every route to static HTML in `dist/`. There is no CI and no pre-push hook; run
`bash scripts/gate.sh` by hand before an important push (build, tests, export,
checks against `dist/`). A route that works on `artisan serve` still 404s in
production if it never reaches `dist/`; `tests/Feature/ExportManifestTest.php`
guards that.
