<?php

namespace App\Services\Verhuiscalculator;

/**
 * Rekent een verhuizing om naar een indicatie van de kosten.
 * Alle rekenregels staan in config/verhuiscalculator.php.
 */
class MoveCostEstimator
{
    public function __construct(private PostcodeLocator $locator) {}

    /**
     * @param  array  $input  Gevalideerde invoer van het formulier.
     * @param  array|null  $ai  Uitkomst van de AI-analyse (zie InventoryAnalyzer), of null.
     */
    public function estimate(array $input, ?array $ai = null): array
    {
        $c = config('verhuiscalculator');
        $rate = (float) config('site.rate.hourly');
        $vat = (int) config('site.rate.vat');
        $internal = $input['move_type'] === 'intern';
        $assumptions = [];

        // 1. Volume
        [$volume, $volumeSource] = $this->volume($input, $ai, $c);
        if ($volumeSource === 'woninggrootte') {
            $assumptions[] = 'Het volume is geschat op basis van de grootte van de woning of het kantoor. Met foto\'s of een inventarislijst wordt de schatting nauwkeuriger.';
        }

        // 2. Ploeg en werktijd
        $movers = (int) min($c['max_movers'], max($c['min_movers'], ceil($volume / $c['m3_per_mover'])));
        $speed = $c['m3_per_mover_hour'] * ($internal ? $c['internal_speed_factor'] : 1);
        $workHours = $volume / ($movers * $speed);

        $factor = 1 + $this->floorSurcharge($input['from_floor'] ?? 0, $input['from_lift'] ?? false, $c);
        if (! $internal) {
            $factor += $this->floorSurcharge($input['to_floor'] ?? 0, $input['to_lift'] ?? false, $c);
        }
        if (! empty($input['long_carry'])) {
            $factor += $c['long_carry_surcharge'];
        }
        $workHours *= $factor;

        $extras = $input['extras'] ?? [];
        $extraMoverHours = 0.0;
        if (in_array('inpakken', $extras)) {
            $extraMoverHours += $volume * $c['packing_hours_per_m3'];
        }
        if (in_array('montage', $extras)) {
            $extraMoverHours += $volume * $c['assembly_hours_per_m3'];
        }
        $workHours += $extraMoverHours / $movers;

        // 3. Afstand en vervoer
        $distanceKm = 0.0;
        $driveHours = 0.0;
        $trucks = [];
        if (! $internal) {
            $distanceKm = $this->distanceKm($input['from_postcode'], $input['to_postcode'], $c, $assumptions);
            $trucks = $this->trucks($volume, $c['trucks']);
            $trips = max(1, (int) ceil($volume / array_sum(array_column($trucks, 'capacity_m3'))));
            // Heen naar de klant valt buiten de schatting; we rekenen de rit(ten) tussen beide adressen.
            $driveHours = ($distanceKm / $c['average_speed_kmh']) * (2 * $trips - 1);
        }

        $hoursPerMover = max($c['minimum_hours'], $c['setup_hours'] + $workHours + $driveHours);
        $hoursPerMover = ceil($hoursPerMover * 2) / 2; // afronden op halve uren

        // 4. Kostenregels
        $lines = [];
        $lines[] = [
            'label' => sprintf('%d verhuizers × %s uur × € %s', $movers, $this->nl($hoursPerMover, 1), $this->nl($rate, 2)),
            'amount' => $movers * $hoursPerMover * $rate,
        ];
        foreach ($trucks as $truck) {
            $lines[] = ['label' => $truck['name'].' (dagtarief)', 'amount' => $truck['day_rate']];
            $km = $distanceKm * (2 * ($trips ?? 1) - 1);
            $lines[] = ['label' => sprintf('Kilometers vrachtwagen (%s km × € %s)', $this->nl($km, 0), $this->nl($truck['km_rate'], 2)), 'amount' => $km * $truck['km_rate']];
        }
        if (in_array('inpakken', $extras)) {
            $boxes = (int) ceil($volume * $c['boxes_per_m3']);
            $lines[] = ['label' => "Verhuisdozen en inpakmateriaal (± {$boxes} dozen)", 'amount' => $boxes * $c['box_price']];
        }
        foreach ($c['extras'] as $key => $extra) {
            if (in_array($key, $extras)) {
                $lines[] = ['label' => $extra['label'], 'amount' => $extra['price']];
            }
        }
        foreach ($ai['special_items'] ?? [] as $special) {
            $assumptions[] = "Op de foto's of in de lijst staat een bijzonder object ({$special}). Controleer of je dit hebt aangevinkt bij de bijzonderheden.";
        }

        $subtotal = array_sum(array_column($lines, 'amount'));
        $vatAmount = $subtotal * $vat / 100;

        return [
            'volume_m3' => round($volume, 1),
            'volume_source' => $volumeSource,
            'movers' => $movers,
            'hours' => $hoursPerMover,
            'distance_km' => round($distanceKm),
            'lines' => array_map(fn ($l) => ['label' => $l['label'], 'amount' => round($l['amount'], 2)], $lines),
            'subtotal' => round($subtotal, 2),
            'vat_percentage' => $vat,
            'vat' => round($vatAmount, 2),
            'total' => round($subtotal + $vatAmount, 2),
            'range' => [
                'low' => $this->roundTo($subtotal * $c['range_low'], 25),
                'high' => $this->roundTo($subtotal * $c['range_high'], 25),
            ],
            'ai' => $ai ? [
                'items' => $ai['items'] ?? [],
                'confidence' => $ai['confidence'] ?? null,
                'notes' => $ai['notes'] ?? null,
            ] : null,
            'assumptions' => $assumptions,
        ];
    }

