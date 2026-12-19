@extends('layouts.guest')

@section('content')
<style>
    ::placeholder{
        font-weight: bold;
        color: white;
    }
</style>

<div class="min-h-[85vh] w-full flex items-center justify-center px-4 py-8">

    <div class="w-full max-w-md relative">

        {{-- EFFETS LUMINEUX --}}
        <div class="absolute -top-16 -left-16 w-48 h-48 bg-violet-600/20 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-16 -right-16 w-48 h-48 bg-indigo-600/20 rounded-full blur-3xl"></div>

        {{-- CARTE DE CONNEXION --}}
        <div class="relative overflow-hidden rounded-[28px] border border-violet-400/20 bg-[#17162d]/95 shadow-2xl shadow-black/40 backdrop-blur-xl p-6 sm:p-9">

            {{-- LOGO --}}
            <div class="flex justify-center mb-3">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center shadow-lg shadow-green-600/40">
                    <!-- <i data-lucide="layers" class="w-7 h-7 text-white"></i> -->
                    <img src="{{ asset('img/logo-url.png') }}" alt="SunuPharma" class="w-full h-full object-contain rounded-2xl">
                </div>
            </div>

            {{-- TITRE --}}
            <div class="text-center mb-2">
                <h2 class="text-3xl font-extrabold text-white tracking-tight">
                    Bienvenue !
                </h2>

                <p class="text-sm text-slate-400 mt-2">
                    Connectez-vous à votre espace SunuPharma
                </p>
            </div>

            {{-- ERREURS --}}
            @if ($errors->any())
            <div class="mb-5 p-3 rounded-xl border border-red-500/30 bg-red-500/10">
                <div class="flex items-center gap-2 text-red-300">
                    <i data-lucide="alert-circle" class="w-4 h-4"></i>
                    <span class="text-xs font-semibold">
                        {{ $errors->first() }}
                    </span>
                </div>
            </div>
            @endif

            {{-- FORMULAIRE --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-5">

                @csrf

                {{-- EMAIL --}}
                <div>
                    <!-- <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                    Adresse électronique
                </label> -->

                    <div class="relative">
                        <i data-lucide="mail" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"></i>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="vous@exemple.com"
                            required
                            autofocus
                            autocomplete="email"
                            class="w-full h-13 pl-12 pr-4 py-3.5 rounded-xl bg-white/10 border border-white/10 text-white text-sm outline-none transition focus:border-violet-500 focus:bg-white/[0.13] focus:ring-2 focus:ring-violet-500/20 @error('email') border-red-400 @enderror">
                    </div>

                    @error('email')
                    <p class="text-xs text-red-400 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- MOT DE PASSE --}}
                <div>
                    <!-- <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                    Mot de passe
                </label> -->

                    <div class="relative">
                        <i data-lucide="lock" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"></i>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Saisissez votre mot de passe"
                            required
                            autocomplete="current-password"
                            class="w-full h-13 pl-12 pr-12 py-3.5 rounded-xl bg-white/10 border border-white/10 text-white text-sm outline-none transition focus:border-violet-500 focus:bg-white/[0.13] focus:ring-2 focus:ring-violet-500/20">

                        <button
                            type="button"
                            id="toggle-password"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-emerald-300 transition"
                            aria-label="Afficher le mot de passe"
                            aria-pressed="false">

                            <i data-lucide="eye" id="password-icon" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>

                {{-- SE SOUVENIR DE MOI --}}
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-xs text-slate-400 cursor-pointer">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            class="w-4 h-4 rounded border-white/20 bg-white/10 text-violet-600 focus:ring-violet-500">
                        Se souvenir de moi
                    </label>
                </div>

                {{-- BOUTON CONNEXION --}}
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
                    class="w-full py-3.5 rounded-xl bg-gradient-to-r from-green-600 to-green-600 hover:from-green-500 hover:to-green-500 text-white font-bold text-sm shadow-lg shadow-emerald-900/40 transition duration-300 hover:-translate-y-0.5 flex items-center justify-center gap-2">

                    <i data-lucide="log-in" class="w-5 h-5"></i>
                    Se connecter
                </button>
                </div>

            </form>

        {{-- SÉPARATEUR --}}
        <div class="flex items-center gap-4 my-2">
            <!-- <div class="flex-1 h-px bg-white/10"></div>
            <span class="text-[11px] text-slate-500">ACCÈS SÉCURISÉ</span>
            <div class="flex-1 h-px bg-white/10"></div> -->
        </div>

            {{-- INSCRIPTION --}}
            <p class="text-center text-xs text-slate-400">
                Vous n'avez pas encore de compte ?

                <a href="{{ route('register') }}"
                    class="font-bold text-violet-400 hover:text-green-300 transition">
                    Créer un compte
                </a>
            </p>

        </div>

        {{-- COPYRIGHT --}}
        <!-- <p class="text-center text-[10px] text-slate-500 mt-5">
        © {{ date('Y') }} SunuPharma · Tous droits réservés.
    </p> -->

    </div>

</div>

{{-- SCRIPT --}}
@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const passwordInput = document.getElementById('password');
        const toggleButton = document.getElementById('toggle-password');
        const passwordIcon = document.getElementById('password-icon');
        if (window.lucide) {
            window.lucide.createIcons();
        }
        if (passwordInput && toggleButton && passwordIcon) {
            toggleButton.addEventListener('click', function() {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                passwordIcon.setAttribute('data-lucide', isPassword ? 'eye-off' : 'eye');
                toggleButton.setAttribute('aria-label', isPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
                toggleButton.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
                if (window.lucide) {
                    window.lucide.createIcons();
                }
            });
        }
    });
</script>

@endpush

@endsection