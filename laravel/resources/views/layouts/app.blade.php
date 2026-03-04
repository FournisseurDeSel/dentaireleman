<!DOCTYPE html>
<html lang="{{ current_locale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', __('seo.home_title'))</title>
    <meta name="description" content="@yield('meta_description', __('seo.home_desc'))">

    {{-- Open Graph --}}
    <meta property="og:title" content="@yield('title', __('seo.home_title'))">
    <meta property="og:description" content="@yield('meta_description', __('seo.home_desc'))">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="{{ current_locale() == 'fr' ? 'fr_CH' : 'en_GB' }}">
    <meta property="og:site_name" content="Centre Dentaire du Léman">

    {{-- Hreflang alternates --}}
    @foreach(supported_locales() as $loc)
        <link rel="alternate" hreflang="{{ $loc }}" href="{{ locale_url($loc) }}">
    @endforeach

    {{-- Favicon --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Sora:wght@400;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @hasSection('structured_data')
        @yield('structured_data')
    @endif
</head>
<body>
    <a href="#main-content" class="skip-link">{{ current_locale() == 'fr' ? 'Aller au contenu principal' : 'Skip to main content' }}</a>
    <div class="grain" aria-hidden="true"></div>

    <x-nav />

    <main id="main-content">
        @yield('content')
    </main>

    <x-footer />
</body>
</html>
