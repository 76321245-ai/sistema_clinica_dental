<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use App\Models\Diagnostico;
use App\Models\HistorialClinico;
use App\Models\Paciente;
use App\Models\Tratamiento;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HistorialClinicoController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user && $user->isPaciente()) {
            if ($request->filled('idpaciente') && (string) $request->idpaciente !== (string) $user->idpaciente) {
                return $this->respuestaAccesoDenegado();
            }

            $historiales = HistorialClinico::with(['paciente', 'odontologo'])
                ->where('idpaciente', $user->idpaciente)
                ->orderBy('fecha_registro', 'desc')
                ->orderBy('id', 'desc')
                ->get();

            return response()->json($historiales, 200);
        }

        $query = HistorialClinico::with(['paciente', 'odontologo'])
            ->orderBy('fecha_registro', 'desc')
            ->orderBy('id', 'desc');

        if ($request->filled('idpaciente')) {
            $query->where('idpaciente', $request->idpaciente);
        }

        return response()->json($query->get(), 200);
    }

    public function show(Request $request, string $id)
    {
        $historial = HistorialClinico::with(['paciente', 'odontologo', 'diagnosticos'])->findOrFail($id);

        if ($denegado = $this->autorizarPaciente($request, (string) $historial->idpaciente)) {
            return $denegado;
        }

        return response()->json($historial, 200);
    }

    public function porPaciente(Request $request, string $idpaciente)
    {
        if ($denegado = $this->autorizarPaciente($request, $idpaciente)) {
            return $denegado;
        }

        $paciente = Paciente::findOrFail($idpaciente);

        $historiales = HistorialClinico::with('odontologo')
            ->where('idpaciente', $idpaciente)
            ->orderBy('fecha_registro', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $diagnosticos = Diagnostico::with(['odontologo', 'cita'])
            ->where('idpaciente', $idpaciente)
            ->orderBy('fecha', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $tratamientos = Tratamiento::with(['cita.odontologo', 'pagos'])
            ->whereHas('cita', fn ($q) => $q->where('idpaciente', $idpaciente))
            ->orderBy('idtratamiento', 'desc')
            ->get();

        $citas = Cita::with('odontologo')
            ->where('idpaciente', $idpaciente)
            ->orderBy('fecha', 'desc')
            ->orderBy('hora', 'asc')
            ->get();

        return response()->json([
            'paciente'     => $paciente,
            'historiales'  => $historiales,
            'diagnosticos' => $diagnosticos,
            'tratamientos' => $tratamientos,
            'citas'        => $citas,
        ], 200);
    }

    public function store(Request $request)
    {
        if ($denegado = $this->autorizarGestion($request)) {
            return $denegado;
        }

        $request->validate([
            'idpaciente'     => 'required|numeric|exists:paciente,idpaciente',
            'idodontologo'   => 'nullable|string|max:4|exists:odontologo,idodontologo',
            'fecha_registro' => 'nullable|date',
            'antecedentes'   => ['required', 'string', 'min:3', new \App\Rules\PlainText()],
            'alergias'       => ['nullable', 'string', 'max:255', new \App\Rules\PlainText()],
            'observaciones'  => ['required', 'string', 'min:3', new \App\Rules\PlainText()],
        ], [
            'idpaciente.required'    => 'Debe seleccionar un paciente.',
            'idpaciente.exists'      => 'El paciente seleccionado no existe.',
            'antecedentes.required'  => 'Los antecedentes clínicos son obligatorios.',
            'antecedentes.min'       => 'Los antecedentes deben tener al menos 3 caracteres.',
            'observaciones.required' => 'Las observaciones clínicas son obligatorias.',
            'observaciones.min'      => 'Las observaciones deben tener al menos 3 caracteres.',
        ]);

        $user = $request->user();
        $idodontologo = $request->input('idodontologo');
        if (!$idodontologo && $user && $user->isOdontologo()) {
            $idodontologo = $user->idodontologo;
        }

        $historial = HistorialClinico::create([
            'idpaciente'     => $request->idpaciente,
            'idodontologo'   => $idodontologo ?: null,
            'fecha_registro' => $request->input('fecha_registro') ?: now()->toDateString(),
            'antecedentes'   => $request->antecedentes,
            'alergias'       => $request->alergias,
            'observaciones'  => $request->observaciones,
        ]);

        return response()->json([
            'mensaje' => 'Historial clínico registrado correctamente',
            'data'    => $historial->load(['paciente', 'odontologo']),
        ], 201);
    }

    public function update(Request $request, string $id)
    {
        if ($denegado = $this->autorizarGestion($request)) {
            return $denegado;
        }

        $historial = HistorialClinico::findOrFail($id);

        $request->validate([
            'idodontologo'   => 'nullable|string|max:4|exists:odontologo,idodontologo',
            'fecha_registro' => 'sometimes|required|date',
            'antecedentes'   => ['sometimes', 'required', 'string', 'min:3', new \App\Rules\PlainText()],
            'alergias'       => ['nullable', 'string', 'max:255', new \App\Rules\PlainText()],
            'observaciones'  => ['sometimes', 'required', 'string', 'min:3', new \App\Rules\PlainText()],
        ]);

        $historial->update($request->only([
            'idodontologo',
            'fecha_registro',
            'antecedentes',
            'alergias',
            'observaciones',
        ]));

        return response()->json([
            'mensaje' => 'Historial clínico actualizado correctamente',
            'data'    => $historial->load(['paciente', 'odontologo']),
        ], 200);
    }

    public function destroy(Request $request, string $id)
    {
        if ($denegado = $this->autorizarGestion($request)) {
            return $denegado;
        }

        HistorialClinico::findOrFail($id)->delete();

        return response()->json([
            'mensaje' => 'Registro de historial clínico eliminado correctamente',
        ], 200);
    }

    public function storeDiagnostico(Request $request)
    {
        if ($denegado = $this->autorizarGestion($request)) {
            return $denegado;
        }

        $request->validate([
            'idpaciente'    => 'required|numeric|exists:paciente,idpaciente',
            'idhistorial'   => 'nullable|integer|exists:historial_clinico,id',
            'idodontologo'  => 'nullable|string|max:4|exists:odontologo,idodontologo',
            'idcita'        => 'nullable|string|max:4|exists:cita,idcita',
            'fecha'         => 'nullable|date',
            'pieza_dental'  => ['nullable', 'string', 'max:50', new \App\Rules\PlainText()],
            'descripcion'   => ['required', 'string', 'min:3', new \App\Rules\PlainText()],
            'observaciones' => ['nullable', 'string', new \App\Rules\PlainText()],
        ], [
            'idpaciente.required'  => 'Debe seleccionar un paciente.',
            'idpaciente.exists'    => 'El paciente seleccionado no existe.',
            'descripcion.required' => 'La descripción del diagnóstico es obligatoria.',
            'descripcion.min'      => 'La descripción del diagnóstico debe tener al menos 3 caracteres.',
        ]);

        $user = $request->user();
        $idodontologo = $request->input('idodontologo');
        if (!$idodontologo && $user && $user->isOdontologo()) {
            $idodontologo = $user->idodontologo;
        }

        $diagnostico = Diagnostico::create([
            'idhistorial'   => $request->idhistorial ?: null,
            'idpaciente'    => $request->idpaciente,
            'idodontologo'  => $idodontologo ?: null,
            'idcita'        => $request->idcita ?: null,
            'fecha'         => $request->input('fecha') ?: now()->toDateString(),
            'pieza_dental'  => $request->pieza_dental,
            'descripcion'   => $request->descripcion,
            'observaciones' => $request->observaciones,
        ]);

        return response()->json([
            'mensaje' => 'Diagnóstico registrado correctamente',
            'data'    => $diagnostico->load(['odontologo', 'cita']),
        ], 201);
    }

    public function destroyDiagnostico(Request $request, string $id)
    {
        if ($denegado = $this->autorizarGestion($request)) {
            return $denegado;
        }

        Diagnostico::findOrFail($id)->delete();

        return response()->json([
            'mensaje' => 'Diagnóstico eliminado correctamente',
        ], 200);
    }

    private function autorizarPaciente(Request $request, string $idpaciente): ?JsonResponse
    {
        $user = $request->user();
        if ($user && $user->isPaciente() && (string) $user->idpaciente !== (string) $idpaciente) {
            return $this->respuestaAccesoDenegado();
        }

        return null;
    }

    private function autorizarGestion(Request $request): ?JsonResponse
    {
        $user = $request->user();
        if ($user && $user->isPaciente()) {
            return response()->json([
                'message' => 'Acceso denegado. No tiene permisos para modificar historiales clínicos.',
            ], 403);
        }

        return null;
    }

    private function respuestaAccesoDenegado(): JsonResponse
    {
        return response()->json([
            'message' => 'Acceso denegado. No tiene autorización para consultar el historial clínico de otro paciente.',
        ], 403);
    }
}
