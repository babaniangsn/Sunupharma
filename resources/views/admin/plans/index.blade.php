@extends('layouts.admin')

@section('title', 'Gestion des Forfaits SaaS (FCFA)')

@section('content')

<div class="space-y-8">

    {{-- EN-TÊTE --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            

            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                Gestion des forfaits
            </h1>

            <p class="text-sm text-black mt-1 font-bold">
                Consultez les offres commerciales proposées aux pharmacies.
            </p>
        </div>

        <div class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 rounded-xl shadow-sm text-sm font-semibold text-gray-600">
            <i data-lucide="coins" class="w-4 h-4 text-emerald-600"></i>
            Tarification en FCFA
        </div>
    </div>


    {{-- STATISTIQUES --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

        <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-400">
                        Forfaits disponibles
                    </p>

                    <h3 class="text-3xl font-black text-gray-900 mt-2">
                        {{ $plans->count() }}
                    </h3>

                    <p class="text-xs text-gray-400 mt-1">
                        Offres enregistrées
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i data-lucide="package" class="w-6 h-6"></i>
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-400">
                        Gestion tarifaire
                    </p>

                    <h3 class="text-xl font-black text-emerald-600 mt-3">
                        Mensuel & Annuel
                    </h3>

                    <p class="text-xs text-gray-400 mt-1">
                        Deux périodicités de facturation
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="calendar-check" class="w-6 h-6"></i>
                </div>
            </div>
        </div>

    </div>


    {{-- LISTE DES FORFAITS --}}
    <div>
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-base font-extrabold text-gray-900">
                    Nos offres commerciales
                </h2>

                <p class="text-xs text-gray-400 mt-1">
                    Tarifs et capacités de chaque abonnement.
                </p>
            </div>

            <span class="text-xs font-bold text-gray-500 bg-gray-100 px-3 py-2 rounded-lg">
                {{ $plans->count() }} forfait(s)
            </span>
        </div>


        @if ($plans->isNotEmpty())

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

                @foreach ($plans as $plan)

                    <div class="relative bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 overflow-hidden">

                        {{-- BANDE SUPÉRIEURE --}}
                        <div class="h-1.5 bg-gradient-to-r from-emerald-600 to-green-400"></div>

                        <div class="p-6">

                            {{-- NOM DU FORFAIT --}}
                            <div class="flex items-start justify-between gap-3">

                                <div>
                                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center mb-4">
                                        <i data-lucide="package-check" class="w-6 h-6"></i>
                                    </div>

                                    <h3 class="text-xl font-black text-gray-900">
                                        {{ $plan->nom }}
                                    </h3>

                                    <p class="text-xs text-gray-400 mt-1">
                                        Offre SunuPharma
                                    </p>
                                </div>

                                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-extrabold uppercase border border-emerald-100">
                                    Forfait
                                </span>

                            </div>


                            {{-- TARIF MENSUEL --}}
                            <div class="mt-7 p-4 bg-gray-50 rounded-xl border border-gray-100">

                                <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400">
                                    Abonnement mensuel
                                </p>

                                <div class="flex items-baseline gap-2 mt-2">
                                    <span class="text-3xl font-black text-emerald-700">
                                        {{ number_format($plan->prix_mensuel_fcfa, 0, ',', ' ') }}
                                    </span>

                                    <span class="text-xs font-bold text-gray-500">
                                        FCFA / mois
                                    </span>
                                </div>

                            </div>


                            {{-- TARIF ANNUEL --}}
                            <div class="mt-3 flex items-center justify-between gap-3 p-3 rounded-xl border border-gray-100">

                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400">
                                        Abonnement annuel
                                    </p>

                                    <p class="text-lg font-extrabold text-gray-900 mt-1">
                                        {{ number_format($plan->prix_annuel_fcfa, 0, ',', ' ') }}
                                        <span class="text-xs text-gray-500">FCFA</span>
                                    </p>
                                </div>

                                <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                                    <i data-lucide="calendar-range" class="w-5 h-5"></i>
                                </div>

                            </div>


                            {{-- LIMITE UTILISATEURS --}}
                            <div class="mt-5 flex items-center justify-between py-3 border-b border-gray-100">

                                <div class="flex items-center gap-2 text-sm text-gray-600">
                                    <i data-lucide="users" class="w-4 h-4 text-gray-400"></i>
                                    Limite utilisateurs
                                </div>

                                <span class="text-sm font-extrabold text-gray-900">
                                    {{ $plan->limite_utilisateurs }}
                                </span>

                            </div>


                            {{-- FONCTIONNALITÉS --}}
                            @if (!empty($plan->features))

                                <div class="mt-5">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400 mb-3">
                                        Fonctionnalités incluses
                                    </p>

                                    <div class="space-y-2.5">

                                        @foreach ((array) $plan->features as $feat)

                                            <div class="flex items-start gap-2.5 text-xs text-gray-600">
                                                <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>

                                                <span>{{ $feat }}</span>
                                            </div>

                                        @endforeach

                                    </div>
                                </div>

                            @endif


                            {{-- IDENTIFIANT --}}
                            <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between">
                                <span class="text-[10px] font-semibold text-gray-400">
                                    IDENTIFIANT DU FORFAIT
                                </span>

                                <span class="text-xs font-mono font-bold text-gray-500">
                                    #{{ $plan->id }}
                                </span>
                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            {{-- AUCUN FORFAIT --}}
            <div class="bg-white rounded-2xl border border-dashed border-gray-300 p-12 text-center">

                <div class="w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="package-open" class="w-8 h-8 text-gray-300"></i>
                </div>

                <h3 class="text-base font-bold text-gray-800">
                    Aucun forfait disponible
                </h3>

                <p class="text-sm text-gray-400 mt-2">
                    Les forfaits créés apparaîtront ici.
                </p>

            </div>

        @endif

    </div>


    {{-- INFORMATION ADMIN --}}
    <div class="bg-blue-50 border border-blue-100 rounded-2xl p-5 flex items-start gap-3">

        <div class="w-10 h-10 rounded-xl bg-white text-blue-600 flex items-center justify-center shrink-0">
            <i data-lucide="info" class="w-5 h-5"></i>
        </div>

        <div>
            <h3 class="text-sm font-bold text-blue-900">
                Information sur les forfaits
            </h3>

            <p class="text-xs text-blue-700 leading-relaxed mt-1">
                Cette page affiche les forfaits enregistrés dans la base de données.
                La modification des tarifs, des limites d'utilisateurs et des fonctionnalités
                devra être effectuée depuis un formulaire d'administration dédié.
            </p>
        </div>

    </div>

</div>

@endsection