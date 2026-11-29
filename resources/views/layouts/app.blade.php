<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Inicio') · Clínica Odontológica</title>
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/clean.css') }}?v={{ filemtime(public_path('css/clean.css')) }}">
    @stack('estilos')
</head>
<body>
@php
    $rolUsuario = auth()->user()->rol ?? '';
    $esStaff = in_array($rolUsuario, ['administrador', 'odontologo'], true);
@endphp
<a class="skip-link" href="#contenido">Ir al contenido</a>
<div class="container">
    <aside class="sidebar" id="sidebar" aria-label="Menú principal">
        <a href="{{ route('dashboard') }}" class="brand"><span class="brand-icon"><i class="fa-solid fa-tooth" aria-hidden="true"></i></span><span>Clínica<span class="brand-subtitle">ODONTOLÓGICA</span></span></a>
        <nav class="sidebar-nav">
            <p class="nav-section">Día a día</p>
            <ul>
                <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><a href="{{ route('dashboard') }}"><i class="fa-solid fa-house" aria-hidden="true"></i><span>Inicio</span></a></li>
                <li class="{{ request()->routeIs('citas') ? 'active' : '' }}"><a href="{{ route('citas') }}"><i class="fa-regular fa-calendar" aria-hidden="true"></i><span>Agenda de citas</span></a></li>
                @if($esStaff)
                <li class="{{ request()->routeIs('pacientes', 'historial') ? 'active' : '' }}"><a href="{{ route('pacientes') }}"><i class="fa-solid fa-user-group" aria-hidden="true"></i><span>Pacientes</span></a></li>
                <li class="{{ request()->routeIs('tratamientos') ? 'active' : '' }}"><a href="{{ route('tratamientos') }}"><i class="fa-solid fa-tooth" aria-hidden="true"></i><span>Tratamientos</span></a></li>
                @else
                <li class="{{ request()->routeIs('historial') ? 'active' : '' }}"><a href="{{ route('historial') }}"><i class="fa-regular fa-folder-open" aria-hidden="true"></i><span>Mi historial</span></a></li>
                @endif
                <li class="{{ request()->routeIs('pagos*') ? 'active' : '' }}"><a href="{{ route('pagos') }}"><i class="fa-regular fa-credit-card" aria-hidden="true"></i><span>{{ $esStaff ? 'Pagos' : 'Mis pagos' }}</span></a></li>
            </ul>
            @if($esStaff)
            <p class="nav-section">Gestión</p>
            <ul>
                <li class="{{ request()->routeIs('reportes*') ? 'active' : '' }}"><a href="{{ route('reportes') }}"><i class="fa-solid fa-chart-simple" aria-hidden="true"></i><span>Reportes</span></a></li>
                <li class="{{ request()->routeIs('odontologos') ? 'active' : '' }}"><a href="{{ route('odontologos') }}"><i class="fa-solid fa-user-doctor" aria-hidden="true"></i><span>Equipo médico</span></a></li>
                @if($rolUsuario === 'administrador')
                <li class="{{ request()->routeIs('usuarios') ? 'active' : '' }}"><a href="{{ route('usuarios') }}"><i class="fa-solid fa-gear" aria-hidden="true"></i><span>Usuarios y accesos</span></a></li>
                @endif
            </ul>
            @endif
        </nav>
        <div class="sidebar-footer">
            <div class="user-badge"><span class="user-avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span><div class="user-info"><span class="user-name">{{ auth()->user()->name }}</span><span class="user-role">{{ ucfirst($rolUsuario) }}</span></div></div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn-logout" type="submit"><i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i> Cerrar sesión</button></form>
        </div>
    </aside>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <main class="main-content" id="contenido" tabindex="-1">
        <header class="top-bar"><div class="top-bar-left"><button type="button" class="btn-toggle-sidebar" id="btnToggleSidebar" aria-label="Abrir menú" aria-controls="sidebar" aria-expanded="false"><i class="fa-solid fa-bars" aria-hidden="true"></i></button><div><p class="page-eyebrow">CLÍNICA ODONTOLÓGICA</p><h1 class="page-title">@yield('titulo_pagina', 'Inicio')</h1></div></div><span class="today-label">{{ now()->locale('es')->isoFormat('D MMM YYYY') }}</span></header>
        @yield('content')
    </main>
</div>
<div id="toastRegion" class="toast-region" role="status" aria-live="polite" aria-atomic="true"></div>
<dialog id="confirmDialog" class="confirm-dialog" aria-labelledby="confirmTitle"><h2 id="confirmTitle">Confirmar acción</h2><p id="confirmMessage"></p><div class="dialog-actions"><button type="button" class="btn secondary" id="confirmNo">Volver</button><button type="button" class="btn delete" id="confirmYes">Confirmar</button></div></dialog>
<script>
    window.USER_ROLE = @json($rolUsuario);
    window.USER_PACIENTE_ID = @json(auth()->user()->idpaciente);
    window.USER_ODONTOLOGO_ID = @json(auth()->user()->idodontologo);
</script>
<script src="{{ asset('js/app-ui.js') }}?v={{ filemtime(public_path('js/app-ui.js')) }}"></script>
<script src="{{ asset('js/records.js') }}?v={{ filemtime(public_path('js/records.js')) }}"></script>
@stack('scripts')
</body>
</html>
