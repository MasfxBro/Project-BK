<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reward_types', function (Blueprint $table) {
            $table->text('description')->nullable()->after('points');
        });

        Schema::table('punishment_types', function (Blueprint $table) {
            $table->text('description')->nullable()->after('points');
        });
    }

    public function down(): void
    {
        Schema::table('reward_types', function (Blueprint $table) {
            $table->dropColumn('description');
        });

        Schema::table('punishment_types', function (Blueprint $table) {
            $table->dropColumn('description');
        });
    }
};
