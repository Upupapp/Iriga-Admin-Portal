<?php

/**
 * Fixture data for resources/views/admin/constituents.blade.php.
 *
 * TAB 04: the view declared these inline. Moved out so the view is presentation
 * only, and so the shapes have one home when they are swapped for API calls --
 * the field names here ARE the backend contract and must not be renamed.
 *
 * A render-time data file rather than a config file: config files are loaded in
 * filename order during bootstrap and cannot call config() on one another, and
 * several of these call config()/asset()/route(). See
 * config/castilla_citizen_avatars.php's header for the original note.
 *
 * Required by the view as:
 *     $__fixtures = require base_path('resources/data/admin/constituents.php');
 */

return [
    'residentPhotoAsset' => [
        'CST-RES-2024-1102' => asset('images/castilla/residents/ronaldo-profile.png'),
        'CST-RES-2024-1044' => asset('images/castilla/residents/cristy-profile.png'),
        'CST-RES-2026-2101' => asset('images/castilla/residents/theodoro-profile.png'),
        // Ten real supplied photo+ID pairs (citizen-01..10) — each account
        // id below maps to its own matching pair, e.g. CST-RES-2025-1001 →
        // citizen-01-profile.png + citizen-01-id.png, so the face on the
        // portrait and the face on the submitted ID are always the same
        // person for a given account.
        'CST-RES-2025-1001' => asset('images/castilla/residents/citizen-01-profile.png'),
        'CST-RES-2025-1002' => asset('images/castilla/residents/citizen-02-profile.png'),
        'CST-RES-2025-1003' => asset('images/castilla/residents/citizen-03-profile.png'),
        'CST-RES-2025-1004' => asset('images/castilla/residents/citizen-04-profile.png'),
        'CST-RES-2025-1005' => asset('images/castilla/residents/citizen-05-profile.png'),
        'CST-RES-2025-1006' => asset('images/castilla/residents/citizen-06-profile.png'),
        'CST-RES-2025-1007' => asset('images/castilla/residents/citizen-07-profile.png'),
        'CST-RES-2025-1008' => asset('images/castilla/residents/citizen-08-profile.png'),
        'CST-RES-2025-1009' => asset('images/castilla/residents/citizen-09-profile.png'),
        'CST-RES-2025-1010' => asset('images/castilla/residents/citizen-10-profile.png'),
        // A second supplied batch, matched by name to three already-existing
        // Verified residents (Lorna Reyes Dimaano, Divina Torres Galvez,
        // Analiza Bautista Ibarra) rather than new citizens — their ID cards
        // are printed with these exact names/barangays.
        'CST-RES-2024-1056' => asset('images/castilla/residents/lorna-profile.jpg'),
        'CST-RES-2024-1071' => asset('images/castilla/residents/divina-profile.jpg'),
        'CST-RES-2024-1145' => asset('images/castilla/residents/analiza-profile.jpg'),
    ],

    'residentIdImageAsset' => [
        'CST-RES-2024-1102' => asset('images/castilla/residents/ronaldo-id.png'),
        'CST-RES-2024-1044' => asset('images/castilla/residents/cristy-id.png'),
        'CST-RES-2026-2101' => asset('images/castilla/residents/theodoro-id.png'),
        'CST-RES-2025-1001' => asset('images/castilla/residents/citizen-01-id.png'),
        'CST-RES-2025-1002' => asset('images/castilla/residents/citizen-02-id.png'),
        'CST-RES-2025-1003' => asset('images/castilla/residents/citizen-03-id.png'),
        'CST-RES-2025-1004' => asset('images/castilla/residents/citizen-04-id.png'),
        'CST-RES-2025-1005' => asset('images/castilla/residents/citizen-05-id.png'),
        'CST-RES-2025-1006' => asset('images/castilla/residents/citizen-06-id.png'),
        'CST-RES-2025-1007' => asset('images/castilla/residents/citizen-07-id.png'),
        'CST-RES-2025-1008' => asset('images/castilla/residents/citizen-08-id.png'),
        'CST-RES-2025-1009' => asset('images/castilla/residents/citizen-09-id.png'),
        'CST-RES-2025-1010' => asset('images/castilla/residents/citizen-10-id.png'),
        'CST-RES-2024-1056' => asset('images/castilla/residents/lorna-id.jpg'),
        'CST-RES-2024-1071' => asset('images/castilla/residents/divina-id.jpg'),
        'CST-RES-2024-1145' => asset('images/castilla/residents/analiza-id.jpg'),
    ],

    'avatarBackgrounds' => ['EEF4FF', 'FDF9E7', 'F1F5F9', 'E0F2FE', 'FCE7F3', 'ECFDF5', 'FFF7ED'],

    // Barangay seal files, by barangay name. None of Castilla's 34 is on disk
    // yet, so every barangay shows the municipal seal.
    'barangaySealAsset' => [],
];
