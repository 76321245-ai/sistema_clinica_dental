<?php

namespace Tests\Feature;

use App\Models\Odontologo;
use App\Models\Paciente;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ClinicaValidationTest extends TestCase
{
    private function actingAsAdmin(): void
    {
        $admin = User::where('rol', 'administrador')->firstOrFail();
        Sanctum::actingAs($admin);
    }

    /**
     * CP-CLI-01: Login exitoso con rol de Administrador.
     */
    public function test_login_administrador_exitoso(): void
    {
        $response = $this->post('/login', [
            'email' => 'mariluortegaloayza8@gmail.com',
            'password' => 'password',
        ]);

        $response->assertStatus(302);
        $this->assertAuthenticated();
    }

    /**
     * CP-CLI-02: Rechazar registro de odontólogo con campos vacíos.
     */
    public function test_rechazar_odontologo_campos_vacios(): void
    {
        $this->actingAsAdmin();

        $response = $this->postJson('/api/odontologos', [
            'idodontologo' => '',
            'nomodontologo' => '',
            'especialidad' => '',
            'telefono' => '',
            'tarifa' => '',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['idodontologo', 'nomodontologo', 'especialidad', 'telefono', 'tarifa']);
    }

    /**
     * CP-CLI-03: Rechazar odontólogo con celular que no tenga exactamente 9 dígitos.
     */
    public function test_rechazar_odontologo_celular_invalido(): void
    {
        $this->actingAsAdmin();

        // Prueba con 8 dígitos
        $res8 = $this->postJson('/api/odontologos', [
            'idodontologo' => 'OT01',
            'nomodontologo' => 'Dr. Test Longitud',
            'especialidad' => 'Ortodoncia',
            'telefono' => '98765432',
            'tarifa' => 120,
        ]);
        $res8->assertStatus(422);
        $res8->assertJsonValidationErrors(['telefono']);

        // Prueba con 10 dígitos
        $res10 = $this->postJson('/api/odontologos', [
            'idodontologo' => 'OT01',
            'nomodontologo' => 'Dr. Test Longitud',
            'especialidad' => 'Ortodoncia',
            'telefono' => '9876543210',
            'tarifa' => 120,
        ]);
        $res10->assertStatus(422);
        $res10->assertJsonValidationErrors(['telefono']);
    }

    /**
     * CP-CLI-04: Registro exitoso de odontólogo con celular de 9 dígitos.
     */
    public function test_registro_odontologo_exitoso(): void
    {
        $this->actingAsAdmin();

        $id = 'O' . rand(700, 999);
        try {
            $response = $this->postJson('/api/odontologos', [
                'idodontologo' => $id,
                'nomodontologo' => 'Dr. Prueba Automatizada',
                'especialidad' => 'Rehabilitación Oral',
                'telefono' => '912345678',
                'tarifa' => 180.00,
            ]);

            $response->assertStatus(201);
            $this->assertDatabaseHas('odontologo', ['idodontologo' => $id]);
        } finally {
            Odontologo::where('idodontologo', $id)->delete();
        }
    }

    /**
     * CP-CLI-05: Rechazar paciente con DNI que no tenga exactamente 8 dígitos.
     */
    public function test_rechazar_paciente_dni_invalido(): void
    {
        $this->actingAsAdmin();

        // 7 dígitos
        $res7 = $this->postJson('/api/pacientes', [
            'idpaciente' => 9911,
            'nompaciente' => 'Paciente DNI Invalido',
            'direccion' => 'Av. Test 123',
            'telefono' => '987654321',
            'dni' => '7234567',
            'correo' => 'test@correo.com',
        ]);
        $res7->assertStatus(422);
        $res7->assertJsonValidationErrors(['dni']);

        // 9 dígitos
        $res9 = $this->postJson('/api/pacientes', [
            'idpaciente' => 9912,
            'nompaciente' => 'Paciente DNI Invalido',
            'direccion' => 'Av. Test 123',
            'telefono' => '987654321',
            'dni' => '723456789',
            'correo' => 'test@correo.com',
        ]);
        $res9->assertStatus(422);
        $res9->assertJsonValidationErrors(['dni']);
    }

    /**
     * CP-CLI-06: Registro exitoso de paciente con DNI 8 dígitos y Celular 9 dígitos.
     */
    public function test_registro_paciente_exitoso(): void
    {
        $this->actingAsAdmin();

        $id = rand(8000, 9999);
        $dni = (string) rand(10000000, 99999999);
        $tel = '9' . rand(10000000, 99999999);

        try {
            $response = $this->postJson('/api/pacientes', [
                'idpaciente' => $id,
                'nompaciente' => 'Paciente Aprobado QA',
                'direccion' => 'Calle Las Pruebas 555',
                'telefono' => $tel,
                'dni' => $dni,
                'correo' => 'paciente.qa@correo.com',
            ]);

            $response->assertStatus(201);
            $this->assertDatabaseHas('paciente', ['idpaciente' => $id]);
        } finally {
            Paciente::where('idpaciente', $id)->delete();
        }
    }

    /**
     * CP-CLI-07: Gestión de usuarios con roles y vinculación.
     */
    public function test_creacion_usuario_rol_odontologo(): void
    {
        $this->actingAsAdmin();

        $email = 'qa.odontologo.' . time() . '@clinica.com';
        try {
            $response = $this->postJson('/api/usuarios', [
                'name' => 'Dr. Usuario QA',
                'email' => $email,
                'password' => 'password123',
                'rol' => 'odontologo',
                'idodontologo' => 'O001',
            ]);

            $response->assertStatus(201);
            $this->assertDatabaseHas('users', ['email' => $email, 'rol' => 'odontologo']);
        } finally {
            User::where('email', $email)->delete();
        }
    }

    /**
     * CP-CLI-08: Rechazar cita con motivo vacío o campos faltantes.
     */
    public function test_rechazar_cita_campos_vacios(): void
    {
        $this->actingAsAdmin();

        $response = $this->postJson('/api/citas', [
            'idcita' => '',
            'idodontologo' => '',
            'idpaciente' => '',
            'fecha' => '',
            'hora' => '',
            'motivo' => '',
            'estado' => '',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['idcita', 'idodontologo', 'idpaciente', 'fecha', 'hora', 'motivo', 'estado']);
    }

    /**
     * CP-CLI-09: Rechazar tratamiento con costo menor o igual a cero.
     */
    public function test_rechazar_tratamiento_costo_invalido(): void
    {
        $this->actingAsAdmin();

        $response = $this->postJson('/api/tratamientos', [
            'idtratamiento' => 'ZT99',
            'idcita' => 'C001',
            'tipo_tratamiento' => 'Endodoncia',
            'descripcion' => 'Tratamiento de prueba',
            'observaciones' => 'Prueba de costo cero',
            'costo' => 0,
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['costo']);
    }

    /**
     * CP-CLI-10: Rechazar pago con importe negativo o cuota vacía.
     */
    public function test_rechazar_pago_importe_invalido(): void
    {
        $this->actingAsAdmin();

        $response = $this->postJson('/api/pagos', [
            'idpago' => 'ZP99',
            'idtratamiento' => 'T001',
            'cuota' => '',
            'fecha' => now()->toDateString(),
            'importe' => -50,
            'metodo_pago' => 'Efectivo',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['cuota', 'importe']);
    }
}
