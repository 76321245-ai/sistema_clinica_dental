@extends('layouts.app')

@section('titulo', 'Reportes')
@section('titulo_pagina', 'Reportes y Estadísticas')

@section('content')

    <div class="report-filters-card">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 16px;">
            <div>
                <h2 style="font-size: 17px; font-weight: 800; color: #0f172a;">
                    <i class="fa-solid fa-chart-column" style="color: var(--primary); margin-right: 6px;"></i>
                    Generador de Reportes Clínicos
                </h2>
                <p style="font-size: 13px; color: #64748b; margin-top: 2px;">
                    Seleccione el módulo, el periodo a consultar y genere el reporte en pantalla o exporte en PDF.
                </p>
            </div>

            <div class="filter-pills" id="selectorTipoReporte">
                <button type="button" class="pill-btn active" data-tipo="pacientes">
                    <i class="fa-solid fa-users"></i> Pacientes
                </button>
                <button type="button" class="pill-btn" data-tipo="citas">
                    <i class="fa-solid fa-calendar-days"></i> Citas
                </button>
                <button type="button" class="pill-btn" data-tipo="ingresos">
                    <i class="fa-solid fa-sack-dollar"></i> Ingresos
                </button>
            </div>
        </div>

        <div id="alertaReporte" class="inline-alert"></div>

        <div class="report-filters-grid">
            <div class="report-field">
                <label for="periodoRapido">Periodo</label>
                <select id="periodoRapido">
                    <option value="todo">Todo el historial</option>
                    <option value="hoy">Hoy</option>
                    <option value="mes">Este mes</option>
                    <option value="anio">Este año</option>
                    <option value="anio_2025">Año 2025</option>
                    <option value="personalizado">Personalizado</option>
                </select>
            </div>

            <div class="report-field">
                <label for="fechaInicio">Fecha Inicial</label>
                <input type="date" id="fechaInicio">
            </div>

            <div class="report-field">
                <label for="fechaFin">Fecha Final</label>
                <input type="date" id="fechaFin">
            </div>

            <div class="report-field">
                <label for="formatoReporte">Formato de Salida</label>
                <select id="formatoReporte">
                    <option value="pantalla">Vista en Pantalla</option>
                    <option value="pdf">PDF Descargable</option>
                </select>
            </div>

            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <button type="button" class="btn edit" id="btnGenerarReporte" style="flex: 1; justify-content: center;">
                    <i class="fa-solid fa-play"></i> Generar
                </button>
                <button type="button" class="btn delete" id="btnExportarPdf" style="flex: 1; justify-content: center;">
                    <i class="fa-solid fa-file-pdf"></i> Exportar PDF
                </button>
            </div>
        </div>
    </div>

    <!-- Tarjetas de resumen del reporte -->
    <div class="report-summary-grid" id="resumenReporte"></div>

    <!-- Desglose por método de pago (solo ingresos) -->
    <div class="dash-panel" id="panelDesgloseMetodos" style="display: none; margin-bottom: 20px;">
        <div class="dash-panel-header" style="margin-bottom: 12px;">
            <div class="dash-panel-title">
                <i class="fa-solid fa-wallet"></i>
                <span>Ingresos por Método de Pago</span>
            </div>
        </div>
        <div id="contenidoDesgloseMetodos" style="display: flex; gap: 12px; flex-wrap: wrap;"></div>
    </div>

    <!-- Tabla de resultados -->
    <div class="table-container">
        <table>
            <thead id="theadReporte"></thead>
            <tbody id="tbodyReporte"></tbody>
        </table>
    </div>

@endsection

@push('scripts')
    <script src="{{ asset('js/reportes.js') }}?v={{ file_exists(public_path('js/reportes.js')) ? filemtime(public_path('js/reportes.js')) : 1 }}"></script>
@endpush
