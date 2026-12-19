@props(['action'])
<form method="GET" action="{{ $action }}" class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-end">
    <label class="flex-1 text-xs font-bold text-slate-600">Période
        <select name="periode" data-period-select class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-medium text-slate-800">
            <option value="jour" @selected(request('periode', 'jour') === 'jour')>Par jour</option>
            <option value="mois" @selected(request('periode') === 'mois')>Par mois</option>
            <option value="annee" @selected(request('periode') === 'annee')>Par année</option>
        </select>
    </label>
    <label class="flex-1 text-xs font-bold text-slate-600">Date
        <input type="date" name="date" data-period-date value="{{ request('date', now()->toDateString()) }}" class="mt-1.5 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-medium text-slate-800">
    </label>
    <div class="flex gap-2"><button type="submit" class="rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-bold text-white hover:bg-emerald-800">Filtrer</button>
        @if(request()->hasAny(['periode', 'date']))<a href="{{ $action }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-600 hover:bg-slate-50">Effacer</a>@endif
    </div>
</form>
@once
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-period-select]').forEach((select) => {
        const input = select.closest('form').querySelector('[data-period-date]');
        const types = { jour: 'date', mois: 'month', annee: 'number' };
        const format = () => {
            const old = input.value;
            input.type = types[select.value] || 'date';
            if (select.value === 'mois') input.value = old.slice(0, 7);
            if (select.value === 'annee') input.value = old.slice(0, 4);
        };
        select.addEventListener('change', format);
        format();
    });
});
</script>
@endpush
@endonce
