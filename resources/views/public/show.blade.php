<x-public-layout>
    <x-slot name="title">Detail Siswa</x-slot>

    <a href="{{ route('public.index') }}" class="text-sm font-medium text-brand-700 hover:text-brand-800">Kembali ke data publik</a>

    <div class="mt-4 rounded-lg border border-slate-200 bg-white p-6">
        <h1 class="text-2xl font-semibold text-slate-900">{{ $student->name }}</h1>
        <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-3">
            <div><dt class="font-medium text-slate-500">Kelas</dt><dd class="mt-1 text-slate-900">{{ $student->classroom->name }}</dd></div>
            <div><dt class="font-medium text-slate-500">Jurusan</dt><dd class="mt-1 text-slate-900">{{ $student->classroom->major->name }}</dd></div>
            <div><dt class="font-medium text-slate-500">Angkatan</dt><dd class="mt-1 text-slate-900">{{ $student->classroom->cohort }}</dd></div>
        </dl>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <div class="rounded-lg border border-reward-100 bg-white p-4"><p class="text-sm text-slate-500">Total Reward</p><p class="mt-2 text-2xl font-semibold text-reward-700">{{ $totalReward }}</p></div>
        <div class="rounded-lg border border-punishment-100 bg-white p-4"><p class="text-sm text-slate-500">Total Punishment</p><p class="mt-2 text-2xl font-semibold text-punishment-700">{{ $totalPunishment }}</p></div>
        <div class="rounded-lg border border-slate-200 bg-white p-4"><p class="text-sm text-slate-500">Total Akhir</p><p class="mt-2 text-2xl font-semibold text-slate-900">{{ $totalReward + $totalPunishment }}</p></div>
    </div>

    <div class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-white">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50"><tr><th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Tanggal</th><th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Jenis</th><th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Kategori</th><th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Poin</th><th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Deskripsi</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($history as $item)
                    <tr>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $item['date']->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-sm font-medium {{ $item['type'] === 'Reward' ? 'text-reward-700' : 'text-punishment-700' }}">{{ $item['type'] }}</td>
                        <td class="px-4 py-3 text-sm text-slate-700">{{ $item['name'] }}</td>
                        <td class="px-4 py-3 text-sm text-slate-700">{{ $item['points'] }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $item['description'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6">
                            <x-empty-state
                                icon="history"
                                title="Belum ada riwayat reward atau punishment."
                                description="Riwayat akan tampil setelah data poin siswa ini tersimpan."
                            />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-public-layout>
