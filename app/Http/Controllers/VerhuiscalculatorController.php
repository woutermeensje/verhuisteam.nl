<?php

namespace App\Http\Controllers;

use App\Services\Verhuiscalculator\InventoryAnalyzer;
use App\Services\Verhuiscalculator\MoveCostEstimator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VerhuiscalculatorController extends Controller
{
    public function show(InventoryAnalyzer $analyzer): View
    {
        return view('pages.verhuiskosten-berekenen', [
            'config' => config('verhuiscalculator'),
            'aiAvailable' => $analyzer->isAvailable(),
        ]);
    }

    public function estimate(Request $request, InventoryAnalyzer $analyzer, MoveCostEstimator $estimator): JsonResponse
    {
        $c = config('verhuiscalculator');
        $postcode = ['regex:/^\s*[1-9][0-9]{3}\s*[a-zA-Z]{2}\s*$/'];

        $input = $request->validate([
            'customer_type' => ['required', Rule::in(['particulier', 'zakelijk'])],
            'move_type' => ['required', Rule::in(['extern', 'intern'])],
            'from_postcode' => ['required', ...$postcode],
            'from_floor' => ['required', 'integer', 'between:-1,40'],
            'from_lift' => ['boolean'],
            'to_postcode' => ['required_if:move_type,extern', 'nullable', ...$postcode],
            'to_floor' => ['required_if:move_type,extern', 'nullable', 'integer', 'between:-1,40'],
            'to_lift' => ['boolean'],
            'long_carry' => ['boolean'],
            'home_size' => ['required_if:customer_type,particulier', 'nullable', Rule::in(array_keys($c['home_size_volume']))],
            'workplaces' => ['required_if:customer_type,zakelijk', 'nullable', 'integer', 'between:0,1000'],
            'meeting_rooms' => ['nullable', 'integer', 'between:0,200'],
            'items' => ['array'],
            'items.*' => ['nullable', 'integer', 'between:0,500'],
            'inventory_text' => ['nullable', 'string', 'max:5000'],
            'photos' => ['array', 'max:'.$c['ai']['max_photos']],
            'photos.*' => ['image', 'mimes:jpeg,png,webp,gif', 'max:'.$c['ai']['max_photo_kb']],
            'extras' => ['array'],
            'extras.*' => [Rule::in([...array_keys($c['extras']), 'inpakken', 'montage'])],
            'move_date' => ['nullable', 'date'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ], [
            'from_postcode.regex' => 'Vul een geldige postcode in, bijvoorbeeld 2291 NS.',
            'to_postcode.regex' => 'Vul een geldige postcode in, bijvoorbeeld 2291 NS.',
            'to_postcode.required_if' => 'Vul de postcode van het nieuwe adres in.',
            'home_size.required_if' => 'Kies de grootte van de woning.',
            'workplaces.required_if' => 'Vul het aantal werkplekken in.',
            'photos.max' => 'Je kunt maximaal :max foto\'s uploaden.',
            'photos.*.image' => 'Alleen foto\'s (jpg, png of webp) zijn mogelijk.',
            'photos.*.max' => 'Een foto mag maximaal 5 MB zijn.',
        ]);

        // Onbekende inventaris-sleutels negeren.
        $input['items'] = array_intersect_key($input['items'] ?? [], $c['inventory_items']);

        $photos = $request->file('photos', []);
        $ai = null;

        if ($analyzer->isAvailable() && ($photos || filled($input['inventory_text'] ?? null))) {
            set_time_limit(180);
            $ai = $analyzer->analyze($photos, $input['inventory_text'] ?? null, $this->context($input, $c));
        }

        $result = $estimator->estimate($input, $ai);

        if (! $ai && ($photos || filled($input['inventory_text'] ?? null))) {
            $result['assumptions'][] = $analyzer->isAvailable()
                ? 'De foto\'s of inventarislijst konden nu niet automatisch worden beoordeeld. De schatting is gemaakt zonder deze gegevens.'
                : 'Automatische beoordeling van foto\'s en inventarislijsten staat op deze testomgeving nog uit. De schatting is gemaakt zonder deze gegevens.';
        }

        return response()->json($result);
    }

    private function context(array $input, array $c): string
    {
        $lines = [
            'Klant: '.$input['customer_type'],
            'Soort verhuizing: '.($input['move_type'] === 'intern' ? 'intern (binnen hetzelfde gebouw of terrein)' : 'naar een ander adres'),
        ];

        if ($input['customer_type'] === 'zakelijk') {
            $lines[] = 'Werkplekken: '.($input['workplaces'] ?? 0).', vergader- of overige ruimtes: '.($input['meeting_rooms'] ?? 0);
        } else {
            $lines[] = 'Woninggrootte: '.($c['home_size_volume'][$input['home_size'] ?? '']['label'] ?? 'onbekend');
        }

        return implode("\n", $lines);
    }
}
