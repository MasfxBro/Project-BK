@props([
    'icon' => 'inbox',
    'title' => 'Belum ada data.',
    'description' => null,
])

<div {{ $attributes->merge(['class' => 'rounded-lg border border-dashed border-slate-300 bg-slate-50/70 p-8 text-center']) }}>
    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-lg bg-white text-slate-400 shadow-sm">
        <i data-lucide="{{ $icon }}" class="h-6 w-6"></i>
    </span>
    <p class="mt-4 text-sm font-semibold text-slate-800">{{ $title }}</p>
    @if ($description)
        <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">{{ $description }}</p>
    @endif
</div>
