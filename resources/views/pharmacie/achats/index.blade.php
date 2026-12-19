@extends('layouts.app')

@section('title', 'Gestion des approvisionnements')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    <!-- EN-TÊTE -->
{{-- EN-TÊTE DE LA PAGE --}}
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-8">

    {{-- TITRE ET DESCRIPTION --}}
    <div class="min-w-0">

       

        {{-- TITRE --}}
        <div class="flex items-center gap-3">

            <div class="hidden sm:flex w-12 h-12 rounded-2xl bg-violet-100 items-center justify-center shrink-0">
                <i data-lucide="package-plus" class="w-6 h-6 text-violet-600"></i>
            </div>

            <div class="min-w-0">

                <h1 class="text-2xl md:text-3xl font-extrabold text-[#24213D] tracking-tight">
                    Gestion des achats
                </h1>

                <p class="text-sm text-black mt-1.5 leading-relaxed font-bold">
                    Suivez vos approvisionnements, fournisseurs et entrées de stock.
                </p>

            </div>

        </div>

    </div>


    {{-- BOUTON NOUVEL APPROVISIONNEMENT --}}
    <div class="flex flex-wrap shrink-0 gap-2">

        <x-pdf-export-button :href="route('pharmacie.exports.purchases', request()->query())" />

        <a href="{{ route('pharmacie.achats.create') }}"
            class="group inline-flex w-full sm:w-auto items-center justify-center gap-2.5 px-5 py-3.5 bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white text-sm font-bold rounded-xl shadow-lg shadow-emerald-200/70 hover:shadow-emerald-300/70 hover:-translate-y-0.5 transition-all duration-200">

            <i data-lucide="plus-circle" class="w-5 h-5 transition-transform duration-200 group-hover:rotate-90"></i>

            Nouvel approvisionnement

        </a>

    </div>

