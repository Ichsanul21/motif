<?php

namespace App\Support;

class Locale
{
    public static function current(): string
    {
        return app()->getLocale() === 'en' ? 'en' : 'id';
    }

    public static function isEnglish(): bool
    {
        return self::current() === 'en';
    }

    /**
     * Build a route URL using the active locale's route name.
     */
    public static function route(string $name, array|string $parameters = []): string
    {
        return route((self::isEnglish() ? 'en.' : '').$name, $parameters);
    }

    /**
     * URL of the current page in the other language.
     */
    public static function switchUrl(): string
    {
        $name = request()->route()?->getName() ?? 'home';
        $parameters = request()->route()?->parameters() ?? [];

        $name = str_starts_with($name, 'en.') ? substr($name, 3) : 'en.'.$name;

        return route($name, $parameters);
    }

    /**
     * URL of the current page in a specific language, for hreflang tags.
     */
    public static function alternate(string $locale): string
    {
        $name = request()->route()?->getName() ?? 'home';
        $parameters = request()->route()?->parameters() ?? [];

        $base = str_starts_with($name, 'en.') ? substr($name, 3) : $name;

        return route(($locale === 'en' ? 'en.' : '').$base, $parameters);
    }

    public static function label(): string
    {
        return self::isEnglish() ? 'ID' : 'EN';
    }
}
