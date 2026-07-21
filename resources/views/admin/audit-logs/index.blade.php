<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold leading-tight text-slate-800">Log Aktivitas</h2></x-slot>
    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <div class="mb-4 rounded-lg border border-slate-200 bg-white p-4">
            <form class="flex flex-col gap-3 sm:flex-row" method="GET" action="{{ route('admin.audit-logs.index') }}">
                <x-text-input class="w-full" name="search" value="{{ request('search') }}" placeholder="Cari event log" />
                <x-primary-button data-loading-label="Mencari...">Cari</x-primary-button>
                <a href="{{ route('admin.audit-logs.index') }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Reset</a>
            </form>
        </div>
        <div class="overflow-hidden rounded-lg border border-slate-200 bg-white">
            <table class="min-w-full divide-y divide-slate-200"><thead class="bg-slate-50"><tr><th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Waktu</th><th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Event</th><th class="px-4 py-3 text-left text-xs font-medium text-slate-500">User</th><th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Petugas Admin</th></tr></thead>
                <tbody class="divide-y divide-slate-100">@forelse ($auditLogs as $log)<tr><td class="px-4 py-3 text-sm text-slate-600">{{ $log->created_at->format('d M Y H:i') }}</td><td class="px-4 py-3 text-sm font-medium text-slate-900">{{ $log->event }}</td><td class="px-4 py-3 text-sm text-slate-600">{{ $log->user?->name ?? '-' }}</td><td class="px-4 py-3 text-sm text-slate-600">{{ $log->officer['name'] ?? '-' }}</td></tr>@empty<tr><td colspan="4" class="px-4 py-6"><x-empty-state icon="activity" title="Belum ada log aktivitas." description="Log akan muncul setelah Admin atau Super Admin menggunakan sistem." /></td></tr>@endforelse</tbody>
            </table>
        </div>
        <div class="mt-4">{{ $auditLogs->links() }}</div>
    </div>
</x-app-layout>
