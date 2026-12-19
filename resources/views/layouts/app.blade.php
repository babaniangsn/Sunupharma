<!DOCTYPE html>

<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#17152F">

    <title>
        @hasSection('title')
        @yield('title') | {{ \App\Models\PlatformSetting::valueFor('platform_name', 'SunuPharma') }}
        @else
        {{ \App\Models\PlatformSetting::valueFor('platform_name', config('app.name', 'SunuPharma')) }} — Espace Officine
        @endif
    </title>

    <link rel="icon" type="image/png" href="{{ asset('img/logo-url.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('img/logo-url.png') }}">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sunu: {
                            primary: '#7554F6',
                            dark: '#17152F',
                            light: '#F1EDFF',
                            hover: '#6040DF',
                            green: '#16A36A'
                        }
                    }
                }
            }
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        * {
            scrollbar-width: thin;
            scrollbar-color: #CBD5E1 transparent;
        }

        .sidebar-link {
            transition: all .2s ease;
        }

        .sidebar-link:hover {
            transform: translateX(3px);
        }

        .sidebar-link.active {
            background: linear-gradient(110deg, #7554F6, #6040DF);
            color: white;
            box-shadow: 0 5px 15px rgba(117, 84, 246, .25);
        }

        .sidebar-link.active i {
            color: white;
        }

        .sidebar-overlay {
            transition: opacity .25s ease;
        }

        .dashboard-gradient {
            background: linear-gradient(135deg, #7554F6 0%, #4932B8 100%);
        }

        @media (max-width: 1023px) {
            .sidebar-mobile {
                transform: translateX(-100%);
                transition: transform .3s ease;
            }

            .sidebar-mobile.open {
                transform: translateX(0);
            }
        }
    </style>

    @stack('styles')

</head>

<body class="bg-[#F8F9FC] text-gray-900 antialiased min-h-screen overflow-x-hidden">


    @php
    $user = Auth::user();
    $pharmacy = $user?->pharmacy;

    $userName = $user?->name ?? 'Utilisateur';
    $pharmacyName = $pharmacy?->nom ?? 'Officine';
    $pharmacyStatus = $pharmacy?->statut ?? 'Essai 14j';

    $userInitial = mb_strtoupper(mb_substr($userName, 0, 1));

    $isResponsable = $user?->role === 'responsable';

    $subscriptionService = app(
    \App\Services\SubscriptionFeatureService::class
    );

    $canManagePurchases = $isResponsable
    && $pharmacy
    && $subscriptionService->hasFeature($pharmacy, 'achats');

    $canManagePersonnel = $isResponsable
    && $pharmacy
    && $subscriptionService->hasFeature($pharmacy, 'personnel');

    @endphp


    <!-- OVERLAY MOBILE -->

    <div id="sidebar-overlay"
        class="sidebar-overlay fixed inset-0 bg-slate-950/60 z-40 hidden lg:hidden"
        onclick="closeSidebar()">
    </div>


    <!-- SIDEBAR -->

    <aside id="sidebar"
        class="sidebar-mobile fixed inset-y-0 left-0 z-50 w-72 lg:w-64 h-[100dvh] bg-[#17152F] text-white flex flex-col shadow-2xl overflow-y-auto overflow-x-hidden overscroll-contain">
        <!-- LOGO -->

        <div class="p-5 border-b border-white/10">

            <a href="{{ route('pharmacie.dashboard') }}"
                class="block bg-white rounded-xl p-3 shadow-lg">

                <img
                    src="{{ asset('img/logo-site.png') }}"
                    alt="SunuPharma"
                    class="block w-full h-auto">

            </a>



            <button type="button"
                onclick="closeSidebar()"
                class="lg:hidden absolute top-5 right-4 w-9 h-9 flex items-center justify-center rounded-lg text-gray-300 hover:bg-white/10">

                <i data-lucide="x" class="w-5 h-5"></i>

            </button>

        </div>


        <!-- NAVIGATION -->


        <nav class="flex-none p-4 space-y-1">

            <p class="px-3 pt-2 pb-3 text-[10px] font-extrabold uppercase tracking-[0.16em] text-slate-500">
                Espace de travail
            </p>

            {{-- TABLEAU DE BORD --}}
            <a href="{{ route('pharmacie.dashboard') }}"
                class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('pharmacie.dashboard') ? 'active' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">

                <i data-lucide="layout-dashboard" class="w-5 h-5 shrink-0"></i>
                <span>Tableau de bord</span>
            </a>

            {{-- VENTES --}}
            <a href="{{ route('pharmacie.ventes.index') }}"
                class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('pharmacie.ventes.*') ? 'active' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">

                <i data-lucide="shopping-cart" class="w-5 h-5 shrink-0"></i>
                <span>Ventes & Caisse</span>
            </a>

            {{-- MÉDICAMENTS --}}
            <a href="{{ route('pharmacie.medicaments.index') }}"
                class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('pharmacie.medicaments.*') ? 'active' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">

                <i data-lucide="pill" class="w-5 h-5 shrink-0"></i>
                <span>Médicaments & Stock</span>
            </a>

            {{-- ACHATS : RESPONSABLE UNIQUEMENT --}}
            @if($canManagePurchases)
            <a href="{{ route('pharmacie.achats.index') }}"
                class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('pharmacie.achats.*') ? 'active' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">

                <i data-lucide="package-plus" class="w-5 h-5 shrink-0"></i>
                <span>Achats</span>
            </a>
            @endif

            {{-- HISTORIQUE --}}
            <a href="{{ route('pharmacie.historique.index') }}"
                class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('pharmacie.historique.*') ? 'active' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">

                <i data-lucide="history" class="w-5 h-5 shrink-0"></i>
                <span>Historique</span>
            </a>

            {{-- GESTION DU PERSONNEL --}}
            @if($canManagePersonnel)
            <div class="pt-6">
                <p class="px-3 pb-3 text-[10px] font-extrabold uppercase tracking-[0.16em] text-slate-500">
                    Administration
                </p>

                <a href="{{ route('pharmacie.personnel.index') }}"
                    class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('pharmacie.personnel.*') ? 'active' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">

                    <i data-lucide="users" class="w-5 h-5 shrink-0"></i>
                    <span>Gestion du personnel</span>
                </a>
            </div>
            @endif

            {{-- GESTION DU COMPTE --}}
            @if($isResponsable)
            <div class="pt-6">

                <p class="px-3 pb-3 text-[10px] font-extrabold uppercase tracking-[0.16em] text-slate-500">
                    Gestion du compte
                </p>

                <a href="{{ route('pharmacie.abonnement.index') }}"
                    class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('pharmacie.abonnement.*') ? 'active' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">

                    <i data-lucide="credit-card" class="w-5 h-5 shrink-0"></i>
                    <span>Mon abonnement</span>
                </a>

            </div>
            @endif

            <div class="pt-6">
                <a href="{{ route('pharmacie.support.index') }}"
                    class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('pharmacie.support.*') ? 'active' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="headset" class="w-5 h-5 shrink-0"></i>
                    <span>Assistance et réclamations</span>
                </a>
            </div>

           
        </nav>



        <!-- PROFIL UTILISATEUR -->

        <div class="shrink-0 p-4 border-t border-white/10 bg-[#121126]">

           

            <a href="{{ route('account.password.edit') }}" class="mb-3 flex items-center justify-center gap-2 rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-300 hover:bg-white/10 hover:text-white">
                <i data-lucide="key-round" class="h-4 w-4"></i>
                Sécurité du compte
            </a>

            <form method="POST" action="{{ route('logout') }}" class="mt-2" onsubmit="return confirm('Voulez-vous vraiment vous déconnecter ?')">
                @csrf

                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-3 py-3 rounded-xl text-sm font-bold text-red-300 bg-red-500/10 hover:bg-red-500/20 hover:text-red-200 transition">

                    <i data-lucide="log-out" class="w-4 h-4"></i>

                    Déconnexion

                </button>
            </form>

        </div>
    </aside>


    <!-- ZONE PRINCIPALE -->

    <div class="h-[100dvh] min-h-0 min-w-0 flex flex-col overflow-hidden lg:ml-64">


        <!-- HEADER -->
        <header class="sticky top-0 z-40 h-[76px] shrink-0 bg-white border-b border-slate-200/80 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-3">

            {{-- PARTIE GAUCHE --}}
            <div class="flex items-center gap-3 min-w-0">

                {{-- MENU MOBILE --}}
                <button type="button"
                    onclick="openSidebar()"
                    aria-label="Ouvrir le menu"
                    class="lg:hidden w-10 h-10 shrink-0 flex items-center justify-center rounded-xl bg-slate-50 border border-slate-200 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 hover:border-emerald-200 transition duration-200">

                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>

                {{-- TITRE --}}
                <div class="min-w-0">
                    <h2 class="text-base sm:text-lg font-extrabold text-[#24213D] tracking-tight truncate">
                        @yield('title', 'Gestion Officine')
                    </h2>

                    <div class="hidden sm:flex items-center gap-2 mt-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        <p class="text-[11px] font-medium text-slate-400">
                            Espace de gestion SunuPharma
                        </p>
                    </div>
                </div>

            </div>


            {{-- PARTIE DROITE --}}
            <div class="flex items-center gap-2 sm:gap-4 shrink-0">

                {{-- NOM DE L'OFFICINE --}}
                <div class="hidden lg:flex items-center gap-2.5 px-3 py-2 rounded-xl bg-violet-50/70 border border-violet-100">

                    <div class="w-8 h-8 rounded-lg bg-white flex items-center justify-center shadow-sm">
                        <i data-lucide="building-2" class="w-4 h-4 text-violet-600"></i>
                    </div>

                    <div class="min-w-0">
                        <p class="text-[9px] font-bold uppercase tracking-wider text-violet-400">
                            Votre officine
                        </p>

                        <p class="text-xs font-bold text-violet-900 max-w-[150px] truncate">
                            {{ $pharmacyName }}
                        </p>
                    </div>

                </div>


                {{-- STATUT --}}
                <div class="hidden sm:flex flex-col items-start px-3 py-1.5 border-l border-slate-200">

                    <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400">
                        Statut
                    </span>

                    <span class="inline-flex items-center gap-1.5 mt-1 text-xs font-bold text-emerald-700">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-50 animate-ping"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>

                        {{ ucfirst($pharmacyStatus) }}
                    </span>

                </div>


                {{-- DEVISE --}}
                <div class="hidden sm:flex flex-col items-start px-3 py-1.5 border-l border-slate-200">

                    <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400">
                        Devise
                    </span>

                    <span class="text-sm font-extrabold text-[#7554F6] mt-1">
                        FCFA
                    </span>

                </div>


                {{-- PROFIL --}}
                <div class="flex items-center gap-2.5 pl-2 sm:pl-3 sm:border-l sm:border-slate-200">

                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-violet-500 to-indigo-600 flex items-center justify-center text-white font-extrabold text-sm shadow-md shadow-violet-200 shrink-0">
                        {{ $userInitial }}
                    </div>

                    <div class="hidden md:block min-w-0">
                        <p class="text-xs font-bold text-slate-800 truncate max-w-[120px]">
                            {{ $userName }}
                        </p>

                        <p class="text-[10px] text-slate-400 mt-0.5">
                            Responsable
                        </p>
                    </div>

                </div>

            </div>

        </header>



        <!-- CONTENU DYNAMIQUE -->

        <main class="flex-1 min-h-0 min-w-0 w-full overflow-x-auto overflow-y-auto p-4 sm:p-6 lg:p-8" style=" background: rgba(139, 92, 246, .35);">


            <!-- MESSAGE DE SUCCÈS -->

    @if (!empty($pharmacyMaintenanceMode))
    <div role="status" class="mx-4 mt-4 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-amber-900 shadow-sm sm:mx-6 lg:mx-8">
        <i data-lucide="construction" class="mt-0.5 h-5 w-5 shrink-0 text-amber-600"></i>
        <div>
            <p class="text-sm font-bold">Mode maintenance</p>
            <p class="mt-0.5 text-xs leading-5">La plateforme est en maintenance. Vous pouvez consulter vos données, mais les ajouts et modifications sont temporairement suspendus.</p>
        </div>
    </div>
    @endif

    @if (session('success'))

            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start gap-3">

                <div class="w-9 h-9 rounded-lg bg-emerald-100 flex items-center justify-center shrink-0">

                    <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>

                </div>

                <div class="flex-1">

                    <p class="text-sm font-extrabold">
                        Opération réussie
                    </p>

                    <p class="text-xs mt-1 leading-5">
                        {{ session('success') }}
                    </p>

                </div>

            </div>

            @endif


            <!-- ERREURS DE VALIDATION -->

            @if ($errors->any())

            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800">

                <div class="flex items-center gap-2 mb-3">

                    <i data-lucide="alert-circle" class="w-5 h-5 text-red-600"></i>

                    <p class="text-sm font-extrabold">
                        Certaines informations nécessitent une correction.
                    </p>

                </div>

                <ul class="space-y-1.5 text-xs list-disc list-inside">

                    @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

            @endif


            <!-- PAGE -->

            @yield('content')

        </main>

    </div>


    <!-- JAVASCRIPT -->

    <script>
        function openSidebar() {

            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            sidebar.classList.add('open');
            overlay.classList.remove('hidden');

            document.body.classList.add('overflow-hidden');

        }


        function closeSidebar() {

            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            sidebar.classList.remove('open');
            overlay.classList.add('hidden');

            document.body.classList.remove('overflow-hidden');

        }


        document.addEventListener('keydown', function(event) {

            if (event.key === 'Escape') {
                closeSidebar();
            }

        });


        document.addEventListener('DOMContentLoaded', function() {

            if (window.lucide) {
                lucide.createIcons();
            }

        });
    </script>

    @stack('scripts')

</body>

</html>
