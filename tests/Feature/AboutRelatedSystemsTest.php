<?php

namespace Tests\Feature;

use Tests\TestCase;

class AboutRelatedSystemsTest extends TestCase
{
    public function test_the_related_systems_page_returns_a_successful_response(): void
    {
        $response = $this->get('/about-us/related-systems');
        $content = $response->getContent();

        $response->assertOk();
        $response->assertSee('<h1 class="title page-title">Related Systems</h1>', false);
        $response->assertSee('class="clearfix banner breadcrumb-banner"', false);
        $response->assertDontSee('department-hero', false);
        $response->assertSee('618 views', false);
        $this->assertSame(4, substr_count($content, 'col-md-12 col-sm-12 col-xsm-12 views-row'));
    }

    public function test_the_related_systems_page_lists_each_system(): void
    {
        $response = $this->get('/about-us/related-systems');

        $response->assertOk();
        $response->assertSee('Public Enterprises and Government Investment Unit', false);
        $response->assertSee('provide financial oversight to public enterprises and other government investments in Malawi', false);
        $response->assertSee('Public Sector Investment Program', false);
        $response->assertSee('translates development strategies and plans into implementation', false);
        $response->assertSee('Aid Management Platform', false);
        $response->assertSee('online tool used for the monitoring and disbursement of donor funds', false);
        $response->assertSee('Integrated Financial Management Information System', false);
        $response->assertSee('The main purpose of implementing IFMIS is to improve financial management in Government', false);
    }

    public function test_the_related_systems_page_renders_the_shared_sidebar_and_partners(): void
    {
        $response = $this->get('/about-us/related-systems');
        $content = $response->getContent();

        $response->assertOk();
        $response->assertSee('GOVERNMENT OF MALAWI GETS K4.4 BILLION FOR LILONGWE ROAD REHABILITATION EQUIPMENT FROM GOVERNMENT AND PEOPLE OF JAPAN', false);
        $response->assertSee('More News', false);
        $response->assertSee('Opinion Polls', false);
        $response->assertSee('More Polls', false);
        $response->assertSee('<h2 class="title">Partners</h2>', false);
        $this->assertSame(1, substr_count($content, 'class="partners-strip"'));
    }

    public function test_the_legacy_related_systems_url_redirects_to_the_about_page(): void
    {
        $this->get('/related-systems')
            ->assertRedirect('/about-us/related-systems');
    }
}
