<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $duplicate = DB::table('cita')->select('idodontologo', 'fecha', 'hora')
            ->where(fn ($query) => $query->whereNull('estado')->orWhere('estado', '!=', 'cancelada'))
            ->groupBy('idodontologo', 'fecha', 'hora')->havingRaw('COUNT(*) > 1')->exists();
        if ($duplicate) {
            throw new \RuntimeException('Hay citas activas duplicadas. Revise los horarios antes de aplicar la restricción; no se borró ninguna cita.');
        }

        Schema::table('cita', function (Blueprint $table) {
            // MySQL permits repeated NULLs: cancelled reservations release the slot.
            $table->unsignedTinyInteger('reserva_activa')->nullable()
                ->storedAs("CASE WHEN estado = 'cancelada' THEN NULL ELSE 1 END");
            $table->unique(['idodontologo', 'fecha', 'hora', 'reserva_activa'], 'cita_unique_active_slot');
        });
    }

    public function down(): void
    {
        Schema::table('cita', function (Blueprint $table) {
            $table->dropUnique('cita_unique_active_slot');
            $table->dropColumn('reserva_activa');
        });
    }
};
