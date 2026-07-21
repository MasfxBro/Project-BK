<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="text-xl font-semibold leading-tight text-slate-800">Dashboard Admin</h2>
            <p class="text-sm text-slate-500">Area input data Reward & Punishment.</p>
        </div>
    </x-slot>

    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-lg border border-slate-200 bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Siswa Aktif</p>
                    <span class="rounded-md bg-brand-50 p-2 text-brand-700"><i data-lucide="users" class="h-5 w-5"></i></span>
                </div>
                <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $studentCount }}</p>
            </div>
            <div class="rounded-lg border border-reward-100 bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Total Reward</p>
                    <span class="rounded-md bg-reward-50 p-2 text-reward-700"><i data-lucide="award" class="h-5 w-5"></i></span>
                </div>
                <p class="mt-4 text-3xl font-semibold text-reward-700">{{ $totalReward }}</p>
            </div>
            <div class="rounded-lg border border-punishment-100 bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Total Punishment</p>
                    <span class="rounded-md bg-punishment-50 p-2 text-punishment-700"><i data-lucide="triangle-alert" class="h-5 w-5"></i></span>
                </div>
                <p class="mt-4 text-3xl font-semibold text-punishment-700">{{ $totalPunishment }}</p>
            </div>
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-3">
            <div class="rounded-lg border border-slate-200 bg-white p-5 xl:col-span-2">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h3 class="font-semibold text-slate-900">Reward vs Punishment per Bulan</h3>
                        <p class="text-sm text-slate-500">{{ $chartUsesDummyData ? 'Data contoh ditampilkan karena poin belum tersedia.' : 'Berdasarkan total poin reward dan punishment.' }}</p>
                    </div>
                    <div class="inline-flex rounded-lg border border-slate-200 bg-slate-50 p-1 text-sm font-medium">
                        <button type="button" data-chart-mode="recent" class="rounded-md bg-white px-3 py-1.5 text-brand-700 shadow-sm">3 Bulan Terakhir</button>
                        <button type="button" data-chart-mode="year" class="rounded-md px-3 py-1.5 text-slate-600 hover:text-slate-900">Tahun Ini</button>
                    </div>
                </div>
                <div id="rewardPunishmentChart" class="mt-4 min-h-[280px]"></div>
            </div>

            <div class="rounded-lg border border-slate-200 bg-white p-5">
                <h3 class="font-semibold text-slate-900">Quick Action</h3>
                <div class="mt-4 grid gap-3">
                    <a href="{{ route('input.create', ['focus' => 'reward']) }}" class="flex items-center gap-3 rounded-lg border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        <i data-lucide="award" class="h-5 w-5 text-reward-700"></i> Tambah Reward
                    </a>
                    <a href="{{ route('input.create', ['focus' => 'punishment']) }}" class="flex items-center gap-3 rounded-lg border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        <i data-lucide="triangle-alert" class="h-5 w-5 text-punishment-700"></i> Tambah Punishment
                    </a>
                </div>

                @if (session(config('bk.admin_officer_session_key')))
                    <div class="mt-5 rounded-lg bg-slate-50 p-4 text-sm">
                        <p class="font-medium text-slate-900">Petugas aktif</p>
                        <p class="mt-2 text-slate-600">{{ session(config('bk.admin_officer_session_key'))['name'] }}</p>
                        <p class="text-slate-500">{{ session(config('bk.admin_officer_session_key'))['class'] }} - {{ session(config('bk.admin_officer_session_key'))['nis'] }}</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-6 rounded-lg border border-slate-200 bg-white p-5">
            <h3 class="font-semibold text-slate-900">5 Aktivitas Terbaru</h3>
            <div class="mt-4 divide-y divide-slate-100">
                @forelse ($recentLogs as $log)
                    <div class="flex flex-col gap-1 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-3">
                            <span class="rounded-md bg-slate-100 p-2 text-slate-600"><i data-lucide="activity" class="h-4 w-4"></i></span>
                            <p class="text-sm font-medium text-slate-900">{{ $log->event }}</p>
                        </div>
                        <p class="text-xs text-slate-500">{{ optional($log->created_at)->format('d M Y H:i') }}</p>
                    </div>
                @empty
                    <x-empty-state
                        icon="activity"
                        title="Belum ada aktivitas."
                        description="Aktivitas input reward dan punishment akan muncul setelah data disimpan."
                    />
                @endforelse
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const target = document.querySelector('#rewardPunishmentChart');
            if (!target || !window.ApexCharts) return;
            const chartModes = @json($chartModes);

            const chart = new window.ApexCharts(target, {
                chart: { type: 'area', height: 300, toolbar: { show: false } },
                series: [
                    { name: 'Reward', data: @json($chartRewardData) },
                    { name: 'Punishment', data: @json($chartPunishmentData) },
                ],
                xaxis: { categories: @json($chartLabels) },
                colors: ['#059669', '#dc2626'],
                stroke: { curve: 'smooth', width: 3 },
                dataLabels: { enabled: false },
                fill: { type: 'gradient', gradient: { opacityFrom: 0.25, opacityTo: 0.02 } },
                grid: { borderColor: '#e2e8f0' },
                legend: { position: 'top' },
            });

            chart.render();

            document.querySelectorAll('[data-chart-mode]').forEach((button) => {
                button.addEventListener('click', () => {
                    const mode = chartModes[button.dataset.chartMode];
                    if (!mode) return;

                    chart.updateOptions({ xaxis: { categories: mode.labels } });
                    chart.updateSeries([
                        { name: 'Reward', data: mode.reward },
                        { name: 'Punishment', data: mode.punishment },
                    ]);

                    document.querySelectorAll('[data-chart-mode]').forEach((item) => {
                        item.classList.toggle('bg-white', item === button);
                        item.classList.toggle('text-brand-700', item === button);
                        item.classList.toggle('shadow-sm', item === button);
                        item.classList.toggle('text-slate-600', item !== button);
                    });
                });
            });
        });
    </script>
</x-app-layout>
