<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('clinica:crear-admin', function () {
    $nombre = $this->ask('Nombre del administrador');
    $correo = $this->ask('Correo electrónico');
    $clave = $this->secret('Contraseña (mínimo 12 caracteres)');

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || mb_strlen($clave ?? '') < 12) {
        $this->error('Ingresa un correo válido y una contraseña de al menos 12 caracteres.');
        return 1;
    }

    \App\Models\User::updateOrCreate(
        ['email' => $correo],
        ['name' => $nombre, 'password' => $clave, 'rol' => 'administrador']
    );
    $this->info('Administrador creado o actualizado.');
})->purpose('Crear un administrador con contraseña interactiva');
