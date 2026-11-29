<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }
        $triggers = DB::select("SELECT TRIGGER_NAME, ACTION_TIMING, EVENT_MANIPULATION, ACTION_STATEMENT
            FROM information_schema.TRIGGERS WHERE TRIGGER_SCHEMA = DATABASE() AND EVENT_OBJECT_TABLE = 'paciente'");
        foreach ($triggers as $trigger) {
            if (!str_contains($trigger->ACTION_STATEMENT, 'Cambios_paciente')) {
                continue;
            }
            $name = '`'.str_replace('`', '``', $trigger->TRIGGER_NAME).'`';
            $definition = 'CREATE TRIGGER '.$name.' '.$trigger->ACTION_TIMING.' '.$trigger->EVENT_MANIPULATION
                .' ON `paciente` FOR EACH ROW ';
            DB::unprepared('DROP TRIGGER '.$name);
            try {
                DB::unprepared($definition.str_replace('Cambios_paciente', 'cambios_paciente', $trigger->ACTION_STATEMENT));
            } catch (\Throwable $error) {
                DB::unprepared($definition.$trigger->ACTION_STATEMENT);
                throw $error;
            }
        }
    }

    public function down(): void
    {
        // Keep the corrected reference: the mixed-case table does not exist on Linux.
    }
};
