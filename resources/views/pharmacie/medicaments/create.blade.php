@extends('layouts.app')

@section('title', 'Ajouter un médicament')

@section('content')

<div class="max-w-4xl mx-auto space-y-6">

    <!-- EN-TÊTE -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                <span>Espace pharmacie</span>
                <i data-lucide="chevron-right" class="w-3 h-3"></i>
                <a href="{{ route('pharmacie.medicaments.index') }}" class="hover:text-emerald-600">
                    Médicaments
                </a>
                <i data-lucide="chevron-right" class="w-3 h-3"></i>
                <span class="text-emerald-600 font-semibold">Nouveau produit</span>
            </div>

            <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 tracking-tight">
                Ajouter un médicament
            </h1>
        </div>

        <a href="{{ route('pharmacie.medicaments.index') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 rounded-xl text-sm font-semibold transition">

            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Retour au catalogue

        </a>

    </div>


    <!-- BANDEAU INFORMATION -->
    <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-4 flex items-center gap-4">

        <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
            <i data-lucide="shield-check" class="w-6 h-6"></i>
        </div>

        <div>
            <h3 class="text-sm font-extrabold text-emerald-900">
                Nouveau produit dans votre catalogue
            </h3>

            <p class="text-xs text-emerald-700 mt-1">
                Renseignez les informations du médicament, ses prix et son stock initial.
            </p>
        </div>

    </div>


    <!-- ERREURS DE VALIDATION -->
    @if ($errors->any())

        <div class="bg-red-50 border border-red-200 rounded-2xl p-4">

            <div class="flex items-center gap-2 text-red-700 mb-2">
                <i data-lucide="alert-circle" class="w-5 h-5"></i>

                <h3 class="text-sm font-extrabold">
                    Certaines informations doivent être corrigées
                </h3>
            </div>

            <ul class="list-disc list-inside space-y-1 text-xs text-red-600">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>

    @endif


    <!-- FORMULAIRE -->
    <form method="POST"
          action="{{ route('pharmacie.medicaments.store') }}"
          class="space-y-6">

        @csrf


        <!-- IDENTIFICATION -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

            <div class="px-5 py-5 border-b border-gray-100 flex items-center gap-3">

                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                </div>

                <div>
                    <h2 class="font-extrabold text-gray-900">
                        Identification du médicament
                    </h2>

                    <p class="text-xs text-gray-500 mt-1">
                        Informations générales permettant d'identifier le produit.
                    </p>
                </div>

            </div>


            <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- NOM -->
                <div><label for="nom" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                        Nom du médicament <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">

                        <i data-lucide="pill" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>

                        <input
                            type="text"
                            id="nom"
                            name="nom"
                            value="{{ old('nom') }}"
                            required
                            autofocus
                            placeholder="Exemple : Paracétamol"
                            class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-12 pr-4 py-3 text-sm text-gray-800 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition">

                    </div>

                    @error('nom')
                        <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                    @enderror

                </div>

                <!-- DOSAGE -->
                <div>

                    <label for="dosage" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                        Dosage
                    </label>

                    <div class="relative">

                        <i data-lucide="test-tube" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>

                        <input
                            type="text"
                            id="dosage"
                            name="dosage"
                            value="{{ old('dosage') }}"
                            placeholder="Exemple : 500 mg, 1 g"
                            class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-12 pr-4 py-3 text-sm focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition">

                    </div>

                    @error('dosage')
                        <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                    @enderror

                </div>

            </div>

        </div>


        <!-- PRIX ET STOCK -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

            <div class="px-5 py-5 border-b border-gray-100 flex items-center gap-3">

                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="wallet" class="w-5 h-5"></i>
                </div>

                <div>
                    <h2 class="font-extrabold text-gray-900">
                        Tarification et stock initial
                    </h2>

                    <p class="text-xs text-gray-500 mt-1">
                        Définissez les prix et la quantité disponible au démarrage.
                    </p>
                </div>

            </div>


            <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- PRIX ACHAT -->
                <div>

                    <label for="prix_achat_fcfa" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                        Prix d'achat <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">

                        <i data-lucide="shopping-basket" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>

                        <input
                            type="number"
                            id="prix_achat_fcfa"
                            name="prix_achat_fcfa"
                            value="{{ old('prix_achat_fcfa') }}"
                            min="0"
                            step="1"
                            required
                            placeholder="0"
                            class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-12 pr-20 py-3 text-sm font-semibold focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition">

                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-400">
                            FCFA
                        </span>

                    </div>

                    @error('prix_achat_fcfa')
                        <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                    @enderror

                </div>


                <!-- PRIX VENTE -->
                <div>

                    <label for="prix_vente_fcfa" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                        Prix de vente <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">

                        <i data-lucide="banknote" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>

                        <input
                            type="number"
                            id="prix_vente_fcfa"
                            name="prix_vente_fcfa"
                            value="{{ old('prix_vente_fcfa') }}"
                            min="0"
                            step="1"
                            required
                            placeholder="0"
                            class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-12 pr-20 py-3 text-sm font-semibold focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition">

                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-400">
                            FCFA
                        </span>

                    </div>

                    @error('prix_vente_fcfa')
                        <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                    @enderror

                </div>


                <!-- STOCK INITIAL -->
                <div>

                    <label for="quantite_stock" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                        Stock initial <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">

                        <i data-lucide="boxes" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>

                        <input
                            type="number"
                            id="quantite_stock"
                            name="quantite_stock"
                            value="{{ old('quantite_stock', 0) }}"
                            min="0"
                            step="1"
                            required
                            class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-12 pr-20 py-3 text-sm font-semibold focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition">

                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-400">
                            Unités
                        </span>

                    </div>

                    @error('quantite_stock')
                        <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                    @enderror

                </div>


                <!-- SEUIL ALERTE -->
                <div>

                    <label for="seuil_alerte" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                        Seuil d'alerte stock <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">

                        <i data-lucide="bell-ring" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>

                        <input
                            type="number"
                            id="seuil_alerte"
                            name="seuil_alerte"
                            value="{{ old('seuil_alerte', 5) }}"
                            min="0"
                            step="1"
                            required
                            class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-12 pr-20 py-3 text-sm font-semibold focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition">

                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-400">
                            Unités
                        </span>

                    </div>

                    <p class="text-[11px] text-gray-400 mt-2">
                        Une alerte sera affichée lorsque le stock atteindra ce seuil ou passera en dessous.
                    </p>

                    @error('seuil_alerte')
                        <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                    @enderror

                </div>

            </div>

        </div>


        <!-- CONSEIL -->
        <div class="flex items-start gap-3 bg-blue-50 border border-blue-100 rounded-2xl p-4">

            <i data-lucide="info" class="w-5 h-5 text-blue-600 shrink-0 mt-0.5"></i>

            <p class="text-xs leading-relaxed text-blue-800">
                <strong>Conseil :</strong> vérifiez les prix et le stock initial avant l'enregistrement.
                Le stock initial doit correspondre à la quantité réellement disponible dans votre pharmacie.
            </p>

        </div>


        <!-- ACTIONS -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">

            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">

                <a href="{{ route('pharmacie.medicaments.index') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold text-sm rounded-xl transition">

                    <i data-lucide="x-circle" class="w-4 h-4"></i>
                    Annuler

                </a>


                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-[#16834B] hover:bg-emerald-700 text-white font-extrabold text-sm rounded-xl shadow-lg shadow-emerald-900/10 transition">

                    <i data-lucide="save" class="w-5 h-5"></i>
                    Enregistrer le médicament

                </button>

            </div>

        </div>

    </form>

</div>

@endsection