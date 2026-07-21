<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-xl font-semibold leading-tight text-slate-800">Data Siswa</h2>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.exports.students.pdf', request()->only(['classroom_id', 'major_id', 'cohort'])) }}" data-loading-link="true" class="inline-flex items-center justify-center rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">PDF</a>
                <a href="{{ route('admin.exports.students.excel', request()->only(['classroom_id', 'major_id', 'cohort'])) }}" data-loading-link="true" class="inline-flex items-center justify-center rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Excel</a>
                <a href="{{ route('admin.students.create') }}" class="inline-flex items-center justify-center rounded-md bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Tambah Siswa</a>
            </div>
        </div>
    </x-slot>

    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <x-flash-status />

        <div class="mb-4 rounded-lg border border-slate-200 bg-white p-4">
            <form class="grid gap-3 lg:grid-cols-6" method="GET" action="{{ route('admin.students.index') }}">
                <x-text-input name="search" value="{{ request('search') }}" placeholder="Cari nama siswa" />
                <select class="rounded-md border-slate-300" name="classroom_id">
                    <option value="">Semua kelas</option>
                    @foreach ($classrooms as $classroom)
                        <option value="{{ $classroom->id }}" @selected(request('classroom_id') == $classroom->id)>
                            {{ $classroom->name }} - {{ $classroom->major->name }} - {{ $classroom->cohort }}
                        </option>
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
                <x-primary-button data-loading-label="Mencari...">Cari</x-primary-button>
                <a href="{{ route('admin.students.index') }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Reset</a>
            </form>
        </div>

        <div class="overflow-hidden rounded-lg border border-slate-200 bg-white">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Nama</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Kelas</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Jurusan</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Angkatan</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($students as $student)
                        <tr>
                            <td class="px-4 py-3 text-sm font-medium text-slate-900">{{ $student->name }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600">{{ $student->classroom->name }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600">{{ $student->classroom->major->name }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600">{{ $student->classroom->cohort }}</td>
                            <td class="px-4 py-3 text-right text-sm">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.students.edit', $student) }}" class="rounded-md border border-slate-300 px-3 py-1.5 text-slate-700 hover:bg-slate-50">Edit</a>
                                    <form method="POST" action="{{ route('admin.students.destroy', $student) }}" onsubmit="return confirm('Hapus siswa secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-md bg-punishment-600 px-3 py-1.5 text-white hover:bg-punishment-700" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-6" colspan="5">
                                <x-empty-state
                                    icon="users"
                                    title="Belum ada data siswa."
                                    description="Data siswa akan tampil di sini setelah ditambahkan atau setelah seeder demo dijalankan."
                                />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $students->links() }}</div>
    </div>
</x-app-layout>
