@extends('layouts.app')

@section('title', 'Nouvel approvisionnement')

@section('content')

\<div class="max-w-5xl mx-auto space-y-6">

    ```
    <!-- EN-TÊTE -->
    <div>
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-3">
            <a href="{{ route('pharmacie.dashboard') }}" class="hover:text-emerald-600 transition">
                Tableau de bord
            </a>
            <i data-lucide="chevron-right" class="w-3 h-3"></i>
            <a href="{{ route('pharmacie.achats.index') }}" class="hover:text-emerald-600 transition">
                Approvisionnements
            </a>
            <i data-lucide="chevron-right" class="w-3 h-3"></i>
            <span class="text-emerald-600 font-semibold">Nouvel achat</span>
        </div>

        <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 tracking-tight">
            Nouvel approvisionnement
        </h1>
    </div>


    <!-- CONTENU -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- FORMULAIRE -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-100 flex items-center gap-3">

                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="package-plus" class="w-6 h-6"></i>
                </div>

                <div>
                    <h2 class="font-extrabold text-gray-900">
                        Informations de l'achat
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">
                        Les champs marqués d'un * sont obligatoires.
                    </p>
                </div>

            </div>


            <form method="POST" action="{{ route('pharmacie.achats.store') }}" class="p-6 space-y-6">

                @csrf

                <!-- ERREURS -->
                @if ($errors->any())
                <div class="p-4 rounded-xl bg-red-50 border border-red-200">
                    <div class="flex items-center gap-2 text-red-700 font-bold text-sm mb-2">
                        <i data-lucide="alert-circle" class="w-4 h-4"></i>
                        Vérifiez les informations saisies.
                    </div>

                    <ul class="list-disc list-inside text-xs text-red-600 space-y-1">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif


                <!-- MÉDICAMENT -->
                <div class="space-y-2">

                    <label for="medicament_id" class="block text-xs font-extrabold text-gray-700 uppercase tracking-wide">
                        Médicament à approvisionner <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">

                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                            <i data-lucide="pill" class="w-5 h-5"></i>
                        </div>

                        <select
                            id="medicament_id"
                            name="medicament_id"
                            required
                            class="w-full appearance-none border border-gray-200 bg-gray-50 rounded-xl pl-12 pr-10 py-3.5 text-sm text-gray-800 font-medium focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition @error('medicament_id') @enderror">

                            <option value="">-- Sélectionner un médicament --</option>

                            @foreach ($medicaments as $med)
                            <option
                                value="{{ $med->id }}"
                                data-stock="{{ $med->quantite_stock }}"
                                {{ old('medicament_id') == $med->id ? 'selected' : '' }}>

                                {{ $med->nom }} (Stock actuel : {{ $med->quantite_stock }} u.)

                            </option>
                            @endforeach

                        </select>

                        <div class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                            <i data-lucide="chevron-down" class="w-4 h-4"></i>
                        </div>

                    </div>

                    @error('medicament_id')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                    @enderror

                    <p id="stock-actuel" class="text-xs text-gray-400">
                        Sélectionnez un médicament pour consulter son stock actuel.
                    </p>

                </div>


                <!-- FOURNISSEUR -->
                <div class="space-y-2">

                    <label for="fournisseur" class="block text-xs font-extrabold text-gray-700 uppercase tracking-wide">
                        Fournisseur / Grossiste <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">

                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                            <i data-lucide="truck" class="w-5 h-5"></i>
                        </div>

                        <input
                            type="text"
                            id="fournisseur"
                            name="fournisseur"
                            value="{{ old('fournisseur') }}"
                            placeholder="Ex : Laborex, Ubipharm, COPHASE"
                            required
                            class="w-full border border-gray-200 bg-gray-50 rounded-xl pl-12 pr-4 py-3.5 text-sm text-gray-800 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition @error('fournisseur') @enderror">

                    </div>

                    @error('fournisseur')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                    @enderror

                </div>


                <!-- QUANTITÉ ET PRIX -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    <!-- QUANTITÉ -->
                    <div class="space-y-2">

                        <label for="quantite" class="block text-xs font-extrabold text-gray-700 uppercase tracking-wide">
                            Quantité achetée <span class="text-red-500">*</span>
                        </label>

                        <div class="relative">

                            <div class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                <i data-lucide="package" class="w-5 h-5"></i>
                            </div>

                            <input
                                type="number"
                                id="quantite"
                                name="quantite"
                                value="{{ old('quantite') }}"
                                min="1"
                                step="1"
                                required
                                placeholder="Ex : 100"
                                class="w-full border border-gray-200 bg-gray-50 rounded-xl pl-12 pr-4 py-3.5 text-sm font-semibold text-gray-800 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition @error('quantite') @enderror">

                        </div>

                        @error('quantite')
                        <p class="text-xs text-red-500">{{ $message }}</p>
                        @enderror

                    </div>


                    <!-- PRIX UNITAIRE -->
                    <div class="space-y-2">

                        <label for="prix_achat_unitaire_fcfa" class="block text-xs font-extrabold text-gray-700 uppercase tracking-wide">
                            Prix d'achat unitaire <span class="text-red-500">*</span>
                        </label>

                        <div class="relative">

                            <input
                                type="number"
                                id="prix_achat_unitaire_fcfa"
                                name="prix_achat_unitaire_fcfa"
                                value="{{ old('prix_achat_unitaire_fcfa') }}"
                                min="0"
                                step="1"
                                required
                                placeholder="Ex : 2500"
                                class="w-full border bg-gray-50 rounded-xl px-4 pr-16 py-3.5 text-sm font-semibold text-gray-800 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition @error('prix_achat_unitaire_fcfa') border-red-400 @enderror">

                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-400">
                                FCFA
                            </span>

                        </div>

                        @error('prix_achat_unitaire_fcfa')
                        <p class="text-xs text-red-500">{{ $message }}</p>
                        @enderror

                    </div>

                </div>


                <!-- BOUTONS -->
                <div class="pt-5 border-t border-gray-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

                    <a href="{{ route('pharmacie.achats.index') }}"
                        class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold rounded-xl text-sm transition">

                        <i data-lucide="x" class="w-4 h-4"></i>
                        Annuler

                    </a>

                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-[#16834B] hover:bg-emerald-700 text-white font-extrabold rounded-xl text-sm shadow-lg shadow-emerald-900/10 transition">

                        <i data-lucide="check-circle" class="w-5 h-5"></i>
                        Valider l'approvisionnement

                    </button>

                </div>

            </form>

        </div>


        <!-- RÉCAPITULATIF -->
        <div class="space-y-5">

            <div class="bg-[#0B281E] rounded-2xl p-6 text-white relative overflow-hidden">

                <div class="absolute -right-10 -top-10 w-36 h-36 rounded-full bg-white/5"></div>

                <div class="relative">

                    <div class="flex items-center gap-2 text-emerald-200 mb-5">
                        <i data-lucide="receipt" class="w-5 h-5"></i>
                        <span class="text-xs font-extrabold uppercase tracking-wider">
                            Estimation de l'achat
                        </span>
                    </div>

                    <p class="text-xs text-emerald-100/70 mb-2">
                        Montant total estimé
                    </p>

                    <div class="flex items-baseline gap-2">
                        <span id="montant-total" class="text-3xl font-extrabold tracking-tight">
                            0
                        </span>
                        <span class="text-sm font-bold text-emerald-200">
                            FCFA
                        </span>
                    </div>

                    <div class="h-px bg-white/10 my-5"></div>

                    <div class="flex justify-between text-xs">
                        <span class="text-emerald-100/70">Quantité</span>
                        <span id="resume-quantite" class="font-bold">0 unité</span>
                    </div>

                    <div class="flex justify-between text-xs mt-3">
                        <span class="text-emerald-100/70">Prix unitaire</span>
                        <span id="resume-prix" class="font-bold">0 FCFA</span>
                    </div>

                </div>

            </div>


            <!-- INFORMATION -->
            <div class="bg-blue-50 border border-blue-100 rounded-2xl p-5">

                <div class="flex items-center gap-2 text-blue-700 mb-3">
                    <i data-lucide="info" class="w-5 h-5"></i>
                    <h3 class="text-sm font-extrabold">
                        Information importante
                    </h3>
                </div>

                <p class="text-xs leading-6 text-blue-800/80">
                    Après validation, la quantité achetée sera ajoutée au stock du médicament sélectionné.
                </p>

            </div>


            <!-- RAPPEL -->
            <div class="bg-white border border-gray-200 rounded-2xl p-5">

                <div class="flex items-center gap-3 mb-3">
                    <div class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                    </div>

                    <h3 class="text-sm font-extrabold text-gray-800">
                        Vérification avant validation
                    </h3>
                </div>

                <ul class="space-y-3 text-xs text-gray-500">

                    <li class="flex items-start gap-2">
                        <i data-lucide="check" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                        Vérifiez le médicament sélectionné.
                    </li>

                    <li class="flex items-start gap-2">
                        <i data-lucide="check" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                        Vérifiez la quantité reçue.
                    </li>

                    <li class="flex items-start gap-2">
                        <i data-lucide="check" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                        Vérifiez le prix d'achat unitaire.
                    </li>

                </ul>

            </div>

        </div>

    </div>
    ```

    \
