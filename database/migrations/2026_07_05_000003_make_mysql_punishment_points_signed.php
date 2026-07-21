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

        DB::statement('ALTER TABLE punishment_types MODIFY points INT NOT NULL');
        DB::statement('ALTER TABLE punishment_records MODIFY points INT NOT NULL');
        DB::statement('UPDATE punishment_types SET points = points * -1 WHERE points > 0');
        DB::statement('UPDATE punishment_records SET points = points * -1 WHERE points > 0');
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement('UPDATE punishment_types SET points = points * -1 WHERE points < 0');
        DB::statement('UPDATE punishment_records SET points = points * -1 WHERE points < 0');
        DB::statement('ALTER TABLE punishment_types MODIFY points INT UNSIGNED NOT NULL');
        DB::statement('ALTER TABLE punishment_records MODIFY points INT UNSIGNED NOT NULL');
    }
};
