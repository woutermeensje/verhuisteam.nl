<?php

namespace App\Services\Verhuiscalculator;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Zoekt de ligging van een Nederlandse postcode op via de gratis PDOK Locatieserver
 * en schat daarmee de rijafstand tussen twee adressen.
 */
class PostcodeLocator
{
    private const ENDPOINT = 'https://api.pdok.nl/bzk/locatieserver/search/v3_1/free';

    public static function normalize(string $postcode): string
    {
        return strtoupper(preg_replace('/\s+/', '', $postcode));
    }

    /**
     * @return array{lat: float, lon: float, place: string}|null
     */
    public function locate(string $postcode): ?array
    {
        $postcode = self::normalize($postcode);

        if (! preg_match('/^[1-9][0-9]{3}[A-Z]{2}$/', $postcode)) {
            return null;
        }

        return Cache::remember('pdok-postcode-'.$postcode, now()->addDays(30), function () use ($postcode) {
            try {
                $doc = Http::timeout(4)
                    ->get(self::ENDPOINT, [
                        'q' => $postcode,
                        'fq' => 'type:postcode',
                        'rows' => 1,
                        'fl' => 'centroide_ll,weergavenaam',
                    ])
                    ->throw()
                    ->json('response.docs.0');
            } catch (Throwable) {
                return null;
            }

            if (! $doc || ! preg_match('/POINT\(([\d.]+) ([\d.]+)\)/', $doc['centroide_ll'] ?? '', $m)) {
                return null;
            }

            return ['lon' => (float) $m[1], 'lat' => (float) $m[2], 'place' => $doc['weergavenaam'] ?? $postcode];
        });
    }

    /**
     * Hemelsbrede afstand in km tussen twee punten.
     */
    public static function haversineKm(array $a, array $b): float
    {
        $rad = M_PI / 180;
        $dLat = ($b['lat'] - $a['lat']) * $rad;
        $dLon = ($b['lon'] - $a['lon']) * $rad;
        $h = sin($dLat / 2) ** 2 + cos($a['lat'] * $rad) * cos($b['lat'] * $rad) * sin($dLon / 2) ** 2;

        return 6371 * 2 * asin(min(1, sqrt($h)));
    }
}
