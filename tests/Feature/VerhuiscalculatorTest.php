<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class VerhuiscalculatorTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['verhuiscalculator.ai.api_key' => null]);

        Http::fake(function (Request $request) {
            $point = str_contains($request->url(), '2291NS') ? 'POINT(4.2792 52.0172)' : 'POINT(4.8952 52.3702)';

            return Http::response(['response' => ['docs' => [['centroide_ll' => $point, 'weergavenaam' => 'Test']]]]);
        });
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'customer_type' => 'particulier',
            'move_type' => 'extern',
            'from_postcode' => '2291 NS',
            'from_floor' => 2,
            'from_lift' => 0,
            'to_postcode' => '1012 AB',
            'to_floor' => 0,
            'to_lift' => 0,
            'home_size' => '3_kamers',
        ], $overrides);
    }

    public function test_page_is_shown_and_not_indexed(): void
    {
        $this->get('/verhuiskosten-berekenen')
            ->assertOk()
            ->assertSee('Wat kost jouw verhuizing?')
            ->assertSee('noindex', false);
    }

    public function test_external_move_is_estimated_from_home_size(): void
    {
        $response = $this->postJson('/verhuiskosten-berekenen', $this->payload())->assertOk();

        $response->assertJsonPath('volume_m3', 35)
            ->assertJsonPath('volume_source', 'woninggrootte')
            ->assertJsonPath('movers', 3);

        $this->assertGreaterThan(40, $response->json('distance_km'));
        $this->assertGreaterThan($response->json('range.low'), $response->json('range.high'));
        $this->assertEqualsWithDelta($response->json('subtotal') * 1.21, $response->json('total'), 0.02);
    }

    public function test_internal_move_has_no_transport(): void
    {
        $response = $this->postJson('/verhuiskosten-berekenen', $this->payload([
            'move_type' => 'intern',
            'customer_type' => 'zakelijk',
            'to_postcode' => null,
            'to_floor' => null,
            'home_size' => null,
            'workplaces' => 20,
        ]))->assertOk();

        $response->assertJsonPath('distance_km', 0)->assertJsonPath('volume_m3', 40);
        $this->assertCount(1, $response->json('lines'));
    }

    public function test_inventory_items_override_home_size(): void
    {
        $this->postJson('/verhuiskosten-berekenen', $this->payload([
            'items' => ['bank' => 1, 'bed_2p' => 1, 'doos' => 20, 'onbekend' => 5],
            'extras' => ['piano', 'inpakken'],
        ]))
            ->assertOk()
            ->assertJsonPath('volume_source', 'inventaris')
            ->assertJsonPath('volume_m3', 5.4)
            ->assertJsonFragment(['label' => 'Piano of vleugel', 'amount' => 250]);
    }

    public function test_invalid_input_is_rejected(): void
    {
        $this->postJson('/verhuiskosten-berekenen', $this->payload(['from_postcode' => '123', 'to_postcode' => null]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['from_postcode', 'to_postcode']);
    }
}
