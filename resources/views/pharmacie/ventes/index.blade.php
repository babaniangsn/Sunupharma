@extends('layouts.app')

@section('title', 'Historique des ventes')

@section('content')

<div class="space-y-7">

    <!-- EN-TÊTE -->
{{-- EN-TÊTE DE LA PAGE --}}
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-8">

    {{-- TITRE ET DESCRIPTION --}}
    <div class="min-w-0">

        {{-- TITRE --}}
        <div class="flex items-center gap-3">

            <div class="hidden sm:flex w-12 h-12 rounded-2xl bg-violet-100 items-center justify-center shrink-0">
                <i data-lucide="receipt-text" class="w-6 h-6 text-violet-600"></i>
            </div>

            <div class="min-w-0">
                <h1 class="text-2xl md:text-3xl font-extrabold text-[#24213D] tracking-tight">
                    Historique des ventes
                </h1>

                <p class="text-sm text-black mt-1.5 leading-relaxed font-bold">
                    Consultez et suivez l'ensemble des opérations de caisse de votre pharmacie.
                </p>
            </div>

        </div>

    </div>


    {{-- BOUTON NOUVELLE VENTE --}}
    <div class="flex flex-wrap shrink-0 gap-2">

        <x-pdf-export-button :href="route('pharmacie.exports.sales', request()->query())" />

        <a href="{{ route('pharmacie.ventes.create') }}"
            class="group inline-flex w-full sm:w-auto items-center justify-center gap-2.5 px-5 py-3.5 bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white text-sm font-bold rounded-xl shadow-lg shadow-emerald-200/70 hover:shadow-emerald-300/70 hover:-translate-y-0.5 transition-all duration-200">

            <i data-lucide="plus-circle" class="w-5 h-5 transition-transform duration-200 group-hover:rotate-90"></i>

            Nouvelle vente

        </a>

    </div>

