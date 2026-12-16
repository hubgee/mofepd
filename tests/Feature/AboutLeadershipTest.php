<?php

namespace Tests\Feature;

use Tests\TestCase;

class AboutLeadershipTest extends TestCase
{
    public function test_the_leadership_page_returns_a_successful_response(): void
    {
        $response = $this->get('/about-us/leadership');
        $content = $response->getContent();

        $response->assertOk();
        $response->assertSee('<h1 class="title page-title">Leadership</h1>', false);
        $response->assertSee('class="clearfix banner breadcrumb-banner"', false);
        $response->assertDontSee('department-hero', false);
        $response->assertSee('2728 views', false);
        $this->assertSame(4, substr_count($content, 'col-md-6 col-sm-6 col-xsm-12 views-row'));
    }

    public function test_the_leadership_page_lists_the_ministry_leadership(): void
    {
        $response = $this->get('/about-us/leadership');

        $response->assertOk();
        $response->assertSee('Hon. Joseph Mwanamvekha', false);
        $response->assertSee('Minister of Finance Economic Planning and Decentralization', false);
        $response->assertSee('D.r Cliff Chiunda', false);
        $response->assertSee('Secretary to the Treasury', false);
        $response->assertSee('Patrick Liphava', false);
        $response->assertSee('PS Administration', false);
        $response->assertSee('Peterson Dzinkambani Ponderani', false);
        $response->assertSee('PS Decentralization', false);
        $response->assertSee('images/content/large-portrait/2026-10/patrick-liphava.jpeg', false);
    }

    public function test_the_leadership_page_renders_the_shared_sidebar_and_partners(): void
    {
        $response = $this->get('/about-us/leadership');
        $content = $response->getContent();

        $response->assertOk();
        $response->assertSee('GOVERNMENT OF MALAWI GETS K4.4 BILLION FOR LILONGWE ROAD REHABILITATION EQUIPMENT FROM GOVERNMENT AND PEOPLE OF JAPAN', false);
        $response->assertSee('More News', false);
        $response->assertSee('Opinion Polls', false);
        $response->assertSee('More Polls', false);
        $response->assertSee('<h2 class="title">Partners</h2>', false);
        $this->assertSame(1, substr_count($content, 'class="partners-strip"'));
    }
}
