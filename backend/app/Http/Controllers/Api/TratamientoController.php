<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tratamiento;
use Illuminate\Http\Request;

class TratamientoController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Tratamiento::with(['cita.paciente', 'cita.odontologo'])
            ->orderBy('idtratamiento', 'desc');

        if ($user && $user->isPaciente()) {
            if ($request->filled('idpaciente') && (string) $request->idpaciente !== (string) $user->idpaciente) {
                return response()->json([
                    'message' => 'Acceso denegado. No tiene autorización para consultar tratamientos de otro paciente.',
                ], 403);
            }

            $query->whereHas('cita', fn ($q) => $q->where('idpaciente', $user->idpaciente));
        } elseif ($request->filled('idpaciente')) {
            $query->whereHas('cita', fn ($q) => $q->where('idpaciente', $request->idpaciente));
        }

        return response()->json($query->get(), 200);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        if ($user && $user->isPaciente()) {
            return response()->json([
                'message' => 'Acceso denegado. No tiene permisos para registrar tratamientos.',
            ], 403);
        }

        $request->validate([
            'idtratamiento'    => 'required|string|max:4|unique:tratamiento,idtratamiento',
            'idcita'           => 'required|string|max:4|exists:cita,idcita',
            'tipo_tratamiento' => ['nullable', 'string', 'max:100', new \App\Rules\PlainText()],
            'descripcion'      => ['required', 'string', 'min:3', 'max:250', new \App\Rules\PlainText()],
            'costo'            => ['required', 'numeric', 'gt:0', 'max:99999999.99', 'regex:/\A[0-9]{1,8}(?:\.[0-9]{1,2})?\z/'],
            'observaciones'    => ['required', 'string', 'min:3', 'max:150', new \App\Rules\PlainText()],
        ], [
            'idtratamiento.required' => 'El ID del tratamiento es obligatorio.',
            'idtratamiento.unique'   => 'Este código de tratamiento ya existe.',
            'idcita.required'        => 'Debe asociar el tratamiento a una cita.',
            'idcita.exists'          => 'La cita seleccionada no existe.',
            'descripcion.required'   => 'La descripción del tratamiento es obligatoria.',
            'descripcion.min'        => 'La descripción debe tener al menos 3 caracteres.',
            'costo.required'         => 'El costo del tratamiento es obligatorio.',
            'costo.numeric'          => 'El costo debe ser un valor numérico válido.',
            'costo.gt'               => 'El costo debe ser mayor a 0.',
            'costo.not_regex'        => 'El costo debe ser un valor numérico válido.',
            'costo.max'              => 'El costo no debe superar S/ 99999999.99.',
            'costo.regex'            => 'El costo admite hasta 8 dígitos enteros y 2 decimales, sin letras ni notación científica.',
            'observaciones.required' => 'Las observaciones clínicas son obligatorias.',
        ]);

        $tratamiento = Tratamiento::create($request->only([
            'idtratamiento',
            'idcita',
            'tipo_tratamiento',
            'descripcion',
            'costo',
            'observaciones',
        ]));

        return response()->json([
            'mensaje' => 'Tratamiento registrado correctamente',
            'data'    => $tratamiento->load(['cita.paciente', 'cita.odontologo']),
        ], 201);
    }

    public function show(Request $request, string $id)
    {
        $tratamiento = Tratamiento::with(['cita.paciente', 'cita.odontologo'])->findOrFail($id);
        $user = $request->user();

        if ($user && $user->isPaciente() && (string) optional($tratamiento->cita)->idpaciente !== (string) $user->idpaciente) {
            return response()->json([
                'message' => 'Acceso denegado. No tiene autorización para consultar este tratamiento.',
            ], 403);
        }

        return response()->json($tratamiento, 200);
    }

    public function update(Request $request, string $id)
    {
        $user = $request->user();
        if ($user && $user->isPaciente()) {
            return response()->json([
                'message' => 'Acceso denegado. No tiene permisos para actualizar tratamientos.',
            ], 403);
        }

        $tratamiento = Tratamiento::findOrFail($id);

        $request->validate([
            'idcita'           => 'sometimes|required|string|max:4|exists:cita,idcita',
            'tipo_tratamiento' => ['nullable', 'string', 'max:100', new \App\Rules\PlainText()],
            'descripcion'      => ['sometimes', 'required', 'string', 'min:3', 'max:250', new \App\Rules\PlainText()],
            'costo'            => ['sometimes', 'required', 'numeric', 'gt:0', 'max:99999999.99', 'regex:/\A[0-9]{1,8}(?:\.[0-9]{1,2})?\z/'],
            'observaciones'    => ['sometimes', 'required', 'string', 'min:3', 'max:150', new \App\Rules\PlainText()],
        ], [
            'idcita.required'        => 'Debe asociar el tratamiento a una cita.',
            'descripcion.required'   => 'La descripción del tratamiento es obligatoria.',
            'costo.required'         => 'El costo del tratamiento es obligatorio.',
            'costo.numeric'          => 'El costo debe ser un valor numérico válido.',
            'costo.gt'               => 'El costo debe ser mayor a 0.',
            'costo.not_regex'        => 'El costo debe ser un valor numérico válido.',
            'costo.max'              => 'El costo no debe superar S/ 99999999.99.',
            'costo.regex'            => 'El costo admite hasta 8 dígitos enteros y 2 decimales, sin letras ni notación científica.',
            'observaciones.required' => 'Las observaciones clínicas son obligatorias.',
        ]);

        $tratamiento->update($request->only([
            'idcita',
            'tipo_tratamiento',
            'descripcion',
            'costo',
            'observaciones',
        ]));

        return response()->json([
            'mensaje' => 'Tratamiento actualizado correctamente',
            'data'    => $tratamiento->load(['cita.paciente', 'cita.odontologo']),
        ], 200);
    }

    public function destroy(Request $request, string $id)
    {
        $user = $request->user();
        if ($user && $user->isPaciente()) {
            return response()->json([
                'message' => 'Acceso denegado. No tiene permisos para eliminar tratamientos.',
            ], 403);
        }

        Tratamiento::findOrFail($id)->delete();

        return response()->json([
            'mensaje' => 'Tratamiento eliminado correctamente',
        ], 200);
    }
}