</div>



    <x-period-filter :action="route('pharmacie.ventes.index')" />

    <!-- CARTE INFORMATIVE -->
    <div class="bg-gradient-to-r from-[#0B281E] to-[#16834B] rounded-2xl p-6 md:p-7 text-white relative overflow-hidden">

        <div class="absolute -right-10 -top-16 w-48 h-48 bg-white/10 rounded-full blur-2xl"></div>

        <div class="relative flex flex-col sm:flex-row sm:items-center gap-5">

            <div class="w-14 h-14 rounded-2xl bg-white/15 flex items-center justify-center shrink-0">
                <i data-lucide="receipt-text" class="w-7 h-7"></i>
            </div>

            <div>
                <h2 class="text-lg font-extrabold">
                    Journal des encaissements
                </h2>

                <p class="text-sm text-emerald-50 mt-1 leading-relaxed">
                    Retrouvez les références, les médicaments vendus, les quantités,
                    les montants et les modes de paiement de vos opérations.
                </p>
            </div>

        </div>

    </div>


    <!-- TABLEAU DES VENTES -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        <!-- EN-TÊTE DU TABLEAU -->
        <div class="px-5 py-5 md:px-6 border-b border-gray-100">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                <div class="flex items-center gap-3">

                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i data-lucide="list-checks" class="w-5 h-5"></i>
                    </div>

                    <div>
                        <h2 class="font-extrabold text-gray-900">
                            Toutes les ventes
                        </h2>

                        <p class="text-xs text-gray-500 mt-1">
                            Historique des transactions enregistrées.
                        </p>
                    </div>

                </div>

                <div class="inline-flex items-center gap-2 px-3 py-2 bg-gray-50 border border-gray-100 rounded-lg text-xs font-semibold text-gray-600">
                    <i data-lucide="database" class="w-4 h-4 text-emerald-600"></i>
                    {{ $ventes->total() }} vente(s)
                </div>

            </div>

        </div>


        <!-- TABLEAU -->
        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-gray-50 text-gray-500 uppercase text-[10px] font-bold tracking-wider">

                    <tr>
                        <th class="px-5 py-4">Référence</th>
                        <th class="px-5 py-4">Date & heure</th>
                        <th class="px-5 py-4">Médicament</th>
                        <th class="px-5 py-4">Quantité</th>
                        <th class="px-5 py-4">Prix unitaire</th>
                        <th class="px-5 py-4">Total vente</th>
                        <th class="px-5 py-4">Paiement</th>
                        <th class="px-5 py-4">Reçu</th>
                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100">

                    @forelse ($ventes as $vente)

                        <tr class="hover:bg-emerald-50/30 transition duration-200">

                            <!-- REFERENCE -->
                            <td class="px-5 py-4">

                                <span class="inline-flex items-center gap-2 px-2.5 py-1.5 bg-gray-100 rounded-lg text-xs font-bold font-mono text-gray-700">
                                    <i data-lucide="hash" class="w-3.5 h-3.5 text-gray-400"></i>
                                    {{ $vente->code_vente }}
                                </span>

                            </td>


                            <!-- DATE -->
                            <td class="px-5 py-4">

                                <div class="flex flex-col gap-1">

                                    <span class="text-xs font-bold text-gray-700 whitespace-nowrap">
                                        {{ $vente->created_at->format('d/m/Y') }}
                                    </span>

                                    <span class="inline-flex items-center gap-1 text-[11px] text-gray-400">
                                        <i data-lucide="clock" class="w-3 h-3"></i>
                                        {{ $vente->created_at->format('H:i') }}
                                    </span>

                                </div>

                            </td>


                            <!-- MEDICAMENT -->
                            <td class="px-5 py-4">

                                <div class="flex items-center gap-2.5">

                                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                        <i data-lucide="pill" class="w-4 h-4"></i>
                                    </div>

                                    <span class="text-sm font-semibold text-gray-800">
                                        {{ $vente->medicament->nom ?? '-' }}
                                    </span>

                                </div>

                            </td>


                            <!-- QUANTITE -->
                            <td class="px-5 py-4">

                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1.5 bg-blue-50 text-blue-700 rounded-lg text-xs font-bold">
                                    <i data-lucide="package" class="w-3.5 h-3.5"></i>
                                    {{ $vente->quantite }} u.
                                </span>

                            </td>


                            <!-- PRIX UNITAIRE -->
                            <td class="px-5 py-4">

                                <span class="text-xs font-semibold text-gray-600 whitespace-nowrap">
                                    {{ number_format($vente->prix_unitaire_fcfa, 0, ',', ' ') }} FCFA
                                </span>

                            </td>


                            <!-- TOTAL -->
                            <td class="px-5 py-4">

                                <span class="text-sm font-extrabold text-[#16834B] whitespace-nowrap">
                                    {{ number_format($vente->montant_total_fcfa, 0, ',', ' ') }} FCFA
                                </span>

                            </td>


                            <!-- PAIEMENT -->
                            <td class="px-5 py-4">

                                @php
                                    $modePaiement = strtolower($vente->mode_paiement ?? '');
                                    $paiementEspeces = in_array($modePaiement, ['especes', 'espèces', 'cash']);
                                @endphp

                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-full text-[10px] font-extrabold uppercase
                                    {{ $paiementEspeces ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-700' }}">

                                    <i data-lucide="{{ $paiementEspeces ? 'banknote' : 'credit-card' }}" class="w-3.5 h-3.5"></i>

                                    {{ $vente->mode_paiement }}

                                </span>

                            </td>

                            <td class="px-5 py-4">
                                <a href="{{ route('pharmacie.ventes.receipt.pdf', $vente) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 px-3 py-2 text-xs font-bold text-emerald-700 hover:bg-emerald-100">
                                    <i data-lucide="file-down" class="h-3.5 w-3.5"></i>PDF
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8" class="px-6 py-16 text-center">

                                <div class="flex flex-col items-center">

                                    <div class="w-16 h-16 rounded-2xl bg-gray-100 text-gray-400 flex items-center justify-center mb-5">
                                        <i data-lucide="receipt" class="w-8 h-8"></i>
                                    </div>

                                    <h3 class="text-base font-extrabold text-gray-800">
                                        Aucune vente enregistrée
                                    </h3>

                                    <p class="text-sm text-gray-400 mt-2 max-w-sm">
                                        Les opérations de caisse apparaîtront ici dès que vous aurez enregistré votre première vente.
                                    </p>

                                    <a href="{{ route('pharmacie.ventes.create') }}"
                                       class="inline-flex items-center gap-2 mt-6 px-5 py-3 bg-[#16834B] hover:bg-emerald-700 text-white rounded-xl text-sm font-bold transition">

                                        <i data-lucide="plus" class="w-4 h-4"></i>
                                        Enregistrer une vente

                                    </a>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <!-- PAGINATION -->
        <div class="px-5 py-5 md:px-6 border-t border-gray-100 bg-gray-50/50">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                <p class="text-xs text-gray-500">
                    Affichage de
                    <span class="font-bold text-gray-800">{{ $ventes->firstItem() ?? 0 }}</span>
                    à
                    <span class="font-bold text-gray-800">{{ $ventes->lastItem() ?? 0 }}</span>
                    sur
                    <span class="font-bold text-gray-800">{{ $ventes->total() }}</span>
                    vente(s).
                </p>

                <div>
                    {{ $ventes->links() }}
                </div>

            </div>

        </div>

    </div>

</div>


<!-- INITIALISATION DES ICÔNES -->
<script>
    if (window.lucide) {
        lucide.createIcons();
    }
</script>

@endsection
