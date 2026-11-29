<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProjectLayoutTest extends TestCase
{
    public function test_frontend_paths_resolve_next_to_the_backend(): void
    {
        $root = dirname(base_path());

        $this->assertSame(realpath($root.'/frontend/resources'), realpath(resource_path()));
        $this->assertSame(realpath($root.'/frontend/public'), realpath(public_path()));
        $this->assertSame(realpath($root.'/backend/storage'), realpath(storage_path()));
        $this->assertFileExists(public_path('css/clean.css'));
        $this->assertFileExists(public_path('js/app-ui.js'));
    }

    public function test_login_page_renders_the_frontend_views(): void
    {
        $this->get('/login')->assertOk()->assertSee('Iniciar Sesión');
        $this->assertTrue(view()->exists('layouts.app'));
        $this->assertTrue(view()->exists('pdf.comprobante_pago'));
    }

    public function test_pdf_service_resolves_the_frontend_public_directory(): void
    {
        $this->assertSame(public_path(), config('dompdf.public_path'));
        $this->assertInstanceOf(\Dompdf\Dompdf::class, app('dompdf'));
    }
}
