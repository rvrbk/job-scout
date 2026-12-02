<?php

namespace Tests\Feature;

use Tests\TestCase;

class WwwRedirectTest extends TestCase
{
    public function test_www_host_redirects_permanently_to_the_bare_domain(): void
    {
        $this->get('https://www.example.test/faq?a=1')
            ->assertStatus(301)
            ->assertRedirect('https://example.test/faq?a=1');
    }

    public function test_bare_domain_is_not_redirected(): void
    {
        $this->get('https://example.test/robots.txt')->assertStatus(200);
    }
}
