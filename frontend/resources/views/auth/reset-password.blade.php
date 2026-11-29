<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Crear una nueva contraseña para el sistema de la Clínica Odontológica">
    <title>Nueva contraseña - Clínica Odontológica</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/clean.css') }}?v={{ filemtime(public_path('css/clean.css')) }}">
</head>

<body>
<main class="login-container">
    <div class="login-box">

        <div class="logo">
            <img src="{{ asset('img/logo-clinica.svg') }}" alt="" width="48" height="48">
            <h1>NUEVA CONTRASEÑA</h1>
        </div>

        @if ($errors->any())
            <div class="alert-error" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <label for="email">Correo</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email', $email) }}"
                   autocomplete="email" required>

            <label for="password">Nueva contraseña</label>
            <input type="password" id="password" name="password"
                   autocomplete="new-password" required>

            <label for="password_confirmation">Confirmar contraseña</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   autocomplete="new-password" required>

            <button type="submit" class="btn edit">Restablecer contraseña</button>
        </form>

    </div>
</main>
</body>
</html>
