<?php

namespace Tests\Feature;

use Tests\TestCase;

class DepartmentTest extends TestCase
{
    public function test_the_treasury_department_page_returns_a_successful_response(): void
    {
        $response = $this->get('/departments/treasury');

        $response->assertOk();
        $response->assertSee('id="sidebar-second" class="sidebar sidebar-second clearfix fade in"', false);
        $response->assertSee('GOVERNMENT OF MALAWI GETS K4.4 BILLION FOR LILONGWE ROAD REHABILITATION EQUIPMENT FROM GOVERNMENT AND PEOPLE OF JAPAN', false);
        $response->assertSee('More News', false);
    }

    public function test_the_economic_planning_and_decentralization_page_returns_a_successful_response(): void
    {
        $response = $this->get('/departments/economic-planning-and-decentralization');

        $response->assertOk();
        $response->assertSee('Economic Planning and Decentralization', false);
        $response->assertSee('Monitoring and Evaluation', false);
        $response->assertSee('id="sidebar-second"', false);
    }

    public function test_the_accountant_general_page_returns_a_successful_response(): void
    {
        $response = $this->get('/departments/accountant-general');

        $response->assertOk();
        $response->assertSee('Accountant General', false);
        $response->assertSee('Vision', false);
        $response->assertSee('Mission', false);
        $response->assertSee('id="sidebar-second"', false);
    }

    public function test_the_national_statistical_office_page_returns_a_successful_response(): void
    {
        $response = $this->get('/departments/national-statistical-office');

        $response->assertOk();
        $response->assertSee('National Statistical Office', false);
        $response->assertSee('Statistics Act of 2013', false);
        $response->assertSee('id="sidebar-second"', false);
    }
}
