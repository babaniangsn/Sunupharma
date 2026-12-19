
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0F172A">

    <title>
        @hasSection('title')
            @yield('title') | Administration {{ \App\Models\PlatformSetting::valueFor('platform_name', 'SunuPharma') }}
        @else
            {{ \App\Models\PlatformSetting::valueFor('platform_name', 'SunuPharma') }} — Administration SaaS
        @endif
    </title>

    <link rel="icon" type="image/png" href="{{ asset('img/logo-url.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('img/logo-url.png') }}">

    <script src="https://cdn.tailwindcss.com"></script>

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
            scrollbar-color: #475569 transparent;
        }

        .admin-link {
            transition: all 0.2s ease;
        }

        .admin-link:hover:not(.disabled-link) {
            transform: translateX(3px);
        }

        .admin-link.active {
            background: #16834B;
            color: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
        }

        .admin-link.active i {
            color: white;
        }

        .disabled-link {
            opacity: .55;
            cursor: not-allowed;
        }

        .menu-section {
            letter-spacing: .15em;
        }

        .admin-sidebar {
    height: 100vh;
    height: 100dvh;
    overflow-y: auto;
    overflow-x: hidden;
    overscroll-behavior: contain;
    -webkit-overflow-scrolling: touch;
}

.admin-sidebar nav {
    flex: none;
    overflow: visible;
}

@media (max-width: 1023px) {
    .admin-sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }

    .admin-sidebar.open {
        transform: translateX(0);
    }
}
    </style>

    @stack('styles')
</head>

<body class="bg-slate-50 text-gray-900 antialiased min-h-screen overflow-hidden">

    <!-- OVERLAY MOBILE -->
    <div id="admin-overlay"
         class="fixed inset-0 bg-slate-950/60 z-40 hidden lg:hidden"
         onclick="closeAdminSidebar()">
    </div>

    <!-- SIDEBAR -->
    <aside id="admin-sidebar"
           class="admin-sidebar fixed lg:static inset-y-0 left-0 z-50 w-72 lg:w-64 bg-[#0F172A] text-white flex flex-col flex-shrink-0 shadow-2xl">

        <!-- LOGO -->
        <div class="p-5 border-b border-white/10 relative">

            <div class="rounded-xl bg-white p-2.5 shadow-lg">
                <a href="{{ route('admin.dashboard') }}" class="block">
                    <img src="{{ asset('img/logo-site.png') }}"
                         alt="SunuPharma"
                         class="block w-full h-auto">
                </a>
            </div>

            <div class="flex items-center justify-center gap-2 mt-4">
                <p class="text-sm font-bold uppercase tracking-[0.15em] text-white">
                    superadministrateur
                </p>
            </div>

            <button type="button"
                    onclick="closeAdminSidebar()"
                    class="lg:hidden absolute top-5 right-4 w-9 h-9 flex items-center justify-center rounded-lg text-gray-300 hover:bg-white/10">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- NAVIGATION -->
<nav class="flex-1 min-h-0 p-4 space-y-1.5 overflow-y-auto overflow-x-hidden">
            <!-- RECHERCHE -->
            <div class="relative mb-5">
                <i data-lucide="search"
                   class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500"></i>

                <input type="text"
                       id="admin-menu-search"
                       placeholder="Rechercher un menu..."
                       class="w-full pl-9 pr-3 py-2.5 rounded-xl bg-white/5 border border-white/10 text-xs text-white placeholder-slate-500 outline-none focus:border-emerald-500">
            </div>

            <!-- PILOTAGE -->
            <p class="menu-section px-3 pt-2 pb-3 text-[10px] font-extrabold uppercase text-slate-500">
                Pilotage
            </p>

            <a href="{{ route('admin.dashboard') }}"
               data-menu-item
               class="admin-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.dashboard') ? 'active' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <i data-lucide="layout-dashboard" class="w-5 h-5 shrink-0"></i>
                <span>Vue d'ensemble SaaS</span>
            </a>

            <a href="{{ route('admin.pharmacies.index') }}"
               data-menu-item
               class="admin-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.pharmacies.*') ? 'active' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <i data-lucide="hospital" class="w-5 h-5 shrink-0"></i>
                <span>Toutes les pharmacies</span>
            </a>

            <a href="{{ route('admin.plans.index') }}"
               data-menu-item
               class="admin-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.plans.*') ? 'active' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <i data-lucide="tags" class="w-5 h-5 shrink-0"></i>
                <span>Forfaits & Tarifs</span>
            </a>

            <!-- GESTION -->
            <div class="pt-6">

                <p class="menu-section px-3 pb-3 text-[10px] font-extrabold uppercase text-slate-500">
                    Gestion
                </p>

                <!-- UTILISATEURS -->
                <a href="{{ route('admin.users.index') }}"
                   data-menu-item
                   class="admin-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.users.*') ? 'active' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="users" class="w-5 h-5 shrink-0"></i>
                    <span>Utilisateurs plateforme</span>
                </a>

                <!-- ABONNEMENTS -->
                <a href="{{ route('admin.subscriptions.index') }}"
   data-menu-item
   class="admin-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.subscriptions.*') ? 'active' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">

    <i data-lucide="credit-card" class="w-5 h-5 shrink-0"></i>
    <span class="flex-1">Abonnements</span>
