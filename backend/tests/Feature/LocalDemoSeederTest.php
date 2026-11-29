<?php

namespace Tests\Feature;

use Database\Seeders\LocalDemoSeeder;
use RuntimeException;
use Tests\TestCase;

class LocalDemoSeederTest extends TestCase
{
    public function test_public_demo_accounts_are_blocked_in_production(): void
    {
        app()->instance('env', 'production');
        config(['app.url' => 'http://127.0.0.1:8000']);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('solo se crean en una instalación local');
        (new LocalDemoSeeder)->run();
    }

    public function test_public_demo_accounts_are_blocked_for_an_internet_domain(): void
    {
        app()->instance('env', 'local');
        config(['app.url' => 'https://clinica.example.invalid']);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('solo se crean en una instalación local');
        (new LocalDemoSeeder)->run();
    }
}
