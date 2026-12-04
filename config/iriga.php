<?php

// Static reference data for the City of Iriga, Camarines Sur (36 barangays).
// Not a model/business logic — just shared config consumed by Blade views.

return [
    'municipality' => 'Iriga',
    'province' => 'Camarines Sur',
    'region' => 'Region V (Bicol Region)',

    'barangays' => [
        'Antipolo',
        'Cristo Rey',
        'Del Rosario',
        'Francia',
        'La Anunciacion',
        'La Medalla',
        'La Purisima',
        'La Trinidad',
        'Niño Jesus',
        'Perpetual Help',
        'Sagrada',
        'Salvacion',
        'San Agustin',
        'San Andres',
        'San Antonio',
        'San Francisco',
        'San Isidro',
        'San Jose',
        'San Juan',
        'San Miguel',
        'San Nicolas',
        'San Pedro',
        'San Rafael',
        'San Ramon',
        'San Roque',
        'San Vicente Norte',
        'San Vicente Sur',
        'Santa Cruz Norte',
        'Santa Cruz Sur',
        'Santa Elena',
        'Santa Isabel',
        'Santa Maria',
        'Santa Teresita',
        'Santiago',
        'Santo Domingo',
        'Santo Niño',
    ],

    // ── Demo profile (read by the in-browser demo backend, resources/js/api/demo,
    // through scripts/demo-fixtures.php; no Blade view reads these keys). ──────
    // Sample values for demo mode, not official figures: the officials are
    // placeholder names, the populations are sample figures, and each barangay's
    // lat/lng is an APPROXIMATE point around the city proper (San Francisco),
    // west of Mt. Iriga, so the Sakuna map has pins.
    // Replace them with surveyed values before real use.
    'center' => ['lat' => 13.4232, 'lng' => 123.4122],

    'officials' => [
        'mayor' => 'Hon. Antonio R. Bautista',
        'vice_mayor' => 'Hon. Lorna D. Espinosa',
        'term' => '2025–2028',
    ],

    'population' => [
        '2020' => 114457,
        '2024' => 117203,
    ],

    // A sample number for demo mode: replace it with the CDRRMO's published
    // hotline before real use. The demo adds the national 911 itself.
    'hotlines' => [
        ['office' => 'Iriga CDRRMO', 'number' => '(054) 333-1090'],
    ],

    'offices' => [
        'Office of the City Mayor',
        'Office of the City Vice Mayor / Sangguniang Panlungsod',
        'City Disaster Risk Reduction and Management Office (CDRRMO)',
        'City Social Welfare and Development Office (CSWDO)',
        'Rural Health Unit / City Health Office',
        'Office of the City Agriculturist',
        "City Treasurer's Office",
        "City Assessor's Office",
        'City Accounting Office',
        'City Budget Office',
        'City Planning and Development Office (CPDO)',
        'City Engineering Office',
        'City Civil Registrar',
        'Human Resource Management Office (HRMO)',
        'General Services Office (GSO)',
        'City Environment and Natural Resources Office (CENRO)',
        'City Tourism Office',
        'Public Employment Service Office (PESO)',
        'Business Permits and Licensing Office (BPLO)',
    ],

    // population_2020 (sample figures) and an approximate point.
    'barangay_profiles' => [
        'Antipolo' => ['poblacion' => false, 'population_2020' => 900, 'lat' => 13.4259, 'lng' => 123.3967],
        'Cristo Rey' => ['poblacion' => false, 'population_2020' => 1297, 'lat' => 13.4526, 'lng' => 123.4152],
        'Del Rosario' => ['poblacion' => false, 'population_2020' => 1694, 'lat' => 13.4290, 'lng' => 123.3850],
        'Francia' => ['poblacion' => false, 'population_2020' => 2091, 'lat' => 13.4626, 'lng' => 123.4018],
        'La Anunciacion' => ['poblacion' => false, 'population_2020' => 2488, 'lat' => 13.4395, 'lng' => 123.3802],
        'La Medalla' => ['poblacion' => false, 'population_2020' => 985, 'lat' => 13.4686, 'lng' => 123.3746],
        'La Purisima' => ['poblacion' => false, 'population_2020' => 1382, 'lat' => 13.4779, 'lng' => 123.3809],
        'La Trinidad' => ['poblacion' => false, 'population_2020' => 1779, 'lat' => 13.4632, 'lng' => 123.3599],
        'Niño Jesus' => ['poblacion' => false, 'population_2020' => 2380, 'lat' => 13.4405, 'lng' => 123.4198],
        'Perpetual Help' => ['poblacion' => false, 'population_2020' => 2573, 'lat' => 13.4446, 'lng' => 123.3438],
        'Sagrada' => ['poblacion' => false, 'population_2020' => 1070, 'lat' => 13.5082, 'lng' => 123.4179],
        'Salvacion' => ['poblacion' => false, 'population_2020' => 2119, 'lat' => 13.4589, 'lng' => 123.3690],
        'San Agustin' => ['poblacion' => false, 'population_2020' => 1467, 'lat' => 13.4376, 'lng' => 123.3287],
        'San Andres' => ['poblacion' => false, 'population_2020' => 1864, 'lat' => 13.4373, 'lng' => 123.4004],
        'San Antonio' => ['poblacion' => false, 'population_2020' => 2261, 'lat' => 13.4397, 'lng' => 123.3908],
        'San Francisco' => ['poblacion' => true, 'population_2020' => 5240, 'lat' => 13.4232, 'lng' => 123.4122],
        'San Isidro' => ['poblacion' => false, 'population_2020' => 2516, 'lat' => 13.4714, 'lng' => 123.3891],
        'San Jose' => ['poblacion' => false, 'population_2020' => 2658, 'lat' => 13.4493, 'lng' => 123.4004],
        'San Juan' => ['poblacion' => false, 'population_2020' => 1155, 'lat' => 13.4621, 'lng' => 123.3828],
        'San Miguel' => ['poblacion' => false, 'population_2020' => 1552, 'lat' => 13.4501, 'lng' => 123.3757],
        'San Nicolas' => ['poblacion' => false, 'population_2020' => 1949, 'lat' => 13.4797, 'lng' => 123.3961],
        'San Pedro' => ['poblacion' => false, 'population_2020' => 2346, 'lat' => 13.4422, 'lng' => 123.3550],
        'San Rafael' => ['poblacion' => false, 'population_2020' => 1013, 'lat' => 13.4499, 'lng' => 123.3625],
        'San Ramon' => ['poblacion' => false, 'population_2020' => 2743, 'lat' => 13.4950, 'lng' => 123.3976],
        'San Roque' => ['poblacion' => false, 'population_2020' => 1410, 'lat' => 13.4894, 'lng' => 123.4062],
        'San Vicente Norte' => ['poblacion' => false, 'population_2020' => 1240, 'lat' => 13.4346, 'lng' => 123.3384],
        'San Vicente Sur' => ['poblacion' => false, 'population_2020' => 1637, 'lat' => 13.5102, 'lng' => 123.4083],
        'Santa Cruz Norte' => ['poblacion' => false, 'population_2020' => 2034, 'lat' => 13.4482, 'lng' => 123.3332],
        'Santa Cruz Sur' => ['poblacion' => false, 'population_2020' => 2431, 'lat' => 13.4435, 'lng' => 123.4088],
        'Santa Elena' => ['poblacion' => false, 'population_2020' => 1325, 'lat' => 13.4573, 'lng' => 123.3931],
        'Santa Isabel' => ['poblacion' => false, 'population_2020' => 1722, 'lat' => 13.4498, 'lng' => 123.3854],
        'Santa Maria' => ['poblacion' => false, 'population_2020' => 1807, 'lat' => 13.4306, 'lng' => 123.3476],
        'Santa Teresita' => ['poblacion' => false, 'population_2020' => 2204, 'lat' => 13.5069, 'lng' => 123.3989],
        'Santiago' => ['poblacion' => false, 'population_2020' => 2601, 'lat' => 13.4594, 'lng' => 123.3368],
        'Santo Domingo' => ['poblacion' => false, 'population_2020' => 2176, 'lat' => 13.4898, 'lng' => 123.3888],
        'Santo Niño' => ['poblacion' => false, 'population_2020' => 2105, 'lat' => 13.4115, 'lng' => 123.3986],
    ],
];
