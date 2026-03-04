@extends('layouts.app')

@section('title', __('seo.about_title'))
@section('meta_description', __('seo.about_desc'))

@section('content')
    <section class="page-header">
        <div class="container">
            <h1>{{ __('about.title') }}</h1>
        </div>
    </section>

    <section class="section">
        <div class="container" data-reveal>
            <p class="section__intro">{{ __('about.intro') }}</p>
        </div>
    </section>

    <section class="section section--alt">
        <div class="container about-section about-section--two-col" data-reveal>
            <div class="about-section__text">
                <h2>{{ __('about.philosophy.title') }}</h2>
                <p>{{ __('about.philosophy.text') }}</p>
            </div>
            <div class="about-section__image">
                <img src="https://images.unsplash.com/photo-1629909613654-28e377c37b09?w=600&q=80" alt="{{ __('about.philosophy.title') }}" loading="lazy">
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container about-section about-section--two-col" data-reveal>
            <div class="about-section__image">
                <img src="https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?w=600&q=80" alt="{{ __('about.equipment.title') }}" loading="lazy">
            </div>
            <div class="about-section__text">
                <h2>{{ __('about.equipment.title') }}</h2>
                <p>{{ __('about.equipment.text') }}</p>
            </div>
        </div>
    </section>

    {{-- Team --}}
    <section class="section section--alt">
        <div class="container">
            <h2 class="section__title" data-reveal>{{ __('team.title') }}</h2>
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

    <section class="section">
        <div class="container section__center" data-reveal>
            <h2>{{ __('about.zone.title') }}</h2>
            <p class="section__text">{{ __('about.zone.text') }}</p>
        </div>
    </section>

    <section class="section section--cta">
        <div class="container section__center" data-reveal>
            <h2>{{ __('cta.title') }}</h2>
            <p>{{ __('cta.text') }}</p>
            <a href="{{ route('contact', ['locale' => current_locale()]) }}" class="btn btn--primary btn--lg" style="margin-top: var(--spacing-md);">{{ __('cta.button') }}</a>
        </div>
    </section>
@endsection