</div>

    <x-period-filter :action="route('pharmacie.achats.index')" />

    <!-- BANDEAU INFORMATION -->
    <div class="bg-[#0B281E] rounded-2xl p-5 md:p-6 text-white relative overflow-hidden">

        <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/5 rounded-full"></div>

        <div class="relative flex items-center gap-4">

            <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center shrink-0">
                <i data-lucide="package-plus" class="w-6 h-6 text-emerald-300"></i>
            </div>

            <div>
                <h2 class="font-extrabold text-lg">
                    Suivi des entrées de stock
                </h2>

                <p class="text-sm text-emerald-100/80 mt-1">
                    Consultez les achats effectués auprès de vos fournisseurs et gardez une trace de vos dépenses d'approvisionnement.
                </p>
            </div>

        </div>

    </div>


    <!-- TABLEAU DES ACHATS -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        <!-- EN-TÊTE DU TABLEAU -->
        <div class="px-5 py-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

            <div class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                </div>

                <div>
                    <h2 class="font-extrabold text-gray-900">
                        Historique des approvisionnements
                    </h2>

                    <p class="text-xs text-gray-500 mt-1">
                        Liste des achats enregistrés.
                    </p>
                </div>

            </div>

            <span class="inline-flex items-center gap-2 px-3 py-2 bg-gray-50 border border-gray-100 rounded-lg text-xs font-semibold text-gray-600">

                <i data-lucide="database" class="w-4 h-4 text-gray-400"></i>

                {{ $achats->total() }} achat(s)

            </span>

        </div>


        <!-- TABLEAU -->
        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-gray-50 text-gray-500 uppercase text-[10px] font-bold tracking-wider border-b border-gray-100">

                    <tr>
                        <th class="px-5 py-4 whitespace-nowrap">Date</th>
                        <th class="px-5 py-4 whitespace-nowrap">Fournisseur</th>
                        <th class="px-5 py-4 min-w-[180px]">Médicament</th>
                        <th class="px-5 py-4 whitespace-nowrap">Quantité</th>
                        <th class="px-5 py-4 whitespace-nowrap">Prix unitaire</th>
                        <th class="px-5 py-4 whitespace-nowrap text-right">Montant total</th>
                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100">

                    @forelse ($achats as $achat)

                        <tr class="hover:bg-gray-50/70 transition">

                            <!-- DATE -->
                            <td class="px-5 py-4 whitespace-nowrap">

                                <div class="flex items-center gap-2">

                                    <div class="w-9 h-9 rounded-lg bg-gray-100 text-gray-500 flex items-center justify-center shrink-0">
                                        <i data-lucide="calendar-days" class="w-4 h-4"></i>
                                    </div>

                                    <div>
                                        <p class="text-xs font-bold text-gray-800">
                                            {{ $achat->created_at->format('d/m/Y') }}
                                        </p>

                                        <p class="text-[11px] text-gray-400 mt-1">
                                            {{ $achat->created_at->format('H:i') }}
                                        </p>
                                    </div>

                                </div>

                            </td>


                            <!-- FOURNISSEUR -->
                            <td class="px-5 py-4">

                                <div class="flex items-center gap-2">

                                    <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                                        <i data-lucide="truck" class="w-4 h-4"></i>
                                    </div>

                                    <span class="text-sm font-bold text-gray-800">
                                        {{ $achat->fournisseur }}
                                    </span>

                                </div>

                            </td>


                            <!-- MÉDICAMENT -->
                            <td class="px-5 py-4">

                                <div class="flex items-center gap-2">

                                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                        <i data-lucide="pill" class="w-4 h-4"></i>
                                    </div>

                                    <span class="text-sm font-bold text-gray-900">
                                        {{ $achat->medicament->nom ?? '-' }}
                                    </span>

                                </div>

                            </td>


                            <!-- QUANTITÉ -->
                            <td class="px-5 py-4 whitespace-nowrap">

                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 text-emerald-700 border border-emerald-100 rounded-lg text-xs font-extrabold">

                                    <i data-lucide="package-plus" class="w-3.5 h-3.5"></i>

                                    +{{ $achat->quantite }} u.

                                </span>

                            </td>


                            <!-- PRIX UNITAIRE -->
                            <td class="px-5 py-4 whitespace-nowrap">

                                <p class="text-sm font-semibold text-gray-700">
                                    {{ number_format($achat->prix_achat_unitaire_fcfa, 0, ',', ' ') }}
                                    <span class="text-[10px] text-gray-400">FCFA</span>
                                </p>

                            </td>


                            <!-- TOTAL -->
                            <td class="px-5 py-4 whitespace-nowrap text-right">

                                <p class="text-sm font-extrabold text-gray-900">
                                    {{ number_format($achat->montant_total_fcfa, 0, ',', ' ') }}
                                </p>

                                <p class="text-[10px] font-semibold text-gray-400">
                                    FCFA
                                </p>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="px-5 py-16 text-center">

                                <div class="flex flex-col items-center">

                                    <div class="w-16 h-16 rounded-2xl bg-gray-100 text-gray-400 flex items-center justify-center mb-4">
                                        <i data-lucide="package-open" class="w-8 h-8"></i>
                                    </div>

                                    <h3 class="text-sm font-extrabold text-gray-800">
                                        Aucun approvisionnement enregistré
                                    </h3>

                                    <p class="text-xs text-gray-400 mt-2 max-w-sm">
                                        Vos achats auprès des fournisseurs apparaîtront ici après leur enregistrement.
                                    </p>

                                    <a href="{{ route('pharmacie.achats.create') }}"
                                       class="inline-flex items-center gap-2 mt-5 px-4 py-2.5 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 rounded-xl text-xs font-bold transition">

                                        <i data-lucide="plus" class="w-4 h-4"></i>
                                        Enregistrer un premier achat

                                    </a>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <!-- PAGINATION -->
        @if ($achats->hasPages())

            <div class="px-5 py-4 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                <p class="text-xs text-gray-400">
                    Affichage de
                    <span class="font-bold text-gray-700">{{ $achats->firstItem() ?? 0 }}</span>
                    à
                    <span class="font-bold text-gray-700">{{ $achats->lastItem() ?? 0 }}</span>
                    sur
                    <span class="font-bold text-gray-700">{{ $achats->total() }}</span>
                    achat(s).
                </p>

                <div>
                    {{ $achats->links() }}
                </div>

            </div>

        @endif

    </div>

</div>

@endsection
