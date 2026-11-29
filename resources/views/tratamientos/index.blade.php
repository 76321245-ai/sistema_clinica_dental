@extends('layouts.app')

@section('titulo', 'Tratamientos')
@section('titulo_pagina', 'Tratamientos')

@section('content')
<p class="module-hint">Consulta los tratamientos y sus costos. Las opciones de cada registro están en Opciones.</p>

    <div class="actions-bar">

        <div style="display: flex; gap: 12px; align-items: center; flex: 1; flex-wrap: wrap;">
            <div class="input-box" style="max-width: 300px;">
                <i class="fa fa-search"></i>
                <input aria-label="Buscar tratamiento o paciente" type="text" id="buscarTratamiento" placeholder="Buscar tratamiento o paciente">
            </div>

            <div style="min-width: 240px;">
                <select id="filtroPacienteTratamiento" style="width: 100%; padding: 10px 14px; border: 1px solid #e2e8f0; border-radius: 12px; font-size: 13.5px; font-weight: 600; background: #f8fafc;">
                    <option value="">Todos los pacientes (Historial completo)</option>
                </select>
            </div>
        </div>

        <button class="btn edit" id="btnNuevo">
            <i class="fa fa-plus"></i>
            Nuevo Tratamiento
        </button>

    </div>

    <div class="table-container">

        <table>

            <thead><tr><th>Tratamiento</th><th>Paciente</th><th>Tipo</th><th>Costo</th><th aria-label="Acciones">Acciones</th></tr></thead>

            <tbody id="tablaTratamientos">
            </tbody>

        </table>

    </div>

    <div id="modalTratamiento" class="modal">

        <div class="modal-content">

            <div class="modal-header">
                <h2 id="tituloModal">Nuevo Tratamiento</h2>
                <span id="cerrarModal">&times;</span>
            </div>

            <div class="modal-body">

                <div id="alertaTratamiento" class="inline-alert"></div>

                <div class="form-grid-2">
                    <div>
                        <label for="idTratamiento">ID Tratamiento <span style="color: #ef4444;">*</span></label>
                        <input aria-label="Ej: T033" type="text" id="idTratamiento" maxlength="4" placeholder="Ej: T033" required>
                    </div>
                    <div>
                        <label for="selectCita">Cita Asociada <span style="color: #ef4444;">*</span></label>
                        <select id="selectCita" required>
                            <option value="">Seleccione una cita</option>
                        </select>
                    </div>
                </div>

                <label for="tipoTratamiento">Tipo de Tratamiento <span style="color: #ef4444;">*</span></label>
                <select id="tipoTratamiento" required>
                    <option value="">Seleccione un tipo de tratamiento</option>
                    <option value="Limpieza / Profilaxis">Limpieza / Profilaxis</option>
                    <option value="Curación / Restauración">Curación / Restauración</option>
                    <option value="Endodoncia">Endodoncia</option>
                    <option value="Ortodoncia">Ortodoncia</option>
                    <option value="Extracción">Extracción</option>
                    <option value="Implante Dental">Implante Dental</option>
                    <option value="Blanqueamiento">Blanqueamiento</option>
                    <option value="Periodoncia">Periodoncia</option>
                    <option value="Prótesis Dental">Prótesis Dental</option>
                    <option value="Otro">Otro</option>
                </select>

                <label for="descripcion">Descripción del Tratamiento <span style="color: #ef4444;">*</span></label>
                <input aria-label="Ej: Profilaxis y destartraje ultrasónico" type="text" id="descripcion" placeholder="Ej: Profilaxis y destartraje ultrasónico" required>

                <label for="costo">Costo (S/.) <span style="color: #ef4444;">*</span></label>
                <input aria-label="Ej: 150.00" type="text" id="costo" inputmode="decimal" maxlength="11" placeholder="Ej: 150.00" aria-describedby="limiteCosto" required>
                <small id="limiteCosto">Hasta S/ 99999999.99 y 2 decimales.</small>

                <label for="observaciones">Observaciones Clínicas <span style="color: #ef4444;">*</span></label>
                <input aria-label="Ej: Sesión completada, control en 6 meses" type="text" id="observaciones" placeholder="Ej: Sesión completada, control en 6 meses" required>

                <br><br>

                <button class="btn edit" id="guardarTratamiento" style="width: 100%; justify-content: center; padding: 12px;">
                    <i class="fa-solid fa-check"></i>
                    Guardar Tratamiento
                </button>

            </div>

        </div>

    </div>

@endsection

@push('scripts')
    <script src="{{ asset('js/tratamientos.js') }}?v={{ file_exists(public_path('js/tratamientos.js')) ? filemtime(public_path('js/tratamientos.js')) : 1 }}"></script>
@endpush
