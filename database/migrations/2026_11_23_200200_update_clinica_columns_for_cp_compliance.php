<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tratamiento')) {
            if (!Schema::hasColumn('tratamiento', 'tipo_tratamiento')) {
                Schema::table('tratamiento', function (Blueprint $table) {
                    $table->string('tipo_tratamiento', 100)->nullable()->after('idcita');
                });
            }

            if (DB::getDriverName() === 'mysql') {
                DB::statement('ALTER TABLE tratamiento MODIFY costo DECIMAL(10,2) NOT NULL');
            }
        }

        if (Schema::hasTable('pago')) {
            if (!Schema::hasColumn('pago', 'metodo_pago')) {
                Schema::table('pago', function (Blueprint $table) {
                    $table->string('metodo_pago', 30)->default('Efectivo')->after('importe');
                });
            }

            if (DB::getDriverName() === 'mysql') {
                DB::statement('ALTER TABLE pago MODIFY importe DECIMAL(10,2) NOT NULL');
            }
        }

        if (Schema::hasTable('paciente') && !Schema::hasColumn('paciente', 'fecha_registro')) {
            Schema::table('paciente', function (Blueprint $table) {
                $table->date('fecha_registro')->nullable()->after('correo');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tratamiento') && Schema::hasColumn('tratamiento', 'tipo_tratamiento')) {
            Schema::table('tratamiento', function (Blueprint $table) {
                $table->dropColumn('tipo_tratamiento');
            });
        }

        if (Schema::hasTable('pago') && Schema::hasColumn('pago', 'metodo_pago')) {
            Schema::table('pago', function (Blueprint $table) {
                $table->dropColumn('metodo_pago');
            });
        }

        if (Schema::hasTable('paciente') && Schema::hasColumn('paciente', 'fecha_registro')) {
            Schema::table('paciente', function (Blueprint $table) {
                $table->dropColumn('fecha_registro');
            });
        }
    }
};
