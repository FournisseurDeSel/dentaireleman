<footer class="site-footer">
    <div class="container site-footer__inner">
        <div class="site-footer__brand">
            <p class="site-footer__name">{{ __('footer.name') }}</p>
            <p>{{ __('contact.address') }}</p>
        </div>

        <div class="site-footer__contact">
            <p><strong>Contact</strong></p>
            <p>
                <a href="tel:+41218034567">{{ __('contact.phone') }}</a><br>
                <a href="mailto:info@dentaire-leman.ch">{{ __('contact.email') }}</a>
            </p>
        </div>

        <nav class="site-footer__nav" aria-label="Navigation secondaire">
            <p><strong>Navigation</strong></p>
            <ul>
                <li><a href="{{ route('home', ['locale' => current_locale()]) }}">{{ __('nav.home') }}</a></li>
                <li><a href="{{ route('about', ['locale' => current_locale()]) }}">{{ __('nav.about') }}</a></li>
                <li><a href="{{ route('contact', ['locale' => current_locale()]) }}">{{ __('nav.contact') }}</a></li>
                <li><a href="{{ route('login', ['locale' => current_locale()]) }}">{{ __('nav.patient_area') }}</a></li>
            </ul>
        </nav>
    </div>

    <div class="site-footer__bottom">
        <div class="container">
            <p>&copy; {{ date('Y') }} {{ __('footer.name') }} &mdash; {{ __('footer.rights') }}</p>
        </div>
    </div>
</footer>
