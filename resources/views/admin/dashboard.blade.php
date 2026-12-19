@extends('layouts.admin')

@section('title', 'Tableau de Bord Superadministrateur')

@section('content')

<div class="space-y-8">

    {{-- EN-TÊTE --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-black mb-2 font-bold">
                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                <span>ADMINISTRATION / TABLEAU DE BORD</span>
            </div>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                Vue d'ensemble
            </h1>
        </div>

        <div class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 rounded-xl shadow-sm text-sm text-gray-600">
            <i data-lucide="calendar-days" class="w-4 h-4 text-gray-400"></i>
            {{ now()->locale('fr')->translatedFormat('d F Y') }}
        </div>
    </div>


    
{{-- INDICATEURS PRINCIPAUX --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

    {{-- TOTAL PHARMACIES --}}
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-black">
                    Total pharmacies
                </p>
                <h3 class="text-3xl font-black text-gray-900 mt-3">
                    {{ number_format($totalPharmacies, 0, ',', ' ') }}
                </h3>
                <p class="text-xs text-gray-600 mt-2">Toutes les inscriptions</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <i data-lucide="building-2" class="w-6 h-6"></i>
            </div>
        </div>
    </div>

    {{-- PHARMACIES ACTIVES --}}
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-black">
                    Pharmacies actives
                </p>
                <h3 class="text-3xl font-black text-emerald-600 mt-3">
                    {{ number_format($pharmaciesActives, 0, ',', ' ') }}
                </h3>
                <p class="text-xs text-gray-600 mt-2">Avec statut actif</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i data-lucide="shield-check" class="w-6 h-6"></i>
            </div>
        </div>
    </div>

    {{-- PHARMACIES EN ESSAI --}}
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-black">
                    En période d'essai
                </p>
                <h3 class="text-3xl font-black text-blue-600 mt-3">
                    {{ number_format($pharmaciesEnEssai, 0, ',', ' ') }}
                </h3>
                <p class="text-xs text-gray-600 mt-2">Essais encore valides</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <i data-lucide="clock" class="w-6 h-6"></i>
            </div>
        </div>
    </div>

    {{-- ESSAIS EXPIRÉS --}}
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-black">
                    Essais expirés
                </p>
                <h3 class="text-3xl font-black text-red-600 mt-3">
                    {{ number_format($essaisExpires, 0, ',', ' ') }}
                </h3>
                <p class="text-xs text-gray-600 mt-2">À suivre ou convertir</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">
                <i data-lucide="alert-circle" class="w-6 h-6"></i>
            </div>
        </div>
    </div>

    {{-- ABONNEMENTS ACTIFS --}}
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-black">
                    Abonnements payants actifs
                </p>
                <h3 class="text-3xl font-black text-violet-600 mt-3">
                    {{ number_format($nombreAbonnementsActifs, 0, ',', ' ') }}
                </h3>
                <p class="text-xs text-gray-600 mt-2">Pharmacies abonnées</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center">
                <i data-lucide="credit-card" class="w-6 h-6"></i>
            </div>
        </div>
    </div>

    {{-- REVENUS TOTAUX --}}
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-black">
                    Total encaissé Chariow
                </p>
                <h3 class="text-2xl font-black text-gray-900 mt-3">
                    {{ number_format((float) $revenusChariow, 0, ',', ' ') }}
                    <span class="text-sm font-bold text-emerald-600">FCFA</span>
                </h3>
                <p class="text-xs text-gray-600 mt-2">
                    Depuis le lancement de la plateforme
                </p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <i data-lucide="wallet" class="w-6 h-6"></i>
            </div>
        </div>
    </div>

</div>

{{-- REVENUS DU MOIS --}}
<div class="bg-gradient-to-r from-violet-600 to-indigo-600 rounded-2xl p-6 text-white shadow-sm">
    <div class="flex items-center justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-violet-100">
                Revenus encaissés ce mois-ci
            </p>
            <h2 class="text-3xl font-black mt-2">
                {{ number_format((float) $revenusMois, 0, ',', ' ') }}
                <span class="text-base font-bold">FCFA</span>
            </h2>
            <p class="text-xs text-violet-100 mt-2">
                Transactions Chariow réussies
            </p>
        </div>
        <div class="w-14 h-14 rounded-2xl bg-white/15 flex items-center justify-center">
            <i data-lucide="trending-up" class="w-7 h-7"></i>
        </div>
    </div>
</div>



    {{-- PHARMACIES RÉCENTES --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        {{-- EN-TÊTE DU TABLEAU --}}
        <div class="p-5 sm:p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i data-lucide="building-2" class="w-5 h-5"></i>
                    </div>

                    <h2 class="text-base font-extrabold text-gray-900">
                        Pharmacies récemment inscrites
                    </h2>
                </div>

                <p class="text-xs text-gray-400 mt-2">
                    Les dernières pharmacies ayant rejoint SunuPharma.
                </p>
            </div>

            <span class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-gray-50 border border-gray-100 text-xs font-semibold text-gray-500">
                <i data-lucide="clock" class="w-4 h-4"></i>
                Inscriptions récentes
            </span>
        </div>


        {{-- TABLEAU --}}
        <div class="overflow-x-auto">

            <table class="w-full text-left whitespace-nowrap">

                <thead>
                    <tr class="bg-gray-50/80 text-[10px] uppercase tracking-wider font-extrabold text-gray-400">
                        <th class="px-6 py-4">Pharmacie</th>
                        <th class="px-6 py-4">Adresse</th>
                        <th class="px-6 py-4">Téléphone</th>
                        <th class="px-6 py-4">Statut</th>
                        <th class="px-6 py-4">Date d'inscription</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($dernieresPharmacies as $p)

                        @php
                            $statut = strtolower($p->statut ?? '');

                            $statutClasses = match ($statut) {
                                'actif' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                'essai' => 'bg-blue-50 text-blue-700 border-blue-100',
                                'grace' => 'bg-amber-50 text-amber-700 border-amber-100',
                                'suspendu' => 'bg-red-50 text-red-700 border-red-100',
                                default => 'bg-gray-100 text-gray-600 border-gray-200',
                            };

                            $statutIcon = match ($statut) {
                                'actif' => 'check-circle',
                                'essai' => 'clock',
                                'grace' => 'alert-circle',
                                'suspendu' => 'ban',
                                default => 'circle-help',
                            };
                        @endphp

                        <tr class="hover:bg-gray-50/70 transition-colors">

                            {{-- NOM --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-extrabold text-sm shrink-0">
                                        {{ strtoupper(substr($p->nom ?? 'P', 0, 1)) }}
                                    </div>

                                    <span class="text-sm font-bold text-gray-900">
                                        {{ $p->nom }}
                                    </span>
                                </div>
                            </td>

                            {{-- ADRESSE --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2 text-xs text-gray-500">
                                    <i data-lucide="map-pin" class="w-3.5 h-3.5 text-gray-400"></i>
                                    {{ $p->adresse ?: 'Non renseignée' }}
                                </div>
                            </td>

                            {{-- TÉLÉPHONE --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2 text-xs text-gray-600">
                                    <i data-lucide="phone" class="w-3.5 h-3.5 text-gray-400"></i>
                                    {{ $p->telephone ?: 'Non renseigné' }}
                                </div>
                            </td>

                            {{-- STATUT --}}
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-[10px] font-extrabold uppercase {{ $statutClasses }}">
                                    <i data-lucide="{{ $statutIcon }}" class="w-3.5 h-3.5"></i>
                                    {{ $p->statut }}
                                </span>
                            </td>

                            {{-- DATE --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2 text-xs text-gray-500">
                                    <i data-lucide="calendar" class="w-3.5 h-3.5 text-gray-400"></i>
                                    {{ $p->created_at?->format('d/m/Y') ?? '—' }}
                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">

                                <div class="w-14 h-14 rounded-2xl bg-gray-50 flex items-center justify-center mx-auto mb-4">
                                    <i data-lucide="building-2" class="w-7 h-7 text-gray-300"></i>
                                </div>

                                <h3 class="text-sm font-bold text-gray-700">
                                    Aucune pharmacie inscrite
                                </h3>

                                <p class="text-xs text-gray-400 mt-1">
                                    Les nouvelles inscriptions apparaîtront ici.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PIED DE TABLEAU --}}
        @if ($dernieresPharmacies->isNotEmpty())
            <div class="px-6 py-4 bg-gray-50/70 border-t border-gray-100">
                <p class="text-xs text-gray-400">
                    <span class="font-bold text-gray-600">{{ $dernieresPharmacies->count() }}</span>
                    pharmacie(s) affichée(s).
                </p>
            </div>
        @endif


{{-- DERNIÈRES TRANSACTIONS --}}
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

    <div class="p-5 sm:p-6 border-b border-gray-100">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <i data-lucide="wallet" class="w-5 h-5"></i>
            </div>
            <div>
                <h2 class="text-base font-extrabold text-gray-900">
                    Dernières transactions
                </h2>
                <p class="text-xs text-gray-400 mt-1">
                    Derniers paiements Chariow réussis
                </p>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left whitespace-nowrap">
            <thead>
                <tr class="bg-gray-50/80 text-[10px] uppercase tracking-wider font-extrabold text-gray-400">
                    <th class="px-6 py-4">Pharmacie</th>
                    <th class="px-6 py-4">Référence</th>
                    <th class="px-6 py-4">Montant</th>
                    <th class="px-6 py-4">Date</th>
                    <th class="px-6 py-4">Statut</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                @forelse ($dernieresTransactions as $transaction)
                    <tr class="hover:bg-gray-50/70 transition-colors">
                        <td class="px-6 py-4">
                            <span class="text-sm font-bold text-gray-900">
                                {{ $transaction->pharmacy?->nom ?? 'Pharmacie inconnue' }}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            <span class="text-xs text-gray-500">
                                {{ $transaction->chariow_reference }}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            <span class="text-sm font-extrabold text-gray-900">
                                {{ number_format((float) $transaction->montant_fcfa, 0, ',', ' ') }}
                                FCFA
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            <span class="text-xs text-gray-500">
                                {{ $transaction->created_at?->format('d/m/Y H:i') ?? '—' }}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100 text-[10px] font-extrabold uppercase">
                                <i data-lucide="check-circle" class="w-3.5 h-3.5"></i>
                                Réussi
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <i data-lucide="wallet" class="w-8 h-8 text-gray-300 mx-auto mb-3"></i>
                            <p class="text-sm font-semibold text-gray-600">
                                Aucune transaction enregistrée
                            </p>
                            <p class="text-xs text-gray-400 mt-1">
                                Les paiements réussis apparaîtront ici.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


    </div>

{{-- GRAPHIQUES --}}
<div class="grid grid-cols-1 xl:grid-cols-2 gap-5">

    {{-- ÉVOLUTION DES REVENUS --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 sm:p-6">
        <div class="mb-5">
            <h2 class="text-base font-extrabold text-gray-900">
                Évolution des revenus
            </h2>
            <p class="text-xs text-gray-400 mt-1">
                Revenus Chariow des six derniers mois
            </p>
        </div>
        <div class="relative h-72">
            <canvas id="revenusChart"></canvas>
        </div>
    </div>

    {{-- ÉVOLUTION DES INSCRIPTIONS --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 sm:p-6">
        <div class="mb-5">
            <h2 class="text-base font-extrabold text-gray-900">
                Nouvelles pharmacies
            </h2>
            <p class="text-xs text-gray-400 mt-1">
                Inscriptions des six derniers mois
            </p>
        </div>
        <div class="relative h-72">
            <canvas id="inscriptionsChart"></canvas>
        </div>
    </div>

</div>

{{-- RÉPARTITION DES FORFAITS --}}
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 sm:p-6">
    <div class="mb-5">
        <h2 class="text-base font-extrabold text-gray-900">
            Répartition des abonnements
        </h2>
        <p class="text-xs text-gray-400 mt-1">
            Nombre d'abonnements actifs par forfait
        </p>
    </div>

    @php
        $couleursForfaits = [
            'Starter' => 'bg-blue-500',
            'Pro' => 'bg-violet-500',
            'Premium' => 'bg-amber-500',
        ];
    @endphp

    @forelse ($repartitionForfaits as $nomForfait => $nombre)
        <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
            <div class="flex items-center gap-3">
                <span class="w-3 h-3 rounded-full {{ $couleursForfaits[$nomForfait] ?? 'bg-gray-400' }}"></span>
                <span class="text-sm font-semibold text-gray-700">
                    {{ $nomForfait }}
                </span>
            </div>
            <span class="text-sm font-extrabold text-gray-900">
                {{ number_format($nombre, 0, ',', ' ') }}
            </span>
        </div>
    @empty
        <p class="text-sm text-gray-400 py-5 text-center">
            Aucun abonnement actif pour le moment.
        </p>
    @endforelse
</div>


</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const labels = @json($labelsMois);
    const revenus = @json($revenusMensuels);
    const inscriptions = @json($inscriptionsMensuelles);

    // Graphique des revenus
    const revenusCanvas = document.getElementById('revenusChart');

    if (revenusCanvas && typeof Chart !== 'undefined') {
        new Chart(revenusCanvas, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Revenus (FCFA)',
                    data: revenus,
                    borderColor: '#7c3aed',
                    backgroundColor: 'rgba(124, 58, 237, 0.10)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointBackgroundColor: '#7c3aed'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: value =>
                                new Intl.NumberFormat('fr-FR').format(value) + ' F'
                        }
                    }
                }
            }
        });
    }

    // Graphique des inscriptions
    const inscriptionsCanvas = document.getElementById('inscriptionsChart');

    if (inscriptionsCanvas && typeof Chart !== 'undefined') {
        new Chart(inscriptionsCanvas, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Nouvelles pharmacies',
                    data: inscriptions,
                    backgroundColor: '#10b981',
                    borderRadius: 8,
                    maxBarThickness: 45
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    }
});
</script>


@endsection