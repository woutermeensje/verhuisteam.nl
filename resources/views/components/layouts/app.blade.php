@props([
    'title' => null,
    'description' => null,
    'canonical' => null,
    'noindex' => false,
    'ogImage' => null,
    'ogType' => 'website',
])

@php
    $hideNavigation = $attributes->has('hide-navigation') || $attributes->get('hideNavigation');
    $hideFooter = $hideNavigation || $attributes->has('hide-footer');
    $pageTitle = $title ?? 'Verhuisteam.nl';
    $canonicalUrl = $canonical ?? rtrim(config('site.url'), '/').(request()->path() === '/' ? '' : '/'.request()->path());
@endphp
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-site-verification" content="GeY42G8Hg9q6Xj7OEKlEZV4ecZo8MCB2Nnx28ncihOM" />
    <title>{{ $pageTitle }}</title>
    @if ($description)
        <meta name="description" content="{{ $description }}">
    @endif
    @if ($noindex)
        <meta name="robots" content="noindex, follow">
    @endif
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta property="og:locale" content="nl_NL">
    <meta property="og:site_name" content="Verhuisteam.nl">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    @if ($description)
        <meta property="og:description" content="{{ $description }}">
    @endif
    <meta property="og:url" content="{{ $canonicalUrl }}">
    @if ($ogImage)
        <meta property="og:image" content="{{ url($ogImage) }}">
        <meta name="twitter:card" content="summary_large_image">
    @endif
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{ $head ?? '' }}
</head>
<body class="bg-app-bg min-h-screen">
    <a class="skip-link" href="#main-content">Ga naar inhoud</a>
    @unless ($hideNavigation)
        <x-navigation />
    @endunless
    <main id="main-content" tabindex="-1">
        {{ $slot }}
    </main>
    @unless ($hideFooter)
        <x-site-footer />
    @endunless
</body>
</html>
