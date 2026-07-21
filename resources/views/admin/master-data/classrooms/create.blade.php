<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold leading-tight text-slate-800">Tambah Kelas</h2></x-slot>
    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <form class="max-w-2xl rounded-lg border border-slate-200 bg-white p-6" method="POST" action="{{ route('admin.classrooms.store') }}">
            @include('admin.master-data.classrooms._form')
        </form>
    </div>
</x-app-layout>
