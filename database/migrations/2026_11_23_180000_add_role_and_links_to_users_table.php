<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'rol')) {
                $table->string('rol', 20)->default('administrador')->after('email');
            }
            if (!Schema::hasColumn('users', 'idodontologo')) {
                $table->char('idodontologo', 4)->nullable()->after('rol');
            }
            if (!Schema::hasColumn('users', 'idpaciente')) {
                $table->decimal('idpaciente', 5, 0)->nullable()->after('idodontologo');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'idpaciente')) {
                $table->dropColumn('idpaciente');
            }
            if (Schema::hasColumn('users', 'idodontologo')) {
                $table->dropColumn('idodontologo');
            }
            if (Schema::hasColumn('users', 'rol')) {
                $table->dropColumn('rol');
            }
        });
    }
};