    /**
     * @return array{0: float, 1: string}
     */
    private function volume(array $input, ?array $ai, array $c): array
    {
        $itemsVolume = 0.0;
        foreach ($input['items'] ?? [] as $key => $qty) {
            $itemsVolume += ($c['inventory_items'][$key]['m3'] ?? 0) * (int) $qty;
        }

        $aiVolume = (float) ($ai['total_m3'] ?? 0);

        if ($aiVolume > 0 || $itemsVolume > 0) {
            return $aiVolume >= $itemsVolume ? [$aiVolume, 'ai'] : [$itemsVolume, 'inventaris'];
        }

        if ($input['customer_type'] === 'zakelijk') {
            $volume = ($input['workplaces'] ?? 0) * $c['m3_per_workplace']
                + ($input['meeting_rooms'] ?? 0) * $c['m3_per_meeting_room'];
        } else {
            $volume = $c['home_size_volume'][$input['home_size'] ?? '']['m3'] ?? 0;
        }

        return [max(5.0, (float) $volume), 'woninggrootte'];
    }

    private function floorSurcharge(int $floor, bool $lift, array $c): float
    {
        return max(0, $floor) * ($lift ? $c['floor_surcharge_lift'] : $c['floor_surcharge_no_lift']);
    }

    private function distanceKm(string $from, string $to, array $c, array &$assumptions): float
    {
        $a = $this->locator->locate($from);
        $b = $this->locator->locate($to);

        if (! $a || ! $b) {
            $assumptions[] = "De afstand tussen de postcodes kon niet worden bepaald. We rekenen met {$c['fallback_distance_km']} km.";

            return (float) $c['fallback_distance_km'];
        }

        return round(PostcodeLocator::haversineKm($a, $b) * $c['road_factor'], 1);
    }

    /**
     * Kies de kleinste vrachtwagen die past, of de grootste (meerdere ritten) als niets past.
     */
    private function trucks(float $volume, array $trucks): array
    {
        usort($trucks, fn ($a, $b) => $a['capacity_m3'] <=> $b['capacity_m3']);

        foreach ($trucks as $truck) {
            if ($volume <= $truck['capacity_m3']) {
                return [$truck];
            }
        }

        $largest = end($trucks);

        return array_fill(0, (int) ceil($volume / $largest['capacity_m3']), $largest);
    }

    private function roundTo(float $value, int $step): int
    {
        return (int) (round($value / $step) * $step);
    }

    private function nl(float $value, int $decimals): string
    {
        return number_format($value, $decimals, ',', '.');
    }
}
