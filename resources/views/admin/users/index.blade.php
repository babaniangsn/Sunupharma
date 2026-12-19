
@extends('layouts.admin')

@section('title', 'Gestion des utilisateurs')

@section('content')

<div class="space-y-6">

    <!-- EN-TÊTE -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-800">
                Gestion des utilisateurs
            </h1>
            <p class="text-sm text-black mt-1 font-bold">
                Consultez et surveillez les comptes de toute la plateforme.
            </p>
        </div>

        <div class="flex items-center gap-2 text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-100 px-4 py-2.5 rounded-xl">
            <i data-lucide="users" class="w-4 h-4"></i>
            Administration globale
        </div>
    </div>

    <!-- STATISTIQUES -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold text-slate-500">Total utilisateurs</p>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="text-3xl font-extrabold text-slate-800 mt-4">
                {{ number_format($totalUsers, 0, ',', ' ') }}
            </p>
            <p class="text-xs text-slate-400 mt-1">Tous les comptes</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold text-slate-500">Responsables</p>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="user-check" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="text-3xl font-extrabold text-slate-800 mt-4">
                {{ number_format($totalResponsables, 0, ',', ' ') }}
            </p>
            <p class="text-xs text-slate-400 mt-1">Responsables de pharmacie</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold text-slate-500">Employés</p>
                <div class="w-10 h-10 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center">
                    <i data-lucide="contact-round" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="text-3xl font-extrabold text-slate-800 mt-4">
                {{ number_format($totalEmployes, 0, ',', ' ') }}
            </p>
            <p class="text-xs text-slate-400 mt-1">Employés de pharmacie</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold text-slate-500">Superadministrateurs</p>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="text-3xl font-extrabold text-slate-800 mt-4">
                {{ number_format($totalSuperAdmins, 0, ',', ' ') }}
            </p>
            <p class="text-xs text-slate-400 mt-1">Administrateurs plateforme</p>
        </div>

    </div>

    <!-- RECHERCHE ET FILTRES -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">

        <div class="flex items-center gap-2 mb-5">
            <i data-lucide="filter" class="w-5 h-5 text-emerald-600"></i>
            <h2 class="font-extrabold text-slate-800 text-sm">
                Recherche et filtres
            </h2>
        </div>

        <form method="GET" action="{{ route('admin.users.index') }}"
              class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-2">
                    Nom ou adresse e-mail
                </label>
                <div class="relative">
                    <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Rechercher..."
                           class="w-full pl-9 pr-3 py-3 rounded-xl border border-slate-200 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-2">
                    Pharmacie
                </label>
                <select name="pharmacy_id"
                        class="w-full px-3 py-3 rounded-xl border border-slate-200 text-sm outline-none focus:border-emerald-500">
                    <option value="">Toutes les pharmacies</option>
                    @foreach ($pharmacies as $pharmacy)
                        <option value="{{ $pharmacy->id }}"
                            {{ request('pharmacy_id') == $pharmacy->id ? 'selected' : '' }}>
                            {{ $pharmacy->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-2">
                    Rôle
                </label>
                <select name="role"
                        class="w-full px-3 py-3 rounded-xl border border-slate-200 text-sm outline-none focus:border-emerald-500">
                    <option value="">Tous les rôles</option>
                    <option value="responsable" {{ request('role') === 'responsable' ? 'selected' : '' }}>
                        Responsable
                    </option>
                    <option value="employe" {{ request('role') === 'employe' ? 'selected' : '' }}>
                        Employé
                    </option>
                    <option value="super_admin" {{ request('role') === 'super_admin' ? 'selected' : '' }}>
                        Superadministrateur
                    </option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-2">
                    Vérification e-mail
                </label>
                <select name="verification"
                        class="w-full px-3 py-3 rounded-xl border border-slate-200 text-sm outline-none focus:border-emerald-500">
                    <option value="">Tous</option>
                    <option value="verifie" {{ request('verification') === 'verifie' ? 'selected' : '' }}>
                        Vérifié
                    </option>
                    <option value="non_verifie" {{ request('verification') === 'non_verifie' ? 'selected' : '' }}>
                        Non vérifié
                    </option>
                </select>
            </div>

            <div class="sm:col-span-2 xl:col-span-4 flex flex-wrap items-center gap-3">
                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-emerald-600 text-white text-xs font-extrabold hover:bg-emerald-700 transition">
                    <i data-lucide="search" class="w-4 h-4"></i>
                    Appliquer les filtres
                </button>

                <a href="{{ route('admin.users.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-slate-100 text-slate-600 text-xs font-bold hover:bg-slate-200 transition">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                    Réinitialiser
                </a>
            </div>

        </form>
    </div>

    <!-- TABLEAU DES UTILISATEURS -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-extrabold text-slate-800">
                    Tous les utilisateurs
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    Liste des comptes enregistrés sur SunuPharma.
                </p>
            </div>

            <span class="text-xs font-bold text-slate-500 bg-slate-100 px-3 py-2 rounded-lg">
                {{ $users->total() }} résultat(s)
            </span>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-4 text-[10px] font-extrabold uppercase text-slate-500">Utilisateur</th>
                        <th class="px-5 py-4 text-[10px] font-extrabold uppercase text-slate-500">Pharmacie</th>
                        <th class="px-5 py-4 text-[10px] font-extrabold uppercase text-slate-500">Rôle</th>
                        <th class="px-5 py-4 text-[10px] font-extrabold uppercase text-slate-500">Vérification</th>
                        <th class="px-5 py-4 text-[10px] font-extrabold uppercase text-slate-500">Inscription</th>
                        <th class="px-5 py-4 text-right text-[10px] font-extrabold uppercase text-slate-500">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($users as $user)

                        <tr class="hover:bg-slate-50 transition">

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-slate-600 font-extrabold text-sm shrink-0">
                                        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                                    </div>

                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-slate-800">
                                            {{ $user->name }}
                                        </p>
                                        <p class="text-xs text-slate-400 truncate">
                                            {{ $user->email }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                @if ($user->pharmacy)
                                    <p class="text-xs font-bold text-slate-700">
                                        {{ $user->pharmacy->nom }}
                                    </p>
                                    <p class="text-[10px] text-slate-400">
                                        {{ $user->pharmacy->telephone ?? 'Téléphone non renseigné' }}
                                    </p>
                                @else
                                    <span class="text-xs text-slate-400">
                                        Aucune pharmacie
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                @if ($user->role === 'super_admin')
                                    <span class="inline-flex px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 text-[10px] font-extrabold">
                                        Superadministrateur
                                    </span>
                                @elseif ($user->role === 'responsable')
                                    <span class="inline-flex px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-[10px] font-extrabold">
                                        Responsable
                                    </span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-[10px] font-extrabold">
                                        Employé
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                @if ($user->email_verified_at)
                                    <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700">
                                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                                        Vérifié
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-600">
                                        <i data-lucide="clock" class="w-4 h-4"></i>
                                        Non vérifié
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <p class="text-xs font-semibold text-slate-600">
                                    {{ $user->created_at?->format('d/m/Y') ?? '—' }}
                                </p>
                                <p class="text-[10px] text-slate-400">
                                    {{ $user->created_at?->format('H:i') }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('admin.users.show', $user) }}"
                                   class="inline-flex items-center gap-2 px-3 py-2 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 rounded-lg text-xs font-bold transition">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                    Détails
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <i data-lucide="users" class="w-10 h-10 text-slate-300 mb-3"></i>
                                    <p class="text-sm font-bold text-slate-600">
                                        Aucun utilisateur trouvé
                                    </p>
                                    <p class="text-xs text-slate-400 mt-1">
                                        Modifiez vos critères de recherche.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        <!-- PAGINATION -->
        @if ($users->hasPages())
            <div class="p-5 border-t border-slate-100">
                {{ $users->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
