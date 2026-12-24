<?php

namespace Tests\Feature;

use Tests\TestCase;

class AboutPolicyPagesTest extends TestCase
{
    public function test_the_disclaimer_page_renders_as_a_standalone_document(): void
    {
        $response = $this->get('/about-us/disclaimer');
        $content = $response->getContent();

        $response->assertOk();
        $response->assertSee('<h1 class="title page-title">Disclaimer</h1>', false);
        $response->assertDontSee('<h1 class="title page-title text-center">Disclaimer</h1>', false);
        $response->assertSee('708 views', false);
        $response->assertSee('Use of Information', false);
        $response->assertSee('No Warranty', false);
        $response->assertSee('Limitation of Liability', false);
        $response->assertSee('Linking With Other Sites', false);
        $response->assertSee('policy-document', false);
        $response->assertSee('<aside class="col-md-4 fix-sidebar-second">', false);
        $response->assertSee('id="sidebar-second"', false);
        $response->assertSee('view-sidebar-latest-news-and-events', false);
        $response->assertSee('<h2 class="title">News</h2>', false);
        $response->assertSee('<a href="http://localhost:8000/news">More News</a>', false);
        $response->assertDontSee('finance.gov.mw', false);
        $response->assertSee('<h2 class="title">Partners</h2>', false);
    }

    public function test_the_privacy_policy_page_renders_as_a_standalone_document(): void
    {
        $response = $this->get('/about-us/privacy-policy');
        $content = $response->getContent();

        $response->assertOk();
        $response->assertSee('<h1 class="title page-title">Privacy Policy</h1>', false);
        $response->assertDontSee('<h1 class="title page-title text-center">Privacy Policy</h1>', false);
        $response->assertSee('672 views', false);
        $response->assertSee('Browsing Our Website', false);
        $response->assertSee('Accessing Services through the Website', false);
        $response->assertSee('Connecting with the Ministry', false);
        $response->assertSee('Changes to the Privacy Policy', false);
        $response->assertSee('Queries Regarding the Privacy Policy', false);
        $response->assertSee('policy-document', false);
        $response->assertSee('<aside class="col-md-4 fix-sidebar-second">', false);
        $response->assertSee('id="sidebar-second"', false);
        $response->assertSee('view-sidebar-latest-news-and-events', false);
        $response->assertSee('<h2 class="title">News</h2>', false);
        $response->assertSee('<a href="http://localhost:8000/news">More News</a>', false);
        $response->assertDontSee('finance.gov.mw', false);
        $response->assertSee('<h2 class="title">Partners</h2>', false);
        $this->assertSame(1, substr_count($content, 'class="partners-strip"'));
    }

    public function test_legal_links_are_in_the_top_utility_bar_and_the_about_dropdown(): void
    {
        $response = $this->get('/about-us/disclaimer');
        $content = $response->getContent();

        $response->assertOk();
        $response->assertSee('<nav class="header-utility-links" aria-label="Legal links">', false);
        $response->assertSee('<a href="http://localhost:8000/about-us/disclaimer">Disclaimer</a>', false);
        $response->assertSee('<a href="http://localhost:8000/about-us/privacy-policy">Privacy Policy</a>', false);
        $response->assertSee('class="sf-depth-2">Disclaimer</a>', false);
        $response->assertSee('class="sf-depth-2">Privacy Policy</a>', false);
        $response->assertSee('class="sf-depth-2">Frequently Asked Questions</a>', false);
        $response->assertSee('class="sf-depth-2">Contact Us</a>', false);
        $response->assertSee('class="sf-depth-2">Partners</a>', false);
        $response->assertSee('class="sf-depth-2">Archives</a>', false);
        $response->assertSee('<li class="menu-item"><a href="http://localhost:8000/about-us/privacy-policy">Privacy Policy</a></li>', false);
        $response->assertSee('<li class="menu-item"><a href="http://localhost:8000/about-us/disclaimer">Disclaimer</a></li>', false);
    }
}
