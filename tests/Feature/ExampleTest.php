<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_the_home_page_does_not_link_to_the_live_site(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('finance.gov.mw', false);
    }
}
