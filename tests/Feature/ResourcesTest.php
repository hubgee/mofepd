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
        $response->assertSee('Public Finance Management Strategy 2023-2028.pdf', false);
        $response->assertDontSee('Press Statement.jpg', false);
        $response->assertSee('Filter by year', false);
        $response->assertSee('Showing 7 of 10 documents', false);
        $this->assertSame(7, substr_count($response->getContent(), 'class="res-doc-item'));
    }

    public function test_unwired_categories_show_the_empty_state_without_year_filters(): void
    {
        $response = $this->get('/resources?category=speeches');

        $response->assertOk();
        $response->assertSee('<h1 class="res-col-heading">Speeches</h1>', false);
        $response->assertSee('No documents found matching your criteria.', false);
        $response->assertDontSee('Filter by year', false);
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

    public function test_year_filter_narrows_documents_and_unknown_year_falls_back(): void
    {
        $filtered = $this->get('/resources?year=2024');

        $filtered->assertOk();
        $filtered->assertSee('Public Finance Management Strategy 2023-2028.pdf', false);
        $filtered->assertSee('Press Statement.jpg', false);
        $filtered->assertDontSee('Malawi 2026 SDG Comprehensive Review Final Review.pdf', false);
        $filtered->assertSee('Showing 2 of 2 documents', false);
        $filtered->assertSee('in 2024', false);
        $this->assertSame(2, substr_count($filtered->getContent(), 'class="res-doc-item'));

        $unknown = $this->get('/resources?year=1999');

        $unknown->assertOk();
        $unknown->assertSee('Showing 7 of 10 documents', false);
        $unknown->assertDontSee('in 1999', false);
    }

    public function test_year_search_and_pagination_preserve_each_other(): void
    {
        $filtered = $this->get('/resources?year=2026&page=2');

        $filtered->assertOk();
        $filtered->assertSee('Fiscal Policy Statement 2026.pdf', false);
        $filtered->assertSee('Showing 4 of 4 documents', false);
        $filtered->assertSee('in 2026', false);
        $filtered->assertSee('name="year" value="2026"', false);

        $search = $this->get('/resources?year=2026&q=Fiscal');

        $search->assertOk();
        $search->assertSee('Fiscal Policy Statement 2026.pdf', false);
        $search->assertDontSee('National Budget Framework Paper 2026-2027.pdf', false);
        $search->assertSee('matching "Fiscal"', false);
        $search->assertSee('name="year" value="2026"', false);

        $search->assertSee('resources?category=strategic-documents&amp;q=Fiscal', false);

        $defaultPagination = $this->get('/resources?page=2');

        $defaultPagination->assertOk();
        $defaultPagination->assertSee('Press Statement.jpg', false);
        $defaultPagination->assertSee('resources?category=strategic-documents&amp;page=1', false);
        $defaultPagination->assertDontSee('name="year" value="', false);
    }

    public function test_resources_page_does_not_show_archives_links(): void
    {
        $response = $this->get('/resources');

        $response->assertOk();
        $response->assertDontSee('class="sf-depth-2">Archives</a>', false);
        $response->assertDontSee('?archive=1', false);
    }
}
