<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Inicio de sesión del sistema de la Clínica Odontológica">
    <title>Iniciar Sesión - Clínica Odontológica</title>

    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/clean.css') }}?v={{ filemtime(public_path('css/clean.css')) }}">
</head>

<body>
<main class="login-container">
    <div class="login-box">

        <div class="logo">
            <img src="{{ asset('img/logo-clinica-glow.svg') }}" alt="Logo Clínica" width="60" height="60">
            <h1>CLÍNICA ODONTOLÓGICA</h1>
        </div>

        @if (session('status'))
            <div class="alert-success" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-error" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <label for="email">Correo</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}"
                   autocomplete="email" required>

            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password"
                   autocomplete="current-password" required>

            <button type="submit" class="btn edit">Iniciar Sesión</button>
        </form>

        <p class="enlace"><a href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a></p>

    </div>
</main>
</body>
</html>