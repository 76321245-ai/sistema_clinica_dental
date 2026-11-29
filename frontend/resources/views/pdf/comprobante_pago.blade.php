<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de Pago {{ $pago->idpago }}</title>
    <style>
        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 12px;
            color: #1e293b;
            margin: 24px;
        }
        .header {
            border-bottom: 2px solid #1d68ff;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            color: #07152e;
            margin: 0;
        }
        .subtitle {
            font-size: 11px;
            color: #64748b;
            margin: 3px 0 0 0;
        }
        .receipt-badge {
            display: inline-block;
            background: #eff6ff;
            color: #1d68ff;
            border: 1px solid #bfdbfe;
            padding: 5px 12px;
            font-weight: bold;
            font-size: 13px;
        }
        .info-box {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
        }
        .info-box td {
            padding: 10px 12px;
            vertical-align: top;
            width: 50%;
        }
        .section-label {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: 4px;
        }
        .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        .detail-table th {
            background: #07152e;
            color: #ffffff;
            text-align: left;
            padding: 8px 10px;
            font-size: 11px;
        }
        .detail-table td {
            border-bottom: 1px solid #e2e8f0;
            padding: 9px 10px;
            font-size: 11.5px;
        }
        .total-box {
            text-align: right;
            border-top: 2px solid #07152e;
            padding-top: 10px;
        }
        .total-amount {
            font-size: 20px;
            font-weight: bold;
            color: #059669;
        }
        .footer {
            margin-top: 32px;
            font-size: 10px;
            color: #94a3b8;
            text-align: center;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
        }
    </style>
</head>
<body>

@php
    $tratamiento = $pago->tratamiento;
    $cita = $tratamiento ? $tratamiento->cita : null;
    $paciente = $cita ? $cita->paciente : null;
    $odontologo = $cita ? $cita->odontologo : null;
@endphp

    <div class="header">
        <table class="header-table">
            <tr>
                <td>
                    <p class="title">CLÍNICA ODONTOLÓGICA</p>
                    <p class="subtitle">Comprobante de Pago por Servicios Odontológicos</p>
                </td>
                <td style="text-align: right;">
                    <span class="receipt-badge">COMPROBANTE N° {{ $pago->idpago }}</span>
                    <p class="subtitle" style="margin-top: 5px;">
                        Fecha de emisión: {{ \Carbon\Carbon::parse($pago->fecha)->format('d/m/Y') }}
                    </p>
                </td>
            </tr>
        </table>
    </div>

    <table class="info-box">
        <tr>
            <td>
                <div class="section-label">Paciente</div>
                <div><strong>{{ $paciente->nompaciente ?? 'No especificado' }}</strong></div>
                <div>DNI: {{ $paciente->dni ?? '-' }}</div>
                <div>Dirección: {{ $paciente->direccion ?? '-' }}</div>
            </td>
            <td>
                <div class="section-label">Atención y Pago</div>
                <div>Odontólogo: <strong>{{ $odontologo->nomodontologo ?? 'Staff Clínica' }}</strong></div>
                <div>Cita Asociada: {{ $cita->idcita ?? '-' }}</div>
                <div>Método de Pago: <strong>{{ $pago->metodo_pago ?? 'Efectivo' }}</strong></div>
            </td>
        </tr>
    </table>

    <table class="detail-table">
        <thead>
            <tr>
                <th>Cód. Tratamiento</th>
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
                        ({{ $tratamiento->tipo_tratamiento }})
                    @endif
                </td>
                <td>Cuota #{{ $pago->cuota }}</td>
                <td style="text-align: right;"><strong>S/. {{ number_format((float)$pago->importe, 2) }}</strong></td>
            </tr>
        </tbody>
    </table>

    <div class="total-box">
        <div class="section-label">Total Pagado</div>
        <div class="total-amount">S/. {{ number_format((float)$pago->importe, 2) }}</div>
    </div>

    <div class="footer">
        Gracias por confiar su salud bucal a Clínica Odontológica. Documento generado el {{ now()->format('d/m/Y H:i') }}.
    </div>

</body>
</html>
