<?php

use App\Http\Controllers\Api\PagoController;
use App\Http\Controllers\Api\ReporteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PasswordResetController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Recuperación de contraseña
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');
});

Route::middleware(['auth', 'role:administrador,odontologo,paciente'])->group(function () {
    Route::get('/', [PageController::class, 'dashboard'])->name('dashboard');
    Route::get('/citas', [PageController::class, 'citas'])->name('citas');
    Route::get('/historial-clinico/{idpaciente?}', [PageController::class, 'historialClinico'])->name('historial');
    Route::get('/pagos', [PageController::class, 'pagos'])->name('pagos');
    Route::get('/pagos/{id}/comprobante', [PagoController::class, 'comprobanteHtml'])->name('pagos.comprobante');
    Route::get('/pagos/{id}/comprobante/pdf', [PagoController::class, 'comprobantePdf'])->name('pagos.comprobante.pdf');

    Route::middleware('role:administrador,odontologo')->group(function () {
        Route::get('/pacientes', [PageController::class, 'pacientes'])->name('pacientes');
        Route::get('/odontologos', [PageController::class, 'odontologos'])->name('odontologos');
        Route::get('/tratamientos', [PageController::class, 'tratamientos'])->name('tratamientos');
        Route::get('/reportes', [PageController::class, 'reportes'])->name('reportes');
        Route::get('/reportes/exportar-pdf', [ReporteController::class, 'exportarPdf'])->name('reportes.pdf');
    });

    Route::middleware('role:administrador')->group(function () {
        Route::get('/usuarios', [PageController::class, 'usuarios'])->name('usuarios');
    });
});
