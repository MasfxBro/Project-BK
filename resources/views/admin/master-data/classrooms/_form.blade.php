@csrf

<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <x-input-label for="name" value="Nama Kelas" />
        <x-text-input id="name" class="mt-1 block w-full" name="name" value="{{ old('name', $classroom->name ?? '') }}" required autofocus />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="cohort" value="Angkatan" />
        <x-text-input id="cohort" class="mt-1 block w-full" name="cohort" value="{{ old('cohort', $classroom->cohort ?? '') }}" required />
        <x-input-error :messages="$errors->get('cohort')" class="mt-2" />
    </div>

    <div class="sm:col-span-2">
        <x-input-label for="major_id" value="Jurusan" />
        <select id="major_id" class="mt-1 block w-full rounded-md border-slate-300" name="major_id" required>
            <option value="">Pilih jurusan</option>
            @foreach ($majors as $major)
                <option value="{{ $major->id }}" @selected(old('major_id', $classroom->major_id ?? '') == $major->id)>{{ $major->name }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('major_id')" class="mt-2" />
    </div>
</div>

<div class="mt-6 flex items-center justify-end gap-3">
    <a href="{{ route('admin.classrooms.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
    <x-primary-button>Simpan</x-primary-button>
</div>
