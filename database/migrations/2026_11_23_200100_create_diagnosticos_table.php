<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('diagnostico')) {
            Schema::create('diagnostico', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('idhistorial')->nullable()->index();
                $table->decimal('idpaciente', 5, 0)->index();
                $table->char('idodontologo', 4)->nullable()->index();
                $table->char('idcita', 4)->nullable()->index();
                $table->date('fecha');
                $table->string('pieza_dental', 50)->nullable();
                $table->text('descripcion');
                $table->text('observaciones')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('diagnostico');
    }
};
