@csrf

<div>
    <x-input-label for="name" value="Nama Jurusan" />
    <x-text-input id="name" class="mt-1 block w-full" name="name" value="{{ old('name', $major->name ?? '') }}" required autofocus />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>

<div class="mt-6 flex items-center justify-end gap-3">
    <a href="{{ route('admin.majors.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
    <x-primary-button>Simpan</x-primary-button>
</div>
