<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Paciente;
use App\Support\Listing;
use Illuminate\Http\Request;

class PacienteController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user && $user->isPaciente()) {
            return response()->json(
                Paciente::where('idpaciente', $user->idpaciente)->get(),
                200
            );
        }

        return Listing::respond(Paciente::orderBy('idpaciente', 'desc'), $request,
            ['nompaciente', 'dni', 'telefono', 'correo', 'idpaciente']);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        if ($user && $user->isPaciente()) {
            return response()->json([
                'message' => 'Acceso denegado. No tiene permisos para registrar pacientes.',
            ], 403);
        }

        $request->validate([
            'idpaciente'  => ['required', 'regex:/^[0-9]{1,5}$/', 'unique:paciente,idpaciente'],
            'nompaciente' => ['required', 'string', 'min:2', 'max:40', new \App\Rules\PlainText()],
            'direccion'   => ['required', 'string', 'min:2', 'max:40', new \App\Rules\PlainText()],
            'telefono'    => ['required', 'regex:/^[0-9]{9}$/', 'unique:paciente,telefono'],
            'dni'         => ['required', 'regex:/^[0-9]{8}$/'],
            'correo'      => 'nullable|email|max:50',
        ], [
            'idpaciente.required' => 'El ID del paciente es obligatorio.',
            'idpaciente.regex'    => 'El ID del paciente debe ser numérico (máximo 5 dígitos).',
            'idpaciente.unique'   => 'El ID del paciente ya está registrado.',
            'nompaciente.required'=> 'El nombre del paciente es obligatorio.',
            'direccion.required'  => 'La dirección es obligatoria.',
            'telefono.required'   => 'El teléfono es obligatorio.',
            'telefono.regex'      => 'El teléfono debe contener exactamente 9 dígitos numéricos.',
            'telefono.unique'     => 'El teléfono ya pertenece a otro paciente registrado.',
            'dni.required'        => 'El DNI es obligatorio.',
            'dni.regex'           => 'El DNI debe contener exactamente 8 dígitos numéricos.',
            'correo.email'        => 'Ingrese un correo electrónico válido (ejemplo@dominio.com).',
            'correo.max'          => 'El correo electrónico no debe superar 50 caracteres.',
        ]);

        $datos = $request->only([
            'idpaciente',
            'nompaciente',
            'direccion',
            'telefono',
            'dni',
            'correo',
        ]);
        $datos['fecha_registro'] = now()->toDateString();

        $paciente = Paciente::create($datos);

        return response()->json([
            'mensaje' => 'Paciente registrado correctamente',
            'data'    => $paciente,
        ], 201);
    }

    public function show(Request $request, string $id)
    {
        $user = $request->user();
        if ($user && $user->isPaciente() && (string) $user->idpaciente !== (string) $id) {
            return response()->json([
                'message' => 'Acceso denegado. No tiene autorización para consultar los datos de otro paciente.',
            ], 403);
        }

        $paciente = Paciente::findOrFail($id);

        return response()->json($paciente, 200);
    }

    public function update(Request $request, string $id)
    {
        $user = $request->user();
        if ($user && $user->isPaciente()) {
            return response()->json([
                'message' => 'Acceso denegado. No tiene permisos para actualizar pacientes.',
            ], 403);
        }

        $paciente = Paciente::findOrFail($id);

        $request->validate([
            'nompaciente' => ['sometimes', 'required', 'string', 'min:2', 'max:40', new \App\Rules\PlainText()],
            'direccion'   => ['sometimes', 'required', 'string', 'min:2', 'max:40', new \App\Rules\PlainText()],
            'telefono'    => ['sometimes', 'required', 'regex:/^[0-9]{9}$/', 'unique:paciente,telefono,' . $id . ',idpaciente'],
            'dni'         => ['sometimes', 'required', 'regex:/^[0-9]{8}$/'],
            'correo'      => 'nullable|email|max:50',
        ], [
            'nompaciente.required'=> 'El nombre del paciente es obligatorio.',
            'direccion.required'  => 'La dirección es obligatoria.',
            'telefono.required'   => 'El teléfono es obligatorio.',
            'telefono.regex'      => 'El teléfono debe contener exactamente 9 dígitos numéricos.',
            'telefono.unique'     => 'El teléfono ya pertenece a otro paciente registrado.',
            'dni.required'        => 'El DNI es obligatorio.',
            'dni.regex'           => 'El DNI debe contener exactamente 8 dígitos numéricos.',
            'correo.email'        => 'Ingrese un correo electrónico válido (ejemplo@dominio.com).',
        ]);

        $datos = $request->only([
            'nompaciente',
            'direccion',
            'telefono',
            'dni',
            'correo',
        ]);

        $paciente->update($datos);

        return response()->json([
            'mensaje' => 'Paciente actualizado correctamente',
            'data'    => $paciente,
        ], 200);
    }

    public function destroy(Request $request, string $id)
    {
        $user = $request->user();
        if ($user && $user->isPaciente()) {
            return response()->json([
                'message' => 'Acceso denegado. No tiene permisos para eliminar pacientes.',
            ], 403);
        }

        $paciente = Paciente::findOrFail($id);
        $paciente->delete();

        return response()->json([
            'mensaje' => 'Paciente eliminado correctamente',
        ], 200);
    }
}
