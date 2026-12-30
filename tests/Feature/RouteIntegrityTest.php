<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RouteIntegrityTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_route_points_to_an_existing_controller_method(): void
    {
        foreach (Route::getRoutes() as $route) {
            $action = $route->getActionName();
            if (! str_contains($action, '@')) {
                continue;
            }
            [$controller, $method] = explode('@', $action);
            $this->assertTrue(
                method_exists($controller, $method),
                "Route {$route->uri()} menunjuk ke {$action} yang tidak ada."
            );
        }
    }

    public function test_barcode_and_qr_of_a_copy_require_login(): void
    {
        $this->get('/copies/1/barcode.svg')->assertRedirect(route('login'));
        $this->get('/copies/1/qr.svg')->assertRedirect(route('login'));
    }

    public function test_unknown_page_shows_friendly_404(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan');
    }

    public function test_catalog_tolerates_invalid_filters(): void
    {
        $this->get(route('catalog.index', ['genre_id' => 'bukan-angka', 'q' => str_repeat('a', 300)]))
            ->assertOk();
    }
}
