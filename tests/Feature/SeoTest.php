<?php

namespace Tests\Feature;

use App\Support\Landing;
use Illuminate\Support\Arr;
use Tests\TestCase;

class SeoTest extends TestCase
{
    public function test_landing_page_has_meta_tags_and_structured_data(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<meta property="og:image"', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
            ->assertSee('<link rel="canonical" href="'.route('home').'">', false)
            ->assertSee('<title>Job Scout: AI CV and cover letter writer with every claim checked</title>', false)
            ->assertSee('"alternateName":["JobScout","Job Scout CV"]', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('index, follow', false)
            ->assertSee('paste or link any vacancy', false)
            ->assertSee('General CV and cover letter drafted from the ledger without a job', false);
    }

    public function test_landing_page_has_faq_and_howto_structured_data(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('"@type":"FAQPage"', false)
            ->assertSee('"@type":"HowTo"', false)
            ->assertSee('Does Job Scout apply to jobs for me?', false);
    }

    public function test_other_pages_are_noindex_without_structured_data(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('noindex, nofollow', false)
            ->assertDontSee('application/ld+json', false);
    }

    public function test_robots_sitemap_and_llms_are_served(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap: '.route('sitemap'), false)->assertSee('Allow: /favicon.ico', false)->assertSee('Allow: /sitemap.xml', false);
        $this->get('/sitemap.xml')->assertOk()->assertSee('<loc>'.route('home').'</loc>', false);
        $this->get('/llms.txt')->assertOk()->assertSee('# Job Scout')->assertSee('pastes or links to', false)->assertSee('general document', false)->assertSee('Frequently asked questions', false)->assertSee('Typical workflow', false);
    }

    public function test_public_pages_are_indexable_with_their_own_canonical_and_schema(): void
    {
        $this->get('/faq')
            ->assertOk()
            ->assertSee('index, follow', false)
            ->assertSee('<link rel="canonical" href="'.route('pages.faq').'">', false)
            ->assertSee('"@type":"FAQPage"', false)
            ->assertSee('Does Job Scout apply to jobs for me?', false);

        $this->get('/how-it-works')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.route('pages.how-it-works').'">', false)
            ->assertSee('"@type":"HowTo"', false)
            ->assertSee('Build your ledger', false);

        $this->get('/features')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.route('pages.features').'">', false)
            ->assertSee('"@type":"WebPage"', false)
            ->assertSee('Fact ledger', false);
    }

    public function test_sitemap_and_llms_list_the_public_pages(): void
    {
        $sitemap = $this->get('/sitemap.xml')->assertOk();
        $llms = $this->get('/llms.txt')->assertOk();

        foreach (['pages.cv-from-job-ad', 'pages.how-it-works', 'pages.features', 'pages.faq', 'pages.connect-claude', 'pages.privacy'] as $name) {
            $sitemap->assertSee('<loc>'.route($name).'</loc>', false);
            $llms->assertSee(route($name), false);
        }
    }

    public function test_every_public_page_is_served_in_every_language(): void
    {
        $sitemap = $this->get('/sitemap.xml')->assertOk();
        $robots = $this->get('/robots.txt')->assertOk();

        foreach (Landing::locales() as $locale) {
            foreach (Landing::keys() as $key) {
                $url = Landing::url($key, $locale);

                $this->get($url)
                    ->assertOk()
                    ->assertSee('<html lang="'.$locale.'"', false)
                    ->assertSee('<link rel="canonical" href="'.$url.'">', false)
                    ->assertSee('<link rel="alternate" hreflang="fr" href="'.Landing::url($key, 'fr').'">', false)
                    ->assertSee('<link rel="alternate" hreflang="x-default" href="'.Landing::url($key, 'en').'">', false)
                    ->assertSee('index, follow', false);

                $sitemap->assertSee('<loc>'.$url.'</loc>', false);
                $robots->assertSee('Allow: '.(parse_url($url, PHP_URL_PATH) ?: '/').'$', false);
            }
        }
    }

    public function test_translations_have_the_same_keys_as_english(): void
    {
        $keys = fn (string $locale): array => array_keys(Arr::dot(Landing::copy($locale)));

        foreach (Landing::locales() as $locale) {
            $this->assertSame($keys('en'), $keys($locale), $locale);
        }
    }

    public function test_the_french_job_ad_guide_has_french_meta_tags_and_structured_data(): void
    {
        $this->get('/fr/cv-from-job-ad')
            ->assertOk()
            ->assertSee('<meta property="og:locale" content="fr_FR">', false)
            ->assertSee('og-image-fr.png', false)
            ->assertSee('"@type":"HowTo"', false)
            ->assertSee('"inLanguage":"fr"', false)
            ->assertSee('Un exemple court');
    }

    public function test_pages_outside_the_public_site_stay_in_english(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('<html lang="en"', false)
            ->assertDontSee('hreflang', false);
    }
}
