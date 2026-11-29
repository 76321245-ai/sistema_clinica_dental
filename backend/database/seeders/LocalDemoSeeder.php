<?php

namespace Database\Seeders;

use RuntimeException;

class LocalDemoSeeder extends DeploymentDemoSeeder
{
    protected function passwords(): array
    {
        return [
            'administrador' => 'DemoAdmin2026!',
            'odontologo' => 'DemoOdonto2026!',
            'paciente' => 'DemoPaciente2026!',
        ];
    }

    public function run(): void
    {
        $host = strtolower((string) parse_url(config('app.url'), PHP_URL_HOST));

        if (!app()->environment('local', 'testing')
            || !in_array($host, ['localhost', '127.0.0.1', '::1', '[::1]'], true)) {
            throw new RuntimeException('Las cuentas públicas de prueba solo se crean en una instalación local. Revisa APP_ENV=local y APP_URL=http://127.0.0.1:8000.');
        }

        parent::run();
    }
}
