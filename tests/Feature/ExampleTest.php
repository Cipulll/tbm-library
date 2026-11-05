<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_public_landing_page_is_available_without_login(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('masa depan.')
            ->assertSee('Login Petugas');
    }
}
