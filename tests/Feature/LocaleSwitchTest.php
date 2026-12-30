<?php

namespace Tests\Feature;

use Tests\TestCase;

class LocaleSwitchTest extends TestCase
{
    public function test_switching_language_persists_locale_and_updates_rendered_page(): void
    {
        $response = $this->from('/')->get(route('lang.switch', ['locale' => 'en']));

        $response->assertRedirect('/');
        $response->assertSessionHas('locale', 'en');

        $page = $this->get('/');

        $page->assertOk();
        $page->assertSee('<html lang="en"', false);
        $page->assertSee('One well-organized POS,');
        $page->assertSee('Ecosystem');
    }

    public function test_language_route_rejects_unsupported_locale(): void
    {
        $this->get('/lang/fr')->assertNotFound();
    }

    public function test_invalid_locale_in_session_falls_back_to_default_locale(): void
    {
        $page = $this->withSession(['locale' => 'fr'])->get('/');

        $page->assertOk();
        $page->assertSee('<html lang="id"', false);
        $page->assertSee('Satu kasir yang rapi');
    }

    public function test_supported_pages_render_using_the_selected_locale(): void
    {
        $this->withSession(['locale' => 'en']);

        foreach (['/', '/ecosystem', '/fitur', '/hardware', '/hardware/tablet-pos', '/pricing', '/get-demo'] as $path) {
            $page = $this->get($path);

            $page->assertOk();
            $page->assertSee('<html lang="en"', false);
        }
    }
}
