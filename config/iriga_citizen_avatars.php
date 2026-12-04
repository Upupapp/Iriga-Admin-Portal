<?php

// Real portrait assets + the generated-avatar fallback, keyed by citizen
// account id — reused by every admin listing that shows a citizen's name
// outside their own Constituents profile (Dokyu, Tulong, Payments, Papeles)
// so a resident's picture is consistent wherever their name appears.
//
// Deliberately kept as PURE static data with no call to config() for any
// other file: Laravel loads every file in config/ during its own bootstrap,
// in filename order, before any of them can rely on another one already
// being registered — "iriga_citizen_avatars" sorts before
// "iriga_constituents" alphabetically, so a config('iriga_constituents')
// call made from inside this file's own top level would silently resolve to
// null (this was a real bug caught while building this exact feature: two
// almost-identical maps both went silently empty for that reason). Building
// the final name-keyed map is left to each consuming Blade view instead,
// which runs at request time — long after every config file is loaded —
// exactly the same way admin/constituents.blade.php already safely
// resolves config('iriga_constituents') and config('iriga_citizens')
// together in its own @php block.

$residentPhotoAsset = [
    'IRG-RES-2024-1102' => 'images/iriga/residents/ronaldo-profile.png',
    'IRG-RES-2024-1044' => 'images/iriga/residents/cristy-profile.png',
    'IRG-RES-2026-2101' => 'images/iriga/residents/theodoro-profile.png',
    'IRG-RES-2025-1001' => 'images/iriga/residents/citizen-01-profile.png',
    'IRG-RES-2025-1002' => 'images/iriga/residents/citizen-02-profile.png',
    'IRG-RES-2025-1003' => 'images/iriga/residents/citizen-03-profile.png',
    'IRG-RES-2025-1004' => 'images/iriga/residents/citizen-04-profile.png',
    'IRG-RES-2025-1005' => 'images/iriga/residents/citizen-05-profile.png',
    'IRG-RES-2025-1006' => 'images/iriga/residents/citizen-06-profile.png',
    'IRG-RES-2025-1007' => 'images/iriga/residents/citizen-07-profile.png',
    'IRG-RES-2025-1008' => 'images/iriga/residents/citizen-08-profile.png',
    'IRG-RES-2025-1009' => 'images/iriga/residents/citizen-09-profile.png',
    'IRG-RES-2025-1010' => 'images/iriga/residents/citizen-10-profile.png',
    'IRG-RES-2024-1056' => 'images/iriga/residents/lorna-profile.jpg',
    'IRG-RES-2024-1071' => 'images/iriga/residents/divina-profile.jpg',
    'IRG-RES-2024-1145' => 'images/iriga/residents/analiza-profile.jpg',
];

$avatarBackgrounds = ['EEF4FF', 'FDF9E7', 'F1F5F9', 'E0F2FE', 'FCE7F3', 'ECFDF5', 'FFF7ED'];

return [
    'photoByAccountId' => $residentPhotoAsset,
    'backgrounds' => $avatarBackgrounds,
];
