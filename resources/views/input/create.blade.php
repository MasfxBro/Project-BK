<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-slate-800">Input Reward & Punishment</h2>
    </x-slot>

    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <x-flash-status />

        <form class="mx-auto max-w-4xl rounded-lg border border-slate-200 bg-white p-6" method="POST" action="{{ route('input.store') }}">
            @csrf

            <div class="grid gap-4 md:grid-cols-2">
                <div class="md:col-span-2">
                    <x-input-label for="student_id" value="Siswa" />
                    <select id="student_id" name="student_id" class="mt-1 block w-full rounded-md border-slate-300" required>
                        <option value="">Pilih siswa</option>
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}" @selected(old('student_id') == $student->id)>
                                {{ $student->name }} - {{ $student->classroom->name }} - {{ $student->classroom->major->name }} - {{ $student->classroom->cohort }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('student_id')" class="mt-2" />
                </div>

                <div class="md:col-span-2">
                    <x-input-label for="recorded_on" value="Tanggal" />
                    <x-text-input id="recorded_on" class="mt-1 block w-full" type="date" name="recorded_on" value="{{ old('recorded_on', now()->toDateString()) }}" required />
                    <x-input-error :messages="$errors->get('recorded_on')" class="mt-2" />
                </div>
            </div>

            <div class="mt-6 grid gap-6 lg:grid-cols-2">
                <section class="rounded-lg border border-reward-100 bg-reward-50 p-4">
                    <h3 class="text-base font-semibold text-reward-700">Reward</h3>
                    <p class="mt-1 text-sm text-slate-600">Isi bagian ini jika siswa mendapat reward.</p>

                    <div class="mt-4">
                        <x-input-label for="reward_type_id" value="Jenis Reward" />
                        <select id="reward_type_id" name="reward_type_id" class="mt-1 block w-full rounded-md border-slate-300">
                            <option value="">Tidak mengisi reward</option>
                            @foreach ($rewardTypes as $rewardType)
                                <option value="{{ $rewardType->id }}" @selected(old('reward_type_id') == $rewardType->id)>
                                    {{ $rewardType->name }} - {{ $rewardType->points }} poin
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('reward_type_id')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="reward_description" value="Deskripsi Reward" />
                        <textarea id="reward_description" name="reward_description" rows="4" class="mt-1 block w-full rounded-md border border-reward-300 bg-white shadow-sm focus:border-reward-500 focus:ring-reward-500">{{ old('reward_description') }}</textarea>
                        <x-input-error :messages="$errors->get('reward_description')" class="mt-2" />
                    </div>
                </section>

                <section class="rounded-lg border border-punishment-100 bg-punishment-50 p-4">
                    <h3 class="text-base font-semibold text-punishment-700">Punishment</h3>
                    <p class="mt-1 text-sm text-slate-600">Isi bagian ini jika siswa mendapat punishment.</p>

                    <div class="mt-4">
                        <x-input-label for="punishment_type_id" value="Jenis Punishment" />
                        <select id="punishment_type_id" name="punishment_type_id" class="mt-1 block w-full rounded-md border-slate-300">
                            <option value="">Tidak mengisi punishment</option>
                            @foreach ($punishmentTypes as $punishmentType)
                                <option value="{{ $punishmentType->id }}" @selected(old('punishment_type_id') == $punishmentType->id)>
                                    {{ $punishmentType->name }} - {{ $punishmentType->points }} poin
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('punishment_type_id')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="punishment_description" value="Deskripsi Punishment" />
                        <textarea id="punishment_description" name="punishment_description" rows="4" class="mt-1 block w-full rounded-md border border-punishment-300 bg-white shadow-sm focus:border-punishment-500 focus:ring-punishment-500">{{ old('punishment_description') }}</textarea>
                        <x-input-error :messages="$errors->get('punishment_description')" class="mt-2" />
                    </div>
                </section>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="reset" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Reset</button>
                <x-primary-button>Simpan</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
