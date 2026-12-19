
@extends('layouts.app')

@section('title', 'Gestion du personnel')

@section('content')

<div class="space-y-6">

    {{-- EN-TÊTE --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-8">

        <div class="flex items-center gap-3">
            <div class="hidden sm:flex w-12 h-12 rounded-2xl bg-violet-100 items-center justify-center">
                <i data-lucide="users" class="w-6 h-6 text-violet-600"></i>
            </div>

            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold text-[#24213D] tracking-tight">
                    Gestion du personnel
                </h1>
                <p class="text-sm text-black mt-1.5 font-bold">
                    Gérez les comptes et les accès des employés de votre pharmacie.
                </p>
            </div>
        </div>

        @if($restants > 0)
            <a href="{{ route('pharmacie.personnel.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3.5 bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white text-sm font-bold rounded-xl shadow-lg transition">
                <i data-lucide="user-plus" class="w-5 h-5"></i>
                Ajouter un employé
            </a>
        @else
            <span class="inline-flex items-center justify-center gap-2 px-5 py-3.5 bg-gray-200 text-gray-500 text-sm font-bold rounded-xl cursor-not-allowed">
                <i data-lucide="user-plus" class="w-5 h-5"></i>
                Limite atteinte
            </span>
        @endif

    </div>

    {{-- MESSAGES --}}
    @if(session('status'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-semibold">
            {{ session('status') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm font-semibold">
            {{ session('error') }}
        </div>
    @endif

    {{-- INDICATEURS --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">
                        Comptes utilisés
                    </p>
                    <p class="text-2xl font-extrabold text-gray-900 mt-2">
                        {{ $utilises }}
                    </p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-3">Responsable inclus</p>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">
                        Limite du forfait
                    </p>
                    <p class="text-2xl font-extrabold text-gray-900 mt-2">
                        {{ $limite }}
                    </p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-3">Nombre maximal de comptes</p>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">
                        Places disponibles
                    </p>
                    <p class="text-2xl font-extrabold {{ $restants > 0 ? 'text-emerald-600' : 'text-red-600' }} mt-2">
                        {{ $restants }}
                    </p>
                </div>
                <div class="w-11 h-11 rounded-xl {{ $restants > 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600' }} flex items-center justify-center">
                    <i data-lucide="user-check" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-3">Comptes encore disponibles</p>
        </div>

    </div>

    {{-- INFORMATIONS SUR LA LIMITE --}}
    <div class="bg-violet-50 border border-violet-100 rounded-2xl p-4 flex items-start gap-3">
        <i data-lucide="info" class="w-5 h-5 text-violet-600 shrink-0 mt-0.5"></i>
        <p class="text-sm text-violet-800">
            Le compte du responsable est inclus dans la limite de votre forfait.
            Vous pouvez ajouter {{ $restants }} employé(s) supplémentaire(s).
        </p>
    </div>

    {{-- LISTE DES EMPLOYÉS --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        <div class="px-5 py-5 md:px-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="contact-round" class="w-5 h-5"></i>
                </div>

                <div>
                    <h2 class="font-extrabold text-gray-900">
                        Liste des employés
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">
                        Consultez et gérez les comptes de votre équipe.
                    </p>
                </div>
            </div>

            <span class="inline-flex items-center gap-2 px-3 py-2 bg-gray-50 border border-gray-100 rounded-lg text-xs font-bold text-gray-600">
                <i data-lucide="users" class="w-4 h-4 text-emerald-600"></i>
                {{ $employes->total() }} employé(s)
            </span>

        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">

                <thead class="bg-gray-50 text-gray-500 uppercase text-[10px] font-bold tracking-wider border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-4">Employé</th>
                        <th class="px-5 py-4">Adresse e-mail</th>
                        <th class="px-5 py-4">Vérification</th>
                        <th class="px-5 py-4">Date d'ajout</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($employes as $employe)

                        <tr class="hover:bg-gray-50/70 transition">

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-violet-100 text-violet-600 flex items-center justify-center shrink-0">
                                        <i data-lucide="user-round" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-extrabold text-gray-900">
                                            {{ $employe->name }}
                                        </p>
                                        <p class="text-[11px] text-gray-400 mt-1">
                                            Employé #{{ $employe->id }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                <span class="text-xs font-semibold text-gray-700">
                                    {{ $employe->email }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                @if($employe->email_verified_at)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Vérifié
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-full text-[10px] font-extrabold bg-amber-50 text-amber-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        En attente
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="text-xs text-gray-600">
                                    {{ $employe->created_at?->format('d/m/Y') ?? '-' }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">

                                    <a href="{{ route('pharmacie.personnel.edit', $employe->id) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg text-xs font-bold transition">
                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                        Modifier
                                    </a>

                                    <form action="{{ route('pharmacie.personnel.destroy', $employe->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Voulez-vous vraiment supprimer ce compte employé ?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 px-3 py-2 bg-red-50 hover:bg-red-100 text-red-700 rounded-lg text-xs font-bold transition">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            Supprimer
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center">

                                    <div class="w-16 h-16 rounded-2xl bg-gray-100 text-gray-400 flex items-center justify-center mb-4">
                                        <i data-lucide="users" class="w-8 h-8"></i>
                                    </div>

                                    <h3 class="text-sm font-extrabold text-gray-800">
                                        Aucun employé enregistré
                                    </h3>

                                    <p class="text-xs text-gray-400 mt-2 max-w-sm">
                                        Ajoutez votre premier employé pour commencer à gérer votre équipe.
                                    </p>

                                    @if($restants > 0)
                                        <a href="{{ route('pharmacie.personnel.create') }}"
                                           class="mt-5 inline-flex items-center gap-2 px-4 py-2.5 bg-[#16834B] hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition">
                                            <i data-lucide="user-plus" class="w-4 h-4"></i>
                                            Ajouter un employé
                                        </a>
                                    @endif

                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="px-5 py-4 border-t border-gray-100 bg-gray-50/50">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                <p class="text-xs text-gray-500">
                    Affichage de
                    <span class="font-bold text-gray-700">{{ $employes->firstItem() ?? 0 }}</span>
                    à
                    <span class="font-bold text-gray-700">{{ $employes->lastItem() ?? 0 }}</span>
                    sur
                    <span class="font-bold text-gray-700">{{ $employes->total() }}</span>
                    employé(s).
                </p>

                <div>
                    {{ $employes->links() }}
                </div>

            </div>
        </div>

    </div>

</div>

@endsection
