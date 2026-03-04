<?php

if (! function_exists('current_locale')) {
    function current_locale(): string
    {
        return app()->getLocale();
    }
}

if (! function_exists('supported_locales')) {
    function supported_locales(): array
    {
        return ['fr', 'en'];
    }
}

if (! function_exists('locale_url')) {
    function locale_url(string $locale): string
    {
        $route = request()->route();

        if (! $route || ! $route->getName()) {
            return url("/{$locale}");
        }

        $params = $route->parameters();
        $params['locale'] = $locale;

        return route($route->getName(), $params);
    }
}
