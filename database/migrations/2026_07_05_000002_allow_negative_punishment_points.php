<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('ALTER TABLE punishment_types DROP CONSTRAINT IF EXISTS punishment_types_points_positive_check');
        DB::statement('ALTER TABLE punishment_records DROP CONSTRAINT IF EXISTS punishment_records_points_positive_check');
        DB::statement('UPDATE punishment_types SET points = points * -1 WHERE points > 0');
        DB::statement('UPDATE punishment_records SET points = points * -1 WHERE points > 0');
        DB::statement('ALTER TABLE punishment_types ADD CONSTRAINT punishment_types_points_negative_check CHECK (points < 0)');
        DB::statement('ALTER TABLE punishment_records ADD CONSTRAINT punishment_records_points_negative_check CHECK (points < 0)');
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('ALTER TABLE punishment_types DROP CONSTRAINT IF EXISTS punishment_types_points_negative_check');
        DB::statement('ALTER TABLE punishment_records DROP CONSTRAINT IF EXISTS punishment_records_points_negative_check');
        DB::statement('UPDATE punishment_types SET points = points * -1 WHERE points < 0');
        DB::statement('UPDATE punishment_records SET points = points * -1 WHERE points < 0');
        DB::statement('ALTER TABLE punishment_types ADD CONSTRAINT punishment_types_points_positive_check CHECK (points > 0)');
        DB::statement('ALTER TABLE punishment_records ADD CONSTRAINT punishment_records_points_positive_check CHECK (points > 0)');
    }
};
