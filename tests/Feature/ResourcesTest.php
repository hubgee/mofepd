<?php

namespace Tests\Feature;

use Tests\TestCase;

class ResourcesTest extends TestCase
{
    public function test_the_resources_page_defaults_to_strategic_documents(): void
    {
        $response = $this->get('/resources');

        $response->assertOk();
        $response->assertSee('<h1 class="res-col-heading">Strategic Documents</h1>', false);
        $response->assertSee('Malawi 2026 SDG Comprehensive Review Final Review.pdf', false);
        $response->assertSee('Press Statement.jpg', false);
        $response->assertSee('resources?category=strategic-documents', false);
        $this->assertSame(7, substr_count($response->getContent(), 'class="res-doc-item'));
    }

    public function test_unwired_categories_show_the_empty_state(): void
    {
        $response = $this->get('/resources?category=speeches');

        $response->assertOk();
        $response->assertSee('<h1 class="res-col-heading">Speeches</h1>', false);
        $response->assertSee('No documents found matching your criteria.', false);
        $this->assertSame(1, substr_count($response->getContent(), 'class="res-doc-item'));
    }

    public function test_an_unknown_category_falls_back_to_strategic_documents(): void
    {
        $response = $this->get('/resources?category=not-a-category');

        $response->assertOk();
        $response->assertSee('<h1 class="res-col-heading">Strategic Documents</h1>', false);
    }

    public function test_search_filters_the_document_list(): void
    {
        $response = $this->get('/resources?q=Press');

        $response->assertOk();
        $response->assertSee('Press Statement.jpg', false);
        $response->assertDontSee('Malawi 2026 SDG Comprehensive Review Final Review.pdf', false);
        $this->assertSame(1, substr_count($response->getContent(), 'class="res-doc-item'));
    }

    public function test_search_with_no_matches_shows_the_empty_state(): void
    {
        $response = $this->get('/resources?q=zzzz');

        $response->assertOk();
        $response->assertSee('No documents found matching your criteria.', false);
    }

    public function test_pagination_splits_the_documents_and_clamps_out_of_range_pages(): void
    {
        $secondPage = $this->get('/resources?page=2');

        $secondPage->assertOk();
        $secondPage->assertSee('Malawi Growth and Development Strategy III.pdf', false);
        $secondPage->assertDontSee('Press Statement.jpg', false);
        $this->assertSame(7, substr_count($secondPage->getContent(), 'class="res-doc-item'));

        $lastPage = $this->get('/resources?page=99');

        $lastPage->assertOk();
        $lastPage->assertSee('Aid Management Platform Report 2025.pdf', false);
        $this->assertSame(1, substr_count($lastPage->getContent(), 'class="res-doc-item'));
    }
}
