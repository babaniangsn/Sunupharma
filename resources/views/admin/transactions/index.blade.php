@extends('layouts.admin')

@section('title', 'Transactions et paiements')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold text-emerald-700">Gestion / Transactions</p>
            <h1 class="mt-1 text-2xl font-extrabold text-slate-800">Transactions et paiements</h1>
            <p class="mt-1 text-sm text-slate-500">Suivi des paiements Chariow et des abonnements des pharmacies.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 self-start sm:self-auto">
            <div class="inline-flex items-center gap-2 rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-2.5 text-xs font-bold text-emerald-700">
                <i data-lucide="shield-check" class="h-4 w-4"></i>
                Administration globale
            </div>
            <x-pdf-export-button :href="route('admin.exports.transactions', request()->query())" />
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><i data-lucide="check-check" class="h-5 w-5"></i></span>
                <span class="text-xs font-semibold text-slate-400">Depuis le lancement</span>
            </div>
            <p class="mt-4 text-sm text-slate-500">Paiements confirmés</p>
            <p class="mt-1 text-3xl font-extrabold text-slate-800">{{ number_format($totalTransactions, 0, ',', ' ') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600"><i data-lucide="wallet" class="h-5 w-5"></i></span>
                <span class="text-xs font-semibold text-slate-400">Cumul confirmé</span>
            </div>
            <p class="mt-4 text-sm text-slate-500">Montants reçus</p>
            <p class="mt-1 text-3xl font-extrabold text-slate-800">{{ number_format((float) $totalMontant, 0, ',', ' ') }} <span class="text-base">FCFA</span></p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-sky-50 text-sky-600"><i data-lucide="calendar-days" class="h-5 w-5"></i></span>
                <span class="text-xs font-semibold text-slate-400">{{ now()->translatedFormat('F Y') }}</span>
            </div>
            <p class="mt-4 text-sm text-slate-500">Paiements ce mois</p>
            <p class="mt-1 text-3xl font-extrabold text-slate-800">{{ number_format($totalTransactionsMois, 0, ',', ' ') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600"><i data-lucide="badge-x" class="h-5 w-5"></i></span>
                <span class="text-xs font-semibold text-slate-400">{{ now()->translatedFormat('F Y') }}</span>
            </div>
            <p class="mt-4 text-sm text-slate-500">Montant reçu ce mois</p>
            <p class="mt-1 text-3xl font-extrabold text-slate-800">{{ number_format((float) $totalMontantMois, 0, ',', ' ') }} <span class="text-base">FCFA</span></p>
        </div>
    </div>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="mb-5 flex items-center gap-2">
            <i data-lucide="filter" class="h-5 w-5 text-emerald-600"></i>
            <h2 class="font-bold text-slate-800">Rechercher et filtrer</h2>
        </div>
        <form method="GET" action="{{ route('admin.transactions.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-6">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Référence, pharmacie, événement..." class="rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500 xl:col-span-2">
            <select name="pharmacy_id" class="rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm outline-none focus:border-emerald-500">
                <option value="">Toutes les pharmacies</option>
                @foreach($pharmacies as $pharmacy)
                    <option value="{{ $pharmacy->id }}" @selected(request('pharmacy_id') == $pharmacy->id)>{{ $pharmacy->nom }}</option>
                @endforeach
            </select>
            <select name="event_type" class="rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm outline-none focus:border-emerald-500">
                <option value="">Tous les événements</option>
                @foreach($eventTypes as $eventType)
                    <option value="{{ $eventType }}" @selected(request('event_type') === $eventType)>{{ $eventType }}</option>
                @endforeach
            </select>
            <label class="text-xs font-semibold text-slate-500">Du
                <input type="date" name="date_debut" value="{{ request('date_debut') }}" class="mt-1 block w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-normal text-slate-700 outline-none focus:border-emerald-500">
            </label>
            <label class="text-xs font-semibold text-slate-500">Au
                <input type="date" name="date_fin" value="{{ request('date_fin') }}" class="mt-1 block w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-normal text-slate-700 outline-none focus:border-emerald-500">
            </label>
            <div class="flex flex-wrap gap-2 sm:col-span-2 xl:col-span-6">
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-800"><i data-lucide="search" class="h-4 w-4"></i>Appliquer</button>
                <a href="{{ route('admin.transactions.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-slate-100 px-5 py-3 text-sm font-bold text-slate-600 transition hover:bg-slate-200"><i data-lucide="rotate-ccw" class="h-4 w-4"></i>Réinitialiser</a>
            </div>
        </form>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-1 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-extrabold text-slate-800">Historique des événements Chariow</h2>
                <p class="mt-1 text-xs text-slate-500">{{ number_format($transactions->total(), 0, ',', ' ') }} résultat(s)</p>
            </div>
            <span class="inline-flex items-center gap-2 text-xs font-medium text-slate-500"><span class="h-2 w-2 rounded-full bg-emerald-500"></span>Données reçues par webhook</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Date</th>
                        <th class="px-5 py-4">Pharmacie</th>
                        <th class="px-5 py-4">Référence Chariow</th>
                        <th class="px-5 py-4">Forfait</th>
                        <th class="px-5 py-4">Montant</th>
                        <th class="px-5 py-4">Statut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transactions as $transaction)
                        @php
                            $planId = data_get($transaction->payload_brut, 'sale.custom_metadata.plan_id', data_get($transaction->payload_brut, 'data.metadata.plan_id'));
                            $plan = $planId ? $plans->get($planId) : null;
                            $isSuccess = in_array($transaction->event_type, ['successful.sale', 'charge.success'], true);
                            $statusClass = $isSuccess ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700';
                            $statusIcon = $isSuccess ? 'circle-check' : 'clock-3';
                            $statusLabel = $isSuccess ? 'Confirmé' : str($transaction->event_type)->replace('.', ' ')->headline();
                        @endphp
                        <tr class="transition hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $transaction->created_at?->format('d/m/Y H:i') ?? '—' }}</td>
                            <td class="px-5 py-4">
                                <p class="font-bold text-slate-800">{{ $transaction->pharmacy?->nom ?? 'Pharmacie inconnue' }}</p>
                                @if($transaction->pharmacy?->email)<p class="mt-1 text-xs text-slate-500">{{ $transaction->pharmacy->email }}</p>@endif
                            </td>
                            <td class="px-5 py-4 font-mono text-xs text-slate-600">{{ $transaction->chariow_reference }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $plan?->nom ?? '—' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 font-bold text-slate-800">{{ number_format((float) $transaction->montant_fcfa, 0, ',', ' ') }} FCFA</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-bold {{ $statusClass }}"><i data-lucide="{{ $statusIcon }}" class="h-3.5 w-3.5"></i>{{ $statusLabel }}</span>
                                <p class="mt-1 text-[10px] text-slate-400">{{ $transaction->event_type }}</p>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-14 text-center">
                            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400"><i data-lucide="receipt-text" class="h-6 w-6"></i></span>
                            <p class="mt-3 font-bold text-slate-700">Aucune transaction trouvée</p>
                            <p class="mt-1 text-sm text-slate-500">Les résultats apparaîtront ici après réception des événements Chariow.</p>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transactions->hasPages())
            <div class="border-t border-slate-100 p-5">{{ $transactions->links() }}</div>
        @endif
    </section>
</div>
@endsection
