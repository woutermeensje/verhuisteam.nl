<x-layouts.app title="Verhuiskosten berekenen | Verhuisteam.nl" description="Bereken in een paar stappen wat jouw verhuizing ongeveer kost." :noindex="true">
    <div class="site-page hp">
        <x-page-heading title="Wat kost jouw verhuizing?" intro="Beantwoord een paar vragen en upload eventueel foto's van je woning of kantoor. Je krijgt direct een indicatie van de kosten." />

        <section class="hp-section hp-section--tight">
            <div class="hp-container">
                <form class="mc" data-move-calc action="{{ route('verhuiscalculator.estimate') }}" method="POST" enctype="multipart/form-data" novalidate>
                    @csrf

                    <ol class="mc-progress" aria-label="Stappen">
                        @foreach (['Soort verhuizing', 'Adressen', 'Inboedel', 'Bijzonderheden', 'Indicatie'] as $i => $label)
                            <li data-mc-progress="{{ $i }}"><span>{{ $i + 1 }}</span>{{ $label }}</li>
                        @endforeach
                    </ol>

                    <div class="mc-errors" data-mc-errors role="alert" hidden></div>

                    {{-- Stap 1 --}}
                    <fieldset class="mc-step" data-mc-step="0">
                        <legend>Wat voor verhuizing is het?</legend>

                        <p class="mc-label">Voor wie is de verhuizing?</p>
                        <div class="mc-choices">
                            <label class="mc-choice"><input type="radio" name="customer_type" value="particulier" checked><span><strong>Particulier</strong>Een woning, appartement of studentenkamer</span></label>
                            <label class="mc-choice"><input type="radio" name="customer_type" value="zakelijk"><span><strong>Zakelijk</strong>Een kantoor, praktijk of bedrijfsruimte</span></label>
                        </div>

                        <p class="mc-label">Waar gaat het naartoe?</p>
                        <div class="mc-choices">
                            <label class="mc-choice"><input type="radio" name="move_type" value="extern" checked><span><strong>Naar een ander adres</strong>Van de ene naar de andere locatie, met vervoer</span></label>
                            <label class="mc-choice"><input type="radio" name="move_type" value="intern"><span><strong>Intern</strong>Binnen hetzelfde gebouw of terrein, zonder vervoer</span></label>
                        </div>
                    </fieldset>

                    {{-- Stap 2 --}}
                    <fieldset class="mc-step" data-mc-step="1" hidden>
                        <legend>Waar is de verhuizing?</legend>

                        <div class="mc-grid">
                            <div class="mc-address">
                                <h3 data-mc-from-title>Huidig adres</h3>
                                <label class="mc-field">Postcode<input type="text" name="from_postcode" autocomplete="postal-code" placeholder="1234 AB" maxlength="7" required></label>
                                <label class="mc-field">Verdieping
                                    <select name="from_floor">
                                        <option value="-1">Kelder of souterrain</option>
                                        <option value="0" selected>Begane grond</option>
                                        @for ($f = 1; $f <= 10; $f++)<option value="{{ $f }}">{{ $f }}e verdieping</option>@endfor
                                    </select>
                                </label>
                                <label class="mc-check"><input type="hidden" name="from_lift" value="0"><input type="checkbox" name="from_lift" value="1"> Er is een lift die we mogen gebruiken</label>
                            </div>

                            <div class="mc-address" data-mc-extern>
                                <h3>Nieuw adres</h3>
                                <label class="mc-field">Postcode<input type="text" name="to_postcode" autocomplete="postal-code" placeholder="1234 AB" maxlength="7" required></label>
                                <label class="mc-field">Verdieping
                                    <select name="to_floor">
                                        <option value="-1">Kelder of souterrain</option>
                                        <option value="0" selected>Begane grond</option>
                                        @for ($f = 1; $f <= 10; $f++)<option value="{{ $f }}">{{ $f }}e verdieping</option>@endfor
                                    </select>
                                </label>
                                <label class="mc-check"><input type="hidden" name="to_lift" value="0"><input type="checkbox" name="to_lift" value="1"> Er is een lift die we mogen gebruiken</label>
                            </div>
                        </div>

                        <label class="mc-check mc-check--block"><input type="hidden" name="long_carry" value="0"><input type="checkbox" name="long_carry" value="1"> De vrachtwagen kan niet dicht bij de deur staan (meer dan 20 meter lopen)</label>
                    </fieldset>

                    {{-- Stap 3 --}}
                    <fieldset class="mc-step" data-mc-step="2" hidden>
                        <legend>Wat moet er verhuisd worden?</legend>

                        <div data-mc-particulier>
                            <label class="mc-field">Hoe groot is de woning?
                                <select name="home_size">
                                    @foreach ($config['home_size_volume'] as $key => $size)
                                        <option value="{{ $key }}" @selected($key === '3_kamers')>{{ $size['label'] }}</option>
                                    @endforeach
                                </select>
                            </label>
                        </div>
                        <div class="mc-grid" data-mc-zakelijk hidden>
                            <label class="mc-field">Aantal werkplekken<input type="number" name="workplaces" min="0" max="1000" value="10" inputmode="numeric"></label>
                            <label class="mc-field">Vergaderruimtes, kantines of archieven<input type="number" name="meeting_rooms" min="0" max="200" value="1" inputmode="numeric"></label>
                        </div>

                        <div class="mc-upload">
                            <h3>Foto's van de ruimtes <span class="mc-optional">aanbevolen</span></h3>
                            <p>Maak per kamer een foto, zo dat de meubels goed te zien zijn. Hoe meer ruimtes, hoe beter de schatting. Maximaal {{ $config['ai']['max_photos'] }} foto's van elk maximaal 5 MB.</p>
                            <label class="mc-dropzone" data-mc-dropzone>
                                <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple data-mc-photos>
                                <span><strong>Kies foto's</strong> of sleep ze hierheen</span>
                            </label>
                            <ul class="mc-thumbs" data-mc-thumbs></ul>
                            @unless ($aiAvailable)
                                <p class="mc-note">Op deze testomgeving staat de automatische beoordeling van foto's nog uit. De foto's worden dan niet meegerekend.</p>
                            @endunless
                        </div>

                        <details class="mc-details">
                            <summary>Liever een inventarislijst invullen?</summary>
                            <div class="mc-items">
                                @foreach ($config['inventory_items'] as $key => $item)
                                    <label class="mc-item"><span>{{ $item['label'] }}</span><input type="number" name="items[{{ $key }}]" min="0" max="500" placeholder="0" inputmode="numeric"></label>
                                @endforeach
                            </div>
                            <label class="mc-field">Of typ of plak je eigen lijst
                                <textarea name="inventory_text" rows="5" maxlength="5000" placeholder="Bijvoorbeeld: 1 hoekbank, 2 boekenkasten, 30 dozen, 1 wasmachine…"></textarea>
                            </label>
                        </details>
                    </fieldset>

                    {{-- Stap 4 --}}
                    <fieldset class="mc-step" data-mc-step="3" hidden>
                        <legend>Bijzonderheden</legend>

                        <p class="mc-label">Wat heb je nog meer nodig?</p>
                        <div class="mc-checks">
                            <label class="mc-check"><input type="checkbox" name="extras[]" value="inpakken"> Inpakservice (wij pakken alles in, inclusief dozen)</label>
                            <label class="mc-check"><input type="checkbox" name="extras[]" value="montage"> Meubels demonteren en weer opbouwen</label>
                            @foreach ($config['extras'] as $key => $extra)
                                <label class="mc-check"><input type="checkbox" name="extras[]" value="{{ $key }}"> {{ $extra['label'] }}</label>
                            @endforeach
                        </div>

                        <div class="mc-grid">
                            <label class="mc-field">Gewenste datum <span class="mc-optional">optioneel</span><input type="date" name="move_date" min="{{ now()->toDateString() }}"></label>
                        </div>
                        <label class="mc-field">Opmerkingen <span class="mc-optional">optioneel</span>
                            <textarea name="remarks" rows="3" maxlength="2000" placeholder="Bijvoorbeeld een smalle trap, beperkte parkeerruimte of spullen die naar de opslag moeten."></textarea>
                        </label>
                    </fieldset>

                    {{-- Stap 5 --}}
                    <div class="mc-step mc-result" data-mc-step="4" hidden aria-live="polite">
                        <div data-mc-loading class="mc-loading" hidden>
                            <span class="mc-spinner" aria-hidden="true"></span>
                            <p data-mc-loading-text>We maken je schatting…</p>
                        </div>
                        <div data-mc-output></div>
                    </div>

                    <div class="mc-nav" data-mc-nav>
                        <button type="button" class="btn btn-primary-outline" data-mc-prev hidden>Vorige</button>
                        <button type="button" class="btn btn-primary" data-mc-next>Volgende</button>
                        <button type="submit" class="btn btn-primary" data-mc-submit hidden>Bereken de kosten</button>
                    </div>
                </form>
            </div>
        </section>

        <template data-mc-result-template>
            <div class="mc-summary">
                <p class="hp-eyebrow">Indicatie verhuiskosten</p>
                <p class="mc-price"><span data-r="low"></span> – <span data-r="high"></span></p>
                <p class="mc-price-note">exclusief btw · gebaseerd op <span data-r="volume"></span> m³, <span data-r="movers"></span> verhuizers en ongeveer <span data-r="hours"></span> uur<span data-r="distance"></span></p>
            </div>

            <div class="mc-ai" data-r="ai" hidden>
                <h3>Wat we op je foto's en in je lijst zagen</h3>
                <ul class="mc-ai-items" data-r="ai-items"></ul>
                <p data-r="ai-notes"></p>
            </div>

            <h3>Opbouw van de schatting</h3>
            <table class="mc-table">
                <tbody data-r="lines"></tbody>
                <tfoot>
                    <tr><th>Subtotaal</th><td data-r="subtotal"></td></tr>
                    <tr><th>Btw <span data-r="vat-pct"></span>%</th><td data-r="vat"></td></tr>
                    <tr class="mc-total"><th>Totaal inclusief btw</th><td data-r="total"></td></tr>
                </tfoot>
            </table>

            <ul class="mc-assumptions" data-r="assumptions"></ul>

            <div class="mc-cta">
                <p>Dit is een indicatie, geen offerte. Wil je een vaste prijs? Vraag dan een offerte aan, dan kijken we samen naar jouw verhuizing.</p>
                <a href="{{ config('site.platform.information') }}" class="hp-btn hp-btn--solid">Offerte aanvragen</a>
                <button type="button" class="btn btn-primary-outline" data-mc-restart>Opnieuw berekenen</button>
            </div>
        </template>
    </div>
</x-layouts.app>
