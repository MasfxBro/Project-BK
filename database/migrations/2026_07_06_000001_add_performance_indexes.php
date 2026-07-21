<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('classrooms', function (Blueprint $table) {
            $table->index(['cohort', 'name'], 'classrooms_cohort_name_idx');
        });

        Schema::table('students', function (Blueprint $table) {
            $table->index(['classroom_id', 'name'], 'students_classroom_name_idx');
        });

        Schema::table('reward_records', function (Blueprint $table) {
            $table->index('recorded_on', 'reward_records_recorded_on_idx');
            $table->index(['recorded_on', 'student_id'], 'reward_records_recorded_student_idx');
        });

        Schema::table('punishment_records', function (Blueprint $table) {
            $table->index('recorded_on', 'punishment_records_recorded_on_idx');
            $table->index(['recorded_on', 'student_id'], 'punishment_records_recorded_student_idx');
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->index(['created_at', 'user_id'], 'audit_logs_created_user_idx');
            $table->index('event', 'audit_logs_event_idx');
        });
    }

    public function down(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropIndex('audit_logs_event_idx');
            $table->dropIndex('audit_logs_created_user_idx');
        });

        Schema::table('punishment_records', function (Blueprint $table) {
            $table->dropIndex('punishment_records_recorded_student_idx');
            $table->dropIndex('punishment_records_recorded_on_idx');
        });

        Schema::table('reward_records', function (Blueprint $table) {
            $table->dropIndex('reward_records_recorded_student_idx');
            $table->dropIndex('reward_records_recorded_on_idx');
        });

        Schema::table('students', function (Blueprint $table) {
            $table->dropIndex('students_classroom_name_idx');
        });

        Schema::table('classrooms', function (Blueprint $table) {
            $table->dropIndex('classrooms_cohort_name_idx');
        });
    }
};
