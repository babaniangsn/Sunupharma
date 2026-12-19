@extends('layouts.admin')

@section('title', 'Gestion des abonnements')

@section('content')

<div class="space-y-6">

    <!-- EN-TÊTE -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800">
                Gestion des abonnements
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Supervision des abonnements de toutes les pharmacies SunuPharma.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <div class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-50 border border-indigo-100">
                <i data-lucide="shield-check" class="w-5 h-5 text-indigo-600"></i>
                <span class="text-xs font-bold text-indigo-700">Administration globale</span>
            </div>
            <x-pdf-export-button :href="route('admin.exports.subscriptions', request()->query())" />
        </div>
    </div>

    <!-- STATISTIQUES -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex justify-between items-center">
                <div class="w-11 h-11 rounded-xl bg-indigo-50 flex items-center justify-center">
                    <i data-lucide="layers" class="w-5 h-5 text-indigo-600"></i>
                </div>
                <span class="text-xs font-semibold text-slate-400">Global</span>
            </div>
            <p class="text-sm text-slate-500 mt-4">Total abonnements</p>
            <h3 class="text-3xl font-extrabold text-slate-800 mt-1">
                {{ number_format($totalSubscriptions, 0, ',', ' ') }}
            </h3>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center">
                <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
            </div>
            <p class="text-sm text-slate-500 mt-4">Abonnements actifs</p>
            <h3 class="text-3xl font-extrabold text-emerald-600 mt-1">
                {{ number_format($activeSubscriptions, 0, ',', ' ') }}
            </h3>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center">
                <i data-lucide="clock" class="w-5 h-5 text-amber-600"></i>
            </div>
            <p class="text-sm text-slate-500 mt-4">Abonnements expirés</p>
            <h3 class="text-3xl font-extrabold text-amber-600 mt-1">
                {{ number_format($expiredSubscriptions, 0, ',', ' ') }}
            </h3>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center">
                <i data-lucide="ban" class="w-5 h-5 text-red-600"></i>
            </div>
            <p class="text-sm text-slate-500 mt-4">Abonnements annulés</p>
            <h3 class="text-3xl font-extrabold text-red-600 mt-1">
                {{ number_format($cancelledSubscriptions, 0, ',', ' ') }}
            </h3>
        </div>

    </div>

    <!-- FILTRES -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">

        <div class="flex items-center gap-2 mb-5">
            <i data-lucide="filter" class="w-5 h-5 text-indigo-600"></i>
            <h2 class="font-bold text-slate-800">Rechercher et filtrer</h2>
        </div>

        <form method="GET" action="{{ route('admin.subscriptions.index') }}"
              class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-3">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Nom ou email pharmacie..."
                   class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm outline-none focus:border-indigo-500">

            <select name="pharmacy_id"
                    class="w-full px-3 py-3 rounded-xl border border-slate-200 text-sm bg-white outline-none focus:border-indigo-500">
                <option value="">Toutes les pharmacies</option>
                @foreach($pharmacies as $pharmacy)
                    <option value="{{ $pharmacy->id }}"
                        {{ request('pharmacy_id') == $pharmacy->id ? 'selected' : '' }}>
                        {{ $pharmacy->nom }}
                    </option>
                @endforeach
            </select>

            <select name="plan_id"
                    class="w-full px-3 py-3 rounded-xl border border-slate-200 text-sm bg-white outline-none focus:border-indigo-500">
                <option value="">Tous les forfaits</option>
                @foreach($plans as $plan)
                    <option value="{{ $plan->id }}"
                        {{ request('plan_id') == $plan->id ? 'selected' : '' }}>
                        {{ $plan->nom }}
                    </option>
                @endforeach
            </select>

            <select name="statut"
                    class="w-full px-3 py-3 rounded-xl border border-slate-200 text-sm bg-white outline-none focus:border-indigo-500">
                <option value="">Tous les statuts</option>
                <option value="actif" {{ request('statut') == 'actif' ? 'selected' : '' }}>Actif</option>
                <option value="expire" {{ request('statut') == 'expire' ? 'selected' : '' }}>Expiré</option>
                <option value="annule" {{ request('statut') == 'annule' ? 'selected' : '' }}>Annulé</option>
            </select>

            <select name="intervalle"
                    class="w-full px-3 py-3 rounded-xl border border-slate-200 text-sm bg-white outline-none focus:border-indigo-500">
                <option value="">Toutes les périodes</option>
                <option value="mensuel" {{ request('intervalle') == 'mensuel' ? 'selected' : '' }}>Mensuel</option>
                <option value="annuel" {{ request('intervalle') == 'annuel' ? 'selected' : '' }}>Annuel</option>
            </select>

            <div class="sm:col-span-2 xl:col-span-5 flex flex-wrap gap-2">
                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700 transition">
                    <i data-lucide="search" class="w-4 h-4"></i>
                    Appliquer les filtres
                </button>

                <a href="{{ route('admin.subscriptions.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-slate-100 text-slate-600 text-sm font-bold hover:bg-slate-200 transition">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                    Réinitialiser
                </a>
            </div>

        </form>
    </div>

    <!-- TABLEAU -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-extrabold text-slate-800">Liste des abonnements</h2>
                <p class="text-xs text-slate-500 mt-1">
                    {{ $subscriptions->total() }} résultat(s) trouvé(s)
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-4">Pharmacie</th>
                        <th class="px-5 py-4">Forfait</th>
                        <th class="px-5 py-4">Période</th>
                        <th class="px-5 py-4">Montant</th>
                        <th class="px-5 py-4">Début</th>
                        <th class="px-5 py-4">Expiration</th>
                        <th class="px-5 py-4">Statut</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($subscriptions as $subscription)

                        @php
                            $statut = $subscription->statut;
                            $badgeClass = match($statut) {
                                'actif' => 'bg-emerald-100 text-emerald-700',
                                'expire' => 'bg-amber-100 text-amber-700',
                                'annule' => 'bg-red-100 text-red-700',
                                default => 'bg-slate-100 text-slate-600',
                            };
                        @endphp

                        <tr class="hover:bg-slate-50 transition">

                            <td class="px-5 py-4">
                                <p class="font-bold text-slate-800">
                                    {{ $subscription->pharmacy?->nom ?? 'Pharmacie inconnue' }}
                                </p>
                                <p class="text-xs text-slate-400 mt-1">
                                    {{ $subscription->pharmacy?->email ?? '—' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-semibold text-slate-700">
                                    {{ $subscription->plan?->nom ?? 'Forfait inconnu' }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ ucfirst($subscription->intervalle ?? '—') }}
                            </td>

                            <td class="px-5 py-4 font-bold text-slate-800 whitespace-nowrap">
    @php
        $montant = $subscription->intervalle === 'annuel'
            ? $subscription->plan?->prix_annuel_fcfa
            : $subscription->plan?->prix_mensuel_fcfa;
    @endphp

    {{ number_format((float) ($montant ?? 0), 0, ',', ' ') }} FCFA
</td>

                            <td class="px-5 py-4 text-slate-600 whitespace-nowrap">
                                {{ $subscription->starts_at?->format('d/m/Y') ?? '—' }}
                            </td>

                            <td class="px-5 py-4 text-slate-600 whitespace-nowrap">
                                {{ $subscription->ends_at?->format('d/m/Y') ?? '—' }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex px-3 py-1.5 rounded-full text-xs font-bold {{ $badgeClass }}">
                                    {{ ucfirst($statut ?? 'inconnu') }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <i data-lucide="inbox" class="w-10 h-10 text-slate-300 mb-3"></i>
                                    <p class="font-bold text-slate-600">Aucun abonnement trouvé</p>
                                    <p class="text-xs text-slate-400 mt-1">
                                        Modifie les filtres ou réinitialise la recherche.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->
        @if($subscriptions->hasPages())
            <div class="p-5 border-t border-slate-100">
                {{ $subscriptions->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
