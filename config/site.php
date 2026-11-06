<?php

return [
    'url' => env('SITE_URL', 'https://verhuisteam.nl'),
    'rate' => ['hourly' => 45, 'vat' => 21],
    'platform' => [
        'login' => 'https://inhuren.com/inloggen',
        'information' => 'https://inhuren.com/informatie-aanvragen',
    ],
    'company' => [
        'name' => 'Sustainable Recruitment Marketing B.V.',
        'phone' => '085 239 20 40',
        'phone_href' => '0852392040',
        'email' => 'team@inhuren.com',
        'address' => 'Veenland 31, 2291 NS Wateringen',
    ],
    'menu' => [
        ['label' => 'Diensten', 'url' => '/diensten'],
        ['label' => 'Tarieven', 'url' => '/tarieven'],
        ['label' => 'Over ons', 'url' => '/over-ons'],
        ['label' => 'Contact', 'url' => '/contact'],
    ],
    'services' => [
        ['title' => 'Verhuizers inhuren', 'url' => '/diensten#verhuizers', 'image' => '/images/verhuizers.jpg', 'description' => 'Extra verhuizers voor een losse klus, een drukke dag of een langer project.'],
        ['title' => 'Kantoorverhuizingen', 'url' => '/diensten#kantoorverhuizingen', 'image' => '/images/verhuisteam-kantoor.jpg', 'description' => 'Hulp bij het verplaatsen en inrichten van werkplekken, inventaris en kantoormeubels.'],
        ['title' => 'Projectmontage', 'url' => '/diensten#projectmontage', 'image' => '/images/projectmontage.jpg', 'description' => 'Ondersteuning voor projectinrichters bij de montage en plaatsing van kantoorinrichting.'],
        ['title' => 'Sjouwers inhuren', 'url' => '/diensten#sjouwers', 'image' => '/images/sjouwers.jpg', 'description' => 'Extra handen voor tilwerk, laden en lossen en het verplaatsen van meubels.'],
    ],
    'footer' => [
        [
            ['title' => 'Verhuisteam.nl', 'links' => [
                ['label' => 'Diensten', 'url' => '/diensten'],
                ['label' => 'Tarieven', 'url' => '/tarieven'],
                ['label' => 'Over ons', 'url' => '/over-ons'],
                ['label' => 'Contact', 'url' => '/contact'],
                ['label' => 'Informatie aanvragen', 'url' => 'https://inhuren.com/informatie-aanvragen'],
            ]],
        ],
        [
            ['title' => 'Diensten', 'links' => [
                ['label' => 'Verhuizers inhuren', 'url' => '/diensten#verhuizers'],
                ['label' => 'Kantoorverhuizingen', 'url' => '/diensten#kantoorverhuizingen'],
                ['label' => 'Bedrijfsverhuizingen', 'url' => '/diensten#bedrijfsverhuizingen'],
                ['label' => 'Interne verhuizingen', 'url' => '/diensten#interne-verhuizingen'],
                ['label' => 'Projectmontage', 'url' => '/diensten#projectmontage'],
                ['label' => 'Sjouwers inhuren', 'url' => '/diensten#sjouwers'],
            ]],
        ],
        [
            ['title' => 'Inhuren.com', 'links' => [
                ['label' => 'Inloggen', 'url' => 'https://inhuren.com/inloggen'],
                ['label' => 'Informatie aanvragen', 'url' => 'https://inhuren.com/informatie-aanvragen'],
                ['label' => 'Opdrachten bekijken', 'url' => 'https://inhuren.com/opdrachten'],
                ['label' => 'Verhuizers inhuren', 'url' => 'https://inhuren.com/verhuizers-inhuren'],
                ['label' => 'Sjouwers inhuren', 'url' => 'https://inhuren.com/sjouwers-inhuren'],
                ['label' => 'Projectmontage', 'url' => 'https://inhuren.com/projectmontage'],
            ]],
        ],
    ],
    'network' => [
        'Inhuren.com' => 'https://inhuren.com/',
        'Studentinhuren.nl' => 'https://student-inhuren.nl/',
        'Sustainablejobs.nl' => 'https://sustainablejobs.nl/',
    ],
];
