<?php

namespace Tests\Feature;

use App\Models\Cita;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class ConcurrentAppointmentTest extends TestCase
{
    // No DatabaseTransactions: independent connections must see committed fixtures.
    public function test_two_simultaneous_requests_cannot_create_the_same_active_slot(): void
    {
        $this->race('POST', false);
    }

    public function test_two_simultaneous_reprogramming_requests_cannot_take_the_same_slot(): void
    {
        $this->race('PATCH', true);
    }

    public function test_two_simultaneous_general_updates_cannot_take_the_same_slot(): void
    {
        $this->race('PUT', true);
    }

    private function race(string $method, bool $existing): void
    {
        $this->assertSame('clinica_testing', DB::connection()->getDatabaseName());
        $ids = ['KR81', 'KR82'];
        $this->assertSame(0, Cita::whereIn('idcita', $ids)->count(), 'Reserved QA codes must be free.');
        $folder = sys_get_temp_dir().'/clinica-race-'.bin2hex(random_bytes(8));
        mkdir($folder, 0700);
        $processes = [];
        $date = now()->addDays(80)->toDateString();
        $hour = '07:'.random_int(10, 59);
        $this->assertSame(0, Cita::where('idodontologo', 'O001')->where('fecha', $date)->where('hora', $hour.':00')->count());
        try {
            foreach ($ids as $i => $id) {
                if ($existing) {
                    Cita::create(['idcita' => $id, 'idpaciente' => 2001, 'idodontologo' => 'O001',
                        'fecha' => $date, 'hora' => ($i + 10).':03:00', 'motivo' => 'QA carrera', 'estado' => 'pendiente']);
                }
                $payload = ['fecha' => $date, 'hora' => $hour];
                if (!$existing) {
                    $payload += ['idcita' => $id, 'idpaciente' => 2001, 'idodontologo' => 'O001',
                        'motivo' => 'QA simultanea', 'estado' => 'pendiente'];
                }
                $url = $existing ? '/api/citas/'.$id.($method === 'PATCH' ? '/reprogramar' : '') : '/api/citas';
                $process = new Process([PHP_BINARY, base_path('tests/Support/AppointmentRaceWorker.php')], base_path(),
                    ['DB_DATABASE' => 'clinica_testing', 'APP_ENV' => 'testing', 'CACHE_STORE' => 'array', 'SESSION_DRIVER' => 'array']);
                $process->setInput(json_encode(['method' => $method, 'url' => $url, 'payload' => $payload,
                    'worker' => $i, 'barrier' => $folder]));
                $process->setTimeout(20);
                $process->start();
                $processes[] = $process;
            }
            $responses = [];
            foreach ($processes as $process) {
                $process->wait();
                $this->assertTrue($process->isSuccessful(), $process->getErrorOutput());
                $responses[] = json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);
            }
            $statuses = array_column($responses, 'status');
            sort($statuses);
            $this->assertSame([$existing ? 200 : 201, 422], $statuses);
            $rejected = array_values(array_filter($responses, fn ($r) => $r['status'] === 422))[0];
            $this->assertArrayHasKey('hora', $rejected['body']['errors']);
            $this->assertSame(1, Cita::where('idodontologo', 'O001')->where('fecha', $date)
                ->where('hora', $hour.':00')->where('estado', '!=', 'cancelada')->count());
            $this->assertCount(2, glob($folder.'/*.ready'), 'Both requests crossed the same barrier.');
        } finally {
            foreach ($processes as $process) {
                if ($process->isRunning()) $process->stop();
            }
            Cita::whereIn('idcita', $ids)->delete();
            foreach (glob($folder.'/*') as $file) unlink($file);
            rmdir($folder);
        }
    }
}
