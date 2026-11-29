<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MayoriObservacionesTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->assertSame('clinica_testing', DB::connection()->getDatabaseName());
        Sanctum::actingAs(User::where('rol', 'administrador')->firstOrFail());
        $this->assertDatabaseMissing('pago', ['idpago' => 'MP71']);
        $this->assertDatabaseMissing('tratamiento', ['idtratamiento' => 'MT71']);
    }

    private function payment(): array
    {
        return ['idpago' => 'MP71', 'idtratamiento' => 'T001', 'cuota' => 1,
            'fecha' => now()->toDateString(), 'importe' => '125.50', 'metodo_pago' => 'Efectivo'];
    }

    private function treatment(): array
    {
        return ['idtratamiento' => 'MT71', 'idcita' => 'C001', 'tipo_tratamiento' => 'Control',
            'descripcion' => 'Tratamiento de prueba Mayori', 'costo' => '125.50',
            'observaciones' => 'Observaciones de prueba'];
    }

    private function invalidMoney(): array
    {
        return ['0', '-1', 'abc', '1e3', '1.001', '99999999.991', '100000000',
            '999999999999', str_repeat('9', 100), '000000001', ['invalid']];
    }

    public function test_cd117_importe_rejects_invalid_values_on_create_and_edit_without_writing(): void
    {
        foreach ($this->invalidMoney() as $importe) {
            $this->postJson('/api/pagos', array_replace($this->payment(), compact('importe')))
                ->assertUnprocessable()->assertJsonValidationErrors('importe');
        }
        $this->assertDatabaseMissing('pago', ['idpago' => 'MP71']);
        $this->postJson('/api/pagos', $this->payment())->assertCreated();
        foreach ($this->invalidMoney() as $importe) {
            $this->putJson('/api/pagos/MP71', compact('importe'))
                ->assertUnprocessable()->assertJsonValidationErrors('importe');
            $this->assertDatabaseHas('pago', ['idpago' => 'MP71', 'importe' => '125.50', 'cuota' => 1]);
        }
    }

    public function test_cd117_valid_payment_amount_boundaries_preserve_cents(): void
    {
        $this->postJson('/api/pagos', array_replace($this->payment(), ['importe' => '99999999.99']))->assertCreated();
        $this->assertDatabaseHas('pago', ['idpago' => 'MP71', 'importe' => '99999999.99']);
        foreach (['0.01', '125.50', '99999999.99'] as $importe) {
            $this->putJson('/api/pagos/MP71', compact('importe'))->assertOk();
            $this->assertDatabaseHas('pago', ['idpago' => 'MP71', 'importe' => $importe]);
        }
    }

    public function test_cd118_quota_accepts_storage_boundaries_and_rejects_overflow_on_create_and_edit(): void
    {
        $invalid = ['0', '-1', '128', '2147483648', '1.5', '1e2', 'abc', str_repeat('9', 100)];
        foreach ($invalid as $cuota) {
            $this->postJson('/api/pagos', array_replace($this->payment(), compact('cuota')))
                ->assertUnprocessable()->assertJsonValidationErrors('cuota');
        }
        $this->assertDatabaseMissing('pago', ['idpago' => 'MP71']);
        $this->postJson('/api/pagos', array_replace($this->payment(), ['cuota' => 127]))->assertCreated();
        $this->assertDatabaseHas('pago', ['idpago' => 'MP71', 'cuota' => 127]);
        foreach ($invalid as $cuota) {
            $this->putJson('/api/pagos/MP71', compact('cuota'))
                ->assertUnprocessable()->assertJsonValidationErrors('cuota');
            $this->assertDatabaseHas('pago', ['idpago' => 'MP71', 'cuota' => 127]);
        }
        $this->putJson('/api/pagos/MP71', ['cuota' => 1])->assertOk();
        $this->assertDatabaseHas('pago', ['idpago' => 'MP71', 'cuota' => 1]);
    }

    public function test_cd108_cd119_costo_rejects_invalid_values_on_create_and_edit_without_writing(): void
    {
        foreach ($this->invalidMoney() as $costo) {
            $this->postJson('/api/tratamientos', array_replace($this->treatment(), compact('costo')))
                ->assertUnprocessable()->assertJsonValidationErrors('costo');
        }
        $this->assertDatabaseMissing('tratamiento', ['idtratamiento' => 'MT71']);
        $this->postJson('/api/tratamientos', $this->treatment())->assertCreated();
        foreach ($this->invalidMoney() as $costo) {
            $this->putJson('/api/tratamientos/MT71', compact('costo'))
                ->assertUnprocessable()->assertJsonValidationErrors('costo');
            $this->assertDatabaseHas('tratamiento', ['idtratamiento' => 'MT71', 'costo' => '125.50']);
        }
    }

    public function test_cd109_cd119_valid_cost_boundaries_preserve_cents_and_appear_in_patient_history(): void
    {
        $this->postJson('/api/tratamientos', array_replace($this->treatment(), ['costo' => '99999999.99']))->assertCreated();
        $this->assertDatabaseHas('tratamiento', ['idtratamiento' => 'MT71', 'costo' => '99999999.99']);
        foreach (['0.01', '125.50', '99999999.99'] as $costo) {
            $this->putJson('/api/tratamientos/MT71', compact('costo'))->assertOk();
            $this->assertDatabaseHas('tratamiento', ['idtratamiento' => 'MT71', 'costo' => $costo]);
        }
        $patientId = DB::table('cita')->where('idcita', 'C001')->value('idpaciente');
        $response = $this->getJson('/api/historiales/paciente/'.$patientId)->assertOk();
        $this->assertContains('MT71', array_column($response->json('tratamientos'), 'idtratamiento'));
    }

    public function test_cd107_duplicate_treatment_and_unknown_appointment_are_tested_separately(): void
    {
        $before = (array) DB::table('tratamiento')->where('idtratamiento', 'T001')->first();
        $this->postJson('/api/tratamientos', array_replace($this->treatment(), ['idtratamiento' => 'T001']))
            ->assertUnprocessable()->assertJsonValidationErrors('idtratamiento');
        $this->assertSame($before, (array) DB::table('tratamiento')->where('idtratamiento', 'T001')->first());
        $this->assertDatabaseMissing('cita', ['idcita' => 'C999']);
        $this->postJson('/api/tratamientos', array_replace($this->treatment(), ['idcita' => 'C999']))
            ->assertUnprocessable()->assertJsonValidationErrors('idcita');
        $this->assertDatabaseMissing('tratamiento', ['idtratamiento' => 'MT71']);
    }

    public function test_cd105_missing_history_and_diagnosis_fields_are_tested_independently(): void
    {
        $historyCount = DB::table('historial_clinico')->count();
        $diagnosisCount = DB::table('diagnostico')->count();
        $history = ['idpaciente' => 2001, 'antecedentes' => 'Antecedentes de prueba', 'observaciones' => 'Control de prueba'];
        foreach (['antecedentes' => '', 'observaciones' => 'ab'] as $field => $value) {
            $this->postJson('/api/historiales', array_replace($history, [$field => $value]))
                ->assertUnprocessable()->assertJsonValidationErrors($field);
        }
        $diagnosis = ['idpaciente' => 2001, 'descripcion' => 'Diagnostico de prueba'];
        $this->postJson('/api/diagnosticos', array_replace($diagnosis, ['descripcion' => '']))
            ->assertUnprocessable()->assertJsonValidationErrors('descripcion');
        $this->assertDatabaseMissing('paciente', ['idpaciente' => 99999]);
        $this->postJson('/api/diagnosticos', array_replace($diagnosis, ['idpaciente' => 99999]))
            ->assertUnprocessable()->assertJsonValidationErrors('idpaciente');
        $this->assertSame($historyCount, DB::table('historial_clinico')->count());
        $this->assertSame($diagnosisCount, DB::table('diagnostico')->count());
    }
}
