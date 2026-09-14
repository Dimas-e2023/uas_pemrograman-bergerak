<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test admin login page returns successful response.
     */
    public function test_admin_login_returns_successful_response(): void
    {
        $response = $this->get('/admin/login');

        $response->assertStatus(200);
    }

    /**
     * Test universal input page returns successful response.
     */
    public function test_input_page_returns_successful_response(): void
    {
        $response = $this->get('/input');

        $response->assertStatus(200);
    }
}
