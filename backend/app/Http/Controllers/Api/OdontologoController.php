<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Odontologo;
use Illuminate\Http\Request;

class OdontologoController extends Controller
{
    public function index(Request $request)
    {
        $fields = $request->user()->isPaciente()
            ? ['idodontologo', 'nomodontologo', 'especialidad']
            : ['idodontologo', 'nomodontologo', 'especialidad', 'telefono', 'tarifa'];
        return response()->json(Odontologo::orderBy('nomodontologo')->get($fields), 200);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        if ($user && $user->isPaciente()) {
            return response()->json([
                'message' => 'Acceso denegado. No tiene permisos para registrar odontólogos.',
            ], 403);
        }

        $request->validate([
            'idodontologo'  => 'required|string|max:4|unique:odontologo,idodontologo',
            'nomodontologo' => ['required', 'string', 'min:3', 'max:40', new \App\Rules\PlainText()],
            'especialidad'  => ['required', 'string', 'min:3', 'max:40', new \App\Rules\PlainText()],
            'telefono'      => ['required', 'regex:/^[0-9]{9}$/'],
            'tarifa'        => ['required', 'numeric', 'min:0', 'max:99999999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
        ], [
            'idodontologo.required'  => 'El ID del odontólogo es obligatorio.',
            'idodontologo.unique'    => 'Este ID de odontólogo ya está registrado.',
            'nomodontologo.required' => 'El nombre del odontólogo es obligatorio.',
            'nomodontologo.min'      => 'El nombre debe tener al menos 3 caracteres.',
            'especialidad.required'  => 'La especialidad es obligatoria.',
            'telefono.required'      => 'El número de celular es obligatorio.',
            'telefono.regex'         => 'El número de celular debe contener exactamente 9 dígitos numéricos.',
            'tarifa.required'        => 'La tarifa es obligatoria.',
            'tarifa.numeric'         => 'La tarifa debe ser un valor numérico válido.',
            'tarifa.min'             => 'La tarifa no puede ser negativa.',
            'tarifa.not_regex'       => 'La tarifa debe ser un número válido.',
        ]);

        $odontologo = Odontologo::create($request->only([
            'idodontologo',
            'nomodontologo',
            'especialidad',
            'telefono',
            'tarifa',
        ]));

        return response()->json([
            'mensaje' => 'Odontólogo registrado correctamente',
            'data'    => $odontologo,
        ], 201);
    }

    public function show(Request $request, string $id)
    {
        $fields = $request->user()->isPaciente() ? ['idodontologo', 'nomodontologo', 'especialidad'] : ['*'];
        return response()->json(Odontologo::findOrFail($id, $fields), 200);
    }

    public function update(Request $request, string $id)
    {
        $user = $request->user();
        if ($user && $user->isPaciente()) {
            return response()->json([
                'message' => 'Acceso denegado. No tiene permisos para actualizar odontólogos.',
            ], 403);
        }

        $odontologo = Odontologo::findOrFail($id);

        $request->validate([
            'nomodontologo' => ['sometimes', 'required', 'string', 'min:3', 'max:40', new \App\Rules\PlainText()],
            'especialidad'  => ['sometimes', 'required', 'string', 'min:3', 'max:40', new \App\Rules\PlainText()],
            'telefono'      => ['sometimes', 'required', 'regex:/^[0-9]{9}$/'],
            'tarifa'        => ['sometimes', 'required', 'numeric', 'min:0', 'max:99999999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
        ], [
            'nomodontologo.required' => 'El nombre del odontólogo es obligatorio.',
            'especialidad.required'  => 'La especialidad es obligatoria.',
            'telefono.required'      => 'El número de celular es obligatorio.',
            'telefono.regex'         => 'El número de celular debe contener exactamente 9 dígitos numéricos.',
            'tarifa.required'        => 'La tarifa es obligatoria.',
            'tarifa.numeric'         => 'La tarifa debe ser un valor numérico válido.',
            'tarifa.min'             => 'La tarifa no puede ser negativa.',
            'tarifa.not_regex'       => 'La tarifa debe ser un número válido.',
        ]);

        $odontologo->update($request->only([
            'nomodontologo',
            'especialidad',
            'telefono',
            'tarifa',
        ]));

        return response()->json([
            'mensaje' => 'Odontólogo actualizado correctamente',
            'data'    => $odontologo,
        ], 200);
    }

    public function destroy(Request $request, string $id)
    {
        $user = $request->user();
        if ($user && $user->isPaciente()) {
            return response()->json([
                'message' => 'Acceso denegado. No tiene permisos para eliminar odontólogos.',
            ], 403);
        }

        Odontologo::findOrFail($id)->delete();

        return response()->json([
            'mensaje' => 'Odontólogo eliminado correctamente',
        ], 200);
    }
}
