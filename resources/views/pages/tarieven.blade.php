<x-layouts.app title="Tarieven | Verhuisteam.nl" description="Wat kost een verhuisteam? Bespreek de inzet van verhuizers, sjouwers of montagemedewerkers en ontvang een offerte voor jouw project via Inhuren.com.">
    <div class="site-page hp">
        <x-page-heading title="Een tarief dat past bij jouw project." intro="Losse verhuizers op uurbasis of een team voor een groter project? Vraag een offerte aan op basis van jouw werkzaamheden." />
        <section class="hp-section">
            <div class="hp-container hp-split">
                <div class="vt-text"><h2>Verhuizers vanaf €{{ number_format(config('site.rate.hourly'), 2, ',', '.') }} per uur</h2><p>Het vanaf-tarief voor het inhuren van verhuizers is exclusief {{ config('site.rate.vat') }}% btw. De uiteindelijke kosten hangen af van de werkzaamheden, het aantal mensen en de duur van de inzet. Ook de locatie, bereikbaarheid en eventuele verhuismaterialen of transport zijn van belang.</p><p>Omschrijf je opdracht bij je aanvraag zo concreet mogelijk. We bespreken de mogelijkheden en maken vooraf afspraken over de prijs en de uitvoering.</p><a href="{{ config('site.platform.information') }}" class="hp-btn hp-btn--solid">Offerte aanvragen</a></div>
                <div class="hp-path"><h2>Handig bij je aanvraag</h2><ul class="vt-checklist"><li>Wat moet er worden verhuisd of gemonteerd?</li><li>Wat is de locatie en de gewenste datum?</li><li>Hoeveel verhuizers of sjouwers heb je nodig?</li><li>Zijn er trappen, een lift of andere bijzonderheden?</li><li>Heb je materialen of transport nodig?</li></ul><p>Je aanvraag wordt behandeld door het team van Inhuren.com.</p></div>
            </div>
        </section>
        <x-project-cta />
    </div>
</x-layouts.app>
