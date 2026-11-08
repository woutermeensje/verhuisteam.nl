<nav data-mobile-nav aria-label="Hoofdnavigatie">
    <div class="bg-white border-b border-gray-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-3 flex items-center gap-6">
            <a href="/" class="flex-shrink-0" aria-label="Verhuisteam.nl – home">
                <span class="site-logo">
                    <span class="site-logo__part">Verhuis-</span>
                    <span class="site-logo__part site-logo__accent">team.nl</span>
                </span>
            </a>
            <ul class="site-menu hidden lg:flex ml-auto">
                @foreach (config('site.menu') as $item)
                    <li class="site-menu__item">
                        <a href="{{ $item['url'] }}" class="site-menu__link" @if(request()->is(ltrim($item['url'], '/'))) aria-current="page" @endif>{{ $item['label'] }}</a>
                    </li>
                @endforeach
            </ul>
            <div class="hidden lg:block h-8 w-px bg-gray-200"></div>
            <div class="hidden lg:flex items-center gap-6">
                <a href="{{ config('site.platform.login') }}" class="site-menu__link site-nav-link">Inloggen</a>
                <a href="{{ config('site.platform.information') }}" class="site-nav-cta">Informatie aanvragen</a>
            </div>
            <button type="button" class="lg:hidden ml-auto rounded-brand p-2 text-gray-600 hover:text-gray-900 focus-visible:ring-2 focus-visible:ring-primary"
                    data-mobile-menu-toggle aria-controls="mobile-menu" aria-expanded="false" aria-label="Menu">
                <svg data-mobile-menu-open-icon class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg data-mobile-menu-close-icon class="hidden w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div id="mobile-menu" data-mobile-menu class="hidden lg:hidden border-t border-gray-100 bg-white">
            <div class="px-4 py-2">
                @foreach (config('site.menu') as $item)
                    <a href="{{ $item['url'] }}" class="flex px-3 py-3 rounded-brand text-sm font-medium text-gray-700 hover:bg-gray-50" data-mobile-menu-link
                       @if(request()->is(ltrim($item['url'], '/'))) aria-current="page" @endif>{{ $item['label'] }}</a>
                @endforeach
                <a href="tel:{{ config('site.company.phone_href') }}" class="flex px-3 py-3 text-sm font-medium" data-mobile-menu-link>{{ config('site.company.phone') }}</a>
            </div>
            <div class="border-t border-gray-100 px-4 py-4 flex flex-col gap-3">
                <a href="{{ config('site.platform.information') }}" class="site-nav-cta w-full" data-mobile-menu-link>Informatie aanvragen</a>
                <a href="{{ config('site.platform.login') }}" class="btn btn-primary-outline w-full justify-center" data-mobile-menu-link>Inloggen</a>
            </div>
        </div>
    </div>
</nav>
