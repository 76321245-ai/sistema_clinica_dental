<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Odontologo;
use App\Models\Paciente;
use App\Models\Pago;
use App\Models\Tratamiento;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $esStaff = $user->isAdministrador() || $user->isOdontologo();
        $citas = Cita::query();
        $tratamientos = Tratamiento::query();
        if ($user->isPaciente()) {
            $citas->where('idpaciente', $user->idpaciente);
            $tratamientos->whereHas('cita', fn ($q) => $q->where('idpaciente', $user->idpaciente));
        }
        $citasHoy = (clone $citas)->whereDate('fecha', today())->where('estado', '!=', 'cancelada')->count();
        $citasPendientesCount = (clone $citas)->whereDate('fecha', '>=', today())->whereIn('estado', ['pendiente', 'confirmada'])->count();
        $totalTratamientos = $tratamientos->count();
        $proximasCitas = (clone $citas)->with(['paciente:idpaciente,nompaciente', 'odontologo:idodontologo,nomodontologo'])
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->where(function ($query) {
                $query->whereDate('fecha', '>', today())
                    ->orWhere(fn ($q) => $q->whereDate('fecha', today())->where('hora', '>=', now()->format('H:i:s')));
            })
            ->orderBy('fecha')->orderBy('hora')->limit(6)->get();
        return view('dashboard', compact('esStaff', 'citasHoy', 'citasPendientesCount', 'totalTratamientos', 'proximasCitas'));
    }

    public function pacientes()
    {
        return view('pacientes.index');
    }

    public function odontologos()
    {
        return view('odontologos.index');
    }

    public function citas()
    {
        return view('citas.index');
    }

    public function historialClinico(?string $idpaciente = null)
    {
        $user = Auth::user();

        if ($user && $user->isPaciente()) {
            if ($idpaciente !== null && (string) $idpaciente !== (string) $user->idpaciente) {
                abort(403, 'Acceso denegado. No tiene autorización para consultar el historial clínico de otro paciente.');
            }

            $selectedPacienteId = $user->idpaciente;
            $pacientes = Paciente::where('idpaciente', $user->idpaciente)->get();
        } else {
            $selectedPacienteId = $idpaciente;
            $pacientes = Paciente::orderBy('nompaciente')->get();
        }

        $odontologos = Odontologo::orderBy('nomodontologo')->get();

        return view('historial.index', compact('pacientes', 'odontologos', 'selectedPacienteId'));
    }

    public function tratamientos()
    {
        return view('tratamientos.index');
    }

    public function pagos()
    {
        return view('pagos.index');
    }

    public function reportes()
    {
        return view('reportes.index');
    }

    public function usuarios()
    {
        $odontologos = Odontologo::orderBy('nomodontologo')->get();
        $pacientes = Paciente::orderBy('nompaciente')->get();

        return view('usuarios.index', compact('odontologos', 'pacientes'));
    }
}
