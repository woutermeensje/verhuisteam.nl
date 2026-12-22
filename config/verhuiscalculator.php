<?php

/*
 * Rekenregels voor de verhuiskosten-calculator (testpagina /verhuiskosten-berekenen).
 * Alle bedragen zijn in euro's, exclusief btw. Pas de getallen hier aan om de
 * uitkomst bij te stellen; de code zelf hoeft daarvoor niet te veranderen.
 */

return [
    // Uurtarief per verhuizer en btw komen uit config/site.php (rate.hourly en rate.vat),
    // zodat de calculator altijd gelijk loopt met de tarievenpagina.

    // Minimaal te factureren uren per verhuizer.
    'minimum_hours' => 3,

    // Hoeveel m³ één verhuizer per uur laadt én lost (externe verhuizing).
    'm3_per_mover_hour' => 2.5,
    // Bij een interne verhuizing gaat het sneller: geen vrachtwagen laden en lossen.
    'internal_speed_factor' => 1.5,
    // Opstart, afdekken en afronding per klus, in uren.
    'setup_hours' => 0.5,

    // Aantal verhuizers: 1 per zoveel m³, binnen deze grenzen.
    'm3_per_mover' => 15,
    'min_movers' => 2,
    'max_movers' => 6,

    // Toeslag op de werktijd per verdieping zonder lift / met lift, per adres.
    'floor_surcharge_no_lift' => 0.10,
    'floor_surcharge_lift' => 0.03,
    // Toeslag op de werktijd als de loopafstand naar de vrachtwagen groot is.
    'long_carry_surcharge' => 0.10,

    // Rijden: afstand hemelsbreed x factor = geschatte route.
    'road_factor' => 1.25,
    'average_speed_kmh' => 55,
    // Afstand als de postcode niet gevonden kan worden.
    'fallback_distance_km' => 25,

    // Vrachtwagens: tot hoeveel m³ en wat ze per dag en per km kosten.
    'trucks' => [
        ['name' => 'Bakwagen (20 m³)', 'capacity_m3' => 20, 'day_rate' => 150, 'km_rate' => 0.35],
        ['name' => 'Grote verhuiswagen (40 m³)', 'capacity_m3' => 40, 'day_rate' => 225, 'km_rate' => 0.45],
    ],

    // Volume als er geen foto's of inventaris zijn: op basis van de woninggrootte.
    'home_size_volume' => [
        'studio' => ['label' => 'Studio of appartement (1 kamer)', 'm3' => 15],
        '2_kamers' => ['label' => '2 kamers', 'm3' => 25],
        '3_kamers' => ['label' => '3 kamers', 'm3' => 35],
        '4_kamers' => ['label' => '4 kamers', 'm3' => 45],
        '5_kamers' => ['label' => '5 kamers of meer', 'm3' => 60],
    ],
    // Zakelijk: m³ per werkplek en per vergader- of overige ruimte.
    'm3_per_workplace' => 2,
    'm3_per_meeting_room' => 4,

    // Snelle inventaris: gangbare spullen met hun volume in m³ per stuk.
    'inventory_items' => [
        'bank' => ['label' => 'Bank', 'm3' => 2.0],
        'fauteuil' => ['label' => 'Fauteuil', 'm3' => 0.8],
        'bed_2p' => ['label' => 'Tweepersoonsbed', 'm3' => 2.0],
        'bed_1p' => ['label' => 'Eenpersoonsbed', 'm3' => 1.0],
        'kast_groot' => ['label' => 'Grote kast', 'm3' => 1.8],
        'kast_klein' => ['label' => 'Kleine kast of ladekast', 'm3' => 0.6],
        'eettafel' => ['label' => 'Eettafel', 'm3' => 1.2],
        'stoel' => ['label' => 'Stoel', 'm3' => 0.2],
        'bureau' => ['label' => 'Bureau', 'm3' => 0.8],
        'bureaustoel' => ['label' => 'Bureaustoel', 'm3' => 0.3],
        'witgoed' => ['label' => 'Wasmachine, droger of koelkast', 'm3' => 0.7],
        'tv' => ['label' => 'Televisie', 'm3' => 0.3],
        'doos' => ['label' => 'Verhuisdoos', 'm3' => 0.07],
    ],

    // Extra diensten en bijzonderheden.
    'extras' => [
        'piano' => ['label' => 'Piano of vleugel', 'price' => 250],
        'zwaar' => ['label' => 'Kluis of ander zwaar object (> 100 kg)', 'price' => 150],
        'verhuislift' => ['label' => 'Verhuislift (per adres waar nodig)', 'price' => 275],
        'parkeervergunning' => ['label' => 'Parkeerontheffing aanvragen', 'price' => 75],
    ],
    // Inpakservice en (de)montage tellen als extra werktijd: uren per m³.
    'packing_hours_per_m3' => 0.35,
    'assembly_hours_per_m3' => 0.10,
    'boxes_per_m3' => 6,
    'box_price' => 2.50,

    // Bandbreedte rond de schatting.
    'range_low' => 0.85,
    'range_high' => 1.20,

    // AI-analyse van foto's en inventarislijst. Werkt alleen met ANTHROPIC_API_KEY in .env.
    'ai' => [
        'enabled' => env('VERHUISCALCULATOR_AI', true),
        'api_key' => env('ANTHROPIC_API_KEY'),
        'model' => env('VERHUISCALCULATOR_MODEL', 'claude-opus-5-5'),
        'max_photos' => 10,
        'max_photo_kb' => 5120,
    ],
];
