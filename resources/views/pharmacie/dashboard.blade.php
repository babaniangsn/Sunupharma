@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')

@php
    $nomUtilisateur = Auth::user()->name ?? 'Utilisateur';
    $heure = now()->hour;

    if ($heure < 12) {
        $salutation = 'Bonjour';
    } elseif ($heure < 18) {
        $salutation = 'Bon après-midi';
    } else {
        $salutation = 'Bonsoir';
    }

    $formatFCFA = fn($montant) => number_format((float) $montant, 0, ',', ' ') . ' FCFA';
@endphp

<div class="space-y-7 rounded-2xl">

    {{-- BIENVENUE --}}
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-violet-50 via-white to-indigo-50 border border-violet-100 p-5 sm:p-7">
        <div class="absolute -right-10 -top-16 w-52 h-52 bg-violet-200/30 rounded-full blur-3xl"></div>
        <div class="absolute right-32 -bottom-20 w-44 h-44 bg-indigo-200/30 rounded-full blur-3xl"></div>

        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
            <div>
                <p class="text-sm font-bold text-violet-600">
                    {{ now()->translatedFormat('l d F Y') }}
                </p>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#24213D] mt-2">
                    {{ $salutation }}, {{ $nomUtilisateur }} !
                </h1>
            </div>

            <a href="{{ route('pharmacie.ventes.create') }}"
            class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white text-sm font-bold shadow-lg shadow-emerald-200 transition duration-300 hover:-translate-y-0.5">
                <i data-lucide="plus-circle" class="w-5 h-5"></i>
                Nouvelle vente
            </a>
        </div>
    </section>


    {{-- STATISTIQUES --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

        {{-- CHIFFRE D'AFFAIRES --}}
        <div class="group relative overflow-hidden bg-gradient-to-br from-violet-50 to-white rounded-2xl p-5 border border-violet-100 shadow-sm hover:shadow-lg hover:shadow-violet-100 transition duration-300">
            <div class="absolute -right-8 -top-8 w-28 h-28 rounded-full bg-violet-100/70 group-hover:scale-125 transition duration-500"></div>

            <div class="relative">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-xl bg-violet-600 flex items-center justify-center shadow-lg shadow-violet-200">
                        <i data-lucide="wallet" class="w-5 h-5 text-white"></i>
                    </div>

                    <span class="px-3 py-1 rounded-full bg-violet-100 text-violet-700 text-[10px] font-extrabold uppercase tracking-wider">
                        Aujourd'hui
                    </span>
                </div>

                <p class="text-sm font-medium text-gray-500 mt-3">
                    Chiffre d'affaires
                </p>

                <h3 class="text-xl font-extrabold text-[#24213D] mt-1">
                    {{ $formatFCFA($caAujourdhui) }}
                </h3>

                <p class="text-xs text-violet-600 font-medium mt-2">
                    Revenus de la journée
                </p>
            </div>
        </div>


        {{-- VENTES --}}
        <div class="group relative overflow-hidden bg-gradient-to-br from-blue-50 to-white rounded-2xl p-5 border border-blue-100 shadow-sm hover:shadow-lg hover:shadow-blue-100 transition duration-300">
            <div class="absolute -right-8 -top-8 w-28 h-28 rounded-full bg-blue-100/70 group-hover:scale-125 transition duration-500"></div>

            <div class="relative">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-xl bg-blue-600 flex items-center justify-center shadow-lg shadow-blue-200">
                        <i data-lucide="shopping-cart" class="w-5 h-5 text-white"></i>
                    </div>

                    <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-[10px] font-extrabold uppercase tracking-wider">
                        Aujourd'hui
                    </span>
                </div>

                <p class="text-sm font-medium text-gray-500 mt-3">
                    Nombre de ventes
                </p>

                <h3 class="text-2xl font-extrabold text-[#24213D] mt-1">
                    {{ number_format($nbVentesAujourdhui, 0, ',', ' ') }}
                </h3>

                <p class="text-xs text-blue-600 font-medium mt-2">
                    Transactions réalisées
                </p>
            </div>
        </div>


        {{-- MÉDICAMENTS --}}
        <div class="group relative overflow-hidden bg-gradient-to-br from-emerald-50 to-white rounded-2xl p-5 border border-emerald-100 shadow-sm hover:shadow-lg hover:shadow-emerald-100 transition duration-300">
            <div class="absolute -right-8 -top-8 w-28 h-28 rounded-full bg-emerald-100/70 group-hover:scale-125 transition duration-500"></div>

            <div class="relative">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-xl bg-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-200">
                        <i data-lucide="pill" class="w-5 h-5 text-white"></i>
                    </div>

                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-extrabold uppercase tracking-wider">
                        Catalogue
                    </span>
                </div>

                <p class="text-sm font-medium text-gray-500 mt-3">
                    Médicaments enregistrés
                </p>

                <h3 class="text-2xl font-extrabold text-[#24213D] mt-1">
                    {{ number_format($nbMedicaments, 0, ',', ' ') }}
                </h3>

                <p class="text-xs text-emerald-600 font-medium mt-2">
                    Références disponibles
                </p>
            </div>
        </div>


        {{-- VALEUR DU STOCK --}}
        <div class="group relative overflow-hidden bg-gradient-to-br from-amber-50 to-white rounded-2xl p-5 border border-amber-100 shadow-sm hover:shadow-lg hover:shadow-amber-100 transition duration-300">
            <div class="absolute -right-8 -top-8 w-28 h-28 rounded-full bg-amber-100/70 group-hover:scale-125 transition duration-500"></div>

            <div class="relative">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-xl bg-amber-500 flex items-center justify-center shadow-lg shadow-amber-200">
                        <i data-lucide="package" class="w-5 h-5 text-white"></i>
                    </div>

                    <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-[10px] font-extrabold uppercase tracking-wider">
                        Inventaire
                    </span>
                </div>

                <p class="text-sm font-medium text-gray-500 mt-3">
                    Valeur du stock
                </p>

                <h3 class="text-xl font-extrabold text-[#24213D] mt-1">
                    {{ $formatFCFA($valeurStock) }}
                </h3>

                <p class="text-xs text-amber-600 font-medium mt-2">
                    Calculée au prix d'achat
                </p>
            </div>
        </div>


        {{-- QUANTITÉ EN STOCK --}}
        <div class="group relative overflow-hidden bg-gradient-to-br from-indigo-50 to-white rounded-2xl p-5 border border-indigo-100 shadow-sm hover:shadow-lg hover:shadow-indigo-100 transition duration-300">
            <div class="absolute -right-8 -top-8 w-28 h-28 rounded-full bg-indigo-100/70 group-hover:scale-125 transition duration-500"></div>

            <div class="relative">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-xl bg-indigo-600 flex items-center justify-center shadow-lg shadow-indigo-200">
                        <i data-lucide="boxes" class="w-5 h-5 text-white"></i>
                    </div>

                    <span class="px-3 py-1 rounded-full bg-indigo-100 text-indigo-700 text-[10px] font-extrabold uppercase tracking-wider">
                        Quantité
                    </span>
                </div>

                <p class="text-sm font-medium text-gray-500 mt-3">
                    Unités en stock
                </p>

                <h3 class="text-2xl font-extrabold text-[#24213D] mt-1">
                    {{ number_format($quantiteTotaleStock, 0, ',', ' ') }}
                </h3>

                <p class="text-xs text-indigo-600 font-medium mt-2">
                    Quantité totale disponible
                </p>
            </div>
        </div>


        {{-- ALERTES --}}
        <div class="group relative overflow-hidden bg-gradient-to-br from-rose-50 to-white rounded-2xl p-5 border border-rose-100 shadow-sm hover:shadow-lg hover:shadow-rose-100 transition duration-300">
            <div class="absolute -right-8 -top-8 w-28 h-28 rounded-full bg-rose-100/70 group-hover:scale-125 transition duration-500"></div>

            <div class="relative">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-xl bg-rose-600 flex items-center justify-center shadow-lg shadow-rose-200">
                        <i data-lucide="alert-triangle" class="w-5 h-5 text-white"></i>
                    </div>

                    <span class="px-3 py-1 rounded-full bg-rose-100 text-rose-700 text-[10px] font-extrabold uppercase tracking-wider">
                        Attention
                    </span>
                </div>

                <p class="text-sm font-medium text-gray-500 mt-3">
                    Alertes de stock
                </p>

                <h3 class="text-2xl font-extrabold {{ $nbAlertesStock > 0 ? 'text-rose-600' : 'text-emerald-600' }} mt-1">
                    {{ number_format($nbAlertesStock, 0, ',', ' ') }}
                </h3>

                <p class="text-xs text-rose-600 font-medium mt-2">
                    Médicaments sous le seuil d'alerte
                </p>
            </div>
        </div>

    </section>


    {{-- GRAPHIQUES --}}
    <section class="grid grid-cols-1 xl:grid-cols-3 gap-5">

        {{-- REVENUS --}}
        <div class="xl:col-span-2 bg-white rounded-2xl p-5 sm:p-6 border border-gray-100 shadow-sm hover:shadow-md transition duration-300">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                <div>
                    <h2 class="font-extrabold text-[#24213D]">
                        Évolution des revenus
                    </h2>

                    <p class="text-xs text-gray-400 mt-1">
                        Chiffre d'affaires des 7 derniers jours
                    </p>
                </div>

                <div class="inline-flex w-fit px-3 py-2 rounded-lg bg-violet-50 text-violet-700 text-xs font-bold">
                    <i data-lucide="calendar-days" class="w-4 h-4 mr-2"></i>
                    7 derniers jours
                </div>
            </div>

            <div class="h-72">
                <canvas id="revenusChart"></canvas>
            </div>

        </div>


        {{-- MODES DE PAIEMENT --}}
        <div class="bg-white rounded-2xl p-5 sm:p-6 border border-gray-100 shadow-sm hover:shadow-md transition duration-300">

            <div>
                <h2 class="font-extrabold text-[#24213D]">
                    Modes de paiement
                </h2>

                <p class="text-xs text-gray-400 mt-1">
                    Répartition des revenus sur 30 jours
                </p>
            </div>

            <div class="h-64 mt-5">
                <canvas id="paiementsChart"></canvas>
            </div>

        </div>

    </section>


    {{-- PRODUITS LES PLUS VENDUS ET ALERTES --}}
    <section class="grid grid-cols-1 xl:grid-cols-2 gap-5">

        {{-- PRODUITS LES PLUS VENDUS --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="p-5 border-b border-gray-100 flex items-center justify-between bg-gradient-to-r from-violet-50/70 to-white">
                <div>
                    <h2 class="font-extrabold text-[#24213D]">
                        Produits les plus vendus
                    </h2>

                    <p class="text-xs text-gray-400 mt-1">
                        Classement par quantité vendue
                    </p>
                </div>

                <div class="w-10 h-10 rounded-xl bg-violet-100 flex items-center justify-center">
                    <i data-lucide="trending-up" class="w-5 h-5 text-violet-600"></i>
                </div>
            </div>

            @forelse($produitsPlusVendus as $index => $produit)

                <div class="px-5 py-4 flex items-center gap-3 {{ !$loop->last ? 'border-b border-gray-50' : '' }} hover:bg-violet-50/40 transition">

                    <div class="w-9 h-9 rounded-xl bg-violet-100 text-violet-700 flex items-center justify-center font-extrabold text-sm shrink-0">
                        {{ $index + 1 }}
                    </div>

                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-gray-800 truncate">
                            {{ $produit->medicament?->nom ?? 'Médicament supprimé' }}
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                            {{ $produit->medicament?->dosage ?? 'Dosage non renseigné' }}
                        </p>
                    </div>

                    <div class="text-right shrink-0">
                        <p class="text-sm font-extrabold text-violet-700">
                            {{ number_format($produit->quantite_vendue, 0, ',', ' ') }}
                        </p>

                        <p class="text-[10px] text-gray-400">
                            Unités vendues
                        </p>
                    </div>

                </div>

            @empty

                <div class="p-8 text-center">
                    <i data-lucide="package-open" class="w-10 h-10 mx-auto text-gray-300"></i>

                    <p class="text-sm text-gray-500 mt-3">
                        Aucune vente enregistrée pour le moment.
                    </p>
                </div>

            @endforelse

        </div>


        {{-- ALERTES DE STOCK --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="p-5 border-b border-gray-100 flex items-center justify-between bg-gradient-to-r from-rose-50/70 to-white">
                <div>
                    <h2 class="font-extrabold text-[#24213D]">
                        Alertes de stock
                    </h2>

                    <p class="text-xs text-gray-400 mt-1">
                        Médicaments nécessitant un réapprovisionnement
                    </p>
                </div>

                <span class="px-3 py-1.5 rounded-lg bg-rose-100 text-rose-700 text-xs font-extrabold">
                    {{ $nbAlertesStock }} alerte(s)
                </span>
            </div>

            @forelse($alertesStock->take(5) as $medicament)

                <div class="px-5 py-4 flex items-center gap-3 {{ !$loop->last ? 'border-b border-gray-50' : '' }} hover:bg-rose-50/40 transition">

                    <div class="w-10 h-10 rounded-xl bg-rose-100 flex items-center justify-center shrink-0">
                        <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600"></i>
                    </div>

                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-gray-800 truncate">
                            {{ $medicament->nom }}
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                            Dosage : {{ $medicament->dosage ?? '—' }}
                        </p>
                    </div>

                    <div class="text-right shrink-0">
                        <p class="text-sm font-extrabold text-rose-600">
                            {{ $medicament->quantite_stock }}
                        </p>

                        <p class="text-[10px] text-gray-400">
                            Seuil : {{ $medicament->seuil_alerte }}
                        </p>
                    </div>

                </div>

            @empty

                <div class="p-8 text-center">
                    <i data-lucide="check-circle" class="w-10 h-10 mx-auto text-emerald-500"></i>

                    <p class="text-sm font-semibold text-emerald-700 mt-3">
                        Aucun médicament en alerte.
                    </p>

                    <p class="text-xs text-gray-400 mt-1">
                        Votre stock est à jour.
                    </p>
                </div>

            @endforelse

        </div>

    </section>


    {{-- DERNIÈRES TRANSACTIONS --}}
    <section class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-5 sm:p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-gradient-to-r from-violet-50/50 to-white">

            <div>
                <h2 class="font-extrabold text-[#24213D]">
                    Dernières transactions
                </h2>

                <p class="text-xs text-gray-400 mt-1">
                    Les 10 dernières ventes enregistrées
                </p>
            </div>

            <a href="{{ route('pharmacie.ventes.index') }}"
               class="text-xs font-bold text-violet-600 hover:text-emerald-700 inline-flex items-center gap-1 transition">
                Voir toutes les ventes
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full text-left min-w-[750px]">

                <thead class="bg-gray-50/80">
                    <tr class="text-[10px] uppercase tracking-wider text-gray-400">
                        <th class="px-5 py-4 font-extrabold">Référence</th>
                        <th class="px-5 py-4 font-extrabold">Médicament</th>
                        <th class="px-5 py-4 font-extrabold">Quantité</th>
                        <th class="px-5 py-4 font-extrabold">Montant</th>
                        <th class="px-5 py-4 font-extrabold">Paiement</th>
                        <th class="px-5 py-4 font-extrabold">Date</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-50">

                    @forelse($dernieresVentes as $vente)

                        <tr class="hover:bg-violet-50/40 transition">

                            <td class="px-5 py-4">
                                <span class="text-xs font-extrabold text-violet-700">
                                    {{ $vente->code_vente }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <p class="text-sm font-semibold text-gray-800">
                                    {{ $vente->medicament?->nom ?? 'Médicament supprimé' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <span class="text-sm text-gray-600">
                                    {{ $vente->quantite }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <span class="text-sm font-extrabold text-[#24213D]">
                                    {{ $formatFCFA($vente->montant_total_fcfa) }}
                                </span>
                            </td>

                            <td class="px-5 py-4">

                                @php
                                    $paiement = [
                                        'especes' => 'Espèces',
                                        'wave' => 'Wave',
                                        'orange_money' => 'Orange Money',
                                        'carte' => 'Carte',
                                    ][$vente->mode_paiement] ?? ucfirst(str_replace('_', ' ', $vente->mode_paiement));
                                @endphp

                                <span class="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-[10px] font-bold">
                                    {{ $paiement }}
                                </span>

                            </td>

                            <td class="px-5 py-4">
                                <span class="text-xs text-gray-500">
                                    {{ $vente->created_at->format('d/m/Y à H:i') }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <i data-lucide="receipt" class="w-10 h-10 mx-auto text-gray-300"></i>

                                <p class="text-sm text-gray-500 mt-3">
                                    Aucune transaction enregistrée.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>


    {{-- RÉCAPITULATIF DES 30 JOURS --}}
    <section class="relative overflow-hidden bg-gradient-to-r from-violet-700 via-violet-600 to-indigo-700 rounded-2xl p-6 sm:p-8 text-white shadow-lg shadow-violet-200">

        <div class="absolute -right-16 -top-20 w-64 h-64 rounded-full bg-white/10"></div>
        <div class="absolute right-40 -bottom-28 w-56 h-56 rounded-full bg-indigo-400/20 blur-2xl"></div>

        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">

            <div>
                <p class="text-sm text-violet-100 font-medium">
                    Performance des 30 derniers jours
                </p>

                <h2 class="text-2xl sm:text-3xl font-extrabold mt-2">
                    {{ $formatFCFA($ca30DerniersJours) }}
                </h2>

                <p class="text-xs text-violet-100 mt-2">
                    Chiffre d'affaires cumulé
                </p>
            </div>

            <div class="sm:text-right">

                <div class="inline-flex items-center gap-3 px-5 py-3 rounded-xl bg-white/15 border border-white/20 backdrop-blur-sm">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>

                    <span class="text-xl font-extrabold">
                        {{ number_format($nbVentes30DerniersJours, 0, ',', ' ') }}
                    </span>
                </div>

                <p class="text-xs text-violet-100 mt-2">
                    Ventes réalisées
                </p>

            </div>

        </div>

    </section>

</div>

@endsection


@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script type="application/json" id="revenus-data">
{!! json_encode($revenus7Jours, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
</script>

<script type="application/json" id="paiements-data">
{!! json_encode($revenusParPaiement, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const revenus = JSON.parse(document.getElementById('revenus-data').textContent);
    const paiements = JSON.parse(document.getElementById('paiements-data').textContent);

    // GRAPHIQUE DES REVENUS
    const revenusCanvas = document.getElementById('revenusChart');

    if (revenusCanvas && typeof Chart !== 'undefined') {

        new Chart(revenusCanvas, {
            type: 'line',

            data: {
                labels: revenus.labels ?? [],

                datasets: [{
                    label: "Chiffre d'affaires",
                    data: revenus.data ?? [],

                    borderColor: '#7554F6',
                    backgroundColor: 'rgba(117, 84, 246, 0.12)',

                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,

                    pointRadius: 4,
                    pointHoverRadius: 7,

                    pointBackgroundColor: '#7554F6',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                interaction: {
                    intersect: false,
                    mode: 'index'
                },

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        backgroundColor: '#24213D',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        padding: 12,
                        cornerRadius: 10,

                        callbacks: {
                            label: function (context) {
                                return new Intl.NumberFormat('fr-FR').format(context.raw) + ' FCFA';
                            }
                        }
                    }
                },

                scales: {
                    x: {
                        grid: {
                            display: false
                        },

                        ticks: {
                            color: '#9CA3AF',
                            font: {
                                size: 11
                            }
                        }
                    },

                    y: {
                        beginAtZero: true,

                        grid: {
                            color: '#F1F2F6',
                            drawBorder: false
                        },

                        ticks: {
                            color: '#9CA3AF',

                            callback: function (value) {
                                return new Intl.NumberFormat('fr-FR', {
                                    notation: 'compact'
                                }).format(value);
                            }
                        }
                    }
                }
            }
        });
    }


    // GRAPHIQUE DES MODES DE PAIEMENT
    const paiementsCanvas = document.getElementById('paiementsChart');

    if (paiementsCanvas && typeof Chart !== 'undefined') {

        new Chart(paiementsCanvas, {
            type: 'doughnut',

            data: {
                labels: paiements.labels ?? [],

                datasets: [{
                    data: paiements.data ?? [],

                    backgroundColor: [
                        '#7554F6',
                        '#16A36A',
                        '#F59E0B',
                        '#3B82F6',
                        '#EC4899'
                    ],

                    borderColor: '#ffffff',
                    borderWidth: 4,
                    hoverOffset: 8
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                cutout: '68%',

                plugins: {
                    legend: {
                        position: 'bottom',

                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 18,

                            color: '#6B7280',

                            font: {
                                size: 11,
                                weight: '600'
                            }
                        }
                    },

                    tooltip: {
                        backgroundColor: '#24213D',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        padding: 12,
                        cornerRadius: 10,

                        callbacks: {
                            label: function (context) {
                                return context.label + ' : ' +
                                    new Intl.NumberFormat('fr-FR').format(context.raw) +
                                    ' FCFA';
                            }
                        }
                    }
                }
            }
        });
    }

});
</script>

@endpush
