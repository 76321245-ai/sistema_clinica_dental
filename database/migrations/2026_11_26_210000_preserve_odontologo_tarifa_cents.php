<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE odontologo MODIFY tarifa DECIMAL(10,2) NOT NULL');
        }
    }

    public function down(): void
    {
        // Keep cents on rollback: narrowing the old column would discard money.
    }
};
