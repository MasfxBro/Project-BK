@csrf

<div class="grid gap-4">
    <div>
        <x-input-label for="name" value="Nama Siswa" />
        <x-text-input id="name" class="mt-1 block w-full" name="name" value="{{ old('name', $student->name ?? '') }}" required autofocus />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="classroom_id" value="Kelas" />
        <select id="classroom_id" class="mt-1 block w-full rounded-md border-slate-300" name="classroom_id" required>
            <option value="">Pilih kelas</option>
            @foreach ($classrooms as $classroom)
                <option value="{{ $classroom->id }}" @selected(old('classroom_id', $student->classroom_id ?? '') == $classroom->id)>
                    {{ $classroom->name }} - {{ $classroom->major->name }} - {{ $classroom->cohort }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('classroom_id')" class="mt-2" />
    </div>
</div>

<div class="mt-6 flex items-center justify-end gap-3">
    <a href="{{ route('admin.students.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
    <x-primary-button>Simpan</x-primary-button>
</div>
