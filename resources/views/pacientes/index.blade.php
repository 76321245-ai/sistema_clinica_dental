@extends('layouts.app')

@section('titulo', 'Pacientes')
@section('titulo_pagina', 'Pacientes')

@section('content')
<p class="module-hint">Abre el nombre para ver la ficha y el historial. Usa Opciones para editar o gestionar un paciente.</p>

    <div class="actions-bar">

        <div class="input-box">
            <i class="fa fa-search"></i>
            <input aria-label="Buscar paciente por nombre, DNI o teléfono" type="text" id="buscarPaciente" placeholder="Buscar paciente por nombre, DNI o teléfono">
        </div>

        <button class="btn edit" id="btnNuevo">
            <i class="fa fa-plus"></i>
            Nuevo Paciente
        </button>

    </div>

    <div class="table-container">

        <table>

            <thead><tr><th>Paciente</th><th>DNI</th><th>Contacto</th><th aria-label="Acciones">Acciones</th></tr></thead>

            <tbody id="tablaPacientes">
            </tbody>

        </table>

    </div>

    <div id="modalPaciente" class="modal">

        <div class="modal-content">

            <div class="modal-header">
                <h2 id="tituloModal">Nuevo Paciente</h2>
                <span id="cerrarModal">&times;</span>
            </div>

            <div class="modal-body">

                <div id="alertaPaciente" class="inline-alert"></div>

                <label for="idPaciente">ID Paciente (numérico, máx. 5 dígitos) <span style="color: #ef4444;">*</span></label>
                <input aria-label="Ej: 2059" type="text" id="idPaciente" inputmode="numeric" maxlength="5" placeholder="Ej: 2059" required>

                <label for="nompaciente">Nombre <span style="color: #ef4444;">*</span></label>
                <input aria-label="Ej: Marilu Ortega" type="text" id="nompaciente" maxlength="40" placeholder="Ej: Marilu Ortega" required>

                <label for="direccion">Dirección <span style="color: #ef4444;">*</span></label>
                <input aria-label="Ej: Tambo" type="text" id="direccion" maxlength="40" placeholder="Ej: Tambo" required>

                <div class="form-grid-2">
                    <div>
                        <label for="dni">DNI (8 dígitos) <span style="color: #ef4444;">*</span></label>
                        <input aria-label="Ej: 76321245" type="text" id="dni" inputmode="numeric" maxlength="8" placeholder="Ej: 76321245" required>
                    </div>
                    <div>
                        <label for="telefono">Teléfono (9 dígitos) <span style="color: #ef4444;">*</span></label>
                        <input aria-label="Ej: 991234567" type="text" id="telefono" inputmode="numeric" maxlength="9" placeholder="Ej: 991234567" required>
                    </div>
                </div>

                <label for="correo">Correo (opcional)</label>
                <input aria-label="Ej: marilu.ortega@gmail.com" type="email" id="correo" maxlength="50" placeholder="Ej: marilu.ortega@gmail.com">

                <br><br>

                <button class="btn edit" id="guardarPaciente" style="width: 100%; justify-content: center; padding: 12px;">
                    <i class="fa-solid fa-check"></i>
                    Guardar
                </button>

            </div>

        </div>

    </div>

@endsection

@push('scripts')
    <script src="{{ asset('js/pacientes.js') }}?v={{ file_exists(public_path('js/pacientes.js')) ? filemtime(public_path('js/pacientes.js')) : 1 }}"></script>
@endpush
