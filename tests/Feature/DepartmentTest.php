<?php

namespace Tests\Feature;

use Tests\TestCase;

class DepartmentTest extends TestCase
{
    public function test_the_treasury_department_page_returns_a_successful_response(): void
    {
        $response = $this->get('/departments/treasury');

        $response->assertStatus(200);
    }
}
