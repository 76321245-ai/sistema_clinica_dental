@extends('layouts.app')

@section('titulo', 'Citas')
@section('titulo_pagina', 'Citas')

@section('content')
<p class="module-hint">Busca por paciente, odontólogo, fecha o estado. Reprograma y cancela desde Opciones.</p>

    <div class="actions-bar">

        <div class="input-box">
            <i class="fa fa-search"></i>
            <input aria-label="Buscar cita por paciente u odontólogo" type="text" id="buscarCita" placeholder="Buscar cita por paciente u odontólogo">
        </div>

        <button class="btn edit" id="btnNuevo">
            <i class="fa fa-plus"></i>
            Nueva Cita
        </button>

    </div>

    <div class="table-container">

        <table>

            <thead><tr><th>Paciente</th><th>Fecha y hora</th><th>Odontólogo</th><th>Estado</th><th aria-label="Acciones">Acciones</th></tr></thead>

            <tbody id="tablaCitas">
            </tbody>

        </table>

    </div>

    <!-- Modal Crear / Editar Cita -->
    <div id="modalCita" class="modal">

        <div class="modal-content">

            <div class="modal-header">
                <h2 id="tituloModal">Nueva Cita</h2>
                <span id="cerrarModal">&times;</span>
            </div>

            <div class="modal-body">

                <div id="alertaCita" class="inline-alert"></div>

                <label for="idCita">ID Cita <span style="color: #ef4444;">*</span></label>
                <input aria-label="Ej: C046" type="text" id="idCita" maxlength="4" placeholder="Ej: C046" required>

                <label for="selectPaciente">Paciente <span style="color: #ef4444;">*</span></label>
                <select id="selectPaciente" required>
                    <option value="">Seleccione un paciente</option>
                </select>

                <label for="selectOdontologo">Odontólogo <span style="color: #ef4444;">*</span></label>
                <select id="selectOdontologo" required>
                    <option value="">Seleccione un odontólogo</option>
                </select>

                <div class="form-grid-2">
                    <div>
                        <label for="fecha">Fecha <span style="color: #ef4444;">*</span></label>
                        <input type="date" id="fecha" min="{{ date('Y-m-d') }}" required>
                    </div>
                    <div>
                        <label for="hora">Hora <span style="color: #ef4444;">*</span></label>
                        <input type="time" id="hora" required>
                    </div>
                </div>

                <label for="motivo">Motivo de Consulta <span style="color: #ef4444;">*</span></label>
                <input aria-label="Ej: Curación de resina, limpieza, dolor molar" type="text" id="motivo" placeholder="Ej: Curación de resina, limpieza, dolor molar" required>

                <label for="estado">Estado <span style="color: #ef4444;">*</span></label>
                <select id="estado" required>
                    <option value="pendiente">Pendiente</option>
                    <option value="confirmada">Confirmada</option>
                    <option value="atendido">Atendido</option>
                    <option value="cancelada">Cancelada</option>
                </select>

                <br><br>

                <button class="btn edit" id="guardarCita" style="width: 100%; justify-content: center; padding: 12px;">
                    <i class="fa-solid fa-check"></i>
                    Guardar Cita
                </button>

            </div>

        </div>

    </div>

    <!-- Modal Reprogramar Cita (CP-020) -->
    <div id="modalReprogramarCita" class="modal">

        <div class="modal-content" style="max-width: 440px;">

            <div class="modal-header">
                <h2><i class="fa-regular fa-calendar-check" style="color: #f59e0b; margin-right: 8px;"></i>Reprogramar Cita</h2>
                <span id="cerrarModalReprogramar" style="cursor: pointer; font-size: 24px; color: #94a3b8;">&times;</span>
            </div>

            <div class="modal-body">

                <div id="alertaReprogramar" class="inline-alert"></div>

                <input type="hidden" id="reprogramarIdCita">

                <p id="reprogramarInfo" style="font-size: 13px; color: #475569; margin-bottom: 12px;"></p>

                <div class="form-grid-2">
                    <div>
                        <label for="reprogramarFecha">Nueva Fecha <span style="color: #ef4444;">*</span></label>
                        <input type="date" id="reprogramarFecha" min="{{ date('Y-m-d') }}" required>
                    </div>
                    <div>
                        <label for="reprogramarHora">Nueva Hora <span style="color: #ef4444;">*</span></label>
                        <input type="time" id="reprogramarHora" required>
                    </div>
                </div>

                <br><br>

                <button class="btn edit" id="btnGuardarReprogramar" style="width: 100%; justify-content: center; padding: 12px;">
                    <i class="fa-solid fa-calendar-day"></i>
                    Confirmar Reprogramación
                </button>

            </div>

        </div>

    </div>

@endsection

@push('scripts')
    <script src="{{ asset('js/citas.js') }}?v={{ file_exists(public_path('js/citas.js')) ? filemtime(public_path('js/citas.js')) : 1 }}"></script>
@endpush
