<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('majors', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('classrooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('major_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->string('name');
            $table->string('cohort');
            $table->timestamps();

            $table->unique(['name', 'major_id', 'cohort']);
            $table->index(['major_id', 'cohort']);
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->string('name');
            $table->timestamps();

            $table->index('name');
            $table->index('classroom_id');
        });

        Schema::create('reward_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->unsignedInteger('points');
            $table->timestamps();
        });

        Schema::create('punishment_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->integer('points');
            $table->timestamps();
        });

        Schema::create('reward_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('reward_type_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $table->unsignedInteger('points');
            $table->text('description');
            $table->date('recorded_on');
            $table->timestamps();

            $table->index(['student_id', 'recorded_on']);
            $table->index(['reward_type_id', 'recorded_on']);
            $table->index(['created_by_user_id', 'created_at']);
        });

        Schema::create('punishment_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('punishment_type_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $table->integer('points');
            $table->text('description');
            $table->date('recorded_on');
            $table->timestamps();

            $table->index(['student_id', 'recorded_on']);
            $table->index(['punishment_type_id', 'recorded_on']);
            $table->index(['created_by_user_id', 'created_at']);
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        $this->addPostgreSqlConstraints();
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('punishment_records');
        Schema::dropIfExists('reward_records');
        Schema::dropIfExists('punishment_types');
        Schema::dropIfExists('reward_types');
        Schema::dropIfExists('students');
        Schema::dropIfExists('classrooms');
        Schema::dropIfExists('majors');
    }

    private function addPostgreSqlConstraints(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('ALTER TABLE reward_types ADD CONSTRAINT reward_types_points_positive_check CHECK (points > 0)');
        DB::statement('ALTER TABLE punishment_types ADD CONSTRAINT punishment_types_points_negative_check CHECK (points < 0)');
        DB::statement('ALTER TABLE reward_records ADD CONSTRAINT reward_records_points_positive_check CHECK (points > 0)');
        DB::statement('ALTER TABLE punishment_records ADD CONSTRAINT punishment_records_points_negative_check CHECK (points < 0)');
    }
};
