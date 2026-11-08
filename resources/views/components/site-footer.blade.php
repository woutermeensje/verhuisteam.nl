@php($company = config('site.company'))

<footer class="site-footer">
    <div class="footer-inner">
        @foreach (config('site.footer') as $column)
            <div class="footer-col">
                @foreach ($column as $group)
                    <h2 @class(['footer-heading', 'footer-heading--spaced' => ! $loop->first])>{{ $group['title'] }}</h2>
                    <ul class="footer-list">
                        @foreach ($group['links'] as $link)
                            <li>
                                @if (isset($link['url']))
                                    <a href="{{ $link['url'] }}">{{ $link['label'] }}</a>
                                @else
                                    <span>{{ $link['label'] }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endforeach
            </div>
        @endforeach

        <div class="footer-col">
            <h2 class="footer-heading">Contact</h2>
            <address class="footer-list footer-address">
                <span>{{ $company['name'] }}</span>
                <a href="tel:{{ $company['phone_href'] }}">{{ $company['phone'] }}</a>
                <a href="mailto:{{ $company['email'] }}">{{ $company['email'] }}</a>
                <span>{{ $company['address'] }}</span>
            </address>

            <h2 class="footer-heading footer-heading--spaced">Ons netwerk</h2>
            <ul class="footer-list">
                @foreach (config('site.network') as $label => $url)
                    <li><a href="{{ $url }}" target="_blank" rel="noopener">{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <p>
            <span>&copy; {{ now()->year }} <a href="/" class="footer-brand">Verhuisteam.nl</a>, onderdeel van <a href="https://inhuren.com">Inhuren.com</a></span>
            <span class="footer-bottom__links">
                <a href="https://inhuren.com/blog">Nieuws</a>
                <a href="/over-ons">Over ons</a>
                <a href="/contact">Contact</a>
            </span>
        </p>
    </div>
</footer>
