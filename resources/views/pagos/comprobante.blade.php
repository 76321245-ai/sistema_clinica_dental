@extends('layouts.app')

@section('titulo', 'Comprobante de Pago #' . $pago->idpago)
@section('titulo_pagina', 'Comprobante de Pago')

@section('content')

@php
    $tratamiento = $pago->tratamiento;
    $cita = $tratamiento ? $tratamiento->cita : null;
    $paciente = $cita ? $cita->paciente : null;
    $odontologo = $cita ? $cita->odontologo : null;
@endphp

    <div class="actions-bar no-print">
        <a href="{{ route('pagos') }}" class="btn" style="background: #f1f5f9; color: #334155;">
            <i class="fa-solid fa-arrow-left"></i> Volver a Pagos
        </a>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button type="button" class="btn secondary" onclick="window.print()">
                <i class="fa-solid fa-print"></i> Imprimir
            </button>
            <a href="{{ route('pagos.comprobante.pdf', $pago->idpago) }}" class="btn edit">
                <i class="fa-solid fa-file-pdf"></i> Descargar Comprobante PDF
            </a>
        </div>
    </div>

    <div class="dash-panel" style="max-width: 720px; margin: 0 auto; border: 1px solid #cbd5e1;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px; border-bottom: 2px solid #e2e8f0; padding-bottom: 18px; margin-bottom: 20px;">
            <div>
                <h2 style="font-size: 22px; font-weight: 800; color: #07152e;">CLÍNICA ODONTOLÓGICA</h2>
                <p style="font-size: 13px; color: #64748b; margin-top: 4px;">Comprobante Oficial de Pago por Servicios Odontológicos</p>
            </div>
            <div style="text-align: right;">
                <span style="display: inline-block; background: #eff6ff; color: #1d68ff; padding: 6px 14px; border-radius: 10px; font-weight: 800; font-size: 15px;">
                    N° {{ $pago->idpago }}
                </span>
                <p style="font-size: 12.5px; color: #64748b; margin-top: 6px;">
                    Fecha de pago: <strong>{{ \Carbon\Carbon::parse($pago->fecha)->format('d/m/Y') }}</strong>
                </p>
            </div>
        </div>

        <div class="form-grid-2" style="margin-bottom: 20px; background: #f8fafc; padding: 16px; border-radius: 14px; border: 1px solid #e2e8f0;">
            <div>
                <p style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748b;">Datos del Paciente</p>
                <p style="font-size: 15px; font-weight: 700; color: #0f172a; margin-top: 4px;">{{ $paciente->nompaciente ?? 'No especificado' }}</p>
                <p style="font-size: 13px; color: #475569; margin-top: 2px;">DNI: <strong>{{ $paciente->dni ?? '-' }}</strong></p>
                <p style="font-size: 13px; color: #475569;">Dirección: {{ $paciente->direccion ?? '-' }}</p>
            </div>
            <div>
                <p style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748b;">Detalle de Atención</p>
                <p style="font-size: 14px; font-weight: 700; color: #0f172a; margin-top: 4px;">
                    Odontólogo: {{ $odontologo->nomodontologo ?? 'Staff Clínica' }}
                </p>
                <p style="font-size: 13px; color: #475569; margin-top: 2px;">Cita: {{ $cita->idcita ?? '-' }}</p>
                <p style="font-size: 13px; color: #475569;">Método de pago: <strong>{{ $pago->metodo_pago ?? 'Efectivo' }}</strong></p>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Código Tratamiento</th>
                    <th>Descripción del Tratamiento</th>
                    <th>Cuota</th>
                    <th style="text-align: right;">Importe</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>{{ $pago->idtratamiento }}</strong></td>
                    <td>
                        {{ $tratamiento->descripcion ?? 'Servicio odontológico' }}
                        @if($tratamiento && $tratamiento->tipo_tratamiento)
                            <br><small style="color: #64748b;">Tipo: {{ $tratamiento->tipo_tratamiento }}</small>
                        @endif
                    </td>
                    <td>Cuota #{{ $pago->cuota }}</td>
                    <td style="text-align: right;"><strong>S/. {{ number_format((float)$pago->importe, 2) }}</strong></td>
                </tr>
            </tbody>
        </table>

        <div style="display: flex; justify-content: flex-end; margin-top: 20px; padding-top: 16px; border-top: 2px solid #e2e8f0;">
            <div style="text-align: right;">
                <span style="font-size: 13px; color: #64748b; font-weight: 700; text-transform: uppercase;">Total Pagado</span>
                <div style="font-size: 28px; font-weight: 800; color: #10b981;">
                    S/. {{ number_format((float)$pago->importe, 2) }}
                </div>
            </div>
        </div>
    </div>

@endsection

@push('estilos')
<style>
    @media print {
        .sidebar, .top-bar, .no-print { display: none !important; }
        .main-content { margin-left: 0 !important; width: 100% !important; padding: 0 !important; }
    }
</style>
@endpush
