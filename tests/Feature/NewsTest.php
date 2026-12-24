<?php

namespace Tests\Feature;

use Tests\TestCase;

class NewsTest extends TestCase
{
    public function test_the_news_page_returns_a_successful_response(): void
    {
        $response = $this->get('/news');

        $response->assertOk();
        $response->assertSee('<h1 class="title page-title">News</h1>', false);
        $response->assertSee('GOVERNMENT OF MALAWI GETS K4.4 BILLION FOR LILONGWE ROAD REHABILITATION EQUIPMENT FROM GOVERNMENT AND PEOPLE OF JAPAN', false);
        $this->assertSame(8, substr_count($response->getContent(), 'class="news-card"'));
    }

    public function test_the_news_page_shows_eight_cards_per_page(): void
    {
        $firstPage = $this->get('/news');

        $firstPage->assertOk();
        $firstPage->assertSee('news?page=2', false);
        $firstPage->assertDontSee('Official Handover - Office of the Secretary to the Treasury', false);

        $secondPage = $this->get('/news?page=2');

        $secondPage->assertOk();
        $this->assertSame(8, substr_count($secondPage->getContent(), 'class="news-card"'));
        $secondPage->assertSee('Official Handover - Office of the Secretary to the Treasury', false);
        $secondPage->assertDontSee('GOVERNMENT OF MALAWI GETS K4.4 BILLION FOR LILONGWE ROAD REHABILITATION EQUIPMENT FROM GOVERNMENT AND PEOPLE OF JAPAN', false);
    }

    public function test_the_news_page_clamps_out_of_range_pages(): void
    {
        $response = $this->get('/news?page=99');

        $response->assertOk();
        $response->assertSee('Finance minister upbeat on MRA tax collection', false);
        $response->assertDontSee('GOVERNMENT OF MALAWI GETS K4.4 BILLION FOR LILONGWE ROAD REHABILITATION EQUIPMENT FROM GOVERNMENT AND PEOPLE OF JAPAN', false);
    }

    public function test_the_news_pages_do_not_link_to_the_live_site(): void
    {
        foreach ([1, 2, 3] as $page) {
            $response = $this->get('/news?page='.$page);

            $response->assertOk();
            $response->assertDontSee('finance.gov.mw', false);
        }
    }
}
