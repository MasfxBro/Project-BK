<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold leading-tight text-slate-800">Edit Reward</h2></x-slot>
    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <form class="mx-auto max-w-3xl rounded-lg border border-slate-200 bg-white p-6" method="POST" action="{{ route('admin.rewards.update', $rewardRecord) }}">
            @csrf @method('PUT')
            <div class="grid gap-4">
                <div><x-input-label for="student_id" value="Siswa" /><select id="student_id" name="student_id" class="mt-1 block w-full rounded-md border-slate-300">@foreach ($students as $student)<option value="{{ $student->id }}" @selected(old('student_id', $rewardRecord->student_id) == $student->id)>{{ $student->name }} - {{ $student->classroom->name }} - {{ $student->classroom->major->name }} - {{ $student->classroom->cohort }}</option>@endforeach</select><x-input-error :messages="$errors->get('student_id')" class="mt-2" /></div>
                <div><x-input-label for="reward_type_id" value="Jenis Reward" /><select id="reward_type_id" name="reward_type_id" class="mt-1 block w-full rounded-md border-slate-300">@foreach ($rewardTypes as $type)<option value="{{ $type->id }}" @selected(old('reward_type_id', $rewardRecord->reward_type_id) == $type->id)>{{ $type->name }} - {{ $type->points }} poin</option>@endforeach</select><x-input-error :messages="$errors->get('reward_type_id')" class="mt-2" /></div>
                <div><x-input-label for="recorded_on" value="Tanggal" /><x-text-input id="recorded_on" type="date" name="recorded_on" class="mt-1 block w-full" value="{{ old('recorded_on', $rewardRecord->recorded_on->toDateString()) }}" /><x-input-error :messages="$errors->get('recorded_on')" class="mt-2" /></div>
                <div><x-input-label for="description" value="Deskripsi" /><textarea id="description" name="description" rows="4" class="mt-1 block w-full rounded-md border border-reward-300 bg-white shadow-sm focus:border-reward-500 focus:ring-reward-500">{{ old('description', $rewardRecord->description) }}</textarea><x-input-error :messages="$errors->get('description')" class="mt-2" /></div>
            </div>
            <div class="mt-6 flex justify-end gap-3"><a href="{{ route('admin.rewards.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a><x-primary-button>Simpan</x-primary-button></div>
        </form>
    </div>
</x-app-layout>
