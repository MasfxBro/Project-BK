<x-auth-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-6 rounded-lg border border-slate-200 bg-slate-50 p-4">
            <h2 class="text-sm font-semibold text-slate-900">Identitas Petugas Admin</h2>
            <p class="mt-1 text-xs text-slate-500">Wajib diisi saat memakai akun Admin OSIS/MPK. Untuk Super Admin, bagian ini boleh dikosongkan.</p>

            <div class="mt-4">
                <x-input-label for="officer_name" value="Nama Petugas" />
                <x-text-input id="officer_name" class="mt-1 block w-full" type="text" name="officer_name" :value="old('officer_name')" autocomplete="name" />
                <x-input-error :messages="$errors->get('officer_name')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="officer_class" value="Kelas Petugas" />
                <x-text-input id="officer_class" class="mt-1 block w-full" type="text" name="officer_class" :value="old('officer_class')" />
                <x-input-error :messages="$errors->get('officer_class')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="officer_nis" value="NIS Petugas" />
                <x-text-input id="officer_nis" class="mt-1 block w-full" type="text" name="officer_nis" :value="old('officer_nis')" />
                <x-input-error :messages="$errors->get('officer_nis')" class="mt-2" />
            </div>
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="rounded-md text-sm text-slate-600 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2" href="{{ route('public.index') }}">
                Kembali ke halaman publik
            </a>

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-auth-layout>
