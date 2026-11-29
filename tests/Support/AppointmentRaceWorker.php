<?php

// Separate PHP processes and DB connections deliberately pass the availability
// check together. Used only by the isolated MySQL integration test.
require dirname(__DIR__, 2).'/vendor/autoload.php';
$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (config('database.connections.mysql.database') !== 'clinica_testing') {
    throw new \RuntimeException('Race worker must use clinica_testing.');
}
$input = json_decode(stream_get_contents(STDIN), true, flags: JSON_THROW_ON_ERROR);
\Laravel\Sanctum\Sanctum::actingAs(\App\Models\User::where('rol', 'administrador')->firstOrFail());
$waiting = false;
\Illuminate\Support\Facades\DB::listen(function ($query) use (&$waiting, $input) {
    if ($waiting || !str_contains(strtolower($query->sql), 'select exists')
        || !str_contains($query->sql, '`cita`')) {
        return;
    }
    $waiting = true;
    file_put_contents($input['barrier'].'/'.$input['worker'].'.ready', 'ready');
    $deadline = microtime(true) + 10;
    while (count(glob($input['barrier'].'/*.ready')) < 2) {
        if (microtime(true) > $deadline) {
            throw new \RuntimeException('Second concurrent request did not reach the barrier.');
        }
        usleep(10000);
    }
});
$request = \Illuminate\Http\Request::create($input['url'], $input['method'], [], [], [],
    ['CONTENT_TYPE' => 'application/json', 'HTTP_ACCEPT' => 'application/json'], json_encode($input['payload']));
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle($request);
echo json_encode(['status' => $response->getStatusCode(), 'body' => json_decode($response->getContent(), true)]);
$kernel->terminate($request, $response);
