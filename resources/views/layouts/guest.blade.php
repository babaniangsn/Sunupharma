<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0b0b18">

    <title>
        @hasSection('title')
            @yield('title') | SunuPharma
        @else
            {{ config('app.name', 'SunuPharma') }} — Gestion de pharmacie
        @endif
    </title>

    <meta name="description" content="SunuPharma, votre solution intelligente de gestion de pharmacie au Sénégal et en Afrique.">

    <link rel="icon" type="image/png" href="{{ asset('img/logo-url.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('img/logo-url.png') }}">

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Police Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    {{-- Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        .auth-background {
            background:
                radial-gradient(circle at 15% 15%, rgba(124, 58, 237, 0.18), transparent 35%),
                radial-gradient(circle at 85% 80%, rgba(79, 70, 229, 0.16), transparent 35%),
                linear-gradient(135deg, #090916 0%, #111025 50%, #0b1020 100%);
                
        }

        .auth-glow {
            position: absolute;
            border-radius: 9999px;
            filter: blur(90px);
            pointer-events: none;
        }

        .auth-logo {
            transition: transform .3s ease;
        }

        .auth-logo:hover {
            transform: translateY(-3px);
        }

        ::selection {
            background: rgba(139, 92, 246, .35);
            color: white;
        }
    </style>
</head>

<body class="auth-background h-screen flex flex-col items-center justify-center px-4 py-2 text-white antialiased relative overflow-x-hidden">

    {{-- HALOS LUMINEUX --}}
    <div class="auth-glow w-72 h-72 bg-violet-600/20 top-0 left-0"></div>
    <div class="auth-glow w-80 h-80 bg-indigo-600/20 bottom-0 right-0"></div>
    <div class="auth-glow w-48 h-48 bg-purple-500/10 top-1/2 right-1/3"></div>

    {{-- CONTENU PRINCIPAL --}}
    <main class="relative z-10 w-full mx-auto" style="max-width: 800px;">
        

        {{-- IDENTITÉ SUNUPHARMA --}}
        <!-- <div class="text-center mb-7">

            <a href="{{ route('home') }}"
                class="auth-logo inline-flex items-center justify-center">

                <img
                    src="{{ asset('img/logo-site.png') }}"
                    alt="SunuPharma"
                    class="w-36 sm:w-40 h-auto object-contain">
            </a>

            <p class="text-xs text-violet-200/70 mt-3">
                Votre pharmacie, notre priorité.
            </p>

        </div> -->

        {{-- CONTENU DES PAGES D'AUTHENTIFICATION --}}
        <div class="w-full">
            @yield('content')
        </div>

        {{-- PIED DE PAGE --}}
        <!-- <footer class="mt-0 text-center space-y-3">

            <div class="flex items-center justify-center gap-2 text-[11px] text-slate-400">
                <span class="w-1.5 h-1.5 rounded-full bg-violet-400"></span>
                <span>Une plateforme pensée pour les professionnels de santé.</span>
            </div>

            <p class="text-[10px] text-slate-500">
                &copy; {{ date('Y') }} SunuPharma. Tous droits réservés.
            </p>

        </footer> -->

    </main>

    {{-- SCRIPTS --}}
    @stack('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
    </script>

</body>
</html>