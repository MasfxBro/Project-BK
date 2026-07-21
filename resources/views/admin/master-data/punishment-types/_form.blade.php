@csrf

<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <x-input-label for="name" value="Jenis Punishment" />
        <x-text-input id="name" class="mt-1 block w-full" name="name" value="{{ old('name', $punishmentType->name ?? '') }}" required autofocus />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="points" value="Poin Tetap" />
        <x-text-input id="points" class="mt-1 block w-full" type="number" max="-1" name="points" value="{{ old('points', $punishmentType->points ?? '') }}" required />
        <x-input-error :messages="$errors->get('points')" class="mt-2" />
    </div>
</div>

<div class="mt-4">
    <x-input-label for="description" value="Deskripsi" />
    <textarea id="description" class="mt-1 block w-full rounded-md border border-punishment-300 bg-white shadow-sm focus:border-punishment-500 focus:ring-punishment-500" name="description" rows="4">{{ old('description', $punishmentType->description ?? '') }}</textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>

<div class="mt-6 flex items-center justify-end gap-3">
    <a href="{{ route('admin.punishment-types.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
    <x-primary-button>Simpan</x-primary-button>
</div>
