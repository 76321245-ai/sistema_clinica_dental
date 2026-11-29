@extends('layouts.app')

@section('titulo', 'Odontólogos')
@section('titulo_pagina', 'Odontólogos')

@section('content')
<p class="module-hint">Consulta y gestiona el equipo de la clínica.</p>

    <div class="actions-bar">

        <div class="input-box">
            <i class="fa fa-search"></i>
            <input aria-label="Buscar odontólogo por nombre o especialidad" type="text" id="buscarOdontologo" placeholder="Buscar odontólogo por nombre o especialidad">
        </div>

        <button class="btn edit" id="btnNuevo">
            <i class="fa fa-plus"></i>
            Nuevo Odontólogo
        </button>

    </div>

    <div class="table-container">

        <table>

            <thead><tr><th>Odontólogo</th><th>Especialidad</th><th>Teléfono</th><th>Tarifa</th><th aria-label="Acciones">Acciones</th></tr></thead>

            <tbody id="tablaOdontologos">
            </tbody>

        </table>

    </div>

    <div id="modalOdontologo" class="modal">

        <div class="modal-content">

            <div class="modal-header">
                <h2 id="tituloModal">Nuevo Odontólogo</h2>
                <span id="cerrarModal">&times;</span>
            </div>

            <div class="modal-body">

                <div id="alertaOdontologo" style="display: none; padding: 10px 14px; border-radius: 8px; margin-bottom: 12px; font-size: 13px; font-weight: 600;"></div>

                <label>ID Odontólogo <span style="color: #ef4444;">*</span></label>
                <input aria-label="Ej: O010" type="text" id="idOdontologo" maxlength="4" placeholder="Ej: O010" required>

                <label>Nombre Completo <span style="color: #ef4444;">*</span></label>
                <input aria-label="Ej: Dra. Elena Pérez" type="text" id="nomodontologo" maxlength="40" placeholder="Ej: Dra. Elena Pérez" required>

                <label>Especialidad <span style="color: #ef4444;">*</span></label>
                <input aria-label="Ej: Ortodoncia y Brackets" type="text" id="especialidad" maxlength="40" placeholder="Ej: Ortodoncia y Brackets" required>

                <label>Teléfono / Celular (9 dígitos) <span style="color: #ef4444;">*</span></label>
                <input aria-label="Ej: 987654321" type="text" id="telefono" maxlength="9" placeholder="Ej: 987654321" inputmode="numeric" required>

                <label>Tarifa de Consulta (S/.) <span style="color: #ef4444;">*</span></label>
                <input aria-label="Ej: 120.00" type="text" id="tarifa" maxlength="11" inputmode="decimal" placeholder="Ej: 120.00" required>

                <br><br>

                <button class="btn edit" id="guardarOdontologo" style="width: 100%; justify-content: center; padding: 12px;">
                    <i class="fa-solid fa-check"></i>
                    Guardar Odontólogo
                </button>

            </div>

        </div>

    </div>

@endsection

@push('scripts')
    <script src="{{ asset('js/odontologos.js') }}?v={{ file_exists(public_path('js/odontologos.js')) ? filemtime(public_path('js/odontologos.js')) : 1 }}"></script>
@endpush
