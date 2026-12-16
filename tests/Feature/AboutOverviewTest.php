<?php

namespace Tests\Feature;

use Tests\TestCase;

class AboutOverviewTest extends TestCase
{
    public function test_the_overview_page_returns_a_successful_response(): void
    {
        $response = $this->get('/about-us/overview');

        $response->assertOk();
        $response->assertSee('<h1 class="title page-title">Overview</h1>', false);
        $response->assertSee('The mandate of the Ministry of Finance Economic Planning and Decentralization', false);
        $response->assertSee('headed by the Secretary to the Treasury', false);
        $response->assertSee('<strong>Core Values</strong>', false);
        $response->assertSee('Professionalism', false);
        $response->assertSee('Efficiency', false);
        $response->assertSee('1931 views', false);
    }

    public function test_the_overview_page_renders_the_sidebar_blocks(): void
    {
        $response = $this->get('/about-us/overview');

        $response->assertOk();
        $response->assertSee('Our vision is to achieve sustainable high economic growth', false);
        $response->assertSee('Our mission is to provide socio-economic policies', false);
        $response->assertSee('GOVERNMENT OF MALAWI GETS K4.4 BILLION FOR LILONGWE ROAD REHABILITATION EQUIPMENT FROM GOVERNMENT AND PEOPLE OF JAPAN', false);
        $response->assertSee('More News', false);
        $response->assertSee('Opinion Polls', false);
        $response->assertSee('Total votes: 0', false);
        $response->assertSee('More Polls', false);
    }

    public function test_the_overview_page_renders_the_partners_carousel(): void
    {
        $response = $this->get('/about-us/overview');
        $content = $response->getContent();

        $response->assertOk();
        $response->assertSee('<h2 class="title">Partners</h2>', false);
        $response->assertSee('images/content/2024-03/world-bank.png', false);
        $response->assertSee('images/content/2024-03/giz.png', false);
        $this->assertSame(1, substr_count($content, 'class="partners-strip"'));
        $this->assertSame(1, substr_count($content, 'class="partners-dots"'));
    }

    public function test_the_legacy_about_url_redirects_to_the_overview_page(): void
    {
        $this->get('/about')->assertRedirect('/about-us/overview');
    }
}
