<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Verifica que el sistema redirige al login sin sesión y carga el login correctamente.
     */
    public function test_the_application_redirects_guests_and_renders_login(): void
    {
        $response = $this->get('/');
        $response->assertStatus(302);
        $response->assertRedirect(route('login'));

        $loginResponse = $this->get('/login');
        $loginResponse->assertStatus(200);
    }
}
