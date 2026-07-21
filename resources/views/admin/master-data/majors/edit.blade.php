<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-slate-800">Edit Jurusan</h2>
    </x-slot>

    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <form class="max-w-xl rounded-lg border border-slate-200 bg-white p-6" method="POST" action="{{ route('admin.majors.update', $major) }}">
            @method('PUT')
            @include('admin.master-data.majors._form')
        </form>
    </div>
</x-app-layout>
