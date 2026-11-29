@extends('layouts.app')

@section('titulo', 'Pagos')
@section('titulo_pagina', 'Pagos')

@section('content')
<p class="module-hint">Consulta los pagos y encuentra sus comprobantes en Opciones.</p>

@php
    $esPaciente = auth()->check() && auth()->user()->isPaciente();
@endphp

    <div class="actions-bar">

        <div style="display: flex; gap: 12px; align-items: center; flex: 1; flex-wrap: wrap;">
            <div class="input-box" style="max-width: 280px;">
                <i class="fa fa-search"></i>
                <input aria-label="Buscar paciente, DNI o concepto" type="text" id="buscarPago" placeholder="Filtrar tabla por paciente o concepto">
            </div>

        </div>

        @if(!$esPaciente)
        <button class="btn edit" id="btnNuevo">
            <i class="fa fa-plus"></i>
            Nuevo Pago
        </button>
        @endif

    </div>

    <div class="table-container">

        <table>

            <thead><tr><th>Paciente</th><th>Tratamiento</th><th>Fecha</th><th>Método</th><th>Importe</th><th aria-label="Acciones">Acciones</th></tr></thead>

            <tbody id="tablaPagos">
            </tbody>

        </table>

    </div>

    @if(!$esPaciente)
    <div id="modalPago" class="modal">

        <div class="modal-content">

            <div class="modal-header">
                <h2 id="tituloModal">Nuevo Pago</h2>
                <span id="cerrarModal">&times;</span>
            </div>

            <div class="modal-body">

                <div id="alertaPago" class="inline-alert"></div>

                <label for="idPago">ID Pago <span style="color: #ef4444;">*</span></label>
                <input aria-label="Ej: P033" type="text" id="idPago" maxlength="4" placeholder="Ej: P033" required>

                <label for="selectTratamiento">Tratamiento Asociado <span style="color: #ef4444;">*</span></label>
                <select id="selectTratamiento" required>
                    <option value="">Seleccione un tratamiento</option>
                </select>

                <div class="form-grid-2">
                    <div>
                        <label for="cuota">Número de Cuota <span style="color: #ef4444;">*</span></label>
                        <input aria-label="Ej: 1" type="text" id="cuota" inputmode="numeric" maxlength="3" pattern="[0-9]{1,3}" placeholder="Ej: 1" aria-describedby="limiteCuota" required>
                        <small id="limiteCuota">Número entero de 1 a 127.</small>
                    </div>
                    <div>
                        <label for="fecha">Fecha de Pago <span style="color: #ef4444;">*</span></label>
                        <input type="date" id="fecha" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div>
                        <label for="metodoPago">Método de Pago <span style="color: #ef4444;">*</span></label>
                        <select id="metodoPago" required>
                            <option value="Efectivo">Efectivo</option>
                            <option value="Tarjeta">Tarjeta</option>
                            <option value="Transferencia">Transferencia</option>
                            <option value="Yape">Yape</option>
                            <option value="Plin">Plin</option>
                        </select>
                    </div>
                    <div>
                        <label for="importe">Importe (S/.) <span style="color: #ef4444;">*</span></label>
                        <input aria-label="Ej: 150.00" type="text" id="importe" inputmode="decimal" maxlength="11" placeholder="Ej: 150.00" aria-describedby="limiteImporte" required>
                        <small id="limiteImporte">Hasta S/ 99999999.99 y 2 decimales.</small>
                    </div>
                </div>

                <br><br>

                <button class="btn edit" id="guardarPago" style="width: 100%; justify-content: center; padding: 12px;">
                    <i class="fa-solid fa-check"></i>
                    Guardar Pago
                </button>

            </div>

        </div>

    </div>
    @endif

@endsection

@push('scripts')
    <script src="{{ asset('js/pagos.js') }}?v={{ file_exists(public_path('js/pagos.js')) ? filemtime(public_path('js/pagos.js')) : 1 }}"></script>
@endpush
