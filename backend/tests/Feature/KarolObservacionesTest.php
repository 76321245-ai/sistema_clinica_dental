<?php

namespace Tests\Feature;

use App\Models\Paciente;
use App\Models\Cita;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class KarolObservacionesTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        Sanctum::actingAs(User::where('rol', 'administrador')->firstOrFail());
    }

    private function paciente(): array
    {
        return ['idpaciente' => 99881, 'nompaciente' => "María O'Connor-Pérez",
            'direccion' => 'Av. Perú 123', 'dni' => '01234567', 'telefono' => '934998881'];
    }

    private function odontologo(): array
    {
        return ['idodontologo' => 'KQ01', 'nomodontologo' => 'Dra. María Pérez',
            'especialidad' => 'Rehabilitación oral', 'telefono' => '934998882', 'tarifa' => '125.50'];
    }

    public function test_cd116_rejects_markup_on_create_and_update_without_writing(): void
    {
        foreach (['<script>alert(1)</script>', '<img src=x onerror=alert(1)>', '&lt;script&gt;alert(1)&lt;/script&gt;'] as $value) {
            $this->postJson('/api/pacientes', array_replace($this->paciente(), ['nompaciente' => $value]))
                ->assertUnprocessable()->assertJsonValidationErrors('nompaciente');
        }
        $this->assertDatabaseMissing('paciente', ['idpaciente' => 99881]);
        $this->postJson('/api/pacientes', $this->paciente())->assertCreated();
        foreach (['nompaciente', 'direccion'] as $field) {
            $this->putJson('/api/pacientes/99881', [$field => '<script>alert(1)</script>'])
                ->assertUnprocessable()->assertJsonValidationErrors($field);
        }
        $this->assertDatabaseHas('paciente', $this->paciente());
    }

    public function test_cd93_dni_boundaries_on_create_and_edit(): void
    {
        foreach (['1234567', '123456789', '1234ABCD'] as $dni) {
            $this->postJson('/api/pacientes', array_replace($this->paciente(), ['dni' => $dni]))
                ->assertUnprocessable()->assertJsonValidationErrors('dni');
        }
        $this->postJson('/api/pacientes', $this->paciente())->assertCreated();
        foreach (['1234567', '123456789', '1234ABCD'] as $dni) {
            $this->putJson('/api/pacientes/99881', ['dni' => $dni])
                ->assertUnprocessable()->assertJsonValidationErrors('dni');
        }
        $this->putJson('/api/pacientes/99881', ['dni' => '00123456'])->assertOk();
    }

    public function test_cd120_patient_phone_boundaries_and_valid_edit(): void
    {
        foreach (['93499888', '9349988810', '93499ABCD'] as $telefono) {
            $this->postJson('/api/pacientes', array_replace($this->paciente(), compact('telefono')))
                ->assertUnprocessable()->assertJsonValidationErrors('telefono');
        }
        $this->postJson('/api/pacientes', $this->paciente())->assertCreated();
        foreach (['93499888', '9349988810', '93499ABCD'] as $telefono) {
            $this->putJson('/api/pacientes/99881', compact('telefono'))
                ->assertUnprocessable()->assertJsonValidationErrors('telefono');
        }
        $this->putJson('/api/pacientes/99881', ['telefono' => '934998883'])->assertOk();
    }

    public function test_cd94_odontologo_phone_boundaries_on_create_and_edit(): void
    {
        foreach (['93499888', '9349988820', '93499ABCD'] as $telefono) {
            $this->postJson('/api/odontologos', array_replace($this->odontologo(), compact('telefono')))
                ->assertUnprocessable()->assertJsonValidationErrors('telefono');
        }
        $this->postJson('/api/odontologos', $this->odontologo())->assertCreated();
        foreach (['93499888', '9349988820', '93499ABCD'] as $telefono) {
            $this->putJson('/api/odontologos/KQ01', compact('telefono'))
                ->assertUnprocessable()->assertJsonValidationErrors('telefono');
        }
        $this->putJson('/api/odontologos/KQ01', ['telefono' => '934998883'])->assertOk();
    }

    public function test_cd76_tarifa_limits_and_cents_are_preserved(): void
    {
        foreach (['-1', 'abc', '1e3', '1.234', '100000000'] as $tarifa) {
            $this->postJson('/api/odontologos', array_replace($this->odontologo(), compact('tarifa')))
                ->assertUnprocessable()->assertJsonValidationErrors('tarifa');
        }
        $this->postJson('/api/odontologos', $this->odontologo())->assertCreated();
        $this->assertDatabaseHas('odontologo', ['idodontologo' => 'KQ01', 'tarifa' => '125.50']);
        $this->putJson('/api/odontologos/KQ01', ['tarifa' => '99999999.99'])->assertOk();
        $this->assertDatabaseHas('odontologo', ['idodontologo' => 'KQ01', 'tarifa' => '99999999.99']);
        $this->putJson('/api/odontologos/KQ01', ['tarifa' => '0'])->assertOk();
    }

    public function test_cd120_other_plain_text_fields_reject_html(): void
    {
        foreach (['nomodontologo', 'especialidad'] as $field) {
            $this->postJson('/api/odontologos', array_replace($this->odontologo(), [$field => '<script>alert(1)</script>']))
                ->assertUnprocessable()->assertJsonValidationErrors($field);
        }
        $this->postJson('/api/usuarios', ['name' => '<script>alert(1)</script>', 'email' => 'karol.qa@example.test',
            'password' => 'password123', 'rol' => 'administrador'])->assertUnprocessable()->assertJsonValidationErrors('name');
        $this->postJson('/api/citas', ['motivo' => '<script>alert(1)</script>'])
            ->assertUnprocessable()->assertJsonValidationErrors('motivo');
        $this->postJson('/api/historiales', ['antecedentes' => '<script>alert(1)</script>', 'observaciones' => '<b>Texto</b>'])
            ->assertUnprocessable()->assertJsonValidationErrors(['antecedentes', 'observaciones']);
        $this->postJson('/api/tratamientos', ['descripcion' => '<script>alert(1)</script>'])
            ->assertUnprocessable()->assertJsonValidationErrors('descripcion');
    }

    public function test_cd87_validation_cases_are_independent(): void
    {
        $valid = ['name' => 'Usuario QA', 'email' => 'karol.qa@example.test', 'password' => 'password123', 'rol' => 'administrador'];
        foreach (['email' => User::firstOrFail()->email, 'password' => '12345', 'rol' => 'superadmin'] as $field => $value) {
            $this->postJson('/api/usuarios', array_replace($valid, [$field => $value]))
                ->assertUnprocessable()->assertJsonValidationErrors($field);
        }
        $this->assertDatabaseMissing('users', ['email' => $valid['email']]);
    }

    public function test_cd74_clinical_links_must_exist_and_are_preserved_in_partial_updates(): void
    {
        $valid = ['name' => 'Usuario QA', 'email' => 'karol.qa@example.test', 'password' => 'password123', 'rol' => 'odontologo'];
        $this->postJson('/api/usuarios', $valid)->assertUnprocessable()->assertJsonValidationErrors('idodontologo');
        $this->postJson('/api/usuarios', $valid + ['idodontologo' => 'NONE'])
            ->assertUnprocessable()->assertJsonValidationErrors('idodontologo');
        $response = $this->postJson('/api/usuarios', $valid + ['idodontologo' => 'O001'])->assertCreated();
        $id = $response->json('data.id');
        $this->putJson('/api/usuarios/'.$id, ['name' => 'Usuario QA actualizado'])->assertOk();
        $this->assertDatabaseHas('users', ['id' => $id, 'idodontologo' => 'O001']);
        $this->putJson('/api/usuarios/'.$id, ['idodontologo' => null])->assertUnprocessable();
        $this->assertDatabaseHas('users', ['id' => $id, 'idodontologo' => 'O001']);
    }

    public function test_cd104_cancelled_appointment_cannot_be_rescheduled_through_either_endpoint(): void
    {
        Cita::create(['idcita' => 'KQ01', 'idpaciente' => 2001, 'idodontologo' => 'O001',
            'fecha' => now()->addDays(20)->toDateString(), 'hora' => '08:17:00', 'motivo' => 'Control QA', 'estado' => 'cancelada']);
        $changes = ['fecha' => now()->addDays(21)->toDateString(), 'hora' => '10:17'];
        $this->patchJson('/api/citas/KQ01/reprogramar', $changes)->assertUnprocessable();
        $this->putJson('/api/citas/KQ01', $changes)->assertUnprocessable();
        $this->assertDatabaseHas('cita', ['idcita' => 'KQ01', 'estado' => 'cancelada', 'hora' => '08:17:00']);
    }

    public function test_cd97_cd101_cancel_releases_slot_and_duplicate_is_rejected(): void
    {
        $payload = ['idcita' => 'KQ01', 'idpaciente' => 2001, 'idodontologo' => 'O001',
            'fecha' => now()->addDays(20)->toDateString(), 'hora' => '08:17', 'motivo' => 'Control QA', 'estado' => 'pendiente'];
        $this->postJson('/api/citas', $payload)->assertCreated();
        $other = array_replace($payload, ['idcita' => 'KQ02']);
        $this->postJson('/api/citas', $other)->assertUnprocessable()->assertJsonValidationErrors('hora');
        $this->patchJson('/api/citas/KQ01/cancelar')->assertOk();
        $this->postJson('/api/citas', $other)->assertCreated();
    }

    public function test_cd74_active_administrator_cannot_demote_their_own_account(): void
    {
        $admin = User::where('rol', 'administrador')->firstOrFail();
        $this->putJson('/api/usuarios/'.$admin->id, ['rol' => 'paciente', 'idpaciente' => 2001])->assertUnprocessable();
        $this->assertDatabaseHas('users', ['id' => $admin->id, 'rol' => 'administrador']);
    }

    public function test_cd82_login_rejects_wrong_password_and_unknown_email(): void
    {
        // Start an independent browser session instead of the API test identity.
        auth()->forgetGuards();
        auth()->shouldUse('web');
        foreach (['admin@clinica.com', 'karol.unknown@example.test'] as $email) {
            $this->from('/login')->post('/login', ['email' => $email, 'password' => 'incorrecta-qa'])
                ->assertRedirect('/login')->assertSessionHasErrors('email')->assertSessionHasInput('email', $email);
            $this->assertGuest();
        }
    }

    public function test_cd106_own_history_allowed_other_history_and_writes_forbidden(): void
    {
        $user = User::where('rol', 'paciente')->where('idpaciente', 2001)->firstOrFail();
        Sanctum::actingAs($user);
        $this->getJson('/api/historiales/paciente/2001')->assertOk();
        $this->getJson('/api/historiales/paciente/2002')->assertForbidden();
        $this->postJson('/api/historiales', ['idpaciente' => 2001, 'antecedentes' => 'Intento QA', 'observaciones' => 'Intento QA'])
            ->assertForbidden();
    }
}
