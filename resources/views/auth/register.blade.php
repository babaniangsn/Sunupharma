@extends('layouts.guest')

@section('title', 'Créer un compte')

@section('content')
<style>
    ::placeholder{
        font-weight: bold;
    }
</style>

<div class="min-h-screen flex items-center justify-center px-3 py-5 sm:px-5">

    <div class="w-full max-w-7xl relative">

        {{-- EFFETS LUMINEUX --}}
        <div class="absolute -top-10 -left-10 w-40 h-40 bg-violet-600/20 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-indigo-600/20 rounded-full blur-3xl"></div>

        {{-- CARTE PRINCIPALE --}}
        <div class="relative bg-[#17162d]/95 border border-violet-400/20 rounded-3xl shadow-2xl shadow-black/40 p-5 sm:p-3 lg:p-">

            {{-- TITRE --}}

            {{-- LOGO --}}
            <div class="flex justify-center mb-3">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center shadow-lg shadow-green-600/30">
                    <img src="{{ asset('img/logo-url.png') }}" alt="SunuPharma" class="w-full h-full object-contain rounded-xl">
                </div>
            </div>

            {{-- TITRE --}}
            <div class="text-center mb-5">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white">
                    Créer un compte
                </h1>

                <p class="text-xs sm:text-sm text-slate-400 mt-1">
                    Rejoignez SunuPharma et simplifiez la gestion de votre officine.
                </p>
            </div>

            {{-- ESSAI GRATUIT --}}
            <div class="flex items-center gap-3 p-3 rounded-xl bg-green-500/10 border border-violet-400/20 mb-5">

                <div class="w-9 h-9 rounded-lg bg-violet-500/20 flex items-center justify-center shrink-0">
                    <i data-lucide="gift" class="w-4 h-4 text-violet-300"></i>
                </div>

                <div>
                    <p class="text-xs font-extrabold text-violet-200">
                        14 jours d'essai gratuit
                    </p>
                    <p class="text-[11px] text-slate-400 mt-1">
                        Découvrez toutes les fonctionnalités de SunuPharma.
                    </p>
                </div>

            </div>

            {{-- ERREURS --}}
            @if ($errors->any())
            <div class="mb-5 p-3 rounded-xl border border-red-500/30 bg-red-500/10">

                <p class="text-xs font-bold text-red-300 mb-2">
                    Vérifiez les informations saisies.
                </p>

                <ul class="text-xs text-red-300 space-y-1 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
            @endif

            {{-- FORMULAIRE --}}
            <form method="POST" action="{{ route('register') }}">

                @csrf

                {{-- DEUX COLONNES --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8" style=>

                    {{-- COLONNE GAUCHE : OFFICINE --}}
                    <section>

                        <div class="flex items-center gap-3 mb-5 pb-3 border-b border-white/10">

                            <div class="w-9 h-9 rounded-xl bg-violet-500/20 flex items-center justify-center">
                                <i data-lucide="building-2" class="w-5 h-5 text-violet-300"></i>
                            </div>

                            <div>
                                <h2 class="text-sm font-extrabold text-white">
                                    Informations de l'officine
                                </h2>

                                <p class="text-[11px] text-slate-400">
                                    Présentez votre pharmacie.
                                </p>
                            </div>

                        </div>

                        {{-- NOM PHARMACIE --}}
                        <div class="mb-4">

                            <!-- <label for="nom_pharmacie" class="block text-xs font-bold text-slate-300 mb-2">
                                Nom de la pharmacie
                            </label> -->

                            <div class="relative">
                                <i data-lucide="hospital" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>

                                <input
                                    type="text"
                                    id="nom_pharmacie"
                                    name="nom_pharmacie"
                                    value="{{ old('nom_pharmacie') }}"
                                    required
                                    placeholder="Nom de la Pharmacie"
                                    class="w-full pl-10 pr-3 py-3 rounded-xl bg-white/10 border border-white/10 text-white text-sm outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                            </div>

                            @error('nom_pharmacie')
                            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                            @enderror

                        </div>

                        {{-- ADRESSE --}}
                        <div class="mb-4">

                            <!-- <label for="adresse" class="block text-xs font-bold text-slate-300 mb-2">
                                Adresse de l'officine
                            </label> -->

                            <div class="relative">
                                <i data-lucide="map-pin" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>

                                <input
                                    type="text"
                                    id="adresse"
                                    name="adresse"
                                    value="{{ old('adresse') }}"
                                    required
                                    placeholder="Adresse"
                                    class="w-full pl-10 pr-3 py-3 rounded-xl bg-white/10 border border-white/10 text-white text-sm outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                            </div>

                            @error('adresse')
                            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                            @enderror

                        </div>

                        {{-- TÉLÉPHONE --}}
                        <div>

                            <!-- <label for="telephone" class="block text-xs font-bold text-slate-300 mb-2">
                                Téléphone de l'officine
                            </label> -->

                            <div class="relative">
                                <i data-lucide="phone" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>

                                <input
                                    type="tel"
                                    id="telephone"
                                    name="telephone"
                                    value="{{ old('telephone') }}"
                                    required
                                    placeholder="Numero de Téléphone"
                                    class="w-full pl-10 pr-3 py-3 rounded-xl bg-white/10 border border-white/10 text-white text-sm outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                            </div>

                            @error('telephone')
                            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                            @enderror

                        </div>

                    </section>


                    <!-- _______________________________________________________________________________________ -->

                    {{-- COLONNE DROITE : RESPONSABLE --}}
                    <section class="md:border-l md:border-white/10 md:pl-8">

                        <div class="flex items-center gap-3 mb-5 pb-3 border-b border-white/10">

                            <div class="w-9 h-9 rounded-xl bg-indigo-500/20 flex items-center justify-center">
                                <i data-lucide="user-round" class="w-5 h-5 text-indigo-300"></i>
                            </div>

                            <div>
                                <h2 class="text-sm font-extrabold text-white">
                                    Compte du responsable
                                </h2>

                                <p class="text-[11px] text-slate-400">
                                    Vos identifiants de connexion.
                                </p>
                            </div>

                        </div>

                        {{-- NOM RESPONSABLE --}}
                        <div class="mb-3">

                            <!-- <label for="name" class="block text-xs font-bold text-slate-300 mb-2">
                                Nom complet
                            </label> -->

                            <div class="relative">
                                <i data-lucide="user" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    required
                                    placeholder="Nom complet"
                                    autocomplete="name"
                                    class="w-full pl-10 pr-3 py-3 rounded-xl bg-white/10 border border-white/10 text-white text-sm outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                            </div>

                            @error('name')
                            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                            @enderror

                        </div>

                        {{-- EMAIL --}}
                        <div class="mb-3">

                            <!-- <label for="email" class="block text-xs font-bold text-slate-300 mb-2">
                                Adresse électronique
                            </label> -->

                            <div class="relative">
                                <i data-lucide="mail" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    placeholder="exemple@pharmacie.sn"
                                    autocomplete="email"
                                    class="w-full pl-10 pr-3 py-3 rounded-xl bg-white/10 border border-white/10 text-white text-sm outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                            </div>

                            @error('email')
                            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                            @enderror

                        </div>

                        {{-- MOT DE PASSE --}}
                        <div class="mb-3">

                            <!-- <label for="password" class="block text-xs font-bold text-slate-300 mb-2">
                                Mot de passe
                            </label> -->

                            <div class="relative">
                                <i data-lucide="lock" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    required
                                    placeholder="Créer un mot de passe"
                                    autocomplete="new-password"
                                    class="w-full pl-10 pr-10 py-3 rounded-xl bg-white/10 border border-white/10 text-white text-sm outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">

                                <button
                                    type="button"
                                    onclick="toggleRegisterPassword('password', 'eye-password')"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-emerald-300"
                                    aria-label="Afficher ou masquer le mot de passe">

                                    <i data-lucide="eye" id="eye-password" class="w-4 h-4"></i>

                                </button>
                            </div>

                            @error('password')
                            <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                            @enderror

                        </div>

                        {{-- CONFIRMATION --}}
                        <div>
                            <div class="relative">
                                <i data-lucide="shield-check" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>

                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    required
                                    placeholder="Confirmer votre mot de passe"
                                    autocomplete="new-password"
                                    class="w-full pl-10 pr-10 py-3 rounded-xl bg-white/10 border border-white/10 text-white text-sm outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">

                                <button
                                    type="button"
                                    onclick="toggleRegisterPassword('password_confirmation', 'eye-confirmation')"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-emerald-300"
                                    aria-label="Afficher ou masquer la confirmation du mot de passe">

                                    <i data-lucide="eye" id="eye-confirmation" class="w-4 h-4"></i>

                                </button>
                            </div>

                        </div>

                    </section>

                </div>

                {{-- BOUTON EN BAS DES DEUX COLONNES --}}
                <div class="mt-4 pt-2">





                    {{-- BOUTON RETOUR ACCUEIL --}}
                    <div class="flex justify-start mb-5 gap-2">
                        <a href="{{ url('/') }}"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl
                            border border-white/10 bg-white/5
                            text-sm font-medium text-slate-300 hover:bg-emerald-500/10 hover:text-emerald-300 
                            hover:border-emerald-400/30 transition duration-300">
                            <i data-lucide="arrow-left" class="w-4 h-4"></i>
                            Accueil
                        </a>

                        <button
                            type="submit"
                            class="w-full py-3.5 rounded-xl bg-gradient-to-r from-green-600 to-green-600 hover:from-green-500 hover:to-green-500 text-white font-extrabold text-sm shadow-lg shadow-emerald-900/40 transition duration-300 hover:-translate-y-0.5 flex items-center justify-center gap-2">

                            <i data-lucide="user-plus" class="w-5 h-5"></i>

                            Créer mon compte

                        </button>
                    </div>

                    <!-- <p class="text-center text-xs text-slate-400 mt-3">
                        En créant votre compte, vous pourrez accéder à votre espace de gestion SunuPharma.
                    </p> -->

                </div>

            </form>


            <div class=" mt-2 pt-2 text-center">

                {{-- LIEN CONNEXION --}}
                <p class="text-sm text-slate-400">
                    Vous avez déjà un compte ?

                    <a href="{{ route('login') }}" class="font-bold text-violet-400 hover:text-green-300 transition">
                        Se connecter
                    </a>
                </p>

            </div>

        </div>

        {{-- COPYRIGHT --}}
        <!-- <p class="text-center text-[10px] text-slate-500 mt-4">
            © {{ date('Y') }} SunuPharma · Tous droits réservés.
        </p> -->

    </div>

</div>

@endsection

@push('scripts')

<script>
    function toggleRegisterPassword(inputId, iconId) {

        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (!input || !icon) return;

        if (input.type === 'password') {
            input.type = 'text';
            icon.setAttribute('data-lucide', 'eye-off');
        } else {
            input.type = 'password';
            icon.setAttribute('data-lucide', 'eye');
        }

        if (window.lucide) {
            lucide.createIcons();
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        if (window.lucide) {
            lucide.createIcons();
        }
    });
</script>

@endpush