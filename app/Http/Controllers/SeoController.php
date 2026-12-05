<?php

namespace App\Http\Controllers;

use App\Support\Landing;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function robots(): Response
    {
        $publicPaths = [];

        foreach (Landing::locales() as $locale) {
            foreach (Landing::keys() as $key) {
                $path = route(Landing::routeName($key, $locale), absolute: false);
                $publicPaths[] = 'Allow: '.($path === '' ? '/' : $path).'$';
            }
        }

        $lines = [
            'User-agent: *',
            ...$publicPaths,
            'Allow: /llms.txt',
            'Allow: /ai.txt',
            'Allow: /sitemap.xml',
            'Allow: /build/',
            ...array_map(fn (array $locale): string => 'Allow: /'.$locale['image'], array_values(config('landing.locales'))),
            'Allow: /favicon.ico',
            'Allow: /favicon.svg',
            'Allow: /apple-touch-icon.png',
            'Disallow: /',
            '',
            'Sitemap: '.route('sitemap'),
        ];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap(): Response
    {
        $urls = [];

        foreach (Landing::keys() as $key) {
            $alternates = [];

            foreach (Landing::locales() as $locale) {
                $alternates[$locale] = Landing::url($key, $locale);
            }

            $alternates['x-default'] = $alternates[Landing::DEFAULT_LOCALE];

            foreach (Landing::locales() as $locale) {
                $urls[] = [
                    'loc' => $alternates[$locale],
                    'lastmod' => Landing::lastModified($locale),
                    'priority' => $key === '' ? '1.0' : config("landing.pages.{$key}.priority"),
                    'alternates' => $alternates,
                ];
            }
        }

        return response()
            ->view('seo.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function llms(): Response
    {
        return response()
            ->view('seo.llms', ['name' => config('app.name'), 'copy' => Landing::copy(Landing::DEFAULT_LOCALE)])
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
