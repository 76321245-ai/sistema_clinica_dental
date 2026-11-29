<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
{
    if (!Schema::hasTable('tratamiento')) {
        Schema::create('tratamiento', function (Blueprint $table) {

            $table->string('idtratamiento', 4);

            $table->char('idcita', 4);

            $table->string('descripcion', 250);

            $table->decimal('costo', 8, 0);

            $table->string('observaciones', 150)->nullable();

            $table->primary('idtratamiento');

            $table->foreign('idcita')
                  ->references('idcita')
                  ->on('cita');
        });
    }
}

    public function down(): void
    {
        Schema::dropIfExists('tratamientos');
    }
};
