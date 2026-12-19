@extends('layouts.app')

@section('title', 'Catalogue des médicaments')

@section('content')

<div class="space-y-6">

    <!-- EN-TÊTE -->
{{-- EN-TÊTE DE LA PAGE --}}
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-8">

    {{-- TITRE ET DESCRIPTION --}}
    <div class="min-w-0">


        {{-- TITRE --}}
        <div class="flex items-center gap-3">

            <div class="hidden sm:flex w-12 h-12 rounded-2xl bg-violet-100 items-center justify-center shrink-0">
                <i data-lucide="pill" class="w-6 h-6 text-violet-600"></i>
            </div>

            <div class="min-w-0">

                <h1 class="text-2xl md:text-3xl font-extrabold text-[#24213D] tracking-tight">
                    Catalogue des médicaments
                </h1>

                <p class="text-sm text-black mt-1.5 leading-relaxed font-bold">
                    Gérez vos produits, consultez les prix et surveillez les niveaux de stock.
                </p>

            </div>

        </div>

    </div>


    {{-- BOUTON NOUVEAU MÉDICAMENT --}}
    <div class="flex flex-wrap shrink-0 gap-2">

        <x-pdf-export-button :href="route('pharmacie.exports.stock', request()->query())" label="Exporter l’inventaire" />

        <a href="{{ route('pharmacie.medicaments.create') }}"
            class="group inline-flex w-full sm:w-auto items-center justify-center gap-2.5 px-5 py-3.5 bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white text-sm font-bold rounded-xl shadow-lg shadow-emerald-200/70 hover:shadow-emerald-300/70 hover:-translate-y-0.5 transition-all duration-200">

            <i data-lucide="plus-circle" class="w-5 h-5 transition-transform duration-200 group-hover:rotate-90"></i>

            Nouveau médicament

        </a>

    </div>

