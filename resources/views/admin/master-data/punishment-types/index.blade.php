<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-xl font-semibold leading-tight text-slate-800">Master Punishment</h2>
            <a href="{{ route('admin.punishment-types.create') }}" class="inline-flex items-center justify-center rounded-md bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Tambah Jenis Punishment</a>
        </div>
    </x-slot>

    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <x-flash-status />
        <div class="mb-4 rounded-lg border border-slate-200 bg-white p-4">
            <form class="flex flex-col gap-3 sm:flex-row" method="GET" action="{{ route('admin.punishment-types.index') }}">
                <x-text-input class="w-full" name="search" value="{{ request('search') }}" placeholder="Cari jenis punishment" />
                <x-primary-button>Cari</x-primary-button>
                <a href="{{ route('admin.punishment-types.index') }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Reset</a>
            </form>
        </div>

        <div class="overflow-hidden rounded-lg border border-slate-200 bg-white">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Jenis Punishment</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Deskripsi</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Poin Tetap</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Data Poin</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($punishmentTypes as $punishmentType)
                        <tr>
                            <td class="px-4 py-3 text-sm font-medium text-slate-900">{{ $punishmentType->name }}</td>
                            <td class="max-w-sm px-4 py-3 text-sm text-slate-600">{{ $punishmentType->description ?: '-' }}</td>
                            <td class="px-4 py-3 text-sm text-punishment-700">{{ $punishmentType->points }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600">{{ $punishmentType->punishment_records_count }}</td>
                            <td class="px-4 py-3 text-right text-sm">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.punishment-types.edit', $punishmentType) }}" class="rounded-md border border-slate-300 px-3 py-1.5 text-slate-700 hover:bg-slate-50">Edit</a>
                                    <form method="POST" action="{{ route('admin.punishment-types.destroy', $punishmentType) }}" onsubmit="return confirm('Hapus jenis punishment secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-md bg-punishment-600 px-3 py-1.5 text-white hover:bg-punishment-700" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="px-4 py-8 text-center text-sm text-slate-500" colspan="5">Belum ada jenis punishment.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $punishmentTypes->links() }}</div>
    </div>
</x-app-layout>
