<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PunishmentRecord;
use App\Models\RewardRecord;
use App\Models\Student;
use Carbon\CarbonPeriod;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(in_array($request->user()->role, [
            UserRole::SuperAdmin->value,
            UserRole::Admin->value,
        ], true), 403);

        $view = $request->user()->role === UserRole::SuperAdmin->value
            ? 'admin.dashboard-super'
            : 'admin.dashboard-admin';

        $chart = $this->rewardPunishmentChartData();

        return view($view, [
            'studentCount' => Student::query()->count(),
            'rewardCount' => RewardRecord::query()->count(),
            'punishmentCount' => PunishmentRecord::query()->count(),
            'totalReward' => (int) RewardRecord::query()->sum('points'),
            'totalPunishment' => (int) PunishmentRecord::query()->sum('points'),
            'recentRewards' => RewardRecord::query()
                ->select(['id', 'student_id', 'reward_type_id', 'points', 'recorded_on'])
                ->with(['student:id,name', 'rewardType:id,name'])
                ->latest('recorded_on')
                ->limit(5)
                ->get(),
            'recentPunishments' => PunishmentRecord::query()
                ->select(['id', 'student_id', 'punishment_type_id', 'points', 'recorded_on'])
                ->with(['student:id,name', 'punishmentType:id,name'])
                ->latest('recorded_on')
                ->limit(5)
                ->get(),
            'recentLogs' => AuditLog::query()
                ->select(['id', 'user_id', 'event', 'created_at'])
                ->with('user:id,name')
                ->latest('created_at')
                ->limit(5)
                ->get(),
            'chartLabels' => $chart['labels'],
            'chartRewardData' => $chart['reward'],
            'chartPunishmentData' => $chart['punishment'],
            'chartUsesDummyData' => $chart['uses_dummy_data'],
            'chartModes' => $chart['modes'],
        ]);
    }

    private function rewardPunishmentChartData(): array
    {
        $recentStart = now()->startOfMonth()->subMonths(2);
        $yearStart = now()->startOfYear();
        $recentPeriod = CarbonPeriod::create($recentStart, '1 month', now()->startOfMonth());
        $yearPeriod = CarbonPeriod::create($yearStart, '1 month', now()->startOfMonth());

        $recent = $this->buildMonthlyRewardPunishmentSeries($recentPeriod, $recentStart);
        $year = $this->buildMonthlyRewardPunishmentSeries($yearPeriod, $yearStart);

        $usesDummyData = array_sum($recent['reward']) === 0
            && array_sum($recent['punishment']) === 0
            && array_sum($year['reward']) === 0
            && array_sum($year['punishment']) === 0;

        if ($usesDummyData) {
            $recent['reward'] = [18, 15, 22];
            $recent['punishment'] = [9, 8, 12];
            $year['reward'] = array_fill(0, count($year['labels']), 0);
            $year['punishment'] = array_fill(0, count($year['labels']), 0);
        }

        return [
            'labels' => $recent['labels'],
            'reward' => $recent['reward'],
            'punishment' => $recent['punishment'],
            'uses_dummy_data' => $usesDummyData,
            'modes' => [
                'recent' => $recent,
                'year' => $year,
            ],
        ];
    }

    private function buildMonthlyRewardPunishmentSeries(CarbonPeriod $period, mixed $start): array
    {
        $labels = [];
        $keys = [];

        foreach ($period as $month) {
            $labels[] = $month->translatedFormat('M Y');
            $keys[] = $month->format('Y-m');
        }

        $driver = DB::getDriverName();
        $dateGroupExpression = match ($driver) {
            'mysql' => "DATE_FORMAT(recorded_on, '%Y-%m') as month_key",
            'pgsql' => "to_char(recorded_on, 'YYYY-MM') as month_key",
            default => "strftime('%Y-%m', recorded_on) as month_key",
        };

        $rewardByMonth = RewardRecord::query()
            ->selectRaw("$dateGroupExpression, SUM(points) as total_points")
            ->where('recorded_on', '>=', $start->toDateString())
            ->groupBy('month_key')
            ->pluck('total_points', 'month_key');

        $punishmentByMonth = PunishmentRecord::query()
            ->selectRaw("$dateGroupExpression, SUM(points) as total_points")
            ->where('recorded_on', '>=', $start->toDateString())
            ->groupBy('month_key')
            ->pluck('total_points', 'month_key');

        $reward = array_map(fn (string $key) => (int) $rewardByMonth->get($key, 0), $keys);
        $punishment = array_map(fn (string $key) => (int) $punishmentByMonth->get($key, 0), $keys);

        return [
            'labels' => $labels,
            'reward' => $reward,
            'punishment' => $punishment,
        ];
    }
}
