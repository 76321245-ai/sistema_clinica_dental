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

        // A DNI is an identifier: storing it as a number loses leading zeroes.
        if (DB::table('paciente')->where('dni', '<', 0)
            ->orWhereRaw('CHAR_LENGTH(CAST(dni AS CHAR)) > 8')->exists()) {
            throw new RuntimeException('Hay DNI inválidos. Revise esos registros antes de migrar; no se modificaron.');
        }
        DB::statement('ALTER TABLE paciente MODIFY dni VARCHAR(8) NOT NULL');
        DB::statement("UPDATE paciente SET dni = LPAD(dni, 8, '0') WHERE CHAR_LENGTH(dni) < 8");

        // The API accepts any positive payment; the original fresh-install check required >100.
        $legacy = DB::selectOne("SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'pago'
            AND CONSTRAINT_NAME = 'chk_importe' AND CONSTRAINT_TYPE = 'CHECK'");
        if ($legacy) {
            DB::statement('ALTER TABLE pago DROP CHECK chk_importe');
        }
        $positive = DB::selectOne("SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'pago'
            AND CONSTRAINT_NAME = 'pago_importe_positivo' AND CONSTRAINT_TYPE = 'CHECK'");
        if (!$positive) {
            DB::statement('ALTER TABLE pago ADD CONSTRAINT pago_importe_positivo CHECK (importe > 0)');
        }
    }

    public function down(): void
    {
        // Preserve identifiers and valid payments rather than restoring the obsolete restrictions.
    }
};
