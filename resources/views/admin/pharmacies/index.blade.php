
@extends('layouts.admin')

@section('title', 'Gestion des pharmacies')

@section('content')

<div class="space-y-8">

    {{-- EN-TÊTE --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            

            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                Gestion des pharmacies
            </h1>

            <p class="text-sm text-black mt-1 font-bold">
                Consultez et suivez les établissements inscrits sur SunuPharma.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <div class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 rounded-xl shadow-sm text-sm font-semibold text-gray-600">
                <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600"></i>
                Espace superadministrateur
            </div>
            <x-pdf-export-button :href="route('admin.exports.pharmacies', request()->query())" />
        </div>
    </div>

    {{-- STATISTIQUES --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">

        @php
            $indicateurs = [
                [
                    'titre' => 'Total pharmacies',
                    'valeur' => $totalPharmacies,
                    'icone' => 'building-2',
                    'couleur' => 'blue',
                ],
                [
                    'titre' => 'Pharmacies actives',
                    'valeur' => $pharmaciesActives,
                    'icone' => 'check-circle',
                    'couleur' => 'emerald',
                ],
                [
                    'titre' => 'En période d’essai',
                    'valeur' => $pharmaciesEnEssai,
                    'icone' => 'clock',
                    'couleur' => 'sky',
                ],
                [
                    'titre' => 'En période de grâce',
                    'valeur' => $pharmaciesEnGrace,
                    'icone' => 'alert-circle',
                    'couleur' => 'amber',
                ],
                [
                    'titre' => 'Suspendues',
                    'valeur' => $pharmaciesSuspendues,
                    'icone' => 'ban',
                    'couleur' => 'red',
                ],
            ];

            $couleurs = [
                'blue' => 'bg-blue-50 text-blue-600',
                'emerald' => 'bg-emerald-50 text-emerald-600',
                'sky' => 'bg-sky-50 text-sky-600',
                'amber' => 'bg-amber-50 text-amber-600',
                'red' => 'bg-red-50 text-red-600',
            ];
        @endphp

        @foreach ($indicateurs as $indicateur)
            <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold text-gray-400">
                            {{ $indicateur['titre'] }}
                        </p>

                        <h3 class="text-3xl font-black text-gray-900 mt-2">
                            {{ number_format($indicateur['valeur'], 0, ',', ' ') }}
                        </h3>
                    </div>

                    <div class="w-11 h-11 rounded-xl flex items-center justify-center {{ $couleurs[$indicateur['couleur']] }}">
                        <i data-lucide="{{ $indicateur['icone'] }}" class="w-5 h-5"></i>
                    </div>
                </div>
            </div>
        @endforeach

    </div>

    {{-- TOTAL UTILISATEURS --}}
    <div class="bg-gradient-to-r from-emerald-600 to-teal-700 rounded-2xl p-6 text-white shadow-sm">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-emerald-100">
                    Utilisateurs sur toute la plateforme
                </p>

                <h2 class="text-3xl font-black mt-2">
                    {{ number_format($totalUtilisateurs, 0, ',', ' ') }}
                </h2>

                <p class="text-xs text-emerald-100 mt-1">
                    Responsables et employés de toutes les pharmacies.
                </p>
            </div>

            <div class="w-14 h-14 rounded-2xl bg-white/15 flex items-center justify-center">
                <i data-lucide="users" class="w-7 h-7"></i>
            </div>
        </div>
    </div>

    {{-- RECHERCHE ET FILTRES --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 sm:p-6">

        <div class="mb-5">
            <h2 class="text-base font-extrabold text-gray-900">
                Rechercher une pharmacie
            </h2>

            <p class="text-xs text-gray-400 mt-1">
                Recherchez par nom, adresse e-mail ou numéro de téléphone.
            </p>
        </div>

        <form action="{{ route('admin.pharmacies.index') }}" method="GET"
              class="grid grid-cols-1 md:grid-cols-3 gap-3">

            <div class="md:col-span-2 relative">
                <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2"></i>

                <input
                    type="text"
                    name="recherche"
                    value="{{ $recherche }}"
                    placeholder="Nom, e-mail ou téléphone..."
                    class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                >
            </div>

            <div>
                <select
                    name="statut"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm text-gray-600 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                >
                    <option value="">Tous les statuts</option>
                    <option value="actif" @selected($statut === 'actif')>Actives</option>
                    <option value="essai" @selected($statut === 'essai')>En essai</option>
                    <option value="grace" @selected($statut === 'grace')>En grâce</option>
                    <option value="suspendu" @selected($statut === 'suspendu')>Suspendues</option>
                </select>
            </div>

            <div class="md:col-span-3 flex flex-col sm:flex-row gap-2">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl transition"
                >
                    <i data-lucide="search" class="w-4 h-4"></i>
                    Rechercher
                </button>

                <a
                    href="{{ route('admin.pharmacies.index') }}"
                    class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-gray-100 hover:bg-gray-200 text-gray-600 text-sm font-bold rounded-xl transition"
                >
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                    Réinitialiser
                </a>
            </div>

        </form>
    </div>

    {{-- TABLEAU DES PHARMACIES --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        <div class="p-5 sm:p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-base font-extrabold text-gray-900">
                    Liste des pharmacies
                </h2>

                <p class="text-xs text-gray-400 mt-1">
                    Consultez les informations des établissements inscrits.
                </p>
            </div>

            <span class="inline-flex items-center gap-2 px-3 py-2 bg-gray-50 border border-gray-100 rounded-lg text-xs font-bold text-gray-500">
                <i data-lucide="list" class="w-4 h-4"></i>
                {{ $pharmacies->total() }} résultat(s)
            </span>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left whitespace-nowrap">

                <thead>
                    <tr class="bg-gray-50/80 text-[10px] uppercase tracking-wider font-extrabold text-gray-400 border-b border-gray-100">
                        <th class="px-5 py-4">Pharmacie</th>
                        <th class="px-5 py-4">E-mail</th>
                        <th class="px-5 py-4">Téléphone</th>
                        <th class="px-5 py-4">Utilisateurs</th>
                        <th class="px-5 py-4">Statut</th>
                        <th class="px-5 py-4">Inscription</th>
                        <th class="px-5 py-4">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($pharmacies as $p)

                        @php
                            $statutLigne = strtolower($p->statut ?? '');

                            $statutClasses = match ($statutLigne) {
                                'actif' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                'essai' => 'bg-blue-50 text-blue-700 border-blue-100',
                                'grace' => 'bg-amber-50 text-amber-700 border-amber-100',
                                'suspendu' => 'bg-red-50 text-red-700 border-red-100',
                                default => 'bg-gray-100 text-gray-600 border-gray-200',
                            };

                            $statutIcon = match ($statutLigne) {
                                'actif' => 'check-circle',
                                'essai' => 'clock',
                                'grace' => 'alert-circle',
                                'suspendu' => 'ban',
                                default => 'circle-help',
                            };
                        @endphp

                        <tr class="hover:bg-gray-50/70 transition-colors">

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-extrabold text-sm shrink-0">
                                        {{ strtoupper(substr($p->nom ?? 'P', 0, 1)) }}
                                    </div>

                                    <div>
                                        <p class="text-sm font-bold text-gray-900">
                                            {{ $p->nom }}
                                        </p>

                                        <p class="text-[10px] text-gray-400 mt-0.5">
                                            ID #{{ $p->id }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2 text-xs text-gray-600">
                                    <i data-lucide="mail" class="w-3.5 h-3.5 text-gray-400"></i>
                                    {{ $p->email ?: 'Non renseigné' }}
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2 text-xs text-gray-600">
                                    <i data-lucide="phone" class="w-3.5 h-3.5 text-gray-400"></i>
                                    {{ $p->telephone ?: 'Non renseigné' }}
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-gray-50 border border-gray-100 text-xs font-extrabold text-gray-700">
                                    <i data-lucide="users" class="w-3.5 h-3.5 text-gray-400"></i>
                                    {{ $p->users_count }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-[10px] font-extrabold uppercase {{ $statutClasses }}">
                                    <i data-lucide="{{ $statutIcon }}" class="w-3.5 h-3.5"></i>
                                    {{ $p->statut }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <div class="text-xs text-gray-600">
                                    {{ $p->created_at?->format('d/m/Y') ?? 'Non disponible' }}
                                </div>

                                <div class="text-[10px] text-gray-400 mt-0.5">
                                    {{ $p->created_at?->format('H:i') }}
                                </div>
                            </td>

                            {{-- BOUTON DETAILS --}}
                            <td class="px-5 py-4">
                                <a href="{{ route('admin.pharmacies.show', $p) }}"
                                   class="inline-flex items-center gap-2 px-3 py-2 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 rounded-lg text-xs font-bold transition">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                    Détails
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mx-auto mb-4">
                                    <i data-lucide="building-2" class="w-8 h-8 text-gray-300"></i>
                                </div>

                                <h3 class="text-sm font-bold text-gray-800">
                                    Aucune pharmacie trouvée
                                </h3>

                                <p class="text-xs text-gray-400 mt-1">
                                    Essayez de modifier vos critères de recherche.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="p-5 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

            <p class="text-xs text-gray-400">
                Affichage de
                <span class="font-bold text-gray-700">{{ $pharmacies->firstItem() ?? 0 }}</span>
                à
                <span class="font-bold text-gray-700">{{ $pharmacies->lastItem() ?? 0 }}</span>
                sur
                <span class="font-bold text-gray-700">{{ $pharmacies->total() }}</span>
                pharmacie(s).
            </p>

            <div>
                {{ $pharmacies->links() }}
            </div>

        </div>

    </div>

</div>

@endsection
