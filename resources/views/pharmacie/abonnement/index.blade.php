@extends('layouts.app')

@section('title', 'Mon abonnement et mes tarifs')

@section('content')

<div class="max-w-7xl mx-auto space-y-8">

{{-- EN-TÊTE DE LA PAGE --}}
<div class="mb-8">

    


    {{-- TITRE ET DESCRIPTION --}}
    <div class="flex items-center gap-3">

        <div class="hidden sm:flex w-12 h-12 rounded-2xl bg-violet-100 items-center justify-center shrink-0">
            <i data-lucide="crown" class="w-6 h-6 text-violet-600"></i>
        </div>

        <div class="min-w-0">

            <h1 class="text-2xl md:text-3xl font-extrabold text-[#24213D] tracking-tight">
                Mon abonnement
            </h1>

            <p class="text-sm text-black mt-1.5 leading-relaxed font-bold">
                Gérez votre forfait SunuPharma et choisissez la formule adaptée à votre pharmacie.
            </p>

        </div>

    </div>

</div>

    @if(request()->query('paiement') === 'retour')
        <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900" role="status">
            Vous êtes revenu de Chariow. L’activation sera confirmée après réception et vérification sécurisée du paiement.
        </div>
    @endif

    <div class="-mt-5 flex justify-end">
        <x-pdf-export-button :href="route('pharmacie.exports.subscriptions', request()->query())" label="Exporter mes abonnements" />
    </div>

    <!-- STATUT DE L'ABONNEMENT -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        <div class="p-6 md:p-7 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

            <div class="flex items-start gap-4">

                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <i data-lucide="shield-check" class="w-7 h-7"></i>
                </div>

                <div>

                    <p class="text-xs font-extrabold uppercase tracking-wider text-gray-400">
                        Statut de votre officine
                    </p>

                    <div class="flex flex-wrap items-center gap-3 mt-2">

                        <h2 class="text-xl md:text-2xl font-black text-gray-900">
                            {{ ucfirst($pharmacy->statut) }}
                        </h2>

                        @php
                            $statut = strtolower($pharmacy->statut ?? '');

                            $statutClasses = match($statut) {
                                'actif' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'essai' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'grace' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'suspendu' => 'bg-red-50 text-red-700 border-red-200',
                                default => 'bg-gray-100 text-gray-600 border-gray-200',
                            };
                        @endphp

                        <span class="px-3 py-1 rounded-full border text-[10px] font-extrabold uppercase {{ $statutClasses }}">
                            {{ $statut }}
                        </span>

                    </div>

                    <p class="text-sm text-gray-500 mt-2">
                        État actuel de votre accès à SunuPharma.
                    </p>

                </div>

            </div>


            <div class="bg-gray-50 border border-gray-100 rounded-xl p-4 min-w-0 lg:min-w-[260px]">

                <div class="flex items-center gap-2 text-gray-500 mb-2">
                    <i data-lucide="calendar-clock" class="w-4 h-4"></i>
                    <span class="text-xs font-bold">Fin de la période d'essai</span>
                </div>

                <p class="text-lg font-extrabold text-gray-900">
                    {{ $pharmacy->trial_ends_at ? $pharmacy->trial_ends_at->format('d/m/Y') : 'Non renseignée' }}
                </p>

                <p class="text-[11px] text-gray-400 mt-1">
                    Date de fin de votre période d'essai gratuite.
                </p>

            </div>

        </div>


        <div class="px-6 py-3 bg-emerald-50 border-t border-emerald-100 flex items-center gap-2">

            <i data-lucide="lock" class="w-4 h-4 text-emerald-700"></i>

            <p class="text-xs font-semibold text-emerald-800">
                Paiements sécurisés via Chariow.
            </p>

        </div>

    </div>


    <!-- SECTION TARIFS -->
    <div class="space-y-2">

        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">

            <div>
                <h2 class="text-xl font-extrabold text-gray-900">
                    Choisissez votre forfait
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Comparez les formules et sélectionnez celle qui correspond à vos besoins.
                </p>
            </div>

            <span class="inline-flex items-center gap-2 text-xs font-semibold text-gray-500">
                <i data-lucide="credit-card" class="w-4 h-4 text-emerald-600"></i>
                Tarifs en FCFA
            </span>

        </div>

    </div>


    <!-- FORFAITS -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

        @forelse ($plans as $plan)

            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 flex flex-col hover:border-emerald-300 hover:shadow-lg hover:shadow-emerald-900/5 transition duration-300">

                <!-- NOM DU FORFAIT -->
                <div class="flex items-start justify-between gap-3">

                    <div>
                        <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                            <i data-lucide="package-check" class="w-6 h-6"></i>
                        </div>

                        <h3 class="text-lg font-black text-gray-900">
                            {{ $plan->nom }}
                        </h3>

                        <p class="text-xs text-gray-400 mt-1">
                            Forfait SunuPharma
                        </p>
                    </div>

                    <span class="px-2.5 py-1 rounded-lg bg-gray-100 text-gray-500 text-[10px] font-extrabold uppercase">
                        {{ $plan->limite_utilisateurs }} utilisateur(s)
                    </span>

                </div>


                <!-- TARIF MENSUEL -->
                <div class="mt-6 p-4 rounded-xl bg-emerald-50/70 border border-emerald-100">

                    <p class="text-xs font-bold text-emerald-700">
                        Abonnement mensuel
                    </p>

                    <div class="flex items-baseline gap-2 mt-2">

                        <span class="text-3xl font-black text-emerald-700">
                            {{ number_format($plan->prix_mensuel_fcfa, 0, ',', ' ') }}
                        </span>

                        <span class="text-xs font-bold text-emerald-700">
                            FCFA / mois
                        </span>

                    </div>

                </div>


                <!-- TARIF ANNUEL -->
                <div class="mt-3 p-4 rounded-xl bg-gray-50 border border-gray-100">

                    <p class="text-xs font-bold text-gray-500">
                        Abonnement annuel
                    </p>

                    <div class="flex items-baseline gap-2 mt-2">

                        <span class="text-2xl font-black text-gray-900">
                            {{ number_format($plan->prix_annuel_fcfa, 0, ',', ' ') }}
                        </span>

                        <span class="text-xs font-semibold text-gray-500">
                            FCFA / an
                        </span>

                    </div>

                </div>


                <!-- FONCTIONNALITÉS -->
                <div class="mt-6 flex-1">

                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-gray-400 mb-4">
                        Fonctionnalités incluses
                    </h4>

                    <ul class="space-y-3">

                        @foreach ($plan->features ?? [] as $feat)

                            <li class="flex items-start gap-3 text-sm text-gray-600">

                                <span class="w-5 h-5 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                                    <i data-lucide="check" class="w-3 h-3"></i>
                                </span>

                                <span class="leading-5">
                                    {{ $feat }}
                                </span>

                            </li>

                        @endforeach

                    </ul>

                </div>


                <!-- SOUSCRIPTION -->
                <form method="POST" action="{{ route('pharmacie.abonnement.checkout', $plan->id) }}" class="mt-8 space-y-3">

                    @csrf

                    <label for="intervalle-{{ $plan->id }}" class="sr-only">Période de paiement</label>
                    <select id="intervalle-{{ $plan->id }}" name="intervalle" required class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm font-semibold text-gray-700 focus:border-emerald-500 focus:outline-none">
                        <option value="mensuel">Paiement mensuel — {{ number_format($plan->prix_mensuel_fcfa, 0, ',', ' ') }} FCFA</option>
                        <option value="annuel">Paiement annuel — {{ number_format($plan->prix_annuel_fcfa, 0, ',', ' ') }} FCFA</option>
                    </select>

                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 py-3.5 px-4 bg-[#16834B] hover:bg-emerald-700 text-white font-extrabold text-sm rounded-xl shadow-lg shadow-emerald-900/10 transition">

                        Choisir ce forfait

                        <i data-lucide="arrow-right" class="w-4 h-4"></i>

                    </button>

                </form>

            </div>

        @empty

            <div class="md:col-span-2 xl:col-span-3 bg-white border border-gray-200 rounded-2xl p-12 text-center">

                <div class="w-16 h-16 mx-auto rounded-2xl bg-gray-100 text-gray-400 flex items-center justify-center mb-4">
                    <i data-lucide="package-open" class="w-8 h-8"></i>
                </div>

                <h3 class="text-base font-extrabold text-gray-800">
                    Aucun forfait disponible
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Les forfaits d'abonnement seront affichés ici dès qu'ils seront disponibles.
                </p>

            </div>

        @endforelse

    </div>


    <!-- INFORMATION PAIEMENT -->
    <div class="bg-white rounded-2xl border border-gray-200 p-5 md:p-6">

        <div class="flex flex-col sm:flex-row sm:items-center gap-4">

            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <i data-lucide="shield-check" class="w-6 h-6"></i>
            </div>

            <div>
                <h3 class="font-extrabold text-gray-900">
                    Paiement et sécurité
                </h3>

                <p class="text-sm text-gray-500 mt-1 leading-6">
                    Le paiement de votre abonnement est prévu via Chariow. Vérifiez toujours les informations de votre commande avant de confirmer votre paiement.
                </p>
            </div>

        </div>

    </div>

</div>

@endsection
