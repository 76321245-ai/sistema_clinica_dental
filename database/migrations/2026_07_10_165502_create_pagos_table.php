<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
{
    if (!Schema::hasTable('pago')) {
        Schema::create('pago', function (Blueprint $table) {

            $table->char('idpago', 4);

            $table->string('idtratamiento', 4);

            $table->tinyInteger('cuota');

            $table->date('fecha');

            $table->decimal('importe', 8, 0);

            $table->primary('idpago');

            $table->foreign('idtratamiento')
                  ->references('idtratamiento')
                  ->on('tratamiento');
        });

        DB::statement('ALTER TABLE pago ADD CONSTRAINT chk_importe CHECK (importe > 100)');
    }
}

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
