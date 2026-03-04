@extends('layouts.app')

@section('title', __('seo.home_title'))
@section('meta_description', __('seo.home_desc'))

@section('structured_data')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "Dentist",
    "name": "Centre Dentaire du Léman",
    "url": "{{ url('/') }}",
    "telephone": "+41218034567",
    "email": "info@@dentaire-leman.ch",
    "address": {
        "@@type": "PostalAddress",
        "streetAddress": "Avenue de la Gare 12",
        "addressLocality": "Morges",
        "postalCode": "1110",
        "addressRegion": "VD",
        "addressCountry": "CH"
    }
}
</script>
@endsection

@section('content')
    {{-- Hero --}}
    <section class="hero">
        <div class="container hero__inner">
            <span class="hero__tagline">{{ __('hero.tagline') }}</span>
            <h1 class="hero__title">{{ __('hero.title') }}</h1>
            <p class="hero__subtitle">{{ __('hero.subtitle') }}</p>
            <p class="hero__desc">{{ __('hero.desc') }}</p>
            <div class="hero__actions">
                <a href="{{ route('contact', ['locale' => current_locale()]) }}" class="btn btn--primary btn--lg">{{ __('hero.cta') }}</a>
                <a href="{{ route('about', ['locale' => current_locale()]) }}" class="btn btn--outline">{{ __('hero.discover') }}</a>
            </div>
        </div>
    </section>

    {{-- Services --}}
    <section class="section">
        <div class="container">
            <h2 class="section__title" data-reveal>{{ __('services.title') }}</h2>
            <p class="section__subtitle" data-reveal>{{ __('services.subtitle') }}</p>
            <div class="grid grid--3">
                <div class="service-card" data-reveal data-reveal-delay="1">
                    <div class="service-card__icon">&#9764;</div>
                    <h3 class="service-card__title">{{ __('services.general.title') }}</h3>
                    <p class="service-card__text">{{ __('services.general.desc') }}</p>
                </div>
                <div class="service-card" data-reveal data-reveal-delay="2">
                    <div class="service-card__icon">&#9881;</div>
                    <h3 class="service-card__title">{{ __('services.implants.title') }}</h3>
                    <p class="service-card__text">{{ __('services.implants.desc') }}</p>
                </div>
                <div class="service-card" data-reveal data-reveal-delay="3">
                    <div class="service-card__icon">&#10023;</div>
                    <h3 class="service-card__title">{{ __('services.ortho.title') }}</h3>
                    <p class="service-card__text">{{ __('services.ortho.desc') }}</p>
                </div>
                <div class="service-card" data-reveal data-reveal-delay="4">
                    <div class="service-card__icon">&#9728;</div>
                    <h3 class="service-card__title">{{ __('services.whitening.title') }}</h3>
                    <p class="service-card__text">{{ __('services.whitening.desc') }}</p>
                </div>
                <div class="service-card" data-reveal data-reveal-delay="5">
                    <div class="service-card__icon">&#9829;</div>
                    <h3 class="service-card__title">{{ __('services.pediatric.title') }}</h3>
                    <p class="service-card__text">{{ __('services.pediatric.desc') }}</p>
                </div>
                <div class="service-card" data-reveal data-reveal-delay="6">
                    <div class="service-card__icon">&#9874;</div>
                    <h3 class="service-card__title">{{ __('services.surgery.title') }}</h3>
                    <p class="service-card__text">{{ __('services.surgery.desc') }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Team --}}
    <section class="section section--alt">
        <div class="container">
            <h2 class="section__title" data-reveal>{{ __('team.title') }}</h2>
            <p class="section__subtitle" data-reveal>{{ __('team.subtitle') }}</p>
            <div class="grid grid--3">
                <div class="team-card" data-reveal data-reveal-delay="1">
                    <div class="team-card__photo"></div>
                    <div class="team-card__body">
                        <h3 class="team-card__name">{{ __('team.fontaine.name') }}</h3>
                        <p class="team-card__role">{{ __('team.fontaine.role') }}</p>
                        <p class="team-card__bio">{{ __('team.fontaine.bio') }}</p>
                    </div>
                </div>
                <div class="team-card" data-reveal data-reveal-delay="2">
                    <div class="team-card__photo"></div>
                    <div class="team-card__body">
                        <h3 class="team-card__name">{{ __('team.lambert.name') }}</h3>
                        <p class="team-card__role">{{ __('team.lambert.role') }}</p>
                        <p class="team-card__bio">{{ __('team.lambert.bio') }}</p>
                    </div>
                </div>
                <div class="team-card" data-reveal data-reveal-delay="3">
                    <div class="team-card__photo"></div>
                    <div class="team-card__body">
                        <h3 class="team-card__name">{{ __('team.berger.name') }}</h3>
                        <p class="team-card__role">{{ __('team.berger.role') }}</p>
                        <p class="team-card__bio">{{ __('team.berger.bio') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="section section--cta">
        <div class="container section__center" data-reveal>
            <h2>{{ __('cta.title') }}</h2>
            <p>{{ __('cta.text') }}</p>
            <a href="{{ route('contact', ['locale' => current_locale()]) }}" class="btn btn--primary btn--lg" style="margin-top: var(--spacing-md);">{{ __('cta.button') }}</a>
        </div>
    </section>
@endsection
