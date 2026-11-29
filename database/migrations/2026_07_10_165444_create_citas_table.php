<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    if (!Schema::hasTable('cita')) {
        Schema::create('cita', function (Blueprint $table) {
            $table->char('idcita', 4);

            $table->char('idodontologo', 4);
            $table->decimal('idpaciente', 5, 0);

            $table->date('fecha');
            $table->time('hora');
            $table->string('motivo', 250)->nullable();
            $table->string('estado', 20)->default('pendiente');

            $table->primary('idcita');

            $table->foreign('idodontologo')
                  ->references('idodontologo')
                  ->on('odontologo');

            $table->foreign('idpaciente')
                  ->references('idpaciente')
                  ->on('paciente');
        });
    }
}

    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
