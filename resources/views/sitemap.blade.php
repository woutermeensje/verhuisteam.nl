{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach (['/', '/diensten', '/tarieven', '/over-ons', '/contact'] as $path)
        <url><loc>{{ rtrim(config('site.url'), '/').($path === '/' ? '' : $path) }}</loc></url>
    @endforeach
</urlset>
