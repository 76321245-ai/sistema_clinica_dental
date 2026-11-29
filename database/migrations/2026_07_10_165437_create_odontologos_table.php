<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    if (!Schema::hasTable('odontologo')) {
        Schema::create('odontologo', function (Blueprint $table) {
            $table->char('idodontologo', 4);
            $table->string('nomodontologo', 40);
            $table->string('especialidad', 40);
            $table->string('telefono', 15)->nullable();
            $table->decimal('tarifa', 8, 0);

            $table->primary('idodontologo');
        });
    }
}

    public function down(): void
{
    Schema::dropIfExists('odontologo');
}
};