</div>



    <x-period-filter :action="route('pharmacie.medicaments.index')" />

    <!-- INDICATEURS -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">
                        Produits affichés
                    </p>
                    <p class="text-2xl font-extrabold text-gray-900 mt-2">
                        {{ $medicaments->total() }}
                    </p>
                </div>

                <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i data-lucide="pill" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-3">Résultats du catalogue</p>
        </div>


        <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">
                        Page actuelle
                    </p>
                    <p class="text-2xl font-extrabold text-gray-900 mt-2">
                        {{ $medicaments->count() }}
                    </p>
                </div>

                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="package-check" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-3">Médicaments sur cette page</p>
        </div>


        <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">
                        Recherche
                    </p>
                    <p class="text-sm font-extrabold text-gray-900 mt-3">
                        {{ request('search') ? 'Filtre actif' : 'Aucun filtre' }}
                    </p>
                </div>

                <div class="w-11 h-11 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                    <i data-lucide="search" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-3">Recherche par nom du médicament</p>
        </div>

    </div>


    <!-- BARRE DE RECHERCHE -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4 md:p-5">

        <form method="GET"
              action="{{ route('pharmacie.medicaments.index') }}"
              class="flex flex-col md:flex-row gap-3">

            <div class="relative flex-1">

                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-gray-400">
                    <i data-lucide="search" class="w-5 h-5"></i>
                </div>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Rechercher un médicament..."
                    class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-12 pr-4 py-3 text-sm text-gray-800 placeholder:text-gray-400 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition">

            </div>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-gray-900 hover:bg-gray-800 text-white font-bold text-sm rounded-xl transition">

                <i data-lucide="search" class="w-4 h-4"></i>
                Rechercher

            </button>

            @if(request('search'))
                <a href="{{ route('pharmacie.medicaments.index') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold text-sm rounded-xl transition">

                    <i data-lucide="x" class="w-4 h-4"></i>
                    Effacer

                </a>
            @endif

        </form>

    </div>


    <!-- TABLEAU DES MÉDICAMENTS -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        <div class="px-5 py-5 md:px-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

            <div class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                </div>

                <div>
                    <h2 class="font-extrabold text-gray-900">
                        Liste des médicaments
                    </h2>

                    <p class="text-xs text-gray-500 mt-1">
                        Consultez les informations de votre catalogue.
                    </p>
                </div>

            </div>

            <span class="inline-flex items-center gap-2 px-3 py-2 bg-gray-50 border border-gray-100 rounded-lg text-xs font-bold text-gray-600">
                <i data-lucide="database" class="w-4 h-4 text-emerald-600"></i>
                {{ $medicaments->total() }} produit(s)
            </span>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-gray-50 text-gray-500 uppercase text-[10px] font-bold tracking-wider border-b border-gray-100">

                    <tr>
                        <th class="px-5 py-4">Médicament</th>
                        <th class="px-5 py-4">Prix d'achat</th>
                        <th class="px-5 py-4">Prix de vente</th>
                        <th class="px-5 py-4">Stock</th>
                        <th class="px-5 py-4">Statut</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100">

                    @forelse ($medicaments as $med)

                        <tr class="hover:bg-gray-50/70 transition">

                            <!-- MÉDICAMENT -->
                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3 min-w-[180px]">

                                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                        <i data-lucide="pill" class="w-5 h-5"></i>
                                    </div>

                                    <div>
                                        <p class="text-sm font-extrabold text-gray-900">
                                            {{ $med->nom }}
                                        </p>

                                        <p class="text-[11px] text-gray-400 mt-1">
                                            Référence #{{ $med->id }}
                                        </p>
                                    </div>

                                </div>

                            </td>


                            <!-- PRIX ACHAT -->
                            <td class="px-5 py-4 whitespace-nowrap">

                                <span class="text-xs font-semibold text-gray-600">
                                    {{ number_format($med->prix_achat_fcfa, 0, ',', ' ') }} FCFA
                                </span>

                            </td>


                            <!-- PRIX VENTE -->
                            <td class="px-5 py-4 whitespace-nowrap">

                                <span class="text-xs font-extrabold text-emerald-700">
                                    {{ number_format($med->prix_vente_fcfa, 0, ',', ' ') }} FCFA
                                </span>

                            </td>


                            <!-- STOCK -->
                            <td class="px-5 py-4">

                                <div class="flex flex-col gap-1">

                                    <span class="text-sm font-extrabold {{ $med->quantite_stock <= $med->seuil_alerte ? 'text-red-600' : 'text-gray-900' }}">
                                        {{ $med->quantite_stock }} unité(s)
                                    </span>

                                    <span class="text-[10px] text-gray-400">
                                        Seuil : {{ $med->seuil_alerte }}
                                    </span>

                                </div>

                            </td>


                            <!-- STATUT -->
                            <td class="px-5 py-4">

                                @if ($med->quantite_stock == 0)

                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-full text-[10px] font-extrabold bg-red-50 text-red-700 whitespace-nowrap">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                        Rupture
                                    </span>

                                @elseif ($med->quantite_stock <= $med->seuil_alerte)

                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-full text-[10px] font-extrabold bg-amber-50 text-amber-700 whitespace-nowrap">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Stock faible
                                    </span>

                                @else

                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700 whitespace-nowrap">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Disponible
                                    </span>

                                @endif

                            </td>


                            <!-- ACTIONS -->
                            <td class="px-5 py-4 text-right">

                                <a href="{{ route('pharmacie.medicaments.edit', $med->id) }}"
                                   class="inline-flex items-center justify-center gap-2 px-3 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg text-xs font-bold transition">

                                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                    Modifier

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">

                                <div class="flex flex-col items-center">

                                    <div class="w-16 h-16 rounded-2xl bg-gray-100 text-gray-400 flex items-center justify-center mb-4">
                                        <i data-lucide="package-search" class="w-8 h-8"></i>
                                    </div>

                                    <h3 class="text-sm font-extrabold text-gray-800">
                                        Aucun médicament trouvé
                                    </h3>

                                    <p class="text-xs text-gray-400 mt-2 max-w-sm">
                                        @if(request('search'))
                                            Aucun résultat ne correspond à votre recherche.
                                        @else
                                            Votre catalogue est encore vide. Ajoutez votre premier médicament pour commencer.
                                        @endif
                                    </p>

                                    @if(request('search'))
                                        <a href="{{ route('pharmacie.medicaments.index') }}"
                                           class="mt-5 inline-flex items-center gap-2 px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-bold transition">
                                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                                            Réinitialiser la recherche
                                        </a>
                                    @else
                                        <a href="{{ route('pharmacie.medicaments.create') }}"
                                           class="mt-5 inline-flex items-center gap-2 px-4 py-2.5 bg-[#16834B] hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition">
                                            <i data-lucide="plus" class="w-4 h-4"></i>
                                            Ajouter un médicament
                                        </a>
                                    @endif

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <!-- PAGINATION -->
        <div class="px-5 py-4 border-t border-gray-100 bg-gray-50/50">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                <p class="text-xs text-gray-500">
                    Affichage de
                    <span class="font-bold text-gray-700">{{ $medicaments->firstItem() ?? 0 }}</span>
                    à
                    <span class="font-bold text-gray-700">{{ $medicaments->lastItem() ?? 0 }}</span>
                    sur
                    <span class="font-bold text-gray-700">{{ $medicaments->total() }}</span>
                    médicament(s).
                </p>

                <div>
                    {{ $medicaments->withQueryString()->links() }}
                </div>

            </div>

        </div>

    </div>

</div>

@endsection
