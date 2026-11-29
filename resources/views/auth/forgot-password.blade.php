<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Recuperar la contraseña del sistema de la Clínica Odontológica">
    <title>Recuperar contraseña - Clínica Odontológica</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/clean.css') }}?v={{ filemtime(public_path('css/clean.css')) }}">
</head>

<body>
<main class="login-container">
    <div class="login-box">

        <div class="logo">
            <img src="{{ asset('img/logo-clinica.svg') }}" alt="" width="48" height="48">
            <h1>RECUPERAR CONTRASEÑA</h1>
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

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <label for="email">Correo</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}"
                   autocomplete="email" required>

            <button type="submit" class="btn edit">Enviar enlace de recuperación</button>
        </form>

        <p class="enlace"><a href="{{ route('login') }}">Volver a iniciar sesión</a></p>

    </div>
</main>
</body>
</html>
