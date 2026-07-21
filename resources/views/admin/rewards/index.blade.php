<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-slate-800">Data Reward</h2>
    </x-slot>
    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <x-flash-status />
        <div class="mb-4 rounded-lg border border-slate-200 bg-white p-4">
            <form class="grid items-center gap-3 xl:grid-cols-7" method="GET" action="{{ route('admin.rewards.index') }}">
                <x-text-input name="search" value="{{ request('search') }}" placeholder="Cari siswa" />
                <select class="rounded-md border-slate-300" name="reward_type_id">
                    <option value="">Semua reward</option>
                    @foreach ($rewardTypes as $type)
                        <option value="{{ $type->id }}" @selected(request('reward_type_id') == $type->id)>{{ $type->name }}</option>
                    @endforeach
                </select>
                <select class="rounded-md border-slate-300" name="classroom_id">
                    <option value="">Semua kelas</option>
                    @foreach ($classrooms as $classroom)
                        <option value="{{ $classroom->id }}" @selected(request('classroom_id') == $classroom->id)>{{ $classroom->name }} - {{ $classroom->major->name }} - {{ $classroom->cohort }}</option>
                    @endforeach
                </select>
                <select class="rounded-md border-slate-300" name="major_id">
                    <option value="">Semua jurusan</option>
                    @foreach ($majors as $major)
                        <option value="{{ $major->id }}" @selected(request('major_id') == $major->id)>{{ $major->name }}</option>
                    @endforeach
                </select>
                <select class="rounded-md border-slate-300" name="cohort">
                    <option value="">Semua angkatan</option>
                    @foreach ($cohorts as $cohort)
                        <option value="{{ $cohort }}" @selected(request('cohort') == $cohort)>{{ $cohort }}</option>
                    @endforeach
                </select>
                <div class="flex items-center justify-end gap-2">
                    <x-primary-button data-loading-label="Mencari...">Cari</x-primary-button>
                    <a href="{{ route('admin.rewards.index') }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Reset</a>
                </div>
            </form>
        </div>
        <div class="overflow-hidden rounded-lg border border-slate-200 bg-white">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50"><tr><th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Tanggal</th><th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Siswa</th><th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Reward</th><th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Poin</th><th class="px-4 py-3 text-right text-xs font-medium text-slate-500">Aksi</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($rewardRecords as $record)
                        <tr>
                            <td class="px-4 py-3 text-sm text-slate-600">{{ $record->recorded_on->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-slate-900">{{ $record->student->name }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600">{{ $record->rewardType->name }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-reward-700">{{ $record->points }}</td>
                            <td class="px-4 py-3 text-right text-sm"><div class="flex justify-end gap-2"><a href="{{ route('admin.rewards.edit', $record) }}" class="rounded-md border border-slate-300 px-3 py-1.5 text-slate-700 hover:bg-slate-50">Edit</a><form method="POST" action="{{ route('admin.rewards.destroy', $record) }}" onsubmit="return confirm('Hapus data reward secara permanen?')">@csrf @method('DELETE')<button class="rounded-md bg-punishment-600 px-3 py-1.5 text-white hover:bg-punishment-700">Hapus</button></form></div></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6">
                                <x-empty-state
                                    icon="award"
                                    title="Belum ada data reward."
                                    description="Data reward akan tampil di sini setelah Admin atau Super Admin melakukan input."
                                />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $rewardRecords->links() }}</div>
    </div>
</x-app-layout>
