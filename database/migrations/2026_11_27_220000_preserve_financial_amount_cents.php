<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            // Fresh installs used DECIMAL(8,0); align them with the existing database.
            DB::statement('ALTER TABLE pago MODIFY importe DECIMAL(10,2) NOT NULL');
            DB::statement('ALTER TABLE tratamiento MODIFY costo DECIMAL(10,2) NOT NULL');
        }
    }

    public function down(): void
    {
        // Do not discard saved cents by narrowing these columns on rollback.
    }
};
