@props(['href', 'label' => 'Exporter en PDF'])

<a href="{{ $href }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-emerald-200 bg-white px-4 py-2.5 text-sm font-bold text-emerald-800 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-300 hover:bg-emerald-50 hover:shadow-md">
    <i data-lucide="file-down" class="h-4 w-4"></i>
    {{ $label }}
</a>
