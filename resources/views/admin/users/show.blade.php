
@extends('layouts.admin')

@section('title', 'Détails utilisateur')

@section('content')

<div class="space-y-6">

    <!-- EN-TÊTE -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <a href="{{ route('admin.users.index') }}"
               class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-emerald-600 mb-3">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Retour aux utilisateurs
            </a>

            <h1 class="text-xl font-extrabold text-slate-800">
                Détails de l'utilisateur
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Informations et activité du compte.
            </p>
        </div>

        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-50 text-blue-700 text-xs font-bold">
            <i data-lucide="user-round" class="w-4 h-4"></i>
            Fiche utilisateur
        </span>

    </div>

    <!-- IDENTITÉ -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">

        <div class="flex flex-col sm:flex-row sm:items-center gap-5">

            <div class="w-20 h-20 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-3xl font-extrabold shrink-0">
                {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
            </div>

            <div class="flex-1 min-w-0">
                <h2 class="text-xl font-extrabold text-slate-800">
                    {{ $user->name }}
                </h2>

                <p class="text-sm text-slate-500 mt-1 break-all">
                    {{ $user->email }}
                </p>

                <div class="flex flex-wrap gap-2 mt-3">

                    @if ($user->role === 'super_admin')
                        <span class="px-3 py-1.5 rounded-lg bg-amber-50 text-amber-700 text-xs font-extrabold">
                            Superadministrateuristrateur
                        </span>
                    @elseif ($user->role === 'responsable')
                        <span class="px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-extrabold">
                            Responsable
                        </span>
                    @else
                        <span class="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 text-xs font-extrabold">
                            Employé
                        </span>
                    @endif

                    @if ($user->email_verified_at)
                        <span class="px-3 py-1.5 rounded-lg bg-green-50 text-green-700 text-xs font-bold">
                            E-mail vérifié
                        </span>
                    @else
                        <span class="px-3 py-1.5 rounded-lg bg-orange-50 text-orange-700 text-xs font-bold">
                            E-mail non vérifié
                        </span>
                    @endif

                </div>
            </div>

        </div>

    </div>

    <!-- INFORMATIONS GÉNÉRALES -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">

            <h3 class="font-extrabold text-slate-800 mb-5 flex items-center gap-2">
                <i data-lucide="user" class="w-5 h-5 text-emerald-600"></i>
                Informations du compte
            </h3>

            <div class="space-y-4">

                <div>
                    <p class="text-xs text-slate-400 font-semibold">Nom complet</p>
                    <p class="text-sm font-bold text-slate-700 mt-1">
                        {{ $user->name }}
                    </p>
                </div>

                <div class="border-t border-slate-100 pt-4">
                    <p class="text-xs text-slate-400 font-semibold">Adresse e-mail</p>
                    <p class="text-sm font-bold text-slate-700 mt-1 break-all">
                        {{ $user->email }}
                    </p>
                </div>

                <div class="border-t border-slate-100 pt-4">
                    <p class="text-xs text-slate-400 font-semibold">Rôle</p>
                    <p class="text-sm font-bold text-slate-700 mt-1">
                        {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                    </p>
                </div>

                <div class="border-t border-slate-100 pt-4">
                    <p class="text-xs text-slate-400 font-semibold">Identifiant du compte</p>
                    <p class="text-sm font-bold text-slate-700 mt-1">
                        #{{ $user->id }}
                    </p>
                </div>

                <div class="border-t border-slate-100 pt-4">
                    <p class="text-xs text-slate-400 font-semibold">Date d'inscription</p>
                    <p class="text-sm font-bold text-slate-700 mt-1">
                        {{ $user->created_at?->format('d/m/Y à H:i') ?? '—' }}
                    </p>
                </div>

                <div class="border-t border-slate-100 pt-4">
                    <p class="text-xs text-slate-400 font-semibold">Dernière mise à jour</p>
                    <p class="text-sm font-bold text-slate-700 mt-1">
                        {{ $user->updated_at?->format('d/m/Y à H:i') ?? '—' }}
                    </p>
                </div>

            </div>

        </div>

        <!-- PHARMACIE -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">

            <h3 class="font-extrabold text-slate-800 mb-5 flex items-center gap-2">
                <i data-lucide="hospital" class="w-5 h-5 text-emerald-600"></i>
                Pharmacie associée
            </h3>

            @if ($user->pharmacy)

                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">

                    <p class="text-lg font-extrabold text-slate-800">
                        {{ $user->pharmacy->nom }}
                    </p>

                    <p class="text-xs text-slate-500 mt-2">
                        {{ $user->pharmacy->adresse ?? 'Adresse non renseignée' }}
                    </p>

                </div>

                <div class="space-y-4 mt-5">

                    <div>
                        <p class="text-xs text-slate-400 font-semibold">Téléphone</p>
                        <p class="text-sm font-bold text-slate-700 mt-1">
                            {{ $user->pharmacy->telephone ?? 'Non renseigné' }}
                        </p>
                    </div>

                    <div class="border-t border-slate-100 pt-4">
                        <p class="text-xs text-slate-400 font-semibold">E-mail de la pharmacie</p>
                        <p class="text-sm font-bold text-slate-700 mt-1 break-all">
                            {{ $user->pharmacy->email ?? 'Non renseigné' }}
                        </p>
                    </div>

                    <div class="border-t border-slate-100 pt-4">
                        <p class="text-xs text-slate-400 font-semibold">Statut de la pharmacie</p>

                        <span class="inline-flex mt-2 px-3 py-1.5 rounded-lg text-xs font-extrabold
                            {{ $user->pharmacy->statut === 'actif' ? 'bg-emerald-50 text-emerald-700' : ($user->pharmacy->statut === 'suspendu' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">
                            {{ ucfirst($user->pharmacy->statut ?? 'Inconnu') }}
                        </span>
                    </div>

                </div>

            @else

                <div class="py-10 text-center">
                    <i data-lucide="building-2" class="w-10 h-10 text-slate-300 mx-auto mb-3"></i>
                    <p class="text-sm font-bold text-slate-600">
                        Aucune pharmacie associée
                    </p>
                    <p class="text-xs text-slate-400 mt-1">
                        Ce compte n'est rattaché à aucune pharmacie.
                    </p>
                </div>

            @endif

        </div>

    </div>

    <!-- ACTIVITÉS -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">

        <h3 class="font-extrabold text-slate-800 mb-5 flex items-center gap-2">
            <i data-lucide="activity" class="w-5 h-5 text-emerald-600"></i>
            Activité enregistrée
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

            <div class="rounded-xl bg-blue-50 p-5">
                <p class="text-xs font-bold text-blue-700">
                    Achats enregistrés
                </p>
                <p class="text-2xl font-extrabold text-blue-800 mt-2">
                    {{ $user->achats->count() }}
                </p>
            </div>

            <div class="rounded-xl bg-emerald-50 p-5">
                <p class="text-xs font-bold text-emerald-700">
                    Ventes enregistrées
                </p>
                <p class="text-2xl font-extrabold text-emerald-800 mt-2">
                    {{ $user->ventes->count() }}
                </p>
            </div>

            <div class="rounded-xl bg-violet-50 p-5">
                <p class="text-xs font-bold text-violet-700">
                    Opérations historiques
                </p>
                <p class="text-2xl font-extrabold text-violet-800 mt-2">
                    {{ $user->historiqueOperations->count() }}
                </p>
            </div>

        </div>

        <p class="text-[11px] text-slate-400 mt-4">
            Ces compteurs correspondent aux enregistrements associés directement à cet utilisateur.
        </p>

    </div>

</div>

@endsection
