<?php

// Static reference data for the Municipality of Castilla, Sorsogon.
// Not a model/business logic — just shared config consumed by Blade views.

return [
    'municipality' => 'Castilla',
    'province' => 'Sorsogon',
    'region' => 'Region V (Bicol Region)',

    'barangays' => [
        'Amomonting',
        'Bagalayag',
        'Bagong Sirang',
        'Bonga',
        'Buenavista',
        'Burabod',
        'Caburacan',
        'Canjela',
        'Cogon',
        'Cumadcad',
        'Dangcalan',
        'Dinapa',
        'La Union',
        'Libtong',
        'Loreto',
        'Macalaya',
        'Maracabac',
        'Mayon',
        'Maypangi',
        'Milagrosa',
        'Miluya',
        'Monte Carmelo',
        'Oras',
        'Pandan',
        'Poblacion',
        'Quirapi',
        'Saclayan',
        'Salvacion',
        'San Isidro',
        'San Rafael',
        'San Roque',
        'San Vicente',
        'Sogoy',
        'Tomalaytay',
    ],

    // ── Demo profile (read by the in-browser demo backend, resources/js/api/demo,
    // through scripts/demo-fixtures.php; no Blade view reads these keys). ──────
    // Sample values for demo mode, not official figures: the officials are
    // placeholder names, the populations are sample figures, and each barangay's
    // lat/lng is an APPROXIMATE point, inland to the north and west of the
    // Poblacion (Sorsogon Bay is to the south), so the Sakuna map has pins.
    // Replace them with surveyed values before real use.
    'center' => ['lat' => 12.9556, 'lng' => 123.8767],

    'officials' => [
        'mayor' => 'Hon. Antonio R. Bautista',
        'vice_mayor' => 'Hon. Lorna D. Espinosa',
        'term' => '2025–2028',
    ],

    'population' => [
        '2020' => 65729,
        '2024' => 67306,
    ],

    // Only the number Castilla's own materials already publish; the demo adds
    // the national 911 itself.
    'hotlines' => [
        ['office' => 'Castilla MDRRMO', 'number' => '(056) 333-1090'],
    ],

    'offices' => [
        'Office of the Municipal Mayor',
        'Office of the Municipal Vice Mayor / Sangguniang Bayan',
        'Municipal Disaster Risk Reduction and Management Office (MDRRMO)',
        'Municipal Social Welfare and Development Office (MSWDO)',
        'Rural Health Unit / Municipal Health Office',
        'Office of the Municipal Agriculturist',
        "Municipal Treasurer's Office",
        "Municipal Assessor's Office",
        'Municipal Accounting Office',
        'Municipal Budget Office',
        'Municipal Planning and Development Office (MPDO)',
        'Municipal Engineering Office',
        'Municipal Civil Registrar',
        'Human Resource Management Office (HRMO)',
        'General Services Office (GSO)',
        'Municipal Environment and Natural Resources Office (MENRO)',
        'Municipal Tourism Office',
        'Public Employment Service Office (PESO)',
        'Business Permits and Licensing Office (BPLO)',
    ],

    // population_2020 (sample, sums to 65,729) and an approximate point.
    'barangay_profiles' => [
        'Amomonting' => ['poblacion' => false, 'population_2020' => 900, 'lat' => 12.9583, 'lng' => 123.8612],
        'Bagalayag' => ['poblacion' => false, 'population_2020' => 1297, 'lat' => 12.9850, 'lng' => 123.8797],
        'Bagong Sirang' => ['poblacion' => false, 'population_2020' => 1694, 'lat' => 12.9614, 'lng' => 123.8495],
        'Bonga' => ['poblacion' => false, 'population_2020' => 2091, 'lat' => 12.9950, 'lng' => 123.8663],
        'Buenavista' => ['poblacion' => false, 'population_2020' => 2488, 'lat' => 12.9719, 'lng' => 123.8447],
        'Burabod' => ['poblacion' => false, 'population_2020' => 985, 'lat' => 13.0010, 'lng' => 123.8391],
        'Caburacan' => ['poblacion' => false, 'population_2020' => 1382, 'lat' => 13.0103, 'lng' => 123.8454],
        'Canjela' => ['poblacion' => false, 'population_2020' => 1779, 'lat' => 12.9956, 'lng' => 123.8244],
        'Cogon' => ['poblacion' => false, 'population_2020' => 2176, 'lat' => 13.0222, 'lng' => 123.8533],
        'Cumadcad' => ['poblacion' => false, 'population_2020' => 2573, 'lat' => 12.9770, 'lng' => 123.8083],
        'Dangcalan' => ['poblacion' => false, 'population_2020' => 1070, 'lat' => 13.0406, 'lng' => 123.8824],
        'Dinapa' => ['poblacion' => false, 'population_2020' => 1467, 'lat' => 12.9700, 'lng' => 123.7932],
        'La Union' => ['poblacion' => false, 'population_2020' => 1864, 'lat' => 12.9697, 'lng' => 123.8649],
        'Libtong' => ['poblacion' => false, 'population_2020' => 2261, 'lat' => 12.9721, 'lng' => 123.8553],
        'Loreto' => ['poblacion' => false, 'population_2020' => 2658, 'lat' => 12.9817, 'lng' => 123.8649],
        'Macalaya' => ['poblacion' => false, 'population_2020' => 1155, 'lat' => 12.9945, 'lng' => 123.8473],
        'Maracabac' => ['poblacion' => false, 'population_2020' => 1552, 'lat' => 12.9825, 'lng' => 123.8402],
        'Mayon' => ['poblacion' => false, 'population_2020' => 1949, 'lat' => 13.0121, 'lng' => 123.8606],
        'Maypangi' => ['poblacion' => false, 'population_2020' => 2346, 'lat' => 12.9746, 'lng' => 123.8195],
        'Milagrosa' => ['poblacion' => false, 'population_2020' => 2743, 'lat' => 13.0274, 'lng' => 123.8621],
        'Miluya' => ['poblacion' => false, 'population_2020' => 1240, 'lat' => 12.9670, 'lng' => 123.8029],
        'Monte Carmelo' => ['poblacion' => false, 'population_2020' => 1637, 'lat' => 13.0426, 'lng' => 123.8728],
        'Oras' => ['poblacion' => false, 'population_2020' => 2034, 'lat' => 12.9806, 'lng' => 123.7977],
        'Pandan' => ['poblacion' => false, 'population_2020' => 2431, 'lat' => 12.9759, 'lng' => 123.8733],
        'Poblacion' => ['poblacion' => true, 'population_2020' => 5240, 'lat' => 12.9556, 'lng' => 123.8767],
        'Quirapi' => ['poblacion' => false, 'population_2020' => 1325, 'lat' => 12.9897, 'lng' => 123.8576],
        'Saclayan' => ['poblacion' => false, 'population_2020' => 1722, 'lat' => 12.9822, 'lng' => 123.8499],
        'Salvacion' => ['poblacion' => false, 'population_2020' => 2119, 'lat' => 12.9913, 'lng' => 123.8335],
        'San Isidro' => ['poblacion' => false, 'population_2020' => 2516, 'lat' => 13.0038, 'lng' => 123.8536],
        'San Rafael' => ['poblacion' => false, 'population_2020' => 1013, 'lat' => 12.9823, 'lng' => 123.8270],
        'San Roque' => ['poblacion' => false, 'population_2020' => 1410, 'lat' => 13.0218, 'lng' => 123.8707],
        'San Vicente' => ['poblacion' => false, 'population_2020' => 1807, 'lat' => 12.9630, 'lng' => 123.8121],
        'Sogoy' => ['poblacion' => false, 'population_2020' => 2204, 'lat' => 13.0393, 'lng' => 123.8634],
        'Tomalaytay' => ['poblacion' => false, 'population_2020' => 2601, 'lat' => 12.9918, 'lng' => 123.8013],
    ],
];
