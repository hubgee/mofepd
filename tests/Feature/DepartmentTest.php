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
}
