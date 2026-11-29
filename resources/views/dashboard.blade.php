@extends('layouts.app')
@section('titulo', 'Inicio')
@section('titulo_pagina', 'Inicio')
@section('content')
<section class="overview-heading">
    <div><h2>Tu día, en un vistazo</h2><p>Hola, {{ explode(' ', auth()->user()->name)[0] }}. Consulta las próximas atenciones de la clínica.</p></div>
    <a class="btn edit" href="{{ route('citas', ['nueva' => 1]) }}"><i class="fa-solid fa-plus" aria-hidden="true"></i> Nueva cita</a>
</section>
<section class="overview-stats" aria-label="Resumen">
    <div class="overview-stat"><span><i class="fa-regular fa-calendar" aria-hidden="true"></i> Citas de hoy</span><strong>{{ $citasHoy }}</strong><small>Programadas para hoy</small></div>
    <div class="overview-stat"><span><i class="fa-regular fa-clock" aria-hidden="true"></i> Por atender</span><strong>{{ $citasPendientesCount }}</strong><small>Hoy y próximos días</small></div>
    <div class="overview-stat"><span><i class="fa-solid fa-tooth" aria-hidden="true"></i> Tratamientos</span><strong>{{ $totalTratamientos }}</strong><small>{{ auth()->user()->isPaciente() ? 'En tu historial' : 'Registrados en la clínica' }}</small></div>
</section>
<section class="dash-panel agenda-panel">
    <div class="dash-panel-header"><div><h2>Próximas citas</h2><p>Atenciones pendientes y confirmadas</p></div><a class="text-link" href="{{ route('citas') }}">Ver agenda <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
    <div class="dash-table-wrapper"><table class="dash-table"><thead><tr><th>Paciente</th><th>Fecha y hora</th><th>Odontólogo</th><th>Estado</th></tr></thead><tbody>
    @forelse($proximasCitas as $cita)
        <tr><td><a class="record-link" href="{{ $esStaff ? route('historial', $cita->idpaciente) : route('historial') }}">{{ $cita->paciente->nompaciente ?? 'Paciente' }}</a></td><td>{{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }} <span class="cell-subtle">{{ substr($cita->hora, 0, 5) }}</span></td><td>{{ $cita->odontologo->nomodontologo ?? 'Por asignar' }}</td><td><span class="status-pill {{ $cita->estado === 'confirmada' ? 'confirmada' : 'pendiente' }}">{{ ucfirst($cita->estado) }}</span></td></tr>
    @empty
        <tr><td colspan="4"><div class="empty-state"><i class="fa-regular fa-calendar-check" aria-hidden="true"></i><h3>Tu agenda está al día</h3><p>No tienes próximas citas pendientes. Puedes programar una con “Nueva cita”.</p></div></td></tr>
    @endforelse
    </tbody></table></div>
</section>
@if($esStaff)
<div class="overview-footer"><i class="fa-regular fa-folder-open" aria-hidden="true"></i><p><strong>Todo sobre cada paciente, en un lugar.</strong> Consulta sus citas, tratamientos e historial desde su ficha.</p><a class="text-link" href="{{ route('pacientes') }}">Ver pacientes <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
@endif
@endsection
