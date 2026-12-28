<?php

namespace Tests\Feature;

use App\Models\ContractorCategory;
use App\Models\ResourceType;
use Tests\TestCase;

class PublicSeoTest extends TestCase
{
    public function test_explicit_index_php_redirects_to_home_and_keeps_the_query(): void
    {
        foreach (['GET', 'HEAD'] as $method) {
            $this->call($method, '/index.php')->assertStatus(301)->assertHeader('Location', '/');
        }

        $this->get('/index.php/?utm_source=test%20case')
            ->assertStatus(301)
            ->assertHeader('Location', '/?utm_source=test%20case');

        $this->get('/')->assertOk();
    }

    public function test_public_pagination_has_no_noindex_or_canonical_to_the_first_page(): void
    {
        $category = ContractorCategory::firstOrFail();
        $direction = ResourceType::firstOrFail();

        foreach ([
            '/search', '/catalog', '/catalog/'.$category->slug,
            '/directions', '/directions/'.$direction->slug, '/blog', '/news',
        ] as $path) {
            foreach (['?page=1', '?page=2', '?page=2&utm_source=test'] as $query) {
                $this->get($path.$query)->assertOk()
                    ->assertSee('<meta name="robots" content="index, follow"', false)
                    ->assertDontSee('<link rel="canonical"', false)
                    ->assertDontSee('<meta name="robots" content="noindex', false);
            }
        }

        $this->get('/search?q=test')->assertOk()
            ->assertSee('<meta name="robots" content="noindex, follow"', false)
            ->assertSee('<link rel="canonical"', false);
        $this->get('/blog')->assertOk()->assertSee('<link rel="canonical"', false);
    }
}
