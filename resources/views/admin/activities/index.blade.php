@extends('layouts.admin')

@section('title', 'Historique des activités')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold text-emerald-700">Gestion / Historique</p>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-800">Historique des activités</h1>
            <p class="mt-1 text-sm text-slate-500">Suivez les opérations réalisées dans les pharmacies et les interventions de l’administration.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 self-start sm:self-auto">
            <span class="inline-flex items-center gap-2 rounded-xl border border-indigo-100 bg-indigo-50 px-4 py-2.5 text-xs font-bold text-indigo-700"><i data-lucide="shield-check" class="h-4 w-4"></i>Journal de la plateforme</span>
            <x-pdf-export-button :href="route('admin.exports.activities', request()->query())" />
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600"><i data-lucide="activity" class="h-5 w-5"></i></span>
            <p class="mt-4 text-sm text-slate-500">Opérations enregistrées</p>
            <p class="mt-1 text-3xl font-extrabold text-slate-800">{{ number_format($totalActivities, 0, ',', ' ') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><i data-lucide="calendar-check" class="h-5 w-5"></i></span>
            <p class="mt-4 text-sm text-slate-500">Opérations ce mois</p>
            <p class="mt-1 text-3xl font-extrabold text-slate-800">{{ number_format($activitiesThisMonth, 0, ',', ' ') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600"><i data-lucide="hospital" class="h-5 w-5"></i></span>
            <p class="mt-4 text-sm text-slate-500">Pharmacies concernées</p>
            <p class="mt-1 text-3xl font-extrabold text-slate-800">{{ number_format($pharmaciesImpacted, 0, ',', ' ') }}</p>
        </div>
    </div>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="mb-5 flex items-center gap-2"><i data-lucide="filter" class="h-5 w-5 text-emerald-600"></i><h2 class="font-bold text-slate-800">Rechercher et filtrer</h2></div>
        <form method="GET" action="{{ route('admin.activities.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-6">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Action, pharmacie ou utilisateur..." class="rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500 xl:col-span-2">
            <select name="pharmacy_id" class="rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm outline-none focus:border-emerald-500">
                <option value="">Toutes les pharmacies</option>
                @foreach($pharmacies as $pharmacy)
                    <option value="{{ $pharmacy->id }}" @selected(request('pharmacy_id') == $pharmacy->id)>{{ $pharmacy->nom }}</option>
                @endforeach
            </select>
            <select name="user_id" class="rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm outline-none focus:border-emerald-500">
                <option value="">Tous les utilisateurs</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" @selected(request('user_id') == $user->id)>{{ $user->name }}</option>
                @endforeach
            </select>
            <select name="type_operation" class="rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm outline-none focus:border-emerald-500">
                <option value="">Toutes les actions</option>
                @foreach($types as $type)
                    <option value="{{ $type }}" @selected(request('type_operation') === $type)>{{ str($type)->replace('_', ' ')->headline() }}</option>
                @endforeach
            </select>
            <div class="grid grid-cols-2 gap-2 xl:col-span-2">
                <label class="text-xs font-semibold text-slate-500">Du<input type="date" name="date_debut" value="{{ request('date_debut') }}" class="mt-1 block w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-normal text-slate-700 outline-none focus:border-emerald-500"></label>
                <label class="text-xs font-semibold text-slate-500">Au<input type="date" name="date_fin" value="{{ request('date_fin') }}" class="mt-1 block w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-normal text-slate-700 outline-none focus:border-emerald-500"></label>
            </div>
            <div class="flex flex-wrap gap-2 sm:col-span-2 xl:col-span-6">
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-800"><i data-lucide="search" class="h-4 w-4"></i>Appliquer</button>
                <a href="{{ route('admin.activities.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-slate-100 px-5 py-3 text-sm font-bold text-slate-600 transition hover:bg-slate-200"><i data-lucide="rotate-ccw" class="h-4 w-4"></i>Réinitialiser</a>
            </div>
        </form>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 p-5">
            <h2 class="font-extrabold text-slate-800">Activités récentes</h2>
            <p class="mt-1 text-xs text-slate-500">{{ number_format($activities->total(), 0, ',', ' ') }} résultat(s)</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[780px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-4">Date</th><th class="px-5 py-4">Action</th><th class="px-5 py-4">Pharmacie</th><th class="px-5 py-4">Utilisateur</th><th class="px-5 py-4">Détails</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($activities as $activity)
                        <tr class="align-top transition hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $activity->created_at?->format('d/m/Y H:i') ?? '—' }}</td>
                            <td class="px-5 py-4"><span class="inline-flex rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-bold text-indigo-700">{{ str($activity->type_operation)->replace('_', ' ')->headline() }}</span></td>
                            <td class="px-5 py-4 font-semibold text-slate-700">{{ $activity->pharmacy?->nom ?? 'Pharmacie supprimée' }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $activity->user?->name ?? 'Système / utilisateur supprimé' }}</td>
                            <td class="max-w-md whitespace-normal px-5 py-4 text-slate-600">{{ $activity->description }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-14 text-center">
                            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400"><i data-lucide="history" class="h-6 w-6"></i></span>
                            <p class="mt-3 font-bold text-slate-700">Aucune activité trouvée</p>
                            <p class="mt-1 text-sm text-slate-500">Les opérations enregistrées apparaîtront ici.</p>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($activities->hasPages())<div class="border-t border-slate-100 p-5">{{ $activities->links() }}</div>@endif
    </section>
</div>
@endsection