</div>

<!-- CALCUL DU MONTANT ESTIMÉ -->

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const quantiteInput = document.getElementById('quantite');
        const prixInput = document.getElementById('prix_achat_unitaire_fcfa');
        const medicamentSelect = document.getElementById('medicament_id');
        const montantTotal = document.getElementById('montant-total');
        const resumeQuantite = document.getElementById('resume-quantite');
        const resumePrix = document.getElementById('resume-prix');
        const stockActuel = document.getElementById('stock-actuel');

        const formatNombre = (nombre) =>
            new Intl.NumberFormat('fr-FR').format(nombre);

        function actualiserResume() {
            const quantite = Math.max(0, Number(quantiteInput.value) || 0);
            const prix = Math.max(0, Number(prixInput.value) || 0);
            const total = quantite * prix;

            montantTotal.textContent = formatNombre(total);
            resumeQuantite.textContent = formatNombre(quantite) + ' unité(s)';
            resumePrix.textContent = formatNombre(prix) + ' FCFA';
        }

        function actualiserStock() {
            const option = medicamentSelect.options[medicamentSelect.selectedIndex];

            if (!option || !option.value) {
                stockActuel.textContent =
                    'Sélectionnez un médicament pour consulter son stock actuel.';
                return;
            }

            const stock = option.dataset.stock;
            stockActuel.textContent =
                'Stock actuel : ' + formatNombre(Number(stock)) + ' unité(s).';
        }

        // Conservez ici les écouteurs d’événements déjà présents.
    });
</script>

@endsection