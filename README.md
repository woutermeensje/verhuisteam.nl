# Verhuisteam.nl

Publieke Laravel 12-website voor Verhuisteam.nl, onderdeel van Inhuren.com. De header, footer, typografie, knoppen en homepage-opmaak zijn gebaseerd op het naastgelegen `inhuren-com`-project. De inhoud is aangepast aan verhuizingen en projectmontage, met contactgegevens en het vanaf-tarief van de bestaande website.

## Lokaal starten

Benodigd: PHP 8.4+, Composer en Node.js 22.12+.

```sh
cd Verhuisteam.nl
composer setup
composer dev
```

`composer dev` start Laravel op http://localhost:8000 en Vite voor live wijzigingen. Dependencies, een eigen applicatiesleutel en gebouwde assets zijn bij aanmaak al geïnstalleerd. Alleen `php artisan serve` is dus ook voldoende om de gebouwde versie te bekijken.

De publieke website gebruikt geen database. Sessies en cache gebruiken bestanden; er zijn geen lokale login-, registratie-, dashboard- of aanvraagformulieren. De standaard Laravel-databasebestanden zijn niet nodig voor het gebruik van de website.

## Pagina's en verwijzingen

- `/`: homepage in `resources/views/welcome.blade.php`.
- `/diensten`, `/tarieven`, `/over-ons`, `/contact`: informatieve pagina's.
- Alle knoppen voor inloggen gaan naar https://inhuren.com/inloggen.
- Alle knoppen voor informatie of offertes gaan naar https://inhuren.com/informatie-aanvragen.
- Oude lokale aanvraag-, login- en aanmeldlinks verwijzen met een 301 door naar Inhuren.com.
- `/sitemap.xml` en `public/robots.txt` ondersteunen indexering.

Contactgegevens, menu's, platformlinks, tarieven, diensten en footerinhoud staan in `config/site.php`. Standaard: `085 239 20 40` en `team@inhuren.com`.

Het eigen logo staat in `public/site-logo/verhuisteam-logo.svg`. Het gebruikt de oranje en blauwe kleuren van Inhuren.com en bevat lettercontouren, zodat de weergave niet van geïnstalleerde fonts afhangt. `public/favicon.svg` is het bijpassende verhuisdoos-icoon. Projectfoto's zijn overgenomen uit `inhuren-com/public/wp-content/uploads` en lokaal opgeslagen in `public/images`.

## Controle en productie

```sh
php artisan test
npm run build
php artisan view:cache
```

Stel op de server `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://verhuisteam.nl` en `SITE_URL=https://verhuisteam.nl` in. Gebruik een eigen `APP_KEY`. De documentroot moet naar `public/` wijzen; `storage/` en `bootstrap/cache/` moeten schrijfbaar zijn. Installeer productieafhankelijkheden met `composer install --no-dev --optimize-autoloader`, bouw de assets met `npm ci && npm run build` en voer `php artisan optimize` uit.

Dit project is lokaal aangemaakt. Hosting en de omzetting van het bestaande WordPress-domein zijn nog niet uitgevoerd.
