@extends('layouts.app')

@section('title', __('seo.contact_title'))
@section('meta_description', __('seo.contact_desc'))

@section('content')
    <section class="page-header">
        <div class="container">
            <h1>{{ __('contact.title') }}</h1>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="contact-layout" data-reveal>
                {{-- Contact Info --}}
                <div>
                    <div class="contact-info__item">
                        <h3>{{ __('contact.address_label') }}</h3>
                        <p>{{ __('contact.address') }}</p>
                    </div>
                    <div class="contact-info__item">
                        <h3>{{ __('contact.phone_label') }}</h3>
                        <p><a href="tel:+41218034567">{{ __('contact.phone') }}</a></p>
                    </div>
                    <div class="contact-info__item">
                        <h3>{{ __('contact.email_label') }}</h3>
                        <p><a href="mailto:info@dentaire-leman.ch">{{ __('contact.email') }}</a></p>
                    </div>
                    <div class="contact-info__item">
                        <h3>{{ __('contact.hours_label') }}</h3>
                        <p>{{ __('contact.hours') }}</p>
                    </div>

                    <div class="contact-map">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2748.5!2d6.498!3d46.511!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sAvenue+de+la+Gare+12%2C+1110+Morges!5e0!3m2!1sfr!2sch!4v1"
                            width="100%"
                            height="250"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Localisation du Centre Dentaire du Léman"
                        ></iframe>
                    </div>
                </div>

                {{-- Contact Form --}}
                <div>
                    <h2>{{ __('contact.form_title') }}</h2>

                    @if(session('success'))
                        <div class="alert alert--success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store', ['locale' => current_locale()]) }}" class="form">
                        @csrf

                        {{-- Honeypot --}}
                        <div style="display: none;" aria-hidden="true">
                            <label for="honeypot">Do not fill</label>
                            <input type="text" name="honeypot" id="honeypot" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="form__group">
                            <label for="name" class="form__label">{{ __('contact.name') }} *</label>
                            <input type="text" name="name" id="name" class="form__input @error('name') form__input--error @enderror" value="{{ old('name') }}" required>
                            @error('name')
                                <p class="form__error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form__group">
                            <label for="email" class="form__label">{{ __('contact.email_field') }} *</label>
                            <input type="email" name="email" id="email" class="form__input @error('email') form__input--error @enderror" value="{{ old('email') }}" required>
                            @error('email')
                                <p class="form__error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form__group">
                            <label for="phone" class="form__label">{{ __('contact.phone_field') }}</label>
                            <input type="tel" name="phone" id="phone" class="form__input" value="{{ old('phone') }}">
                        </div>

                        <div class="form__group">
                            <label for="message" class="form__label">{{ __('contact.message') }} *</label>
                            <textarea name="message" id="message" class="form__input form__textarea @error('message') form__input--error @enderror" rows="6" required>{{ old('message') }}</textarea>
                            @error('message')
                                <p class="form__error">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn--secondary">{{ __('contact.send') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
