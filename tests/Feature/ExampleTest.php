<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_public_pages_render_without_a_database(): void
    {
        foreach (['/', '/diensten', '/tarieven', '/over-ons', '/contact'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('Verhuisteam.nl')
                ->assertSee('team@inhuren.com')
                ->assertSee('085 239 20 40')
                ->assertDontSee('<form', false);
        }
    }

    public function test_login_and_information_links_use_inhuren_on_every_page(): void
    {
        foreach (['/', '/diensten', '/tarieven', '/over-ons', '/contact'] as $path) {
            $response = $this->get($path);
            $document = new \DOMDocument;
            @$document->loadHTML($response->getContent());

            foreach ($document->getElementsByTagName('a') as $link) {
                $label = trim($link->textContent);

                if ($label === 'Inloggen') {
                    $this->assertSame('https://inhuren.com/inloggen', $link->getAttribute('href'));
                }

                if (in_array($label, ['Informatie aanvragen', 'Offerte aanvragen'])) {
                    $this->assertSame('https://inhuren.com/informatie-aanvragen', $link->getAttribute('href'));
                }
            }
        }
    }

    public function test_legacy_account_and_request_urls_redirect_to_inhuren(): void
    {
        foreach ([
            '/inloggen' => 'https://inhuren.com/inloggen',
            '/aanmelden' => 'https://inhuren.com/aanmelden',
            '/registreren' => 'https://inhuren.com/registreren',
            '/informatie-aanvragen' => 'https://inhuren.com/informatie-aanvragen',
        ] as $path => $destination) {
            $this->get($path)->assertStatus(301)->assertRedirect($destination);
        }

        $this->post('/login')->assertNotFound();
        $this->post('/register')->assertNotFound();
        $this->get('/dashboard')->assertNotFound();
    }

    public function test_sitemap_contains_the_five_public_pages(): void
    {
        $response = $this->get('/sitemap.xml')->assertOk();
        $xml = simplexml_load_string($response->getContent());

        $this->assertNotFalse($xml);
        $this->assertCount(5, $xml->url);
        $this->assertSame('https://verhuisteam.nl', (string) $xml->url[0]->loc);
    }
}
