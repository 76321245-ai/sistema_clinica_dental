<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Paciente;
use App\Models\Pago;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Pago::with(['tratamiento.cita.paciente', 'tratamiento.cita.odontologo'])
            ->orderBy('fecha', 'desc')
            ->orderBy('idpago', 'desc');

        if ($user && $user->isPaciente()) {
            if ($request->filled('dni')) {
                $paciente = Paciente::find($user->idpaciente);
                if (!$paciente || (string) $paciente->dni !== trim((string) $request->dni)) {
                    return response()->json([
                        'message' => 'Acceso denegado. No tiene autorización para consultar pagos de otro paciente.',
                    ], 403);
                }
            }

            if ($request->filled('idpaciente') && (string) $request->idpaciente !== (string) $user->idpaciente) {
                return response()->json([
                    'message' => 'Acceso denegado. No tiene autorización para consultar pagos de otro paciente.',
                ], 403);
            }

            $query->whereHas('tratamiento.cita', fn ($q) => $q->where('idpaciente', $user->idpaciente));
        } elseif ($request->filled('dni')) {
            $dni = trim((string) $request->dni);
            $query->whereHas('tratamiento.cita.paciente', fn ($q) => $q->where('Dni', 'like', "%{$dni}%"));
        } elseif ($request->filled('idpaciente')) {
            $query->whereHas('tratamiento.cita', fn ($q) => $q->where('idpaciente', $request->idpaciente));
        }

        return response()->json($query->get(), 200);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        if ($user && $user->isPaciente()) {
            return response()->json([
                'message' => 'Acceso denegado. No tiene permisos para registrar pagos.',
            ], 403);
        }

        $request->validate([
            'idpago'        => 'required|string|max:4|unique:pago,idpago',
            'idtratamiento' => 'required|string|max:4|exists:tratamiento,idtratamiento',
            'cuota'         => ['required', 'regex:/\A[0-9]{1,3}\z/', 'integer', 'min:1', 'max:127'],
            'fecha'         => 'required|date',
            'importe'       => ['required', 'numeric', 'gt:0', 'max:99999999.99', 'regex:/\A[0-9]{1,8}(?:\.[0-9]{1,2})?\z/'],
            'metodo_pago'   => 'required|in:Efectivo,Tarjeta,Transferencia,Yape,Plin',
        ], [
            'idpago.required'        => 'El ID del pago es obligatorio.',
            'idpago.unique'          => 'Este código de pago ya existe.',
            'idtratamiento.required' => 'Debe asociar el pago a un tratamiento.',
            'idtratamiento.exists'   => 'El tratamiento seleccionado no existe.',
            'cuota.required'         => 'El número de cuota es obligatorio.',
            'cuota.regex'            => 'La cuota debe ser un número entero positivo.',
            'cuota.integer'          => 'La cuota debe ser un número entero.',
            'cuota.min'              => 'La cuota debe ser como mínimo 1.',
            'cuota.max'              => 'La cuota debe estar entre 1 y 127.',
            'fecha.required'         => 'La fecha de pago es obligatoria.',
            'importe.required'       => 'Debe ingresar el importe del pago.',
            'importe.numeric'        => 'El importe debe ser un valor numérico válido.',
            'importe.gt'             => 'El importe debe ser mayor a 0. No se permiten valores negativos ni cero.',
            'importe.not_regex'      => 'El importe debe ser un valor numérico válido.',
            'importe.max'            => 'El importe no debe superar S/ 99999999.99.',
            'importe.regex'          => 'El importe admite hasta 8 dígitos enteros y 2 decimales, sin letras ni notación científica.',
            'metodo_pago.required'   => 'Debe seleccionar un método de pago.',
            'metodo_pago.in'         => 'El método de pago debe ser Efectivo, Tarjeta, Transferencia, Yape o Plin.',
        ]);

        $pago = Pago::create($request->only([
            'idpago',
            'idtratamiento',
            'cuota',
            'fecha',
            'importe',
            'metodo_pago',
        ]));

        return response()->json([
            'mensaje' => 'Pago registrado correctamente',
            'data'    => $pago->load(['tratamiento.cita.paciente', 'tratamiento.cita.odontologo']),
        ], 201);
    }

    public function show(Request $request, string $id)
    {
        $pago = Pago::with(['tratamiento.cita.paciente', 'tratamiento.cita.odontologo'])->findOrFail($id);
        $user = $request->user();

        if ($user && $user->isPaciente()) {
            $idPacientePago = optional(optional($pago->tratamiento)->cita)->idpaciente;
            if ((string) $idPacientePago !== (string) $user->idpaciente) {
                return response()->json([
                    'message' => 'Acceso denegado. No tiene autorización para consultar este pago.',
                ], 403);
            }
        }

        return response()->json($pago, 200);
    }

    public function update(Request $request, string $id)
    {
        $user = $request->user();
        if ($user && $user->isPaciente()) {
            return response()->json([
                'message' => 'Acceso denegado. No tiene permisos para actualizar pagos.',
            ], 403);
        }

        $pago = Pago::findOrFail($id);

        $request->validate([
            'idtratamiento' => 'sometimes|required|string|max:4|exists:tratamiento,idtratamiento',
            'cuota'         => ['sometimes', 'required', 'regex:/\A[0-9]{1,3}\z/', 'integer', 'min:1', 'max:127'],
            'fecha'         => 'sometimes|required|date',
            'importe'       => ['sometimes', 'required', 'numeric', 'gt:0', 'max:99999999.99', 'regex:/\A[0-9]{1,8}(?:\.[0-9]{1,2})?\z/'],
            'metodo_pago'   => 'sometimes|required|in:Efectivo,Tarjeta,Transferencia,Yape,Plin',
        ], [
            'idtratamiento.required' => 'Debe asociar el pago a un tratamiento.',
            'cuota.required'         => 'El número de cuota es obligatorio.',
            'cuota.regex'            => 'La cuota debe ser un número entero positivo.',
            'fecha.required'         => 'La fecha de pago es obligatoria.',
            'cuota.min'              => 'La cuota debe ser como mínimo 1.',
            'cuota.max'              => 'La cuota debe estar entre 1 y 127.',
            'importe.required'       => 'Debe ingresar el importe del pago.',
            'importe.numeric'        => 'El importe debe ser un valor numérico válido.',
            'importe.gt'             => 'El importe debe ser mayor a 0. No se permiten valores negativos ni cero.',
            'importe.not_regex'      => 'El importe debe ser un valor numérico válido.',
            'importe.max'            => 'El importe no debe superar S/ 99999999.99.',
            'importe.regex'          => 'El importe admite hasta 8 dígitos enteros y 2 decimales, sin letras ni notación científica.',
            'metodo_pago.required'   => 'Debe seleccionar un método de pago.',
            'metodo_pago.in'         => 'El método de pago debe ser Efectivo, Tarjeta, Transferencia, Yape o Plin.',
        ]);

        $pago->update($request->only([
            'idtratamiento',
            'cuota',
            'fecha',
            'importe',
            'metodo_pago',
        ]));

        return response()->json([
            'mensaje' => 'Pago actualizado correctamente',
            'data'    => $pago->load(['tratamiento.cita.paciente', 'tratamiento.cita.odontologo']),
        ], 200);
    }

    public function destroy(Request $request, string $id)
    {
        $user = $request->user();
        if ($user && $user->isPaciente()) {
            return response()->json([
                'message' => 'Acceso denegado. No tiene permisos para eliminar pagos.',
            ], 403);
        }

        Pago::findOrFail($id)->delete();

        return response()->json([
            'mensaje' => 'Pago eliminado correctamente',
        ], 200);
    }

    public function comprobanteHtml(Request $request, string $id)
    {
        $pago = Pago::with(['tratamiento.cita.paciente', 'tratamiento.cita.odontologo'])->findOrFail($id);
        $this->autorizarComprobante($request, $pago);

        return view('pagos.comprobante', compact('pago'));
    }

    public function comprobantePdf(Request $request, string $id)
    {
        $pago = Pago::with(['tratamiento.cita.paciente', 'tratamiento.cita.odontologo'])->findOrFail($id);
        $this->autorizarComprobante($request, $pago);

        $pdf = Pdf::loadView('pdf.comprobante_pago', compact('pago'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("comprobante_pago_{$pago->idpago}.pdf");
    }

    private function autorizarComprobante(Request $request, Pago $pago): void
    {
        $user = $request->user();
        if ($user && $user->isPaciente()) {
            $idPacientePago = optional(optional($pago->tratamiento)->cita)->idpaciente;
            if ((string) $idPacientePago !== (string) $user->idpaciente) {
                abort(403, 'Acceso denegado. No tiene autorización para consultar este comprobante.');
            }
        }
    }
}
