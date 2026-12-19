
@extends('layouts.app')

@section('title', 'Ajouter un employé')

@section('content')

<div class="space-y-6">

    {{-- EN-TÊTE --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-violet-100 flex items-center justify-center">
                <i data-lucide="user-plus" class="w-6 h-6 text-violet-600"></i>
            </div>

            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold text-[#24213D] tracking-tight">
                    Ajouter un employé
                </h1>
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
                Informations du compte
            </h2>
            <p class="text-xs text-gray-500 mt-1">
                Renseignez les informations nécessaires à la création du compte.
            </p>
        </div>

        <form action="{{ route('pharmacie.personnel.store') }}" method="POST" class="p-5 md:p-6 space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- NOM --}}
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-bold text-gray-700 mb-2">
                        Nom complet
                    </label>

                    <div class="relative">
                        <i data-lucide="user-round" class="w-5 h-5 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2"></i>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Exemple : Mamadou Diop"
                            required
                            class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-12 pr-4 py-3 text-sm text-gray-800 focus:bg-white focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10 outline-none transition">
                    </div>
                </div>

                {{-- EMAIL --}}
                <div class="md:col-span-2">
                    <label for="email" class="block text-sm font-bold text-gray-700 mb-2">
                        Adresse e-mail
                    </label>

                    <div class="relative">
                        <i data-lucide="mail" class="w-5 h-5 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2"></i>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="employe@exemple.com"
                            required
                            class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-12 pr-4 py-3 text-sm text-gray-800 focus:bg-white focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10 outline-none transition">
                    </div>

                    <p class="text-xs text-gray-400 mt-2">
                        Un code de vérification sera envoyé à cette adresse.
                    </p>
                </div>

                {{-- MOT DE PASSE --}}
                <div>
                    <label for="password" class="block text-sm font-bold text-gray-700 mb-2">
                        Mot de passe
                    </label>

                    <div class="relative">
                        <i data-lucide="lock" class="w-5 h-5 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2"></i>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            minlength="8"
                            placeholder="Minimum 8 caractères"
                            class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-12 pr-4 py-3 text-sm text-gray-800 focus:bg-white focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10 outline-none transition">
                    </div>
                </div>

                {{-- CONFIRMATION --}}
                <div>
                    <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-2">
                        Confirmer le mot de passe
                    </label>

                    <div class="relative">
                        <i data-lucide="lock-keyhole" class="w-5 h-5 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2"></i>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            required
                            minlength="8"
                            placeholder="Confirmer le mot de passe"
                            class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-12 pr-4 py-3 text-sm text-gray-800 focus:bg-white focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10 outline-none transition">
                    </div>
                </div>

            </div>

            {{-- INFORMATION --}}
            <div class="p-4 rounded-xl bg-violet-50 border border-violet-100 flex items-start gap-3">
                <i data-lucide="info" class="w-5 h-5 text-violet-600 shrink-0 mt-0.5"></i>
                <p class="text-xs text-violet-800 leading-relaxed">
                    Le compte sera associé à votre pharmacie avec le rôle Employé.
                    L'employé devra vérifier son adresse e-mail avant d'accéder à son espace.
                </p>
            </div>

            {{-- ACTIONS --}}
            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t border-gray-100">

                <a href="{{ route('pharmacie.personnel.index') }}"
                   class="inline-flex items-center justify-center px-5 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-bold rounded-xl transition">
                    Annuler
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white text-sm font-bold rounded-xl shadow-lg transition">
                    <i data-lucide="user-plus" class="w-5 h-5"></i>
                    Créer le compte
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
