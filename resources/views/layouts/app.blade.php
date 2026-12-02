@php
    $contact = \App\Support\Content::contact();
    $pageTitle = $title ?? __('site.meta.home_title');
    $pageDescription = $description ?? __('site.meta.home_description');
    $canonical = url()->current();

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'ProfessionalService',
        'name' => 'Motif 27',
        'alternateName' => 'Motif 27, Creative Event Partner',
        'description' => $pageDescription,
        'url' => url('/'),
        'telephone' => $contact['phone_href'],
        'email' => $contact['email'],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Jl. Meninting Raya BTN No. 50, Kekalik Jaya',
            'addressLocality' => 'Mataram',
            'addressRegion' => 'Nusa Tenggara Barat',
            'addressCountry' => 'ID',
        ],
        'areaServed' => [
            'Jakarta',
            'Surabaya',
            'Makassar',
            'Denpasar',
            'Lombok',
            'Balikpapan',
            'Semarang',
            'Medan',
            'Yogyakarta',
            'Indonesia',
        ],
        'knowsAbout' => [
            'Corporate event',
            'Brand activation',
            'MICE',
            'Event production',
            'Destination event',
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="theme-color" content="#0b0b0b">
    <meta name="color-scheme" content="dark">

    <link rel="canonical" href="{{ $canonical }}">
    <link rel="alternate" hreflang="id" href="{{ \App\Support\Locale::alternate('id') }}">
    <link rel="alternate" hreflang="en" href="{{ \App\Support\Locale::alternate('en') }}">
    <link rel="alternate" hreflang="x-default" href="{{ \App\Support\Locale::alternate('id') }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Motif 27">
    <meta property="og:locale" content="{{ app()->getLocale() === 'en' ? 'en_US' : 'id_ID' }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ url('/images/og.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Motif 27, Creative Event Partner">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ url('/images/og.png') }}">

    <link rel="icon" href="/favicon.svg" type="image/svg+xml">

    <link rel="preload" href="/fonts/archivo-latin.woff2" as="font" type="font/woff2" crossorigin>

    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    @stack('head')
</head>
<body>
    <a class="skip" href="#main">{{ __('site.common.skip') }}</a>

    <x-site-nav />

    <main id="main">
        @yield('content')
    </main>

    <x-site-footer />

    <div class="cursor-label" data-cursor aria-hidden="true"></div>
</body>
</html>

