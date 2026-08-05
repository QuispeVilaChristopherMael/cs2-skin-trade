<?php

namespace Tests\Feature;

use Tests\TestCase;

class NavigationLinksTest extends TestCase
{
    public function test_home_page_shows_working_navigation_links_for_guests(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('href="#"', false);
        $response->assertSee('href="' . route('home') . '"', false);
        $response->assertSee('href="' . route('catalog.index') . '"', false);
        $response->assertSee('href="' . route('login') . '"', false);
        $response->assertSee('href="' . route('register') . '"', false);
    }
}
