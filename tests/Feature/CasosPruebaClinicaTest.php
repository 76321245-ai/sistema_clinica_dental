<?php

namespace Tests\Feature;

use App\Models\Cita;
use App\Models\Diagnostico;
use App\Models\HistorialClinico;
use App\Models\Pago;
use App\Models\Tratamiento;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CasosPruebaClinicaTest extends TestCase
{
    private function actingAsAdmin(): User
    {
        $admin = User::where('rol', 'administrador')->firstOrFail();
        $this->actingAs($admin);
        Sanctum::actingAs($admin);
        return $admin;
    }

    private function actingAsPaciente(int $idpaciente = 2001): User
    {
        $pacienteUser = User::where('rol', 'paciente')
            ->where('idpaciente', $idpaciente)
            ->firstOrFail();
        $this->actingAs($pacienteUser);
        Sanctum::actingAs($pacienteUser);
        return $pacienteUser;
    }

    /* =====================================================================
     * MÓDULO: GESTIÓN DE CITAS (CP-016 a CP-021)
     * ===================================================================== */

    public function test_cp016_registrar_cita_correctamente(): void
    {
        $this->actingAsAdmin();
        $fecha = now()->addDays(5)->toDateString();

        try {
            $response = $this->postJson('/api/citas', [
                'idcita' => 'Z901',
                'idpaciente' => 2001,
                'idodontologo' => 'O001',
                'fecha' => $fecha,
                'hora' => '09:30',
                'motivo' => 'Control general CP-016',
                'estado' => 'pendiente',
            ]);

            $response->assertStatus(201);
            $this->assertDatabaseHas('cita', ['idcita' => 'Z901', 'fecha' => $fecha]);
        } finally {
            Cita::where('idcita', 'Z901')->delete();
        }
    }

    public function test_cp017_registrar_cita_sin_paciente_solicita_seleccionar_paciente(): void
    {
        $this->actingAsAdmin();

        $response = $this->postJson('/api/citas', [
            'idcita' => 'Z902',
            'idpaciente' => '',
            'idodontologo' => 'O001',
            'fecha' => now()->addDays(2)->toDateString(),
            'hora' => '10:00',
            'motivo' => 'Consulta general',
            'estado' => 'pendiente',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['idpaciente']);
        $this->assertStringContainsString('paciente', strtolower(implode(' ', $response->json('errors.idpaciente'))));
    }

    public function test_cp018_registrar_cita_en_horario_ocupado_impide_duplicidad(): void
    {
        $this->actingAsAdmin();
        $fecha = now()->addDays(6)->toDateString();

        try {
            Cita::create([
                'idcita' => 'Z902',
                'idpaciente' => 2001,
                'idodontologo' => 'O001',
                'fecha' => $fecha,
                'hora' => '11:00:00',
                'motivo' => 'Cita previa',
                'estado' => 'confirmada',
            ]);

            $response = $this->postJson('/api/citas', [
                'idcita' => 'Z903',
                'idpaciente' => 2002,
                'idodontologo' => 'O001',
                'fecha' => $fecha,
                'hora' => '11:00',
                'motivo' => 'Intento horario ocupado',
                'estado' => 'pendiente',
            ]);

            $response->assertStatus(422);
            $response->assertJsonValidationErrors(['hora']);
            $this->assertDatabaseMissing('cita', ['idcita' => 'Z903']);
        } finally {
            Cita::whereIn('idcita', ['Z902', 'Z903'])->delete();
        }
    }

    public function test_cp019_registrar_cita_en_fecha_pasada_muestra_validacion(): void
    {
        $this->actingAsAdmin();

        $response = $this->postJson('/api/citas', [
            'idcita' => 'Z904',
            'idpaciente' => 2001,
            'idodontologo' => 'O001',
            'fecha' => now()->subDay()->toDateString(),
            'hora' => '10:00',
            'motivo' => 'Cita fecha pasada',
            'estado' => 'pendiente',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['fecha']);
    }

    public function test_cp020_reprogramar_cita_actualiza_a_horario_disponible(): void
    {
        $this->actingAsAdmin();
        $fecha1 = now()->addDays(7)->toDateString();
        $fecha2 = now()->addDays(8)->toDateString();

        try {
            Cita::create([
                'idcita' => 'Z904',
                'idpaciente' => 2001,
                'idodontologo' => 'O001',
                'fecha' => $fecha1,
                'hora' => '14:00:00',
                'motivo' => 'Cita a reprogramar',
                'estado' => 'pendiente',
            ]);

            Cita::create([
                'idcita' => 'Z905',
                'idpaciente' => 2002,
                'idodontologo' => 'O001',
                'fecha' => $fecha2,
                'hora' => '15:00:00',
                'motivo' => 'Horario ocupado',
                'estado' => 'confirmada',
            ]);

            // Intento a horario ocupado falla
            $failRes = $this->patchJson('/api/citas/Z904/reprogramar', [
                'fecha' => $fecha2,
                'hora' => '15:00',
            ]);
            $failRes->assertStatus(422);

            // Reprogramación a horario disponible funciona
            $okRes = $this->patchJson('/api/citas/Z904/reprogramar', [
                'fecha' => $fecha2,
                'hora' => '16:00',
            ]);
            $okRes->assertStatus(200);
            $this->assertDatabaseHas('cita', [
                'idcita' => 'Z904',
                'fecha' => $fecha2,
                'hora' => '16:00:00',
            ]);
        } finally {
            Cita::whereIn('idcita', ['Z904', 'Z905'])->delete();
        }
    }

    public function test_cp021_cancelar_cita_cambia_estado_a_cancelada(): void
    {
        $this->actingAsAdmin();

        try {
            Cita::create([
                'idcita' => 'Z906',
                'idpaciente' => 2001,
                'idodontologo' => 'O001',
                'fecha' => now()->addDays(9)->toDateString(),
                'hora' => '12:00:00',
                'motivo' => 'Cita para cancelar',
                'estado' => 'pendiente',
            ]);

            $response = $this->patchJson('/api/citas/Z906/cancelar');
            $response->assertStatus(200);
            $this->assertDatabaseHas('cita', ['idcita' => 'Z906', 'estado' => 'cancelada']);
        } finally {
            Cita::where('idcita', 'Z906')->delete();
        }
    }

    /* =====================================================================
     * MÓDULO: HISTORIAL CLÍNICO ODONTOLÓGICO (CP-022 a CP-026)
     * ===================================================================== */

    public function test_cp022_y_cp023_registrar_y_consultar_historial_clinico(): void
    {
        $this->actingAsAdmin();
        $idHistorial = null;

        try {
            // CP-022: Registrar historial clínico
            $storeRes = $this->postJson('/api/historiales', [
                'idpaciente' => 2001,
                'idodontologo' => 'O001',
                'fecha_registro' => now()->toDateString(),
                'antecedentes' => 'Sin alergias mayores. Ortodoncia previa.',
                'alergias' => 'Ninguna',
                'observaciones' => 'Control periódico semestral recomendado.',
            ]);

            $storeRes->assertStatus(201);
            $idHistorial = $storeRes->json('data.id');
            $this->assertDatabaseHas('historial_clinico', [
                'id' => $idHistorial,
                'idpaciente' => 2001,
            ]);

            // CP-023: Consultar historial clínico
            $getRes = $this->getJson('/api/historiales/paciente/2001');
            $getRes->assertStatus(200);
            $getRes->assertJsonStructure([
                'paciente',
                'historiales',
                'diagnosticos',
                'tratamientos',
                'citas',
            ]);
            $this->assertNotEmpty($getRes->json('historiales'));
        } finally {
            if ($idHistorial) {
                HistorialClinico::where('id', $idHistorial)->delete();
            }
        }
    }

    public function test_cp024_registrar_diagnostico(): void
    {
        $this->actingAsAdmin();
        $idDiag = null;

        try {
            $res = $this->postJson('/api/diagnosticos', [
                'idpaciente' => 2001,
                'idodontologo' => 'O001',
                'idcita' => 'C001',
                'fecha' => now()->toDateString(),
                'pieza_dental' => 'Pieza 36',
                'descripcion' => 'Caries oclusal incipiente en molar inferior izquierdo.',
                'observaciones' => 'Se recomienda sellado preventivo.',
            ]);

            $res->assertStatus(201);
            $idDiag = $res->json('data.id');
            $this->assertDatabaseHas('diagnostico', [
                'id' => $idDiag,
                'idpaciente' => 2001,
                'pieza_dental' => 'Pieza 36',
            ]);
        } finally {
            if ($idDiag) {
                Diagnostico::where('id', $idDiag)->delete();
            }
        }
    }

    public function test_cp025_y_cp026_registrar_y_consultar_tratamientos_de_paciente(): void
    {
        $this->actingAsAdmin();

        try {
            Cita::create([
                'idcita' => 'Z907',
                'idpaciente' => 2001,
                'idodontologo' => 'O001',
                'fecha' => now()->addDays(4)->toDateString(),
                'hora' => '15:30:00',
                'motivo' => 'Endodoncia molar',
                'estado' => 'atendido',
            ]);

            // CP-025: Registrar tratamiento con tipo y descripción
            $storeRes = $this->postJson('/api/tratamientos', [
                'idtratamiento' => 'ZT01',
                'idcita' => 'Z907',
                'tipo_tratamiento' => 'Endodoncia',
                'descripcion' => 'Endodoncia unirradicular pieza 11',
                'costo' => 350.00,
                'observaciones' => 'Tratamiento completado sin complicaciones.',
            ]);
            $storeRes->assertStatus(201);
            $this->assertDatabaseHas('tratamiento', [
                'idtratamiento' => 'ZT01',
                'tipo_tratamiento' => 'Endodoncia',
            ]);

            // CP-026: Consultar historial de tratamientos del paciente
            $histRes = $this->getJson('/api/historiales/paciente/2001');
            $histRes->assertStatus(200);
            $idsHist = collect($histRes->json('tratamientos'))->pluck('idtratamiento')->all();
            $this->assertContains('ZT01', $idsHist);

            $tratRes = $this->getJson('/api/tratamientos?idpaciente=2001');
            $tratRes->assertStatus(200);
            $idsTrat = collect($tratRes->json())->pluck('idtratamiento')->all();
            $this->assertContains('ZT01', $idsTrat);
        } finally {
            Tratamiento::where('idtratamiento', 'ZT01')->delete();
            Cita::where('idcita', 'Z907')->delete();
        }
    }

    /* =====================================================================
     * MÓDULO: GESTIÓN DE PAGOS (CP-027 a CP-031)
     * ===================================================================== */

    public function test_cp027_registrar_pago_correctamente_con_importe_y_metodo(): void
    {
        $this->actingAsAdmin();

        try {
            $res = $this->postJson('/api/pagos', [
                'idpago' => 'ZP01',
                'idtratamiento' => 'T001',
                'cuota' => 2,
                'fecha' => now()->toDateString(),
                'importe' => 150.00,
                'metodo_pago' => 'Yape',
            ]);

            $res->assertStatus(201);
            $this->assertDatabaseHas('pago', [
                'idpago' => 'ZP01',
                'metodo_pago' => 'Yape',
            ]);
        } finally {
            Pago::where('idpago', 'ZP01')->delete();
        }
    }

    public function test_cp028_registrar_pago_con_importe_negativo_rechaza(): void
    {
        $this->actingAsAdmin();

        $res = $this->postJson('/api/pagos', [
            'idpago' => 'ZP02',
            'idtratamiento' => 'T001',
            'cuota' => 1,
            'fecha' => now()->toDateString(),
            'importe' => -50.00,
            'metodo_pago' => 'Efectivo',
        ]);

        $res->assertStatus(422);
        $res->assertJsonValidationErrors(['importe']);
    }

    public function test_cp029_registrar_pago_con_importe_vacio_solicita_importe(): void
    {
        $this->actingAsAdmin();

        $res = $this->postJson('/api/pagos', [
            'idpago' => 'ZP03',
            'idtratamiento' => 'T001',
            'cuota' => 1,
            'fecha' => now()->toDateString(),
            'importe' => '',
            'metodo_pago' => 'Efectivo',
        ]);

        $res->assertStatus(422);
        $res->assertJsonValidationErrors(['importe']);
    }

    public function test_cp030_generar_comprobante_de_pago_html_y_pdf(): void
    {
        $this->actingAsAdmin();

        $htmlRes = $this->get('/pagos/P001/comprobante');
        $htmlRes->assertStatus(200);
        $htmlRes->assertSee('P001');

        $pdfRes = $this->get('/pagos/P001/comprobante/pdf');
        $pdfRes->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $pdfRes->headers->get('Content-Type'));
        $this->assertStringStartsWith('%PDF', $pdfRes->getContent());
    }

    public function test_cp031_consultar_pagos_de_paciente_por_dni(): void
    {
        $this->actingAsAdmin();

        // Juan Torres (idpaciente 2001) tiene Dni 12345678 y pago P001
        $res = $this->getJson('/api/pagos?dni=12345678');
        $res->assertStatus(200);
        $pagos = $res->json();
        $this->assertNotEmpty($pagos);
        foreach ($pagos as $p) {
            $dni = $p['tratamiento']['cita']['paciente']['dni'] ?? $p['tratamiento']['cita']['paciente']['Dni'] ?? null;
            $this->assertEquals('12345678', (string) $dni);
        }
    }

    /* =====================================================================
     * MÓDULO: REPORTES (CP-032 a CP-035)
     * ===================================================================== */

    public function test_cp032_generar_reporte_de_pacientes(): void
    {
        $this->actingAsAdmin();

        $res = $this->getJson('/api/reportes/pacientes?fecha_inicio=2025-01-01&fecha_fin=2026-12-31');
        $res->assertStatus(200);
        $res->assertJsonStructure(['tipo', 'titulo', 'resumen' => ['total_pacientes'], 'registros']);
        $this->assertGreaterThan(0, $res->json('resumen.total_pacientes'));
    }

    public function test_cp033_generar_reporte_de_citas_en_periodo(): void
    {
        $this->actingAsAdmin();

        $res = $this->getJson('/api/reportes/citas?fecha_inicio=2025-01-01&fecha_fin=2025-12-31');
        $res->assertStatus(200);
        $res->assertJsonStructure(['tipo', 'resumen' => ['total_citas'], 'registros']);
        $this->assertGreaterThan(0, $res->json('resumen.total_citas'));

        foreach ($res->json('registros') as $cita) {
            $this->assertGreaterThanOrEqual('2025-01-01', $cita['fecha']);
            $this->assertLessThanOrEqual('2025-12-31', $cita['fecha']);
        }
    }

    public function test_cp034_generar_reporte_de_ingresos_calcula_totales(): void
    {
        $this->actingAsAdmin();

        $sumaEsperada = (float) Pago::whereBetween('fecha', ['2025-07-10', '2025-07-14'])->sum('importe');

        $res = $this->getJson('/api/reportes/ingresos?fecha_inicio=2025-07-10&fecha_fin=2025-07-14');
        $res->assertStatus(200);
        $this->assertEquals(round($sumaEsperada, 2), round((float) $res->json('resumen.total_ingresos'), 2));
    }

    public function test_cp035_exportar_reportes_a_pdf(): void
    {
        $this->actingAsAdmin();

        foreach (['pacientes', 'citas', 'ingresos'] as $tipo) {
            $res = $this->get("/reportes/exportar-pdf?tipo={$tipo}&fecha_inicio=2025-01-01&fecha_fin=2026-12-31");
            $res->assertStatus(200);
            $this->assertStringContainsString('application/pdf', (string) $res->headers->get('Content-Type'));
            $this->assertStringContainsString('attachment', (string) $res->headers->get('Content-Disposition'));
            $this->assertStringStartsWith('%PDF', $res->getContent());
        }
    }

    /* =====================================================================
     * PRUEBAS NO FUNCIONALES (CP-036, CP-037, CP-038, CP-041)
     * ===================================================================== */

    public function test_cp036_rendimiento_paginas_principales_bajo_umbral(): void
    {
        $this->actingAsAdmin();

        foreach (['/', '/citas', '/historial-clinico', '/reportes'] as $ruta) {
            $inicio = microtime(true);
            $res = $this->get($ruta);
            $duracionMs = (microtime(true) - $inicio) * 1000;

            $res->assertStatus(200);
            $this->assertLessThan(2000, $duracionMs, "La ruta {$ruta} tardó {$duracionMs}ms.");
        }
    }

    public function test_cp037_seguridad_bloquea_acceso_sin_sesion(): void
    {
        foreach (['/', '/pacientes', '/odontologos', '/citas', '/historial-clinico', '/tratamientos', '/pagos', '/reportes', '/usuarios'] as $rutaWeb) {
            $res = $this->get($rutaWeb);
            $res->assertStatus(302);
            $res->assertRedirect(route('login'));
        }

        foreach (['/api/pacientes', '/api/citas', '/api/historiales', '/api/tratamientos', '/api/pagos', '/api/reportes/ingresos'] as $rutaApi) {
            $this->getJson($rutaApi)->assertStatus(401);
        }

        // La ruta insegura de preview-auth ya no debe existir
        $this->get('/preview-auth')->assertStatus(404);
    }

    public function test_cp038_proteccion_de_datos_impide_ver_historial_y_datos_de_otro_paciente(): void
    {
        $this->actingAsPaciente(2001);

        // Su propio historial sí está permitido
        $this->getJson('/api/historiales/paciente/2001')->assertStatus(200);
        $this->get('/historial-clinico/2001')->assertStatus(200);

        // El historial o datos de otro paciente (2002) debe denegarse con 403
        $this->getJson('/api/historiales/paciente/2002')->assertStatus(403);
        $this->get('/historial-clinico/2002')->assertStatus(403);
        $this->getJson('/api/pacientes/2002')->assertStatus(403);
        $this->getJson('/api/pagos?dni=23456789')->assertStatus(403);

        // Rutas exclusivas de staff denegadas para paciente
        $this->get('/reportes')->assertStatus(403);
        $this->getJson('/api/reportes/ingresos')->assertStatus(403);
    }

    public function test_cp041_validacion_rechaza_caracteres_no_permitidos_en_campos_numericos(): void
    {
        $this->actingAsAdmin();

        // Paciente: idpaciente, dni, telefono no numéricos
        $this->postJson('/api/pacientes', [
            'idpaciente' => 'abc',
            'nompaciente' => 'Test Numerico',
            'direccion' => 'Av. Lima 123',
            'telefono' => '987abc321',
            'dni' => '12ab5678',
        ])->assertStatus(422)->assertJsonValidationErrors(['idpaciente', 'telefono', 'dni']);

        // Odontólogo: telefono y tarifa no numéricos
        $this->postJson('/api/odontologos', [
            'idodontologo' => 'OZ99',
            'nomodontologo' => 'Dr. Numerico',
            'especialidad' => 'Endodoncia',
            'telefono' => '91234abcd',
            'tarifa' => 'cien',
        ])->assertStatus(422)->assertJsonValidationErrors(['telefono', 'tarifa']);

        // Tratamiento: costo no numérico
        $this->postJson('/api/tratamientos', [
            'idtratamiento' => 'ZT98',
            'idcita' => 'C001',
            'tipo_tratamiento' => 'Endodoncia',
            'descripcion' => 'Prueba costo texto',
            'costo' => 'abc',
            'observaciones' => 'Obs prueba',
        ])->assertStatus(422)->assertJsonValidationErrors(['costo']);

        // Pago: cuota e importe no numéricos
        $this->postJson('/api/pagos', [
            'idpago' => 'ZP98',
            'idtratamiento' => 'T001',
            'cuota' => 'uno',
            'fecha' => now()->toDateString(),
            'importe' => '12@5',
            'metodo_pago' => 'Efectivo',
        ])->assertStatus(422)->assertJsonValidationErrors(['cuota', 'importe']);
    }

    public function test_stateful_browser_session_api_access_for_clinica_api_test(): void
    {
        $this->post('/login', [
            'email' => 'mariluortegaloayza8@gmail.com',
            'password' => 'password',
        ])->assertStatus(302);

        $this->withHeaders([
            'Referer' => 'http://clinica-api.test/citas',
            'Accept' => 'application/json',
        ])->get('/api/citas')->assertStatus(200);

        $this->withHeaders([
            'Referer' => 'http://clinica-api.test/reportes',
            'Accept' => 'application/json',
        ])->get('/api/reportes/ingresos')->assertStatus(200);
    }
}
