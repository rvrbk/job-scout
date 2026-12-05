<?php

namespace App\Support;

/**
 * The public site in every language: the routes, copy and links that the pages, the meta tags,
 * the sitemap, robots.txt and llms.txt share.
 */
class Landing
{
    public const string DEFAULT_LOCALE = 'en';

    /**
     * @return list<string>
     */
    public static function locales(): array
    {
        return array_map(strval(...), array_keys(config('landing.locales')));
    }

    /**
     * @return list<string>
     */
    public static function slugs(): array
    {
        return array_map(strval(...), array_keys(config('landing.pages')));
    }

    /**
     * The home page ('') followed by the slug of every public page.
     *
     * @return list<string>
     */
    public static function keys(): array
    {
        return ['', ...self::slugs()];
    }

    /** English keeps the unprefixed route names ("home", "pages.faq"), the others get "fr.home" and so on. */
    public static function routeName(string $key, string $locale): string
    {
        return ($locale === self::DEFAULT_LOCALE ? '' : $locale.'.').($key === '' ? 'home' : 'pages.'.$key);
    }

    public static function url(string $key, ?string $locale = null): string
    {
        return route(self::routeName($key, $locale ?? app()->getLocale()));
    }

    /**
     * The key of the public page being requested, or null on any other page.
     */
    public static function currentKey(): ?string
    {
        $route = request()->route();

        if ($route === null || ! array_key_exists('landingKey', $route->defaults)) {
            return null;
        }

        return $route->defaults['landingKey'];
    }

    /**
     * @return array<string, mixed>
     */
    public static function copy(?string $locale = null): array
    {
        return trans('landing', [], $locale);
    }

    /**
     * One public page, with the sections that are shared with the home page filled in.
     *
     * @return array<string, mixed>
     */
    public static function page(string $slug, ?string $locale = null): array
    {
        $copy = self::copy($locale);

        $sections = match ($slug) {
            'how-it-works' => array_map(fn (array $step): array => ['heading' => $step['title'], 'body' => $step['description']], $copy['steps']),
            'faq' => array_map(fn (array $faq): array => ['heading' => $faq['question'], 'body' => $faq['answer']], $copy['faqs']),
            default => $copy['pages'][$slug]['sections'],
        };

        return [
            ...$copy['pages'][$slug],
            'slug' => $slug,
            'numbered' => config("landing.pages.{$slug}.numbered"),
            'sections' => $sections,
        ];
    }

    /**
     * Links to every public page in the current language.
     *
     * @return array<string, string>
     */
    public static function links(): array
    {
        return collect(self::keys())
            ->mapWithKeys(fn (string $key): array => [$key === '' ? 'home' : $key => route(self::routeName($key, app()->getLocale()), absolute: false)])
            ->all();
    }

    /**
     * The same page in each language, for the language switcher.
     *
     * @return list<array{code: string, label: string, href: string}>
     */
    public static function switcher(string $key): array
    {
        return array_map(fn (string $locale): array => [
            'code' => $locale,
            'label' => config("landing.locales.{$locale}.label"),
            'href' => route(self::routeName($key, $locale), absolute: false),
        ], self::locales());
    }

    /** When the copy of a language last changed, for the sitemap. */
    public static function lastModified(string $locale): string
    {
        return date('Y-m-d', (int) filemtime(lang_path("{$locale}/landing.php")));
    }
}
