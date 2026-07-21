@if (session('status'))
    <div {{ $attributes->merge(['class' => 'mb-4 flex items-start gap-3 rounded-lg border border-reward-100 bg-reward-50 px-4 py-3 text-sm font-medium text-reward-700 shadow-sm']) }}>
        <i data-lucide="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0"></i>
        <span>{{ session('status') }}</span>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.Swal) {
                window.Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: @json(session('status')),
                    timer: 1800,
                    showConfirmButton: false,
                });
            }
        });
    </script>
@endif

@if ($errors->has('delete'))
    <div class="mb-4 flex items-start gap-3 rounded-lg border border-punishment-100 bg-punishment-50 px-4 py-3 text-sm font-medium text-punishment-700 shadow-sm">
        <i data-lucide="triangle-alert" class="mt-0.5 h-4 w-4 shrink-0"></i>
        <span>{{ $errors->first('delete') }}</span>
    </div>
@endif

@if ($errors->any() && ! $errors->has('delete'))
    <div class="mb-4 rounded-lg border border-punishment-100 bg-punishment-50 px-4 py-3 text-sm text-punishment-700 shadow-sm">
        <div class="flex items-start gap-3">
            <i data-lucide="circle-alert" class="mt-0.5 h-4 w-4 shrink-0"></i>
            <div>
                <p class="font-semibold">Periksa kembali data yang diisi.</p>
                <ul class="mt-1 list-inside list-disc space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif
