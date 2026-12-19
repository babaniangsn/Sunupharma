
@extends('layouts.admin')

@section('title', 'Détails de la pharmacie')

@section('content')

<div class="space-y-8">

    {{-- EN-TÊTE --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('admin.pharmacies.index') }}"
               class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-emerald-600 mb-4">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Retour aux pharmacies
            </a>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900">
                {{ $pharmacy->nom }}
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Fiche détaillée de l'établissement #{{ $pharmacy->id }}
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            @if ($pharmacy->statut !== 'suspendu')
                <form method="POST"
                      action="{{ route('admin.pharmacies.suspend', $pharmacy) }}"
                      onsubmit="return confirm('Voulez-vous vraiment suspendre cette pharmacie ?')">
                    @csrf

                    <button type="submit"
                            class="inline-flex items-center gap-2 px-4 py-3 bg-red-600 hover:bg-red-700 text-white text-sm font-bold rounded-xl">
                        <i data-lucide="ban" class="w-4 h-4"></i>
                        Suspendre
                    </button>
                </form>
            @else
                <form method="POST"
                      action="{{ route('admin.pharmacies.reactivate', $pharmacy) }}"
                      onsubmit="return confirm('Voulez-vous réactiver cette pharmacie ?')">
                    @csrf

                    <button type="submit"
                            class="inline-flex items-center gap-2 px-4 py-3 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl">
                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                        Réactiver
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- MESSAGES --}}
    @foreach (['success', 'error', 'info'] as $message)
        @if (session($message))
            <div class="p-4 rounded-xl border text-sm
                {{ $message === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-700' : '' }}
                {{ $message === 'error' ? 'bg-red-50 border-red-200 text-red-700' : '' }}
                {{ $message === 'info' ? 'bg-blue-50 border-blue-200 text-blue-700' : '' }}">
                {{ session($message) }}
            </div>
        @endif
    @endforeach

    {{-- STATUT --}}
    @php
        $statutClasses = match ($pharmacy->statut) {
            'actif' => 'bg-emerald-50 text-emerald-700',
            'essai' => 'bg-blue-50 text-blue-700',
            'grace' => 'bg-amber-50 text-amber-700',
            'suspendu' => 'bg-red-50 text-red-700',
            default => 'bg-gray-100 text-gray-600',
        };
    @endphp

    {{-- INFORMATIONS GENERALES --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
            <h2 class="font-extrabold text-gray-900 mb-5">
                Informations générales
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                <div>
                    <p class="text-xs text-gray-400 mb-1">Nom de la pharmacie</p>
                    <p class="text-sm font-bold text-gray-800">{{ $pharmacy->nom }}</p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 mb-1">Adresse e-mail</p>
                    <p class="text-sm font-bold text-gray-800">{{ $pharmacy->email ?: 'Non renseignée' }}</p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 mb-1">Téléphone</p>
                    <p class="text-sm font-bold text-gray-800">{{ $pharmacy->telephone ?: 'Non renseigné' }}</p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 mb-1">Adresse</p>
                    <p class="text-sm font-bold text-gray-800">{{ $pharmacy->adresse ?: 'Non renseignée' }}</p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 mb-1">NINEA</p>
                    <p class="text-sm font-bold text-gray-800">{{ $pharmacy->ninea ?: 'Non renseigné' }}</p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 mb-1">Registre de commerce</p>
                    <p class="text-sm font-bold text-gray-800">{{ $pharmacy->rc ?: 'Non renseigné' }}</p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 mb-1">Date d'inscription</p>
                    <p class="text-sm font-bold text-gray-800">
                        {{ $pharmacy->created_at?->format('d/m/Y à H:i') ?? 'Non disponible' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 mb-1">Statut actuel</p>
                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold {{ $statutClasses }}">
                        {{ ucfirst($pharmacy->statut) }}
                    </span>
                </div>

            </div>
        </div>

        {{-- STATISTIQUES --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
            <h2 class="font-extrabold text-gray-900 mb-5">Activité</h2>

            <div class="space-y-5">

                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">Utilisateurs</span>
                    <strong class="text-xl text-gray-900">{{ $pharmacy->users->count() }}</strong>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">Médicaments</span>
                    <strong class="text-xl text-gray-900">{{ $pharmacy->medicaments()->count() }}</strong>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">Achats</span>
                    <strong class="text-xl text-gray-900">{{ $pharmacy->achats()->count() }}</strong>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">Ventes</span>
                    <strong class="text-xl text-gray-900">{{ $pharmacy->ventes()->count() }}</strong>
                </div>

            </div>
        </div>

    </div>

    {{-- HISTORIQUE DES ABONNEMENTS --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-gray-100">
            <h2 class="font-extrabold text-gray-900">
                Historique des abonnements
            </h2>
            <p class="text-xs text-gray-400 mt-1">
                Forfaits et périodes d'abonnement de cette pharmacie.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left whitespace-nowrap">

                <thead>
                    <tr class="bg-gray-50 text-[10px] uppercase tracking-wider text-gray-400">
                        <th class="px-5 py-4">Forfait</th>
                        <th class="px-5 py-4">Intervalle</th>
                        <th class="px-5 py-4">Début</th>
                        <th class="px-5 py-4">Fin</th>
                        <th class="px-5 py-4">Statut</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($pharmacy->subscriptions->sortByDesc('created_at') as $subscription)

                        <tr>
                            <td class="px-5 py-4 text-sm font-bold text-gray-800">
                                {{ $subscription->plan?->nom ?? 'Forfait inconnu' }}
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-600">
                                {{ ucfirst($subscription->intervalle) }}
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-600">
                                {{ $subscription->starts_at?->format('d/m/Y') ?? '—' }}
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-600">
                                {{ $subscription->ends_at?->format('d/m/Y') ?? '—' }}
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-600">
                                {{ ucfirst($subscription->statut) }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-gray-400">
                                Aucun abonnement enregistré.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

    {{-- UTILISATEURS --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-gray-100">
            <h2 class="font-extrabold text-gray-900">
                Utilisateurs de la pharmacie
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left whitespace-nowrap">

                <thead>
                    <tr class="bg-gray-50 text-[10px] uppercase tracking-wider text-gray-400">
                        <th class="px-5 py-4">Nom</th>
                        <th class="px-5 py-4">E-mail</th>
                        <th class="px-5 py-4">Rôle</th>
                        <th class="px-5 py-4">Inscription</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($pharmacy->users as $user)

                        <tr>
                            <td class="px-5 py-4 text-sm font-bold text-gray-800">
                                {{ $user->name }}
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-600">
                                {{ $user->email }}
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-600">
                                {{ ucfirst($user->role) }}
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-600">
                                {{ $user->created_at?->format('d/m/Y') ?? '—' }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center text-sm text-gray-400">
                                Aucun utilisateur enregistré.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
