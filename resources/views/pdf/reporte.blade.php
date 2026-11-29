<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $titulo }}</title>
    <style>
        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 20px;
        }
        .header {
            border-bottom: 2px solid #1d68ff;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .clinic-name {
            font-size: 16px;
            font-weight: bold;
            color: #07152e;
            margin: 0;
        }
        .report-title {
            font-size: 14px;
            font-weight: bold;
            color: #1d68ff;
            margin: 3px 0 0 0;
        }
        .meta {
            font-size: 10px;
            color: #64748b;
            text-align: right;
        }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .summary-table td {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            text-align: center;
        }
        .kpi-label {
            font-size: 9px;
            text-transform: uppercase;
            color: #64748b;
            font-weight: bold;
        }
        .kpi-val {
            font-size: 15px;
            font-weight: bold;
            color: #0f172a;
            margin-top: 3px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-table th {
            background: #07152e;
            color: #ffffff;
            text-align: left;
            padding: 7px 8px;
            font-size: 10px;
        }
        .data-table td {
            border-bottom: 1px solid #e2e8f0;
            padding: 6px 8px;
            font-size: 10px;
        }
        .data-table tr:nth-child(even) td {
            background: #f8fafc;
        }
        .footer {
            margin-top: 22px;
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
        }
    </style>
</head>
<body>

    <div class="header">
        <table class="header-table">
            <tr>
                <td>
                    <p class="clinic-name">CLÍNICA ODONTOLÓGICA</p>
                    <p class="report-title">{{ $titulo }}</p>
                </td>
                <td class="meta">
                    <div>
                        <strong>Periodo:</strong>
                        @if($fecha_inicio || $fecha_fin)
                            {{ $fecha_inicio ?: 'Inicio' }} al {{ $fecha_fin ?: 'Actualidad' }}
                        @else
                            Todo el historial
                        @endif
                    </div>
                    <div><strong>Generado por:</strong> {{ $generado_por }}</div>
                    <div><strong>Fecha emisión:</strong> {{ $generado_en }}</div>
                </td>
            </tr>
        </table>
    </div>

    @if($tipo === 'pacientes')
        <table class="summary-table">
            <tr>
                <td>
                    <div class="kpi-label">Total Pacientes</div>
                    <div class="kpi-val">{{ $resumen['total_pacientes'] }}</div>
                </td>
                <td>
                    <div class="kpi-label">Con Correo</div>
                    <div class="kpi-val">{{ $resumen['con_correo'] }}</div>
                </td>
                <td>
                    <div class="kpi-label">Citas en Periodo</div>
                    <div class="kpi-val">{{ $resumen['total_citas_periodo'] }}</div>
                </td>
            </tr>
        </table>

        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>DNI</th>
                    <th>Teléfono</th>
                    <th>Dirección</th>
                    <th>Correo</th>
                    <th>Citas</th>
                </tr>
            </thead>
            <tbody>
                @forelse($registros as $p)
                    <tr>
                        <td>#{{ $p->idpaciente }}</td>
                        <td><strong>{{ $p->nompaciente }}</strong></td>
                        <td>{{ $p->dni ?? '-' }}</td>
                        <td>{{ $p->telefono ?? '-' }}</td>
                        <td>{{ $p->direccion ?? '-' }}</td>
                        <td>{{ $p->correo ?? '-' }}</td>
                        <td>{{ $p->citas_count ?? 0 }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center;">Sin registros en el periodo seleccionado.</td></tr>
                @endforelse
            </tbody>
        </table>
    @elseif($tipo === 'citas')
        <table class="summary-table">
            <tr>
                <td>
                    <div class="kpi-label">Total Citas</div>
                    <div class="kpi-val">{{ $resumen['total_citas'] }}</div>
                </td>
                <td>
                    <div class="kpi-label">Pendientes</div>
                    <div class="kpi-val">{{ $resumen['pendientes'] }}</div>
                </td>
                <td>
                    <div class="kpi-label">Confirmadas</div>
                    <div class="kpi-val">{{ $resumen['confirmadas'] }}</div>
                </td>
                <td>
                    <div class="kpi-label">Atendidas</div>
                    <div class="kpi-val">{{ $resumen['atendidas'] }}</div>
                </td>
                <td>
                    <div class="kpi-label">Canceladas</div>
                    <div class="kpi-val">{{ $resumen['canceladas'] }}</div>
                </td>
            </tr>
        </table>

        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Paciente</th>
                    <th>Odontólogo</th>
                    <th>Motivo</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse($registros as $c)
                    <tr>
                        <td><strong>{{ $c->idcita }}</strong></td>
                        <td>{{ $c->fecha }}</td>
                        <td>{{ substr((string)$c->hora, 0, 5) }}</td>
                        <td>{{ optional($c->paciente)->nompaciente ?? $c->idpaciente }}</td>
                        <td>{{ optional($c->odontologo)->nomodontologo ?? $c->idodontologo }}</td>
                        <td>{{ $c->motivo ?? '-' }}</td>
                        <td>{{ ucfirst($c->estado ?? 'pendiente') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center;">Sin citas en el periodo seleccionado.</td></tr>
                @endforelse
            </tbody>
        </table>
    @else
        <table class="summary-table">
            <tr>
                <td>
                    <div class="kpi-label">Ingresos Totales</div>
                    <div class="kpi-val" style="color: #059669;">S/. {{ number_format((float)$resumen['total_ingresos'], 2) }}</div>
                </td>
                <td>
                    <div class="kpi-label">Cantidad de Pagos</div>
                    <div class="kpi-val">{{ $resumen['total_pagos'] }}</div>
                </td>
                <td>
                    <div class="kpi-label">Promedio por Pago</div>
                    <div class="kpi-val">S/. {{ number_format((float)$resumen['promedio_pago'], 2) }}</div>
                </td>
            </tr>
        </table>

        <table class="data-table">
            <thead>
                <tr>
                    <th>ID Pago</th>
                    <th>Fecha</th>
                    <th>Paciente</th>
                    <th>Tratamiento</th>
                    <th>Cuota</th>
                    <th>Método</th>
                    <th style="text-align: right;">Importe</th>
                </tr>
            </thead>
            <tbody>
                @forelse($registros as $pago)
                    <tr>
                        <td><strong>#{{ $pago->idpago }}</strong></td>
                        <td>{{ $pago->fecha }}</td>
                        <td>{{ optional(optional(optional($pago->tratamiento)->cita)->paciente)->nompaciente ?? '-' }}</td>
                        <td>{{ optional($pago->tratamiento)->descripcion ?? $pago->idtratamiento }}</td>
                        <td>Cuota {{ $pago->cuota }}</td>
                        <td>{{ $pago->metodo_pago ?? 'Efectivo' }}</td>
                        <td style="text-align: right;"><strong>S/. {{ number_format((float)$pago->importe, 2) }}</strong></td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center;">Sin ingresos en el periodo seleccionado.</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif

    <div class="footer">
        Clínica Odontológica &bull; Reporte oficial generado automáticamente el {{ $generado_en }}
    </div>

</body>
</html>
