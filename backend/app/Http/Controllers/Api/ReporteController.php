<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use App\Models\Paciente;
use App\Models\Pago;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    public function pacientes(Request $request)
    {
        $this->validarPeriodo($request);

        $datos = $this->obtenerDatosReporte(
            'pacientes',
            $request->input('fecha_inicio'),
            $request->input('fecha_fin')
        );

        return response()->json($datos, 200);
    }

    public function citas(Request $request)
    {
        $this->validarPeriodo($request);

        $datos = $this->obtenerDatosReporte(
            'citas',
            $request->input('fecha_inicio'),
            $request->input('fecha_fin')
        );

        return response()->json($datos, 200);
    }

    public function ingresos(Request $request)
    {
        $this->validarPeriodo($request);

        $datos = $this->obtenerDatosReporte(
            'ingresos',
            $request->input('fecha_inicio'),
            $request->input('fecha_fin')
        );

        return response()->json($datos, 200);
    }

    public function exportarPdf(Request $request)
    {
        $request->validate([
            'tipo'         => 'required|in:pacientes,citas,ingresos',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin'    => 'nullable|date|after_or_equal:fecha_inicio',
        ], [
            'tipo.required'            => 'Debe indicar el tipo de reporte.',
            'tipo.in'                  => 'El tipo de reporte debe ser pacientes, citas o ingresos.',
            'fecha_fin.after_or_equal' => 'La fecha final debe ser mayor o igual a la fecha inicial.',
        ]);

        $tipo = $request->input('tipo');
        $datos = $this->obtenerDatosReporte(
            $tipo,
            $request->input('fecha_inicio'),
            $request->input('fecha_fin')
        );
        $datos['generado_por'] = optional($request->user())->name ?? 'Sistema';
        $datos['generado_en'] = now()->format('d/m/Y H:i');

        $pdf = Pdf::loadView('pdf.reporte', $datos)->setPaper('a4', 'portrait');

        return $pdf->download("reporte_{$tipo}_" . now()->format('Ymd_His') . '.pdf');
    }

    private function validarPeriodo(Request $request): void
    {
        $request->validate([
            'fecha_inicio' => 'nullable|date',
            'fecha_fin'    => 'nullable|date|after_or_equal:fecha_inicio',
        ], [
            'fecha_inicio.date'        => 'La fecha inicial no tiene un formato válido.',
            'fecha_fin.date'           => 'La fecha final no tiene un formato válido.',
            'fecha_fin.after_or_equal' => 'La fecha final debe ser mayor o igual a la fecha inicial.',
        ]);
    }

    private function obtenerDatosReporte(string $tipo, ?string $fechaInicio, ?string $fechaFin): array
    {
        if ($tipo === 'pacientes') {
            $query = Paciente::withCount(['citas' => function ($q) use ($fechaInicio, $fechaFin) {
                if ($fechaInicio) {
                    $q->where('fecha', '>=', $fechaInicio);
                }
                if ($fechaFin) {
                    $q->where('fecha', '<=', $fechaFin);
                }
            }])->orderBy('idpaciente', 'asc');

            if ($fechaInicio || $fechaFin) {
                $query->where(function ($outer) use ($fechaInicio, $fechaFin) {
                    $outer->where(function ($regQ) use ($fechaInicio, $fechaFin) {
                        $regQ->whereNotNull('fecha_registro');
                        if ($fechaInicio) {
                            $regQ->where('fecha_registro', '>=', $fechaInicio);
                        }
                        if ($fechaFin) {
                            $regQ->where('fecha_registro', '<=', $fechaFin);
                        }
                    })->orWhereHas('citas', function ($citaQ) use ($fechaInicio, $fechaFin) {
                        if ($fechaInicio) {
                            $citaQ->where('fecha', '>=', $fechaInicio);
                        }
                        if ($fechaFin) {
                            $citaQ->where('fecha', '<=', $fechaFin);
                        }
                    });
                });
            }

            $registros = $query->get();

            return [
                'tipo'         => 'pacientes',
                'titulo'       => 'Reporte de Pacientes',
                'fecha_inicio' => $fechaInicio,
                'fecha_fin'    => $fechaFin,
                'resumen'      => [
                    'total_pacientes'     => $registros->count(),
                    'con_correo'          => $registros->filter(fn ($p) => !empty($p->correo))->count(),
                    'total_citas_periodo' => (int) $registros->sum('citas_count'),
                ],
                'registros'    => $registros,
            ];
        }

        if ($tipo === 'citas') {
            $query = Cita::with(['paciente', 'odontologo'])
                ->orderBy('fecha', 'asc')
                ->orderBy('hora', 'asc');

            if ($fechaInicio) {
                $query->where('fecha', '>=', $fechaInicio);
            }
            if ($fechaFin) {
                $query->where('fecha', '<=', $fechaFin);
            }

            $registros = $query->get();

            return [
                'tipo'         => 'citas',
                'titulo'       => 'Reporte de Citas',
                'fecha_inicio' => $fechaInicio,
                'fecha_fin'    => $fechaFin,
                'resumen'      => [
                    'total_citas' => $registros->count(),
                    'pendientes'  => $registros->where('estado', 'pendiente')->count(),
                    'confirmadas' => $registros->where('estado', 'confirmada')->count(),
                    'atendidas'   => $registros->where('estado', 'atendido')->count(),
                    'canceladas'  => $registros->where('estado', 'cancelada')->count(),
                ],
                'registros'    => $registros,
            ];
        }

        // ingresos
        $query = Pago::with(['tratamiento.cita.paciente', 'tratamiento.cita.odontologo'])
            ->orderBy('fecha', 'asc')
            ->orderBy('idpago', 'asc');

        if ($fechaInicio) {
            $query->where('fecha', '>=', $fechaInicio);
        }
        if ($fechaFin) {
            $query->where('fecha', '<=', $fechaFin);
        }

        $registros = $query->get();
        $totalIngresos = round((float) $registros->sum('importe'), 2);
        $totalPagos = $registros->count();

        $porMetodo = $registros
            ->groupBy(fn ($p) => $p->metodo_pago ?: 'Efectivo')
            ->map(function ($grupo, $metodo) {
                return [
                    'metodo'   => $metodo,
                    'cantidad' => $grupo->count(),
                    'total'    => round((float) $grupo->sum('importe'), 2),
                ];
            })
            ->values();

        return [
            'tipo'         => 'ingresos',
            'titulo'       => 'Reporte de Ingresos',
            'fecha_inicio' => $fechaInicio,
            'fecha_fin'    => $fechaFin,
            'resumen'      => [
                'total_ingresos' => $totalIngresos,
                'total_pagos'    => $totalPagos,
                'promedio_pago'  => $totalPagos > 0 ? round($totalIngresos / $totalPagos, 2) : 0,
                'por_metodo'     => $porMetodo,
            ],
            'registros'    => $registros,
        ];
    }
}
