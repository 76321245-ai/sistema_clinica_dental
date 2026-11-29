<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    if (!Schema::hasTable('paciente')) {
        Schema::create('paciente', function (Blueprint $table) {
            $table->decimal('idpaciente', 5, 0);
            $table->string('nompaciente', 40);
            $table->string('direccion', 40);
            $table->string('telefono', 15)->unique();
            $table->integer('dni');
            $table->string('correo', 50)->nullable();

            $table->primary('idpaciente');
        });
    }
}

    public function down(): void
    {
        Schema::dropIfExists('pacientes');
    }
};