</a>

                <!-- TRANSACTIONS -->
                <a href="{{ route('admin.transactions.index') }}"
                   data-menu-item
                   class="admin-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.transactions.*') ? 'active' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="wallet" class="w-5 h-5 shrink-0"></i>
                    <span class="flex-1">Transactions et paiements</span>
                </a>

                <!-- HISTORIQUE -->
                <a href="{{ route('admin.activities.index') }}"
                   data-menu-item
                   class="admin-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.activities.*') ? 'active' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="history" class="w-5 h-5 shrink-0"></i>
                    <span class="flex-1">Historique des activités</span>
                </a>

            </div>

            <!-- SERVICE CLIENT -->
            <div class="pt-6">

                <p class="menu-section px-3 pb-3 text-[10px] font-extrabold uppercase text-slate-500">
                    Service client
                </p>

                <a href="{{ route('admin.support.index') }}"
                   data-menu-item
                   class="admin-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.support.*') ? 'active' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="headset" class="w-5 h-5 shrink-0"></i>
                    <span class="flex-1">Assistance et support</span>
                </a>

                <a href="{{ route('admin.claims.index') }}"
                   data-menu-item
                   class="admin-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.claims.*') ? 'active' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="message-square-warning" class="w-5 h-5 shrink-0"></i>
                    <span class="flex-1">Réclamations</span>
                </a>

                <a href="{{ route('admin.notifications.index') }}"
                   data-menu-item
                   class="admin-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.notifications.*') ? 'active' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="bell" class="w-5 h-5 shrink-0"></i>
                    <span class="flex-1">Notifications</span>
                </a>

            </div>

            <!-- CONFIGURATION -->
            <div class="pt-6">

                <p class="menu-section px-3 pb-3 text-[10px] font-extrabold uppercase text-slate-500">
                    Configuration
                </p>

                <a href="{{ route('admin.settings.index') }}"
                   data-menu-item
                   class="admin-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.settings.*') ? 'active' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="settings" class="w-5 h-5 shrink-0"></i>
                    <span class="flex-1">Paramètres plateforme</span>
                </a>

                <a href="{{ route('admin.security.index') }}"
                   data-menu-item
                   class="admin-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.security.*') ? 'active' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="shield-check" class="w-5 h-5 shrink-0"></i>
                    <span class="flex-1">Sécurité</span>
                </a>

            </div>

        </nav>

        <!-- PROFIL ADMIN ET DECONNEXION -->
        <div class="p-4 border-t border-white/10 bg-[#0B1120] shrink-0">

            @php
                $adminName = Auth::user()?->name ?? 'Administrateur';
                $adminInitial = mb_strtoupper(mb_substr($adminName, 0, 1));
            @endphp

            <a href="{{ route('admin.profile.index') }}" class="flex items-center gap-3 mb-4 rounded-xl p-2 -m-2 hover:bg-white/5 transition">

                <div class="w-10 h-10 rounded-xl bg-amber-500/20 border border-amber-500/30 flex items-center justify-center text-amber-400 font-extrabold text-sm shrink-0">
                    {{ $adminInitial }}
                </div>

                <div class="flex-1 min-w-0">
                    <p class="text-xs font-bold text-white truncate">
                        {{ $adminName }}
                    </p>

                    <p class="text-[10px] text-amber-400 mt-1">
                        Superadministrateur
                    </p>
                </div>

                <i data-lucide="shield-check" class="w-4 h-4 text-amber-400"></i>

            </a>

            <!-- BOUTON DECONNEXION -->
            <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Voulez-vous vraiment vous déconnecter ?')">
                @csrf

                <button type="submit"
                        class="w-full flex items-center justify-center gap-3 px-3 py-3 rounded-xl text-sm font-bold text-red-300 bg-red-500/10 border border-red-500/20 hover:bg-red-500/20 hover:text-red-200 transition">

                    <i data-lucide="log-out" class="w-4 h-4"></i>

                    <span>Se déconnecter</span>

                </button>
            </form>

        </div>

    </aside>

    <!-- CONTENU PRINCIPAL -->
    <div class="h-[100dvh] flex flex-col min-h-0 min-w-0 lg:fixed lg:inset-y-0 lg:right-0 lg:left-64">

        <!-- HEADER -->
        <header class="sticky top-0 z-40 h-[76px] bg-white border-b border-gray-200 px-4 sm:px-6 flex items-center justify-between shrink-0">

            <div class="flex items-center gap-3 min-w-0">

                <button type="button"
                        onclick="openAdminSidebar()"
                        class="lg:hidden w-10 h-10 flex items-center justify-center rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 transition shrink-0">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>

                <div class="min-w-0">
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-800 truncate">
                        @yield('title', 'Console Administration')
                    </h2>

                    <p class="hidden sm:block text-[11px] text-slate-400 mt-1">
                        Gestion et supervision de SunuPharma
                    </p>
                </div>

            </div>

            <div class="flex items-center gap-3">

                @php
                    $alertCount = \App\Models\SupportTicket::whereIn('status', ['ouvert', 'en_cours'])->count()
                        + \App\Models\Subscription::where('statut', 'expire')->count()
                        + \App\Models\Pharmacy::whereIn('statut', ['grace', 'suspendu'])->count()
                        + \App\Models\ChariowTransaction::where('event_type', 'charge.success')->whereDate('created_at', today())->count();
                @endphp

                <a href="{{ route('admin.notifications.index') }}" aria-label="Notifications ({{ $alertCount }})" class="relative flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
                    <i data-lucide="bell" class="h-5 w-5"></i>
                    @if($alertCount > 0)<span class="absolute -right-1 -top-1 min-w-5 rounded-full bg-red-600 px-1 text-center text-[10px] font-extrabold leading-5 text-white">{{ $alertCount > 99 ? '99+' : $alertCount }}</span>@endif
                </a>

                <div class="hidden sm:flex items-center gap-2 px-3 py-2 rounded-xl bg-amber-50 border border-amber-100">
                    <i data-lucide="shield-check" class="w-4 h-4 text-amber-600"></i>

                    <span class="text-xs font-bold text-amber-800">
                        Accès général
                    </span>
                </div>

                <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-slate-600">
                    <i data-lucide="user-round-cog" class="w-5 h-5"></i>
                </div>

            </div>

        </header>

        <!-- CONTENU DYNAMIQUE -->
        <main class="flex-1 min-h-0 overflow-y-auto p-4 sm:p-6 lg:p-8" style="background: rgba(139, 92, 246, .35);"> 

            @if (session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start gap-3">

                    <div class="w-9 h-9 rounded-lg bg-emerald-100 flex items-center justify-center shrink-0">
                        <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
                    </div>

                    <div>
                        <p class="text-sm font-extrabold">Opération réussie</p>
                        <p class="text-xs mt-1">{{ session('success') }}</p>
                    </div>

                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800">

                    <div class="flex items-center gap-2 mb-3">
                        <i data-lucide="alert-circle" class="w-5 h-5 text-red-600"></i>
                        <p class="text-sm font-extrabold">Une erreur est survenue.</p>
                    </div>

                    <ul class="space-y-1.5 text-xs list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            @yield('content')

        </main>

    </div>

    <!-- JAVASCRIPT -->
    <script>
        function openAdminSidebar() {
            document.getElementById('admin-sidebar').classList.add('open');
            document.getElementById('admin-overlay').classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeAdminSidebar() {
            document.getElementById('admin-sidebar').classList.remove('open');
            document.getElementById('admin-overlay').classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeAdminSidebar();
            }
        });

        document.addEventListener('DOMContentLoaded', function() {

            if (window.lucide) {
                lucide.createIcons();
            }

            // RECHERCHE DANS LE MENU
            const searchInput = document.getElementById('admin-menu-search');
            const menuItems = document.querySelectorAll('[data-menu-item]');

            if (searchInput) {
                searchInput.addEventListener('input', function() {

                    const query = this.value.toLowerCase().trim();

                    menuItems.forEach(function(item) {

                        const text = item.textContent.toLowerCase();

                        item.style.display = text.includes(query) ? '' : 'none';

                    });
                });
            }
        });
    </script>

    @stack('scripts')

</body>
</html>
