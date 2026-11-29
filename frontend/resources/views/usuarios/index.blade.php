@extends('layouts.app')

@section('titulo', 'Gestión de Usuarios')
@section('titulo_pagina', 'Gestión de Usuarios')

@section('content')
<p class="module-hint">Administra los accesos y el rol de cada persona.</p>

    <div class="actions-bar">

        <div style="display: flex; gap: 12px; align-items: center; flex: 1; flex-wrap: wrap;">
            <div class="input-box" style="max-width: 350px;">
                <i class="fa fa-search"></i>
                <input aria-label="Buscar por nombre, correo o rol..." type="text" id="buscarUsuario" placeholder="Buscar por nombre, correo o rol...">
            </div>

            <div class="filter-pills" id="filtroRoles">
                <button type="button" class="pill-btn active" data-role="all">Todos</button>
                <button type="button" class="pill-btn" data-role="administrador">Administradores</button>
                <button type="button" class="pill-btn" data-role="odontologo">Odontólogos</button>
                <button type="button" class="pill-btn" data-role="paciente">Pacientes</button>
            </div>
        </div>

        <button class="btn edit" id="btnNuevoUsuario">
            <i class="fa-solid fa-user-plus"></i>
            Nuevo Usuario
        </button>

    </div>

    <div class="table-container">

        <table>

            <thead><tr><th>Usuario</th><th>Rol</th><th>Vínculo</th><th>Registro</th><th aria-label="Acciones">Acciones</th></tr></thead>

            <tbody id="tablaUsuarios">
                <!-- Se llena dinámicamente con AJAX vía usuarios.js -->
            </tbody>

        </table>

    </div>

    <!-- ===================== MODAL USUARIO ===================== -->
    <div id="modalUsuario" class="modal">

        <div class="modal-content" style="max-width: 520px;">

            <div class="modal-header">
                <h2 id="tituloModalUsuario"><i class="fa-solid fa-user-gear" style="color: var(--primary); margin-right: 8px;"></i>Nuevo Usuario</h2>
                <span id="cerrarModalUsuario">&times;</span>
            </div>

            <div class="modal-body">

                <div id="alertaModalUsuario" style="display: none; padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; font-size: 13px; font-weight: 600;"></div>

                <input type="hidden" id="userId">

                <label>Nombre Completo <span style="color: #ef4444;">*</span></label>
                <input aria-label="Ej: Dra. Elena Pérez o Juan Torres" type="text" id="userName" placeholder="Ej: Dra. Elena Pérez o Juan Torres" required>

                <label>Correo Electrónico <span style="color: #ef4444;">*</span></label>
                <input aria-label="usuario@clinica.com" type="email" id="userEmail" placeholder="usuario@clinica.com" required>

                <div class="form-grid-2">
                    <div>
                        <label>Rol de Acceso <span style="color: #ef4444;">*</span></label>
                        <select id="userRol" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 10px; font-weight: 600;">
                            <option value="administrador">Administrador</option>
                            <option value="odontologo">Odontólogo</option>
                            <option value="paciente">Paciente</option>
                        </select>
                    </div>

                    <div>
                        <label id="labelPassword">Contraseña <span style="color: #ef4444;" id="reqPasswordStar">*</span></label>
                        <input aria-label="Mínimo 6 caracteres" type="password" id="userPassword" placeholder="Mínimo 6 caracteres">
                    </div>
                </div>

                <small id="helpPassword" style="display: none; color: #64748b; font-size: 11.5px; margin-top: 4px;">
                    <i class="fa-solid fa-circle-info"></i> Deja este campo vacío si no deseas cambiar la contraseña actual.
                </small>

                <!-- Campo dinámico: Vincular a Odontólogo -->
                <div id="grupoVinculoOdontologo" style="display: none; margin-top: 10px;">
                    <label>Vincular a Odontólogo de la Clínica</label>
                    <select id="userOdontologo" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 10px;">
                        <option value="">-- Sin vinculación directa --</option>
                        @foreach($odontologos as $od)
                            <option value="{{ $od->idodontologo }}">{{ $od->idodontologo }} - {{ $od->nomodontologo }} ({{ $od->especialidad }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Campo dinámico: Vincular a Paciente -->
                <div id="grupoVinculoPaciente" style="display: none; margin-top: 10px;">
                    <label>Vincular a Paciente Registrado</label>
                    <select id="userPaciente" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 10px;">
                        <option value="">-- Sin vinculación directa --</option>
                        @foreach($pacientes as $pac)
                            <option value="{{ $pac->idpaciente }}">{{ $pac->idpaciente }} - {{ $pac->nompaciente }} (DNI: {{ $pac->dni }})</option>
                        @endforeach
                    </select>
                </div>

                <br>

                <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 10px;">
                    <button type="button" class="btn" id="btnCancelarUsuario" style="background: #f1f5f9; color: #475569;">
                        Cancelar
                    </button>
                    <button type="button" class="btn edit" id="btnGuardarUsuario">
                        <i class="fa-solid fa-check"></i>
                        Guardar Usuario
                    </button>
                </div>

            </div>

        </div>

    </div>

@endsection

@push('scripts')
    <script src="{{ asset('js/usuarios.js') }}?v={{ file_exists(public_path('js/usuarios.js')) ? filemtime(public_path('js/usuarios.js')) : 1 }}"></script>
@endpush
