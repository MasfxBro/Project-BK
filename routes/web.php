<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InputController;
use App\Http\Controllers\Admin\MasterData\ClassroomController;
use App\Http\Controllers\Admin\MasterData\MajorController;
use App\Http\Controllers\Admin\MasterData\PunishmentTypeController;
use App\Http\Controllers\Admin\MasterData\RewardTypeController;
use App\Http\Controllers\Admin\MasterData\StudentController;
use App\Http\Controllers\Admin\PunishmentRecordController;
use App\Http\Controllers\Admin\ReportExportController;
use App\Http\Controllers\Admin\RewardRecordController;
use App\Http\Controllers\Public\PublicDirectoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicDirectoryController::class, 'index'])->name('public.index');
Route::get('/students/{student}', [PublicDirectoryController::class, 'show'])->name('public.students.show');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:admin,super_admin')->group(function () {
        Route::get('/input', [InputController::class, 'create'])->name('input.create');
        Route::post('/input', [InputController::class, 'store'])->name('input.store');
    });

    Route::middleware('role:super_admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('majors', MajorController::class)->except(['show']);
        Route::resource('classrooms', ClassroomController::class)->except(['show']);
        Route::resource('students', StudentController::class)->except(['show']);
        Route::resource('reward-types', RewardTypeController::class)->except(['show'])->parameters([
            'reward-types' => 'reward_type',
        ]);
        Route::resource('punishment-types', PunishmentTypeController::class)->except(['show'])->parameters([
            'punishment-types' => 'punishment_type',
        ]);
        Route::resource('rewards', RewardRecordController::class)->only(['index', 'edit', 'update', 'destroy'])->parameters([
            'rewards' => 'rewardRecord',
        ]);
        Route::resource('punishments', PunishmentRecordController::class)->only(['index', 'edit', 'update', 'destroy'])->parameters([
            'punishments' => 'punishmentRecord',
        ]);
        Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
        Route::get('exports/students.pdf', [ReportExportController::class, 'studentsPdf'])->name('exports.students.pdf');
        Route::get('exports/students.xlsx', [ReportExportController::class, 'studentsExcel'])->name('exports.students.excel');
        Route::get('exports/rewards.pdf', [ReportExportController::class, 'rewardsPdf'])->name('exports.rewards.pdf');
        Route::get('exports/rewards.xlsx', [ReportExportController::class, 'rewardsExcel'])->name('exports.rewards.excel');
        Route::get('exports/punishments.pdf', [ReportExportController::class, 'punishmentsPdf'])->name('exports.punishments.pdf');
        Route::get('exports/punishments.xlsx', [ReportExportController::class, 'punishmentsExcel'])->name('exports.punishments.excel');
    });
});

require __DIR__.'/auth.php';
