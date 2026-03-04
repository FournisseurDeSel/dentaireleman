{{-- Top utility bar --}}
<div class="top-bar">
    <div class="container top-bar__inner">
        <div class="top-bar__contact">
            <a href="tel:+41218034567">&#9742; {{ __('contact.phone') }}</a>
            <a href="mailto:info@dentaire-leman.ch">&#9993; {{ __('contact.email') }}</a>
        </div>
        <div class="top-bar__links">
            @auth
                <a href="{{ route('dashboard', ['locale' => current_locale()]) }}">{{ __('nav.dashboard') }}</a>
            @else
                <a href="{{ route('login', ['locale' => current_locale()]) }}">{{ __('nav.login') }}</a>
            @endauth
        </div>
    </div>
</div>

{{-- Logo band with language switcher --}}
<div class="logo-band">
    <div class="container logo-band__inner">
        <a href="{{ route('home', ['locale' => current_locale()]) }}" class="logo-band__link">
            <div class="logo-band__icon" aria-hidden="true">&#9789;</div>
            <div class="logo-band__text">
                <span class="logo-band__name">Centre Dentaire du Léman</span>
                <span class="logo-band__tagline">{{ __('hero.tagline') }}</span>
            </div>
        </a>
        <div class="logo-band__actions">
            <div class="logo-band__lang">
                @foreach(supported_locales() as $loc)
                    <a href="{{ locale_url($loc) }}" class="{{ current_locale() === $loc ? 'active' : '' }}">{{ strtoupper($loc) }}</a>
                @endforeach
            </div>
            @auth
                <a href="{{ route('dashboard', ['locale' => current_locale()]) }}" class="btn btn--secondary btn--sm">{{ __('nav.patient_area') }}</a>
            @else
                <a href="{{ route('login', ['locale' => current_locale()]) }}" class="btn btn--secondary btn--sm">{{ __('nav.patient_area') }}</a>
            @endauth
        </div>
    </div>
</div>

{{-- Main navigation --}}
<header class="site-header">
    <div class="container site-header__inner">
        <button class="site-header__toggle" aria-label="Menu" aria-expanded="false">
            <span class="site-header__toggle-bar"></span>
            <span class="site-header__toggle-bar"></span>
            <span class="site-header__toggle-bar"></span>
        </button>

        <nav class="site-nav" aria-label="Navigation principale">
            <ul class="site-nav__list">
                <li><a href="{{ route('home', ['locale' => current_locale()]) }}" class="site-nav__link {{ request()->routeIs('home') ? 'site-nav__link--active' : '' }}">{{ __('nav.home') }}</a></li>
                <li><a href="{{ route('about', ['locale' => current_locale()]) }}" class="site-nav__link {{ request()->routeIs('about') ? 'site-nav__link--active' : '' }}">{{ __('nav.about') }}</a></li>
                <li><a href="{{ route('contact', ['locale' => current_locale()]) }}" class="site-nav__link {{ request()->routeIs('contact') ? 'site-nav__link--active' : '' }}">{{ __('nav.contact') }}</a></li>
            </ul>
        </nav>
    </div>
</header>
