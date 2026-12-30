<?php

namespace Tests\Feature;

use Tests\TestCase;

class AboutServiceCharterTest extends TestCase
{
    public function test_the_service_charter_page_renders_with_a_news_sidebar(): void
    {
        $response = $this->get('/about-us/service-charter');
        $content = $response->getContent();

        $response->assertOk();
        $response->assertSee('<h1 class="title page-title">Service Charter</h1>', false);
        $response->assertDontSee('<h1 class="title page-title text-center">Service Charter</h1>', false);
        $response->assertSee('class="clearfix banner breadcrumb-banner"', false);
        $response->assertDontSee('department-hero', false);
        $response->assertSee('1054 views', false);
        $response->assertSee('service-charter-document', false);
        $response->assertSee('<aside class="col-md-4 fix-sidebar-second">', false);
        $response->assertSee('id="sidebar-second"', false);
        $response->assertSee('view-sidebar-latest-news-and-events', false);
        $response->assertSee('<h2 class="title">News</h2>', false);
        $response->assertSee('<a href="http://localhost:8000/news">More News</a>', false);
        $response->assertDontSee('finance.gov.mw', false);
        $response->assertSee('<h2 class="title">Partners</h2>', false);
        $this->assertSame(1, substr_count($content, 'class="partners-strip"'));
    }

    public function test_the_service_charter_table_preserves_grouped_commitments(): void
    {
        $response = $this->get('/about-us/service-charter');
        $content = $response->getContent();

        $response->assertOk();
        $response->assertSee('<caption class="sr-only">Service commitments, client requirements, fees and timelines</caption>', false);
        $response->assertSee('<th scope="col">Services Rendered</th>', false);
        $response->assertSee('<th scope="col">Client Requirements</th>', false);
        $response->assertSee('<th scope="col">Fee (MWK)</th>', false);
        $response->assertSee('<th scope="col">Time lines</th>', false);
        $response->assertSee('Provision of Financial Services', false);
        $response->assertSee('Provision of funding to MDAs', false);
        $response->assertSee('Long- and medium-term national development strategies', false);
        $response->assertSee('31<sup>st</sup> October every financial year', false);
        $response->assertSee('5 working days before due date', false);
        $response->assertSee('Processing of applications for work permits', false);
        $this->assertSame(2, substr_count($content, 'class="service-group"'));
        $this->assertSame(1, substr_count($content, 'rowspan="7"'));
        $this->assertSame(2, substr_count($content, 'rowspan="4"'));
        $this->assertSame(30, substr_count($content, '<tr'));
    }

    public function test_the_service_charter_dropdown_link_points_to_the_new_page(): void
    {
        $response = $this->get('/about-us/service-charter');
        $content = $response->getContent();

        $response->assertOk();
        $response->assertSee('<a href="http://localhost:8000/about-us/service-charter" class="sf-depth-2">Service Charter</a>', false);
        $this->assertSame(0, substr_count($content, 'href="http://localhost:8000/about#service-charter"'));
    }
}
