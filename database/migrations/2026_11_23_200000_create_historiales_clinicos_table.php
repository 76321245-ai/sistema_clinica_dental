<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('historial_clinico')) {
            Schema::create('historial_clinico', function (Blueprint $table) {
                $table->id();
                $table->decimal('idpaciente', 5, 0)->index();
                $table->char('idodontologo', 4)->nullable()->index();
                $table->date('fecha_registro');
                $table->text('antecedentes');
                $table->string('alergias', 255)->nullable();
                $table->text('observaciones');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('historial_clinico');
    }
};
