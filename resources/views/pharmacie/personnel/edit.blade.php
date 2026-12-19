
@extends('layouts.app')

@section('title', 'Modifier un employé')

@section('content')

<div class="space-y-6">

    {{-- EN-TÊTE --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-blue-100 flex items-center justify-center">
                <i data-lucide="user-round-pen" class="w-6 h-6 text-blue-600"></i>
            </div>

            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold text-[#24213D] tracking-tight">
                    Modifier un employé
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Modifiez les informations du compte employé.
                </p>
            </div>
        </div>

        <a href="{{ route('pharmacie.personnel.index') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-bold rounded-xl transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Retour à la liste
        </a>

    </div>

    {{-- ERREURS --}}
    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200">
            <p class="text-sm font-bold text-red-700 mb-2">
                Veuillez corriger les erreurs suivantes :
            </p>
            <ul class="list-disc pl-5 text-sm text-red-600 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORMULAIRE --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        <div class="px-5 py-5 md:px-6 border-b border-gray-100">
            <h2 class="font-extrabold text-gray-900">
                Informations de l'employé
            </h2>
            <p class="text-xs text-gray-500 mt-1">
                Employé #{{ $employe->id }}
            </p>
        </div>

        <form action="{{ route('pharmacie.personnel.update', $employe->id) }}"
              method="POST"
              class="p-5 md:p-6 space-y-6">

            @csrf
            @method('PUT')

            {{-- NOM --}}
            <div>
                <label for="name" class="block text-sm font-bold text-gray-700 mb-2">
                    Nom complet
                </label>

                <div class="relative">
                    <i data-lucide="user-round" class="w-5 h-5 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2"></i>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $employe->name) }}"
                        required
                        class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-12 pr-4 py-3 text-sm text-gray-800 focus:bg-white focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10 outline-none transition">
                </div>
            </div>

            {{-- EMAIL --}}
            <div>
                <label for="email" class="block text-sm font-bold text-gray-700 mb-2">
                    Adresse e-mail
                </label>

                <div class="relative">
                    <i data-lucide="mail" class="w-5 h-5 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2"></i>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $employe->email) }}"
                        required
                        class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-12 pr-4 py-3 text-sm text-gray-800 focus:bg-white focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10 outline-none transition">
                </div>

                <p class="text-xs text-gray-400 mt-2">
                    Si l'adresse e-mail change, la vérification de cette nouvelle adresse devra être effectuée.
                </p>
            </div>

            {{-- STATUT DE VÉRIFICATION --}}
            <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 flex items-center justify-between gap-3">

                <div>
                    <p class="text-sm font-bold text-gray-800">
                        Vérification de l'adresse e-mail
                    </p>
                    <p class="text-xs text-gray-500 mt-1">
                        État actuel du compte
                    </p>
                </div>

                @if($employe->email_verified_at)
                    <span class="px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold">
                        Vérifié
                    </span>
                @else
                    <span class="px-3 py-1.5 rounded-full bg-amber-50 text-amber-700 text-xs font-bold">
                        En attente
                    </span>
                @endif

            </div>

            {{-- ACTIONS --}}
            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t border-gray-100">

                <a href="{{ route('pharmacie.personnel.index') }}"
                   class="inline-flex items-center justify-center px-5 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-bold rounded-xl transition">
                    Annuler
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white text-sm font-bold rounded-xl shadow-lg transition">
                    <i data-lucide="save" class="w-5 h-5"></i>
                    Enregistrer les modifications
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
