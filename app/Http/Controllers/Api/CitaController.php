<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use App\Support\Listing;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CitaController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Cita::with(['paciente:idpaciente,nompaciente', 'odontologo:idodontologo,nomodontologo'])
            ->orderBy('fecha', 'desc')
            ->orderBy('hora', 'asc');

        if ($user && $user->isPaciente()) {
            $query->where('idpaciente', $user->idpaciente);
        }

        $extra = [];
        if ($request->has('page')) {
            $max = (int) Cita::whereRaw("idcita REGEXP '^C[0-9]+$'")
                ->selectRaw('MAX(CAST(SUBSTRING(idcita, 2) AS UNSIGNED)) AS last_number')->value('last_number');
            $extra['next_id'] = 'C'.str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
        }
        return Listing::respond($query, $request, ['idcita', 'motivo', 'estado', 'fecha'],
            ['paciente' => 'nompaciente', 'odontologo' => 'nomodontologo'], $extra);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'idcita'       => 'required|string|max:4|unique:cita,idcita',
            'idodontologo' => 'required|string|max:4|exists:odontologo,idodontologo',
            'idpaciente'   => 'required|numeric|exists:paciente,idpaciente',
            'fecha'        => 'required|date|after_or_equal:today',
            'hora'         => ['required', 'regex:/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/'],
            'motivo'       => ['required', 'string', 'min:3', 'max:250', new \App\Rules\PlainText()],
            'estado'       => 'required|in:pendiente,confirmada,atendido,cancelada',
        ], [
            'idcita.required'       => 'El ID de la cita es obligatorio.',
            'idcita.unique'         => 'El código de cita ya existe.',
            'idodontologo.required' => 'Debe seleccionar un odontólogo.',
            'idodontologo.exists'   => 'El odontólogo seleccionado no existe.',
            'idpaciente.required'   => 'Debe seleccionar un paciente.',
            'idpaciente.numeric'    => 'El identificador del paciente debe ser numérico.',
            'idpaciente.exists'     => 'El paciente seleccionado no existe.',
            'fecha.required'        => 'La fecha de la cita es obligatoria.',
            'fecha.date'            => 'La fecha de la cita no tiene un formato válido.',
            'fecha.after_or_equal'  => 'No se puede registrar una cita en una fecha pasada. Seleccione hoy o una fecha futura.',
            'hora.required'         => 'La hora de la cita es obligatoria.',
            'hora.regex'            => 'La hora debe tener un formato válido (HH:MM).',
            'motivo.required'       => 'El motivo de la consulta es obligatorio.',
            'motivo.min'            => 'El motivo debe tener al menos 3 caracteres.',
            'estado.required'       => 'El estado de la cita es obligatorio.',
            'estado.in'             => 'El estado debe ser pendiente, confirmada, atendido o cancelada.',
        ]);

        if ($user && $user->isPaciente() && (string) $request->idpaciente !== (string) $user->idpaciente) {
            return response()->json([
                'message' => 'Acceso denegado. No tiene autorización para registrar citas para otro paciente.',
            ], 403);
        }

        $horaNormalizada = $this->normalizarHora($request->hora);

        if ($request->estado !== 'cancelada' && $this->tieneConflictoHorario($request->idodontologo, $request->fecha, $horaNormalizada)) {
            return response()->json([
                'message' => 'El odontólogo ya tiene una cita registrada en esa fecha y horario.',
                'errors'  => [
                    'hora' => ['El odontólogo ya tiene una cita registrada en esa fecha y horario.'],
                ],
            ], 422);
        }

        $datos = $request->only([
            'idcita',
            'idodontologo',
            'idpaciente',
            'fecha',
            'motivo',
            'estado',
        ]);
        $datos['hora'] = $horaNormalizada;

        $cita = $this->guardarCita(fn () => Cita::create($datos));

        return response()->json([
            'mensaje' => 'Cita registrada correctamente',
            'data'    => $cita->load(['paciente', 'odontologo']),
        ], 201);
    }

    public function show(Request $request, string $id)
    {
        $cita = Cita::with(['paciente', 'odontologo'])->findOrFail($id);
        $user = $request->user();

        if ($user && $user->isPaciente() && (string) $cita->idpaciente !== (string) $user->idpaciente) {
            return response()->json([
                'message' => 'Acceso denegado. No tiene autorización para ver esta cita.',
            ], 403);
        }

        return response()->json($cita, 200);
    }

    public function update(Request $request, string $id)
    {
        $cita = Cita::findOrFail($id);
        $user = $request->user();

        if ($user && $user->isPaciente() && (string) $cita->idpaciente !== (string) $user->idpaciente) {
            return response()->json([
                'message' => 'Acceso denegado. No tiene autorización para modificar esta cita.',
            ], 403);
        }

        $request->validate([
            'idodontologo' => 'sometimes|required|string|max:4|exists:odontologo,idodontologo',
            'idpaciente'   => 'sometimes|required|numeric|exists:paciente,idpaciente',
            'fecha'        => 'sometimes|required|date',
            'hora'         => ['sometimes', 'required', 'regex:/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/'],
            'motivo'       => ['sometimes', 'required', 'string', 'min:3', 'max:250', new \App\Rules\PlainText()],
            'estado'       => 'sometimes|required|in:pendiente,confirmada,atendido,cancelada',
        ], [
            'idodontologo.required' => 'Debe seleccionar un odontólogo.',
            'idpaciente.required'   => 'Debe seleccionar un paciente.',
            'idpaciente.numeric'    => 'El identificador del paciente debe ser numérico.',
            'fecha.required'        => 'La fecha de la cita es obligatoria.',
            'hora.required'         => 'La hora de la cita es obligatoria.',
            'hora.regex'            => 'La hora debe tener un formato válido (HH:MM).',
            'motivo.required'       => 'El motivo de la consulta es obligatorio.',
            'estado.required'       => 'El estado de la cita es obligatorio.',
            'estado.in'             => 'El estado debe ser pendiente, confirmada, atendido o cancelada.',
        ]);

        if ($cita->estado === 'cancelada' && ($request->hasAny(['fecha', 'hora', 'idodontologo'])
            || $request->input('estado', 'cancelada') !== 'cancelada')) {
            return response()->json(['message' => 'No se puede reprogramar ni reactivar una cita cancelada.'], 422);
        }

        if ($user && $user->isPaciente() && $request->filled('idpaciente') && (string) $request->idpaciente !== (string) $user->idpaciente) {
            return response()->json([
                'message' => 'Acceso denegado. No puede asignar la cita a otro paciente.',
            ], 403);
        }

        $estadoNuevo = $request->input('estado', $cita->estado);

        if ($request->filled('fecha') && $request->fecha !== $cita->fecha && $estadoNuevo !== 'cancelada') {
            $request->validate([
                'fecha' => 'date|after_or_equal:today',
            ], [
                'fecha.after_or_equal' => 'No se puede programar una cita en una fecha pasada.',
            ]);
        }

        $odontologoNuevo = $request->input('idodontologo', $cita->idodontologo);
        $fechaNueva = $request->input('fecha', $cita->fecha);
        $horaNueva = $this->normalizarHora($request->input('hora', $cita->hora));

        if ($estadoNuevo !== 'cancelada' && $this->tieneConflictoHorario($odontologoNuevo, $fechaNueva, $horaNueva, $cita->idcita)) {
            return response()->json([
                'message' => 'El odontólogo ya tiene una cita registrada en esa fecha y horario.',
                'errors'  => [
                    'hora' => ['El odontólogo ya tiene una cita registrada en esa fecha y horario.'],
                ],
            ], 422);
        }

        $datos = $request->only([
            'idodontologo',
            'idpaciente',
            'fecha',
            'motivo',
            'estado',
        ]);
        if ($request->has('hora')) {
            $datos['hora'] = $horaNueva;
        }

        $this->guardarCita(fn () => $cita->update($datos));

        return response()->json([
            'mensaje' => 'Cita actualizada correctamente',
            'data'    => $cita->load(['paciente', 'odontologo']),
        ], 200);
    }

    public function reprogramar(Request $request, string $id)
    {
        $cita = Cita::findOrFail($id);
        $user = $request->user();

        if ($user && $user->isPaciente() && (string) $cita->idpaciente !== (string) $user->idpaciente) {
            return response()->json([
                'message' => 'Acceso denegado. No tiene autorización para reprogramar esta cita.',
            ], 403);
        }

        if ($cita->estado === 'cancelada') {
            return response()->json([
                'message' => 'No se puede reprogramar una cita cancelada.',
            ], 422);
        }

        $request->validate([
            'fecha'        => 'required|date|after_or_equal:today',
            'hora'         => ['required', 'regex:/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/'],
            'idodontologo' => 'sometimes|string|max:4|exists:odontologo,idodontologo',
        ], [
            'fecha.required'       => 'La nueva fecha es obligatoria.',
            'fecha.date'           => 'La nueva fecha no tiene un formato válido.',
            'fecha.after_or_equal' => 'No se puede reprogramar una cita a una fecha pasada.',
            'hora.required'        => 'La nueva hora es obligatoria.',
            'hora.regex'           => 'La hora debe tener un formato válido (HH:MM).',
        ]);

        $odontologo = $request->input('idodontologo', $cita->idodontologo);
        $horaNormalizada = $this->normalizarHora($request->hora);

        if ($this->tieneConflictoHorario($odontologo, $request->fecha, $horaNormalizada, $cita->idcita)) {
            return response()->json([
                'message' => 'El odontólogo ya tiene otra cita en esa nueva fecha y hora.',
                'errors'  => [
                    'hora' => ['El odontólogo ya tiene otra cita en esa nueva fecha y hora.'],
                ],
            ], 422);
        }

        $cita->fecha = $request->fecha;
        $cita->hora = $horaNormalizada;
        if ($request->filled('idodontologo')) {
            $cita->idodontologo = $request->idodontologo;
        }
        $this->guardarCita(fn () => $cita->save());

        return response()->json([
            'mensaje' => 'Cita reprogramada correctamente',
            'data'    => $cita->load(['paciente', 'odontologo']),
        ], 200);
    }

    public function cancelar(Request $request, string $id)
    {
        $cita = Cita::findOrFail($id);
        $user = $request->user();

        if ($user && $user->isPaciente() && (string) $cita->idpaciente !== (string) $user->idpaciente) {
            return response()->json([
                'message' => 'Acceso denegado. No tiene autorización para cancelar esta cita.',
            ], 403);
        }

        $cita->estado = 'cancelada';
        $cita->save();

        return response()->json([
            'mensaje' => 'Cita cancelada correctamente',
            'data'    => $cita->load(['paciente', 'odontologo']),
        ], 200);
    }

    public function destroy(Request $request, string $id)
    {
        $user = $request->user();
        if ($user && $user->isPaciente()) {
            return response()->json([
                'message' => 'Acceso denegado. No tiene permisos para eliminar citas.',
            ], 403);
        }

        Cita::findOrFail($id)->delete();

        return response()->json([
            'mensaje' => 'Cita eliminada correctamente',
        ], 200);
    }

    private function normalizarHora(string $hora): string
    {
        return Carbon::parse($hora)->format('H:i:s');
    }

    private function guardarCita(callable $guardar): mixed
    {
        try {
            return $guardar();
        } catch (QueryException $error) {
            if (($error->errorInfo[1] ?? null) === 1062) {
                if (str_contains($error->getMessage(), 'cita_unique_active_slot')) {
                    throw ValidationException::withMessages([
                        'hora' => 'El odontólogo ya tiene una cita registrada en esa fecha y horario.',
                    ]);
                }
                if (str_contains($error->getMessage(), 'PRIMARY')) {
                    throw ValidationException::withMessages(['idcita' => 'El código de cita ya existe.']);
                }
            }
            throw $error;
        }
    }

    private function tieneConflictoHorario(string $idodontologo, string $fecha, string $horaNormalizada, ?string $excluirIdCita = null): bool
    {
        return Cita::where('idodontologo', $idodontologo)
            ->where('fecha', $fecha)
            ->where('hora', $horaNormalizada)
            ->where(function ($q) {
                $q->whereNull('estado')->orWhere('estado', '!=', 'cancelada');
            })
            ->when($excluirIdCita, fn ($q) => $q->where('idcita', '!=', $excluirIdCita))
            ->exists();
    }
}
