<x-layouts.app title="Verhuisteam.nl | Verhuizers, verhuizingen en projectmontage"
               description="Een verhuisteam inhuren voor je kantoorverhuizing, bedrijfsverhuizing of projectmontage? Verhuisteam.nl is onderdeel van Inhuren.com. Bespreek jouw project.">
    <x-slot:head>
        <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => 'Verhuisteam.nl',
                'url' => config('site.url'),
                'logo' => rtrim(config('site.url'), '/').'/site-logo/verhuisteam-logo.svg',
                'email' => config('site.company.email'),
                'telephone' => config('site.company.phone'),
                'parentOrganization' => ['@type' => 'Organization', 'name' => 'Inhuren.com', 'url' => 'https://inhuren.com'],
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
        </script>
    </x-slot:head>
    <div class="site-page hp">
        <section class="hp-hero" aria-labelledby="hp-hero-title">
            <div class="hp-hero__grid">
                <div class="hp-hero__text">
                    <p class="hp-eyebrow">Onderdeel van Inhuren.com</p>
                    <h1 id="hp-hero-title">Een verhuisteam voor jouw klus, verhuizing of project.</h1>
                    <p class="hp-lead">Van extra verhuizers op uurbasis tot hulp bij een complete kantoorverhuizing. Wij helpen je met de juiste mensen voor jouw project.</p>
                    <div class="hp-actions">
                        <a href="{{ config('site.platform.information') }}" class="hp-btn hp-btn--solid">Informatie aanvragen</a>
                        <a href="/diensten" class="hp-btn hp-btn--ghost">Bekijk onze diensten</a>
                    </div>
                    <p class="hp-hero__contact">Liever direct contact? Bel <a href="tel:{{ config('site.company.phone_href') }}">{{ config('site.company.phone') }}</a> of mail <a href="mailto:{{ config('site.company.email') }}">{{ config('site.company.email') }}</a>.</p>
                </div>
                <figure class="hp-hero__media">
                    <img src="/images/verhuisteam-kantoor.jpg" alt="Het team van Inhuren.com aan het werk bij een kantoorproject" width="1920" height="1280" fetchpriority="high" decoding="async">
                </figure>
            </div>
        </section>
        <section class="hp-section hp-section--alt" aria-labelledby="hp-services-title">
            <div class="hp-container">
                <div class="hp-heading">
                    <p class="hp-eyebrow">Onze diensten</p>
                    <h2 id="hp-services-title">Extra handen. Een compleet team.</h2>
                    <p>Praktische ondersteuning bij verhuizen, sjouwen en monteren. Voor een losse opdracht of een groter project.</p>
                </div>
                <ul class="hp-sectors">
                    @foreach (config('site.services') as $service)
                        <li>
                            <a href="{{ $service['url'] }}" class="hp-sector">
                                <img src="{{ $service['image'] }}" alt="" width="1024" height="683" loading="lazy" decoding="async">
                                <span class="hp-sector__title">{{ $service['title'] }}</span>
                            </a>
                            <p class="vt-service-description">{{ $service['description'] }}</p>
                        </li>
                    @endforeach
                </ul>
                <p class="hp-more"><a href="/diensten">Alle diensten bekijken <span aria-hidden="true">→</span></a></p>
            </div>
        </section>
        <section class="hp-section" aria-labelledby="hp-moving-title">
            <div class="hp-container hp-split">
                <figure class="hp-split__media">
                    <img src="/images/verhuisteam-project.jpg" alt="Medewerkers van Inhuren.com helpen bij een verhuisproject" width="1024" height="683" loading="lazy" decoding="async">
                </figure>
                <div>
                    <p class="hp-eyebrow">Verhuizen &amp; projectmontage</p>
                    <h2 id="hp-moving-title">Jouw project, ons verhuisteam.</h2>
                    <p>Een kantoor anders indelen, een bedrijf verhuizen of meubels plaatsen voor een projectinrichter: Verhuisteam.nl helpt met de uitvoering.</p>
                    <p>We richten ons vooral op zakelijke en interne verhuizingen. Ook wanneer je alleen verhuizers nodig hebt, zonder verhuiswagen of transport, kun je contact opnemen.</p>
                    <ul class="hp-list hp-list--two">
                        <li><a href="/diensten#kantoorverhuizingen">Kantoorverhuizingen</a></li>
                        <li><a href="/diensten#bedrijfsverhuizingen">Bedrijfsverhuizingen</a></li>
                        <li><a href="/diensten#interne-verhuizingen">Interne verhuizingen</a></li>
                        <li><a href="/diensten#projectmontage">Projectmontage</a></li>
                    </ul>
                </div>
            </div>
        </section>
        <section class="hp-section hp-section--alt" aria-labelledby="hp-how-title">
            <div class="hp-container">
                <div class="hp-heading"><h2 id="hp-how-title">Van aanvraag naar uitvoering.</h2><p>Vertel ons wat er moet gebeuren. Samen bespreken we de inzet die bij jouw opdracht past.</p></div>
                <ol class="hp-steps">
                    <li class="hp-step"><span class="hp-step__nr">01</span><h3>Vertel over je project</h3><p>Geef de locatie, gewenste datum en werkzaamheden door via Inhuren.com, telefonisch of per e-mail.</p></li>
                    <li class="hp-step"><span class="hp-step__nr">02</span><h3>Bespreek de mogelijkheden</h3><p>We stemmen het aantal verhuizers, de planning en eventuele materialen met je af en maken een passende offerte.</p></li>
                    <li class="hp-step"><span class="hp-step__nr">03</span><h3>Aan de slag</h3><p>Na akkoord gaat het team volgens de gemaakte afspraken aan het werk op jouw locatie.</p></li>
                </ol>
            </div>
        </section>
        <section class="hp-section" aria-labelledby="hp-about-title">
            <div class="hp-container hp-lists">
                <div><h2 id="hp-about-title">Verhuisteam.nl</h2><p>Onderdeel van <a href="https://inhuren.com">Inhuren.com</a>, het platform voor opdrachten, projecten en werk voor onder meer verhuizers, sjouwers en logistiek medewerkers.</p><p class="hp-more"><a href="/over-ons">Meer over ons <span aria-hidden="true">→</span></a></p></div>
                <div><h3>Verhuizers op uurbasis</h3><p>Je kunt ook losse verhuizers inhuren voor een klus, vanaf €{{ number_format(config('site.rate.hourly'), 2, ',', '.') }} per uur, exclusief {{ config('site.rate.vat') }}% btw. Bespreek de werkzaamheden en de gewenste inzet met ons.</p><p class="hp-more"><a href="/tarieven">Bekijk de tarieven <span aria-hidden="true">→</span></a></p></div>
                <div><h3>In de regio</h3><p>We werken onder meer in Rotterdam, Berkel en Rodenrijs, Pijnacker, Bergschenhoek, Delft, Den Haag, Wateringen en het Westland.</p><p>Een project op een andere locatie? Neem contact op om de mogelijkheden te bespreken.</p></div>
            </div>
        </section>
        <x-project-cta />
    </div>
</x-layouts.app>
