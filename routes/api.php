<?php

use App\Http\Controllers\Api\CitaController;
use App\Http\Controllers\Api\HistorialClinicoController;
use App\Http\Controllers\Api\OdontologoController;
use App\Http\Controllers\Api\PacienteController;
use App\Http\Controllers\Api\PagoController;
use App\Http\Controllers\Api\ReporteController;
use App\Http\Controllers\Api\TratamientoController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'role:administrador,odontologo,paciente'])->group(function () {
    Route::apiResource('pacientes', PacienteController::class)
        ->parameters(['pacientes' => 'id']);

    Route::apiResource('odontologos', OdontologoController::class);

    Route::patch('citas/{id}/cancelar', [CitaController::class, 'cancelar']);
    Route::patch('citas/{id}/reprogramar', [CitaController::class, 'reprogramar']);
    Route::apiResource('citas', CitaController::class);

    Route::get('historiales/paciente/{idpaciente}', [HistorialClinicoController::class, 'porPaciente']);
    Route::get('historiales', [HistorialClinicoController::class, 'index']);
    Route::get('historiales/{id}', [HistorialClinicoController::class, 'show']);
    Route::post('historiales', [HistorialClinicoController::class, 'store']);
    Route::put('historiales/{id}', [HistorialClinicoController::class, 'update']);
    Route::delete('historiales/{id}', [HistorialClinicoController::class, 'destroy']);
    Route::post('diagnosticos', [HistorialClinicoController::class, 'storeDiagnostico']);
    Route::delete('diagnosticos/{id}', [HistorialClinicoController::class, 'destroyDiagnostico']);

    Route::apiResource('tratamientos', TratamientoController::class);
    Route::apiResource('pagos', PagoController::class);

    Route::middleware('role:administrador,odontologo')->group(function () {
        Route::get('reportes/pacientes', [ReporteController::class, 'pacientes']);
        Route::get('reportes/citas', [ReporteController::class, 'citas']);
        Route::get('reportes/ingresos', [ReporteController::class, 'ingresos']);
    });

    Route::middleware('role:administrador')->group(function () {
        Route::apiResource('usuarios', UserController::class);
    });
});
