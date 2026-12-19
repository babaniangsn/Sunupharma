@extends('layouts.guest')

@section('content')
{{-- filepath: resources/views/auth/verify-code.blade.php --}}

<div class="bg-white p-7 sm:p-9 rounded-2xl shadow-2xl border border-gray-100 text-center">

    <!-- ICÔNE -->
    <div class="w-16 h-16 bg-emerald-50 rounded-2xl mx-auto flex items-center justify-center mb-6 border border-emerald-100">

        <i data-lucide="mail-check" class="w-8 h-8 text-emerald-600"></i>

    </div>


    <!-- TITRE -->
    <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">
        Vérification de votre compte
    </h2>

    <p class="text-sm text-gray-500 mt-3 leading-relaxed">
        Pour sécuriser votre officine, veuillez saisir le code de vérification à 6 chiffres envoyé à votre adresse e-mail professionnelle.
    </p>


    <!-- INDICATEUR -->
    <div class="flex items-center justify-center gap-2 mt-5 mb-7">

        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>

        <span class="text-xs font-semibold text-emerald-700">
            Vérification de sécurité obligatoire
        </span>

    </div>


    <!-- CODE DÉMO -->



    <!-- ERREURS -->
    @if ($errors->any())

    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-left">

        <div class="flex items-center gap-2 text-red-700 mb-1">

            <i data-lucide="alert-circle" class="w-5 h-5"></i>

            <span class="text-sm font-bold">
                Code incorrect
            </span>

        </div>

        <p class="text-xs text-red-600 leading-relaxed">
            {{ $errors->first() }}
        </p>

    </div>

    @endif


    <!-- FORMULAIRE VÉRIFICATION -->
    <form method="POST" action="{{ route('verification.verify') }}" id="verification-form">

        @csrf


        <label class="block text-sm font-bold text-gray-700 mb-4">
            Votre code de vérification
        </label>


        <!-- SIX CHIFFRES -->
        <div id="code-inputs" class="flex justify-center gap-2 sm:gap-3 mb-7">

            @for ($i = 0; $i < 6; $i++)

                <input
                type="text"
                name="code[]"
                maxlength="1"
                required
                pattern="[0-9]"
                inputmode="numeric"
                autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}"
                aria-label="Chiffre {{ $i + 1 }} du code"
                class="code-digit w-10 h-12 sm:w-12 sm:h-14 text-center text-xl sm:text-2xl font-extrabold bg-gray-50 border border-gray-200 rounded-xl text-gray-900 outline-none transition focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">

                @endfor

        </div>


        <!-- BOUTON -->
        <button
            type="submit"
            id="verify-button"
            class="w-full flex items-center justify-center gap-2 bg-[#16834B] hover:bg-[#126B3D] text-white font-bold py-3.5 px-5 rounded-xl shadow-lg shadow-emerald-900/10 transition duration-200">

            <i data-lucide="shield-check" class="w-5 h-5"></i>

            Valider mon code

        </button>


        <p class="text-[11px] text-gray-400 mt-4 leading-relaxed">
            Votre code est personnel et ne doit être communiqué à personne.
        </p>

    </form>


    <!-- RENVOI DU CODE -->
    <div class="mt-7 pt-6 border-t border-gray-100">

        <div class="flex items-center justify-center gap-2 mb-3">

            <i data-lucide="mail-question" class="w-4 h-4 text-gray-400"></i>

            <p class="text-xs text-gray-500">
                Vous n'avez pas reçu votre code ?
            </p>

        </div>


        <form method="POST" action="{{ route('verification.resend') }}">

            @csrf

            <button
                type="submit"
                class="inline-flex items-center justify-center gap-2 text-sm font-bold text-emerald-700 hover:text-emerald-800 hover:underline transition">

                <i data-lucide="refresh-cw" class="w-4 h-4"></i>

                Renvoyer un nouveau code

            </button>

        </form>

    </div>


    <!-- INFORMATION -->
    <div class="mt-6 p-3.5 bg-gray-50 rounded-xl flex items-start gap-3 text-left">

        <i data-lucide="clock" class="w-5 h-5 text-gray-400 shrink-0 mt-0.5"></i>

        <p class="text-[11px] text-gray-500 leading-relaxed">
            Pour votre sécurité, le code possède une durée de validité limitée. Si celui-ci expire, demandez-en un nouveau.
        </p>

    </div>
</div>

<!-- GESTION AUTOMATIQUE DES SIX CHIFFRES -->


@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const container = document.getElementById('code-inputs');
        const form = document.getElementById('verification-form');

        if (!container || !form) return;

        const inputs = Array.from(container.querySelectorAll('.code-digit'));

        if (inputs.length !== 6) return;

        if (window.lucide) {
            window.lucide.createIcons();
        }

        inputs.forEach((input, index) => {
            input.addEventListener('input', function () {
                this.value = this.value.replace(/\D/g, '').slice(0, 1);

                if (this.value && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });

            input.addEventListener('keydown', function (event) {
                if (event.key === 'Backspace' && !this.value && index > 0) {
                    inputs[index - 1].focus();
                }

                if (event.key === 'ArrowLeft' && index > 0) {
                    inputs[index - 1].focus();
                }

                if (event.key === 'ArrowRight' && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });

            input.addEventListener('paste', function (event) {
                event.preventDefault();

                const pasted = (event.clipboardData || window.clipboardData)
                    .getData('text')
                    .replace(/\D/g, '')
                    .slice(0, inputs.length);

                pasted.split('').forEach((digit, digitIndex) => {
                    inputs[digitIndex].value = digit;
                });

                const nextEmpty = inputs.find((digitInput) => !digitInput.value);
                (nextEmpty || inputs[inputs.length - 1]).focus();
            });
        });

        form.addEventListener('submit', (event) => {
            const complete = inputs.every((input) => /^\d$/.test(input.value));

            if (!complete) {
                event.preventDefault();
                inputs.find((input) => !input.value)?.focus();
            }
        });

        inputs[0].focus();
    });
</script>
@endpush

@endsection
