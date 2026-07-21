<x-public-layout>
    <x-slot name="title">Dashboard Siswa</x-slot>

    <div class="rounded-lg border border-slate-200 bg-white p-6">
        <h1 class="text-2xl font-semibold text-slate-900">Dashboard Siswa</h1>
        <p class="mt-2 text-sm text-slate-600">Halaman publik untuk pencarian dan filter data siswa.</p>
    </div>

    <div class="mt-6 rounded-lg border border-slate-200 bg-white p-4">
        <form class="grid gap-3 lg:grid-cols-6" method="GET" action="{{ route('public.index') }}">
            <x-text-input class="lg:col-span-2" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa" />
            <select class="rounded-md border-slate-300" name="classroom_id">
                <option value="">Semua kelas</option>
                @foreach ($classrooms as $classroom)
                    <option value="{{ $classroom->id }}" @selected(request('classroom_id') == $classroom->id)>{{ $classroom->name }} - {{ $classroom->major->name }}</option>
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
            <div class="flex gap-2">
                <x-primary-button data-loading-label="Mencari...">Cari</x-primary-button>
                <a href="{{ route('public.index') }}" class="inline-flex items-center rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Reset</a>
            </div>
        </form>
    </div>

    <div class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-white">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Nama</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Kelas</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Jurusan</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Angkatan</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Reward</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Punishment</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Total Akhir</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-slate-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($students as $student)
                    @php
                        $totalReward = (int) ($student->total_reward ?? 0);
                        $totalPunishment = (int) ($student->total_punishment ?? 0);
                    @endphp
                    <tr>
                        <td class="px-4 py-3 text-sm font-medium text-slate-900">{{ $student->name }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $student->classroom->name }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $student->classroom->major->name }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $student->classroom->cohort }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-reward-700">{{ $totalReward }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-punishment-700">{{ $totalPunishment }}</td>
                        <td class="px-4 py-3 text-sm font-semibold text-slate-900">{{ $totalReward + $totalPunishment }}</td>
                        <td class="px-4 py-3 text-right text-sm"><a href="{{ route('public.students.show', $student) }}" class="rounded-md border border-slate-300 px-3 py-1.5 text-slate-700 hover:bg-slate-50">Detail</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-6">
                            <x-empty-state
                                icon="search-x"
                                title="Data siswa tidak ditemukan."
                                description="Ubah kata kunci atau filter untuk melihat data siswa yang tersedia."
                            />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $students->links() }}</div>
</x-public-layout>
