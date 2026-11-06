<x-layouts.app title="Contact | Verhuisteam.nl" description="Neem contact op met Verhuisteam.nl via 085 239 20 40 of team@inhuren.com. Informatie en offertes vraag je aan via Inhuren.com.">
    <div class="site-page hp">
        <x-page-heading title="Vertel ons over jouw project." intro="Een verhuisteam nodig of een vraag over de mogelijkheden? Bel, mail of vraag informatie aan via Inhuren.com." />
        <section class="hp-section">
            <div class="hp-container hp-paths">
                <div class="vt-text"><h2>Direct contact</h2><address class="vt-contact"><a href="tel:{{ config('site.company.phone_href') }}">{{ config('site.company.phone') }}</a><a href="mailto:{{ config('site.company.email') }}">{{ config('site.company.email') }}</a><span>{{ config('site.company.address') }}</span></address><p>Verhuisteam.nl is onderdeel van <a href="https://inhuren.com">Inhuren.com</a> en {{ config('site.company.name') }}.</p></div>
                <div class="hp-path vt-text"><h2>Informatie of een offerte aanvragen</h2><p>Via het formulier op Inhuren.com geef je de werkzaamheden, locatie en gewenste datum door. Vermeld dat je contact opneemt voor Verhuisteam.nl.</p><a href="{{ config('site.platform.information') }}" class="hp-btn hp-btn--solid">Informatie aanvragen</a><p>Heb je al een account? <a href="{{ config('site.platform.login') }}">Log in op Inhuren.com</a>.</p></div>
            </div>
        </section>
    </div>
</x-layouts.app>
