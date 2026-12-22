<?php

namespace App\Services\Verhuiscalculator;

use Anthropic\Client;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Laat Claude foto's van de woning en/of een inventarislijst bekijken en
 * schat daaruit het verhuisvolume in m³. Werkt alleen als ANTHROPIC_API_KEY is ingesteld.
 */
class InventoryAnalyzer
{
    private const SYSTEM = <<<'TXT'
        Je bent een ervaren verhuisplanner in Nederland. Je schat het volume (in m³) van een inboedel
        op basis van foto's van de ruimtes en/of een inventarislijst van de klant.

        Werkwijze:
        - Benoem de verhuisbare spullen die je ziet of die genoemd worden, met aantal en volume per stuk
          zoals een verhuisbedrijf het rekent (inclusief verpakking; een verhuisdoos is circa 0,07 m³).
        - Vaste onderdelen (keuken, inbouwkasten, radiatoren, vloeren) gaan niet mee.
        - Losse kleine spullen (boeken, servies, kleding, decoratie) reken je om naar verhuisdozen.
        - Laten de foto's maar een deel van de woning zien, schat dan ook het totaal voor de hele
          verhuizing, uitgaande van de opgegeven woninggrootte. Zeg in de toelichting wat je hebt aangenomen.
        - Markeer zware of bijzondere objecten (piano, kluis, aquarium, kunst, biljart) apart.
        - Wees realistisch en niet te krap: een te lage schatting is voor de klant vervelender dan een iets te hoge.
        - Schrijf alle teksten in het Nederlands, kort en zakelijk.
        TXT;

    public function isAvailable(): bool
    {
        return (bool) config('verhuiscalculator.ai.enabled')
            && filled(config('verhuiscalculator.ai.api_key'));
    }

    /**
     * @param  UploadedFile[]  $photos
     * @return array{items: array, special_items: array, total_m3: float, confidence: string, notes: string}|null
     */
    public function analyze(array $photos, ?string $inventoryText, string $context): ?array
    {
        if (! $this->isAvailable() || (empty($photos) && blank($inventoryText))) {
            return null;
        }

        $content = [];
        foreach ($photos as $i => $photo) {
            $content[] = ['type' => 'text', 'text' => 'Foto '.($i + 1).':'];
            $content[] = [
                'type' => 'image',
                'source' => [
                    'type' => 'base64',
                    'media_type' => $photo->getMimeType(),
                    'data' => base64_encode($photo->get()),
                ],
            ];
        }

        $prompt = "Gegevens van de verhuizing:\n{$context}\n";
        if (filled($inventoryText)) {
            $prompt .= "\nInventarislijst van de klant:\n<inventaris>\n".trim($inventoryText)."\n</inventaris>\n";
        }
        $prompt .= "\nSchat de spullen en het totale verhuisvolume voor deze verhuizing.";
        $content[] = ['type' => 'text', 'text' => $prompt];

        try {
            $message = (new Client(apiKey: config('verhuiscalculator.ai.api_key')))->beta->messages->create(
                model: config('verhuiscalculator.ai.model'),
                maxTokens: 16000,
                system: self::SYSTEM,
                messages: [['role' => 'user', 'content' => $content]],
                outputConfig: ['effort' => 'medium', 'format' => ['type' => 'json_schema', 'schema' => self::schema()]],
                fallbacks: 'default',
                betas: ['server-side-fallback-2026-07-01'],
            );
        } catch (Throwable $e) {
            Log::warning('Verhuiscalculator: AI-analyse mislukt', ['error' => $e->getMessage()]);

            return null;
        }

        if ($message->stopReason === 'refusal') {
            return null;
        }

        foreach ($message->content as $block) {
            if ($block->type === 'text') {
                $data = json_decode($block->text, true);

                return is_array($data) ? $data : null;
            }
        }

        return null;
    }

    private static function schema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'items' => [
                    'type' => 'array',
                    'description' => 'Spullen die je ziet of die genoemd worden.',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'name' => ['type' => 'string'],
                            'quantity' => ['type' => 'integer'],
                            'm3_each' => ['type' => 'number'],
                        ],
                        'required' => ['name', 'quantity', 'm3_each'],
                        'additionalProperties' => false,
                    ],
                ],
                'special_items' => [
                    'type' => 'array',
                    'description' => 'Zware of bijzondere objecten, bijvoorbeeld "piano" of "kluis".',
                    'items' => ['type' => 'string'],
                ],
                'total_m3' => [
                    'type' => 'number',
                    'description' => 'Geschat totaal volume voor de hele verhuizing, inclusief niet-gefotografeerde ruimtes.',
                ],
                'confidence' => ['type' => 'string', 'enum' => ['laag', 'gemiddeld', 'hoog']],
                'notes' => ['type' => 'string', 'description' => 'Korte toelichting voor de klant: wat is aangenomen?'],
            ],
            'required' => ['items', 'special_items', 'total_m3', 'confidence', 'notes'],
            'additionalProperties' => false,
        ];
    }
}
