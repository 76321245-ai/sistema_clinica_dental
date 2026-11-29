@extends('layouts.app')

@section('titulo', 'Historial Clínico Odontológico')
@section('titulo_pagina', 'Historial Clínico')

@section('content')

@php
    $esPaciente = auth()->check() && auth()->user()->isPaciente();
@endphp

    <!-- Selector de paciente (solo staff) -->
    @if(!$esPaciente)
    <div class="actions-bar">
        <div style="display: flex; gap: 12px; align-items: center; flex: 1; flex-wrap: wrap;">
            <div style="min-width: 260px; flex: 1; max-width: 420px;">
                <label for="selectPacienteHistorial" style="display: block; font-size: 12px; font-weight: 700; color: #64748b; margin-bottom: 4px;">
                    <i class="fa-solid fa-hospital-user"></i> Seleccionar Paciente
                </label>
                <select id="selectPacienteHistorial" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 12px; font-size: 14px; font-weight: 600; background: #f8fafc;">
                    <option value="">-- Seleccione un paciente para consultar su historial --</option>
                    @foreach($pacientes as $p)
                        <option value="{{ $p->idpaciente }}" {{ (string)($selectedPacienteId ?? '') === (string)$p->idpaciente ? 'selected' : '' }}>
                            #{{ $p->idpaciente }} - {{ $p->nompaciente }} (DNI: {{ $p->dni }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <button type="button" class="btn edit" id="btnNuevoHistorial" disabled>
                <i class="fa-solid fa-file-medical"></i> Registrar Historial
            </button>
            <button type="button" class="btn secondary" id="btnNuevoDiagnostico" disabled>
                <i class="fa-solid fa-stethoscope"></i> Registrar Diagnóstico
            </button>
            <button type="button" class="btn warning" id="btnNuevoTratamientoHist" disabled>
                <i class="fa-solid fa-tooth"></i> Registrar Tratamiento
            </button>
        </div>
    </div>
    @endif

    <!-- Resumen del paciente seleccionado -->
    <div id="panelResumenPaciente" class="clinical-header-card" style="display: none;">
        <div>
            <h2 id="histNombrePaciente" style="font-size: 20px; font-weight: 800; color: #0f172a;">-</h2>
            <div class="clinical-patient-meta">
                <span><i class="fa-solid fa-id-card"></i> <strong>ID:</strong> <span id="histIdPaciente">-</span></span>
                <span><i class="fa-solid fa-address-card"></i> <strong>DNI:</strong> <span id="histDniPaciente">-</span></span>
                <span><i class="fa-solid fa-phone"></i> <strong>Teléfono:</strong> <span id="histTelefonoPaciente">-</span></span>
                <span><i class="fa-solid fa-location-dot"></i> <strong>Dirección:</strong> <span id="histDireccionPaciente">-</span></span>
                <span><i class="fa-solid fa-envelope"></i> <strong>Correo:</strong> <span id="histCorreoPaciente">-</span></span>
            </div>
        </div>
        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <span class="status-pill confirmada" id="badgeTotalHistoriales">0 Historiales</span>
            <span class="status-pill pendiente" id="badgeTotalDiagnosticos">0 Diagnósticos</span>
            <span class="status-pill atendido" id="badgeTotalTratamientos">0 Tratamientos</span>
        </div>
    </div>

    <div id="placeholderSinPaciente" class="dash-panel" style="text-align: center; padding: 48px 24px;">
        <i class="fa-solid fa-notes-medical" style="font-size: 42px; color: var(--primary); margin-bottom: 12px;"></i>
        <h3 style="font-size: 18px; font-weight: 700; color: #0f172a; margin-bottom: 6px;">Consulta de Historial Clínico Odontológico</h3>
        <p style="font-size: 14px; color: #64748b;">Seleccione un paciente para ver y gestionar sus antecedentes clínicos, diagnósticos y tratamientos anteriores.</p>
    </div>

    <!-- Pestañas de contenido clínico -->
    <div id="contenidoClinico" style="display: none;">
        <div class="clinical-tabs">
            <div class="filter-pills" id="tabsClinicas">
                <button type="button" class="pill-btn active" data-tab="tab-historiales">
                    <i class="fa-solid fa-file-medical"></i> Antecedentes y Observaciones
                </button>
                <button type="button" class="pill-btn" data-tab="tab-diagnosticos">
                    <i class="fa-solid fa-stethoscope"></i> Diagnósticos
                </button>
                <button type="button" class="pill-btn" data-tab="tab-tratamientos">
                    <i class="fa-solid fa-tooth"></i> Historial de Tratamientos
                </button>
            </div>
        </div>

        <!-- Tab 1: Antecedentes y Observaciones (CP-022, CP-023) -->
        <div id="tab-historiales" class="tab-pane-clinica">
            <div id="listaHistoriales" class="clinical-grid"></div>
        </div>

        <!-- Tab 2: Diagnósticos (CP-024) -->
        <div id="tab-diagnosticos" class="tab-pane-clinica" style="display: none;">
            <div id="listaDiagnosticos" class="clinical-grid"></div>
        </div>

        <!-- Tab 3: Historial de Tratamientos (CP-025, CP-026) -->
        <div id="tab-tratamientos" class="tab-pane-clinica" style="display: none;">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cita / Fecha</th>
                            <th>Tipo de Tratamiento</th>
                            <th>Descripción</th>
                            <th>Odontólogo</th>
                            <th>Costo</th>
                            <th>Observaciones</th>
                        </tr>
                    </thead>
                    <tbody id="tablaHistorialTratamientos"></tbody>
                </table>
            </div>
        </div>
    </div>

    @if(!$esPaciente)
    <!-- Modal Registrar Historial Clínico (CP-022) -->
    <div id="modalHistorial" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fa-solid fa-file-medical" style="color: var(--primary); margin-right: 8px;"></i>Registrar Historial Clínico</h2>
                <span class="cerrar-modal-hist" data-modal="modalHistorial" style="cursor: pointer; font-size: 24px; color: #94a3b8;">&times;</span>
            </div>
            <div class="modal-body">
                <div id="alertaHistorial" class="inline-alert"></div>

                <div class="form-grid-2">
                    <div>
                        <label for="histOdontologo">Odontólogo Responsable</label>
                        <select id="histOdontologo">
                            <option value="">-- Seleccione odontólogo --</option>
                            @foreach($odontologos as $o)
                                <option value="{{ $o->idodontologo }}">{{ $o->nomodontologo }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="histFechaRegistro">Fecha de Registro <span style="color: #ef4444;">*</span></label>
                        <input type="date" id="histFechaRegistro" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>

                <label for="histAlergias">Alergias / Condiciones</label>
                <input type="text" id="histAlergias" placeholder="Ej: Penicilina, anestesia local, ninguna">

                <label for="histAntecedentes">Antecedentes Médicos y Odontológicos <span style="color: #ef4444;">*</span></label>
                <textarea id="histAntecedentes" placeholder="Describa antecedentes relevantes del paciente..." required></textarea>

                <label for="histObservaciones">Observaciones Clínicas <span style="color: #ef4444;">*</span></label>
                <textarea id="histObservaciones" placeholder="Observaciones del examen clínico inicial..." required></textarea>

                <br><br>
                <button type="button" class="btn edit" id="btnGuardarHistorial" style="width: 100%; justify-content: center; padding: 12px;">
                    <i class="fa-solid fa-check"></i> Guardar Historial Clínico
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Registrar Diagnóstico (CP-024) -->
    <div id="modalDiagnostico" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fa-solid fa-stethoscope" style="color: #4338ca; margin-right: 8px;"></i>Registrar Diagnóstico</h2>
                <span class="cerrar-modal-hist" data-modal="modalDiagnostico" style="cursor: pointer; font-size: 24px; color: #94a3b8;">&times;</span>
            </div>
            <div class="modal-body">
                <div id="alertaDiagnostico" class="inline-alert"></div>

                <div class="form-grid-2">
                    <div>
                        <label for="diagOdontologo">Odontólogo</label>
                        <select id="diagOdontologo">
                            <option value="">-- Seleccione odontólogo --</option>
                            @foreach($odontologos as $o)
                                <option value="{{ $o->idodontologo }}">{{ $o->nomodontologo }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="diagFecha">Fecha <span style="color: #ef4444;">*</span></label>
                        <input type="date" id="diagFecha" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div>
                        <label for="diagCita">Cita Asociada (Opcional)</label>
                        <select id="diagCita">
                            <option value="">-- Sin cita asociada --</option>
                        </select>
                    </div>
                    <div>
                        <label for="diagPieza">Pieza Dental / Zona</label>
                        <input type="text" id="diagPieza" placeholder="Ej: Pieza 16, Arcada inferior">
                    </div>
                </div>

                <label for="diagDescripcion">Descripción del Diagnóstico <span style="color: #ef4444;">*</span></label>
                <textarea id="diagDescripcion" placeholder="Describa el diagnóstico odontológico encontrado..." required></textarea>

                <label for="diagObservaciones">Observaciones / Plan Sugerido</label>
                <textarea id="diagObservaciones" placeholder="Indicaciones adicionales..."></textarea>

                <br><br>
                <button type="button" class="btn edit" id="btnGuardarDiagnostico" style="width: 100%; justify-content: center; padding: 12px;">
                    <i class="fa-solid fa-check"></i> Guardar Diagnóstico
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Registrar Tratamiento desde Historial (CP-025) -->
    <div id="modalTratamientoHist" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fa-solid fa-tooth" style="color: #f59e0b; margin-right: 8px;"></i>Registrar Tratamiento</h2>
                <span class="cerrar-modal-hist" data-modal="modalTratamientoHist" style="cursor: pointer; font-size: 24px; color: #94a3b8;">&times;</span>
            </div>
            <div class="modal-body">
                <div id="alertaTratamientoHist" class="inline-alert"></div>

                <div class="form-grid-2">
                    <div>
                        <label for="histIdTratamiento">ID Tratamiento <span style="color: #ef4444;">*</span></label>
                        <input type="text" id="histIdTratamiento" maxlength="4" placeholder="Ej: T033" required>
                    </div>
                    <div>
                        <label for="histCitaTrat">Cita del Paciente <span style="color: #ef4444;">*</span></label>
                        <select id="histCitaTrat" required>
                            <option value="">Seleccione una cita</option>
                        </select>
                    </div>
                </div>

                <label for="histTipoTratamiento">Tipo de Tratamiento <span style="color: #ef4444;">*</span></label>
                <select id="histTipoTratamiento" required>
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

                <label for="histDescTrat">Descripción del Tratamiento <span style="color: #ef4444;">*</span></label>
                <input type="text" id="histDescTrat" placeholder="Ej: Restauración con resina en pieza 16" required>

                <label for="histCostoTrat">Costo (S/.) <span style="color: #ef4444;">*</span></label>
                <input type="text" id="histCostoTrat" inputmode="decimal" maxlength="11" placeholder="Ej: 180.00" aria-describedby="limiteCostoHist" required>
                <small id="limiteCostoHist">Hasta S/ 99999999.99 y 2 decimales.</small>

                <label for="histObsTrat">Observaciones Clínicas <span style="color: #ef4444;">*</span></label>
                <input type="text" id="histObsTrat" placeholder="Ej: Evolución favorable" required>

                <br><br>
                <button type="button" class="btn edit" id="btnGuardarTratamientoHist" style="width: 100%; justify-content: center; padding: 12px;">
                    <i class="fa-solid fa-check"></i> Guardar Tratamiento
                </button>
            </div>
        </div>
    </div>
    @endif

@endsection

@push('scripts')
    <script>
        window.HISTORIAL_PACIENTE_INICIAL = @json($selectedPacienteId ?? null);
    </script>
    <script src="{{ asset('js/historial.js') }}?v={{ file_exists(public_path('js/historial.js')) ? filemtime(public_path('js/historial.js')) : 1 }}"></script>
@endpush
