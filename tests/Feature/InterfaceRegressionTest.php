<?php

namespace Tests\Feature;

use App\Models\Cita;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class InterfaceRegressionTest extends TestCase
{
    use DatabaseTransactions;

    private function admin(): User
    {
        $user = User::where('rol', 'administrador')->firstOrFail();
        $this->actingAs($user);
        Sanctum::actingAs($user);
        return $user;
    }

    public function test_paginated_patient_search_is_bounded_and_keeps_selectors_compatible(): void
    {
        $this->admin();
        $response = $this->getJson('/api/pacientes?page=1&per_page=5');
        $response->assertOk()->assertJsonCount(5, 'data')->assertJsonPath('per_page', 5);
        $patient = $response->json('data.0');
        $this->getJson('/api/pacientes?page=1&q='.urlencode($patient['nompaciente']))
            ->assertOk()->assertJsonFragment(['idpaciente' => $patient['idpaciente']]);
        $this->getJson('/api/pacientes')->assertOk()->assertJsonIsArray();
        $this->getJson('/api/pacientes?page=1&per_page=500')->assertUnprocessable();
    }

    public function test_patient_appointment_pages_only_contain_their_own_records(): void
    {
        $user = User::where('rol', 'paciente')->whereNotNull('idpaciente')->firstOrFail();
        $this->actingAs($user);
        Sanctum::actingAs($user);
        $response = $this->getJson('/api/citas?page=1&per_page=5')->assertOk();
        foreach ($response->json('data') as $appointment) {
            $this->assertSame((string) $user->idpaciente, (string) $appointment['idpaciente']);
        }
        $this->assertArrayHasKey('next_id', $response->json());
        $this->getJson('/api/usuarios')->assertForbidden();
    }

    public function test_unknown_roles_never_receive_administrator_permissions(): void
    {
        $user = $this->admin();
        $user->rol = null;
        $this->assertFalse($user->isAdministrador());
        $this->getJson('/api/usuarios')->assertForbidden();
        $this->get('/')->assertForbidden();
    }

    public function test_patient_doctor_selector_does_not_disclose_contact_or_tariff(): void
    {
        $user = User::where('rol', 'paciente')->firstOrFail();
        $this->actingAs($user);
        Sanctum::actingAs($user);
        $response = $this->getJson('/api/odontologos')->assertOk();
        $this->assertNotEmpty($response->json());
        foreach ($response->json() as $doctor) {
            $this->assertArrayNotHasKey('telefono', $doctor);
            $this->assertArrayNotHasKey('tarifa', $doctor);
        }
    }

    public function test_dashboard_uses_real_upcoming_appointments_and_no_sample_rows(): void
    {
        $this->admin();
        $this->travelTo(now()->setDate(2040, 1, 1));
        $this->get('/')->assertOk()
            ->assertSee('Tu agenda está al día')
            ->assertDontSee('↑ +5%')
            ->assertDontSee('Nueva cita programada para');
        $this->travelBack();
    }
}
