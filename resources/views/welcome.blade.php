<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SunuPharma — Gestion intelligente de pharmacie</title>

    <meta name="description" content="SunuPharma simplifie la gestion de votre pharmacie au Sénégal : stocks, ventes, achats, employés et rapports.">

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;

        }

        .hero-gradient {
            isolation: isolate;
            background:
                radial-gradient(ellipse at 78% 14%, rgba(16, 185, 129, .19), transparent 34%),
                radial-gradient(ellipse at 8% 86%, rgba(22, 131, 75, .18), transparent 34%),
                linear-gradient(135deg, #061611 0%, #071B16 48%, #0A211A 100%);
        }

        .hero-gradient::before,
        .hero-gradient::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            pointer-events: none;
        }

        .hero-gradient::before {
            opacity: .16;
            background-image: linear-gradient(rgba(255, 255, 255, .08) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, .08) 1px, transparent 1px);
            background-size: 58px 58px;
            mask-image: linear-gradient(to bottom, black, transparent 88%);
        }

        .hero-gradient::after {
            background: radial-gradient(ellipse at 55% 48%, transparent 20%, rgba(2, 12, 9, .32) 100%);
        }

        .hero-ambient {
            position: absolute;
            inset: 0;
            z-index: -1;
            overflow: hidden;
            pointer-events: none;
        }

        .ambient-orb {
            position: absolute;
            width: 24rem;
            aspect-ratio: 1;
            border-radius: 9999px;
            filter: blur(70px);
            opacity: .28;
            animation: orb-drift 16s ease-in-out infinite alternate;
        }

        .ambient-orb-one {
            top: -10rem;
            right: 12%;
            background: #10b981;
        }

        .ambient-orb-two {
            bottom: -14rem;
            left: 32%;
            background: #0e7490;
            animation-delay: -8s;
        }

        .site-header {
            transition: background .3s ease, box-shadow .3s ease, border-color .3s ease;
        }

        .nav-link.active {
            color: #16834B;
        }

        .site-header.is-scrolled {
            border-color: rgba(16, 185, 129, .35);
            box-shadow: 0 12px 36px rgba(15, 23, 42, .08);
        }

        .welcome-nav {
            position: relative;
        }

        .nav-link {
            position: relative;
            padding: 0.35rem 0;
            color: rgb(255 255 255 / 75%);
            transition: color 250ms ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #6ee7a8;
        }



        @keyframes nav-underline-in {
            from {
                transform: scaleX(0.35);
                opacity: 0;
            }

            to {
                transform: scaleX(1);
                opacity: 1;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            .nav-link,
            .nav-link.active::after {
                animation: none;
                transition: none;
            }
        }

        .glass-card {
            background: linear-gradient(145deg, rgba(255, 255, 255, .12), rgba(255, 255, 255, .035) 55%, rgba(16, 185, 129, .06));
            backdrop-filter: blur(22px) saturate(140%);
            -webkit-backdrop-filter: blur(22px) saturate(140%);
            border: 1px solid rgba(255, 255, 255, .16);
            box-shadow: inset 0 1px rgba(255, 255, 255, .12), 0 30px 90px rgba(0, 0, 0, .3);
        }

        .dashboard-tilt {
            transform: perspective(1200px) rotateX(var(--tilt-x, 0deg)) rotateY(var(--tilt-y, 0deg));
            transform-style: preserve-3d;
            transition: transform .5s cubic-bezier(.2, .8, .2, 1), box-shadow .4s ease;
            animation: dashboard-float 7s ease-in-out infinite;
        }

        .dashboard-tilt:hover {
            box-shadow: inset 0 1px rgba(255, 255, 255, .18), 0 38px 100px rgba(0, 0, 0, .38), 0 0 55px rgba(16, 185, 129, .12);
        }

        .dashboard-tilt::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            padding: 1px;
            pointer-events: none;
            background: linear-gradient(135deg, rgba(167, 243, 208, .5), transparent 30%, rgba(255, 255, 255, .08) 62%, rgba(16, 185, 129, .25));
            -webkit-mask:
                linear-gradient(#fff 0 0) content-box,
                linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask:
                linear-gradient(#fff 0 0) content-box,
                linear-gradient(#fff 0 0);
            mask-composite: exclude;
        }

        .floating-chip {
            animation: chip-float 5.5s ease-in-out infinite;
            box-shadow: 0 16px 40px rgba(0, 0, 0, .22), 0 0 0 1px rgba(255, 255, 255, .12);
            backdrop-filter: blur(16px);
        }

        .floating-chip-delay {
            animation-delay: -2.7s;
        }

        .button-shine {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            transition: transform .25s ease, box-shadow .25s ease, background .25s ease;
        }

        .button-shine::after {
            content: "";
            position: absolute;
            inset: -80% auto -80% -45%;
            width: 35%;
            transform: rotate(20deg) translateX(-180%);
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .34), transparent);
            transition: transform .7s ease;
            z-index: 1;
            pointer-events: none;
        }

        .button-shine:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 38px rgba(22, 131, 75, .3);
        }

        .button-shine:hover::after {
            transform: rotate(20deg) translateX(650%);
        }

        .reveal {
            transition: opacity .75s ease, translate .75s cubic-bezier(.2, .7, .2, 1);
        }

        html.motion-ready .reveal,
        html.motion-ready .feature-card {
            opacity: 0;
            translate: 0 24px;
        }

        html.motion-ready .reveal.is-visible,
        html.motion-ready .feature-card.is-visible {
            opacity: 1;
            translate: 0 0;
        }

        .feature-card {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            transition: transform .35s cubic-bezier(.2, .8, .2, 1), box-shadow .35s ease, border-color .35s ease;
        }

        .feature-card:hover {
            transform: translateY(-8px) scale(1.015);
            border-color: rgba(22, 131, 75, .24);
            box-shadow: 0 24px 55px rgba(15, 23, 42, .11);
        }

        .feature-card::after {
            content: "";
            position: absolute;
            z-index: -1;
            inset: auto -30% -80% -30%;
            height: 100%;
            border-radius: 50%;
            background: radial-gradient(ellipse, rgba(16, 185, 129, .13), transparent 68%);
            opacity: 0;
            transition: opacity .4s ease, transform .5s ease;
        }

        .feature-card:hover::after {
            opacity: 1;
            transform: translateY(-45%);
        }

        .feature-card .icon-box {
            transition: transform .35s ease, box-shadow .35s ease;
        }

        .feature-card:hover .icon-box {
            transform: rotate(-7deg) scale(1.08);
            box-shadow: 0 10px 22px rgba(22, 131, 75, .14);
        }

        .icon-box {
            background: #E6F5EC;
            color: #16834B;
        }


        @keyframes dashboard-float {

            0%,
            100% {
                translate: 0 0;
            }

            50% {
                translate: 0 -9px;
            }
        }

        @keyframes orb-drift {
            from {
                transform: translate3d(-5%, -2%, 0) scale(.92);
            }

            to {
                transform: translate3d(8%, 10%, 0) scale(1.12);
            }
        }

        @keyframes chip-float {

            0%,
            100% {
                transform: translateY(0) rotate(0);
            }

            50% {
                transform: translateY(-10px) rotate(-1deg);
            }
        }

        @keyframes hero-enter {
            from {
                opacity: 0;
                transform: translateY(22px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-copy {
            animation: hero-enter .8s .1s both;
        }

        .hero-preview {
            animation: hero-enter .9s .25s both;
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }

            html.motion-ready .reveal,
            html.motion-ready .feature-card {
                opacity: 1;
                translate: none;
            }

            .dashboard-tilt {
                transform: none;
            }
        }
    </style>
</head>

<body class="bg-white text-gray-900 antialiased">

    <!-- ================= NAVIGATION ================= -->

    <header id="site-header" class="site-header fixed top-0 left-0 w-full z-50 bg-[#071B16] backdrop-blur-lg border-b">

        <nav class="max-w-7xl mx-auto px-2 sm:px-6 py-3 sm:py-4 flex items-center justify-between gap-1 sm:gap-2">

            <!-- LOGO -->

            <a href="{{ route('home') }}" class="flex min-w-0 shrink items-center gap-1 sm:gap-3">

                <div class="w-8 h-8 sm:w-11 sm:h-11 shrink-0 rounded-xl sm:rounded-2xl bg-[#16834B] flex items-center justify-center shadow-lg shadow-green-900/20">
                    <img src="{{ asset('img/logo-url.png') }}" alt="SunuPharma" class="w-full h-full object-contain rounded-2xl">
                </div>

                <div class="shrink-0">
                    <h1 class="text-sm sm:text-xl font-extrabold tracking-tight text-white whitespace-nowrap">
                        Sunu<span class="text-[#16834B]">Pharma</span>
                    </h1>
                    <p class="hidden sm:block text-[10px] text-gray-200 font-semibold tracking-widest uppercase">
                        Gestion pharmaceutique
                    </p>
                </div>

            </a>

            <!-- MENU DESKTOP -->

            <div class="welcome-nav hidden md:flex items-center gap-8 text-sm font-semibold text-white border rounded-xl px-5 py-2 bg-white/5 backdrop-blur-lg shadow-lg shadow-green-900/20">
                <a href="#accueil" class="nav-link font-bold">Accueil</a>
                <a href="#fonctionnalites" class="nav-link font-bold">Fonctionnalités</a>
                <a href="#avantages" class="nav-link font-bold">Avantages</a>
                <a href="#contact" class="nav-link font-bold">Contact</a>
            </div>
            <!-- ACTIONS -->

            <div class="flex shrink-0 items-center gap-1 sm:gap-3">

                <a href="{{ route('login') }}" class="inline-flex shrink-0 justify-center items-center gap-1 sm:gap-2 px-1.5 sm:px-5 py-2 rounded-xl glass-card text-[11px] sm:text-sm whitespace-nowrap text-white font-bold hover:bg-white/10 transition">
                    <i data-lucide="log-in" class="w-4 h-4"></i>

                    Connexion

                </a>

                <a href="{{ route('register') }}" class="button-shine inline-flex shrink-0 items-center gap-1 sm:gap-2 px-1.5 sm:px-5 py-2 sm:py-3 rounded-xl bg-[#16834B] text-[11px] sm:text-sm whitespace-nowrap text-white font-bold hover:bg-[#11683B] transition shadow-lg shadow-green-900/20">

                    Commencer

                    <i data-lucide="arrow-right" class="w-4 h-4"></i>

                </a>

            </div>

        </nav>

    </header>


    <!-- ================= HERO SECTION ================= -->

    <main>

        <section id="accueil" class="hero-gradient pt-36 pb-24 overflow-hidden relative">

            <div class="hero-ambient" aria-hidden="true">
                <span class="ambient-orb ambient-orb-one"></span>
                <span class="ambient-orb ambient-orb-two"></span>
            </div>

            <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center">

                <!-- TEXTE PRINCIPAL -->

                <div class="hero-copy text-center lg:text-left">

                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-green-400/20 bg-green-400/10 text-green-300 text-xs font-bold uppercase tracking-wider mb-7">

                        La gestion pharmaceutique simplifiée

                    </div>

                    <h2 class="text-4xl md:text-5xl lg:text-6xl font-black text-white leading-tight">

                        Gérez votre pharmacie

                        <span class="text-green-400">
                            intelligemment.
                        </span>

                    </h2>

                    <p class="mt-7 text-gray-300 text-base md:text-lg leading-relaxed max-w-xl mx-auto lg:mx-0">

                        Simplifiez la gestion de votre officine avec SunuPharma.
                        Contrôlez vos stocks, gérez vos ventes, suivez vos achats
                        et pilotez votre pharmacie depuis une seule plateforme.

                    </p>

                    <!-- BOUTONS -->

                    <div class="mt-9 flex flex-col sm:flex-row justify-center lg:justify-start gap-4">

                        <a href="{{ route('register') }}"
                            class="button-shine inline-flex justify-center items-center gap-3 px-8 py-4 rounded-xl bg-[#16834B] text-white font-bold hover:bg-green-600 transition shadow-xl shadow-green-900/30">

                            Démarrer gratuitement

                            <i data-lucide="arrow-up-right" class="w-5 h-5"></i>

                        </a>

                        <a href="{{ route('login') }}"
                            class="inline-flex justify-center items-center gap-3 px-8 py-4 rounded-xl glass-card text-white font-bold hover:bg-white/10 transition">

                            <i data-lucide="log-in" class="w-5 h-5"></i>

                            Se connecter

                        </a>

                    </div>

                </div>


                <!-- APERÇU VISUEL DU LOGICIEL -->

                <div class="hero-preview relative">

                    <div class="absolute -inset-6 bg-green-500/10 rounded-full blur-3xl"></div>

                    <div class="dashboard-tilt relative glass-card rounded-3xl p-5 md:p-7 shadow-2xl">

                        <!-- HEADER DASHBOARD -->

                        <div class="flex items-center justify-between mb-8">

                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10 rounded-xl bg-green-500/20 flex items-center justify-center">
                                    <i data-lucide="layout-dashboard" class="w-5 h-5 text-green-400"></i>
                                </div>

                                <div>
                                    <h3 class="text-white font-bold">Tableau de bord</h3>
                                    <p class="text-xs text-gray-400">Vue générale de votre pharmacie</p>
                                </div>

                            </div>

                            <span class="text-xs text-green-400 bg-green-400/10 px-3 py-2 rounded-lg font-semibold">
                                Aperçu
                            </span>

                        </div>


                        <!-- STATISTIQUES -->

                        <div class="grid grid-cols-2 gap-4">

                            <div class="bg-white/5 rounded-2xl p-5 border border-white/5">

                                <div class="flex justify-between items-center">

                                    <p class="text-xs text-gray-400">Ventes</p>

                                    <i data-lucide="shopping-cart" class="w-5 h-5 text-green-400"></i>

                                </div>

                                <h4 class="text-2xl font-extrabold text-white mt-3">FCFA</h4>

                                <p class="text-xs text-gray-500 mt-1">Suivi des ventes</p>

                            </div>


                            <div class="bg-white/5 rounded-2xl p-5 border border-white/5">

                                <div class="flex justify-between items-center">

                                    <p class="text-xs text-gray-400">Stock</p>

                                    <i data-lucide="package" class="w-5 h-5 text-blue-400"></i>

                                </div>

                                <h4 class="text-2xl font-extrabold text-white mt-3">Produits</h4>

                                <p class="text-xs text-gray-500 mt-1">Suivi des quantités</p>

                            </div>


                            <div class="bg-white/5 rounded-2xl p-5 border border-white/5">

                                <div class="flex justify-between items-center">

                                    <p class="text-xs text-gray-400">Achats</p>

                                    <i data-lucide="truck" class="w-5 h-5 text-orange-400"></i>

                                </div>

                                <h4 class="text-2xl font-extrabold text-white mt-3">Gestion</h4>

                                <p class="text-xs text-gray-500 mt-1">Approvisionnement</p>

                            </div>


                            <div class="bg-white/5 rounded-2xl p-5 border border-white/5">

                                <div class="flex justify-between items-center">

                                    <p class="text-xs text-gray-400">Rapports</p>

                                    <i data-lucide="chart-no-axes-combined" class="w-5 h-5 text-purple-400"></i>

                                </div>

                                <h4 class="text-2xl font-extrabold text-white mt-3">Analyse</h4>

                                <p class="text-xs text-gray-500 mt-1">Suivi de l'activité</p>

                            </div>

                        </div>


                        <!-- MESSAGE SECURITE -->

                        <div class="mt-5 p-4 rounded-xl bg-green-500/10 border border-green-500/20 flex items-center gap-3">

                            <i data-lucide="shield-check" class="w-6 h-6 text-green-400"></i>

                            <div>
                                <p class="text-sm text-white font-bold">Votre pharmacie, vos données</p>
                                <p class="text-xs text-gray-400">Un espace indépendant et sécurisé.</p>
                            </div>

                        </div>

                    </div>

                    <div class="floating-chip absolute -top-5 right-3 hidden items-center gap-3 rounded-2xl border border-white/20 bg-slate-900/75 px-4 py-3 text-white sm:flex">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-400/15 text-emerald-300"><i data-lucide="activity" class="h-4 w-4"></i></span>
                        <span><span class="block text-[10px] font-semibold uppercase tracking-wider text-slate-400">Activité</span><span class="block text-xs font-bold">Suivi en temps réel</span></span>
                    </div>

                    <div class="floating-chip floating-chip-delay absolute -bottom-5 left-3 hidden items-center gap-3 rounded-2xl border border-white/20 bg-slate-900/75 px-4 py-3 text-white sm:flex">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-sky-400/15 text-sky-300"><i data-lucide="shield-check" class="h-4 w-4"></i></span>
                        <span><span class="block text-[10px] font-semibold uppercase tracking-wider text-slate-400">Espace sécurisé</span><span class="block text-xs font-bold">Données protégées</span></span>
                    </div>

                </div>

            </div>

        </section>


        <!-- ================= FONCTIONNALITES ================= -->

        <section id="fonctionnalites" class="py-20 md:py-24 bg-[#F5FAF7]">

            <div class="reveal max-w-7xl mx-auto px-5">

                <div class="text-center max-w-2xl mx-auto mb-10 mt-0">

                    <span class="text-[#16834B] font-bold text-sm uppercase tracking-widest">
                        Nos fonctionnalités
                    </span>

                    <h2 class="text-3xl md:text-3xl font-black text-gray-900 mt-2">
                        Tout ce qu'il faut pour gérer votre pharmacie
                    </h2>

                    <p class="text-gray-500 mt-3 leading-relaxed">
                        Les outils essentiels à la gestion quotidienne
                        de votre officine dans une seule solution.
                    </p>

                </div>


                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">

                    <!-- STOCK -->

                    <div class="feature-card bg-white p-6 rounded-2xl border border-gray-100">

                        <div class="icon-box w-14 h-14 rounded-2xl flex items-center justify-center mb-6">
                            <i data-lucide="package" class="w-7 h-7"></i>
                        </div>

                        <h3 class="text-xl font-bold text-gray-900">Gestion des stocks</h3>

                        <p class="text-gray-500 text-sm leading-relaxed mt-3">
                            Suivez les quantités disponibles, détectez les ruptures
                            et recevez des alertes lorsque les stocks deviennent faibles.
                        </p>

                    </div>


                    <!-- VENTES -->

                    <div class="feature-card bg-white p-6 rounded-2xl border border-gray-100">

                        <div class="icon-box w-14 h-14 rounded-2xl flex items-center justify-center mb-6">
                            <i data-lucide="shopping-cart" class="w-7 h-7"></i>
                        </div>

                        <h3 class="text-xl font-bold text-gray-900">Gestion des ventes</h3>

                        <p class="text-gray-500 text-sm leading-relaxed mt-3">
                            Enregistrez vos ventes rapidement, suivez les montants
                            encaissés et conservez l'historique des opérations.
                        </p>

                    </div>


                    <!-- ACHATS -->

                    <div class="feature-card bg-white p-6 rounded-2xl border border-gray-100">

                        <div class="icon-box w-14 h-14 rounded-2xl flex items-center justify-center mb-6">
                            <i data-lucide="truck" class="w-7 h-7"></i>
                        </div>

                        <h3 class="text-xl font-bold text-gray-900">Gestion des achats</h3>

                        <p class="text-gray-500 text-sm leading-relaxed mt-3">
                            Enregistrez les approvisionnements et gardez une trace
                            claire des quantités achetées et des dépenses.
                        </p>

                    </div>


                    <!-- RAPPORTS -->

                    <div class="feature-card bg-white p-6 rounded-2xl border border-gray-100">

                        <div class="icon-box w-14 h-14 rounded-2xl flex items-center justify-center mb-6">
                            <i data-lucide="chart-no-axes-combined" class="w-7 h-7"></i>
                        </div>

                        <h3 class="text-xl font-bold text-gray-900">Rapports et statistiques</h3>

                        <p class="text-gray-500 text-sm leading-relaxed mt-3">
                            Analysez les ventes, les achats et l'évolution
                            de votre activité grâce à des indicateurs clairs.
                        </p>

                    </div>


                    <!-- EMPLOYES -->

                    <div class="feature-card bg-white p-6 rounded-2xl border border-gray-100">

                        <div class="icon-box w-14 h-14 rounded-2xl flex items-center justify-center mb-6">
                            <i data-lucide="users" class="w-7 h-7"></i>
                        </div>

                        <h3 class="text-xl font-bold text-gray-900">Gestion des employés</h3>

                        <p class="text-gray-500 text-sm leading-relaxed mt-3">
                            Organisez les accès de votre équipe et contrôlez
                            les autorisations selon les responsabilités.
                        </p>

                    </div>


                    <!-- SECURITE -->

                    <div class="feature-card bg-white p-6 rounded-2xl border border-gray-100">

                        <div class="icon-box w-14 h-14 rounded-2xl flex items-center justify-center mb-6">
                            <i data-lucide="shield-check" class="w-7 h-7"></i>
                        </div>

                        <h3 class="text-xl font-bold text-gray-900">Espace sécurisé</h3>

                        <p class="text-gray-500 text-sm leading-relaxed mt-3">
                            Chaque pharmacie dispose de son propre espace
                            avec des données séparées des autres établissements.
                        </p>

                    </div>

                </div>

            </div>

        </section>


        <!-- ================= AVANTAGES ================= -->

        <section id="avantages" class="py-24 bg-white">

            <div class="reveal max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center mt-16">

                <div class="py-2">

                    <span class="text-[#16834B] font-bold text-sm uppercase tracking-widest">
                        Pourquoi SunuPharma ?
                    </span>

                    <h2 class="text-3xl md:text-4xl font-black mt-4 leading-tight">
                        Une gestion plus simple,
                        <span class="text-[#16834B]">un meilleur contrôle.</span>
                    </h2>

                    <p class="text-gray-500 mt-6 leading-relaxed">
                        Concentrez-vous sur votre activité pharmaceutique.
                        SunuPharma vous accompagne dans le suivi quotidien
                        de votre officine grâce à des outils simples et pratiques.
                    </p>


                    <div class="mt-9 space-y-6">

                        <div class="flex gap-4">

                            <div class="w-11 h-11 shrink-0 rounded-xl bg-green-100 flex items-center justify-center text-green-700">
                                <i data-lucide="check" class="w-5 h-5"></i>
                            </div>

                            <div>
                                <h3 class="font-bold text-gray-900">Une meilleure organisation</h3>
                                <p class="text-sm text-gray-500 mt-1">
                                    Centralisez vos opérations quotidiennes.
                                </p>
                            </div>

                        </div>


                        <div class="flex gap-4">

                            <div class="w-11 h-11 shrink-0 rounded-xl bg-green-100 flex items-center justify-center text-green-700">
                                <i data-lucide="clock" class="w-5 h-5"></i>
                            </div>

                            <div>
                                <h3 class="font-bold text-gray-900">Un gain de temps</h3>
                                <p class="text-sm text-gray-500 mt-1">
                                    Simplifiez les tâches de gestion répétitives.
                                </p>
                            </div>

                        </div>


                        <div class="flex gap-4">

                            <div class="w-11 h-11 shrink-0 rounded-xl bg-green-100 flex items-center justify-center text-green-700">
                                <i data-lucide="lock" class="w-5 h-5"></i>
                            </div>

                            <div>
                                <h3 class="font-bold text-gray-900">Des accès maîtrisés</h3>
                                <p class="text-sm text-gray-500 mt-1">
                                    Chaque utilisateur accède uniquement aux espaces autorisés.
                                </p>
                            </div>

                        </div>

                    </div>

                </div>


                <!-- CARTE VERTE -->

                <div class="bg-[#0B281E] rounded-3xl p-10 md:p-14 text-white relative overflow-hidden">

                    <div class="absolute -right-20 -top-20 w-64 h-64 bg-green-500/20 rounded-full blur-3xl"></div>

                    <div class="relative">

                        <div class="w-16 h-16 bg-green-500/20 rounded-2xl flex items-center justify-center mb-8">
                            <img src="{{ asset('img/logo-url.png') }}" alt="SunuPharma" class="w-full h-full object-contain rounded-2xl">
                        </div>

                        <h3 class="text-3xl font-black leading-tight">
                            Votre pharmacie mérite une gestion moderne.
                        </h3>

                        <p class="text-gray-300 mt-5 leading-relaxed">
                            Découvrez une nouvelle manière de gérer votre officine
                            avec une plateforme pensée pour simplifier votre quotidien.
                        </p>

                        <a href="{{ route('register') }}"
                            class="button-shine inline-flex items-center gap-3 mt-9 px-7 py-4 bg-[#16834B] rounded-xl font-bold hover:bg-green-600 transition">

                            Créer mon compte

                            <i data-lucide="arrow-right" class="w-5 h-5"></i>

                        </a>

                    </div>

                </div>

            </div>

        </section>


        <!-- ================= FOOTER ================= -->

        <footer id="contact" class="bg-[#071B16] text-white pt-16 pb-8">

            <div class="max-w-7xl mx-auto px-6">

                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-white/10">

                    <!-- LOGO -->

                    <div>

                        <a href="{{ route('home') }}" class="flex min-w-0 shrink items-center gap-2 sm:gap-3">

                            <div class="w-11 h-11 bg-[#16834B] rounded-xl flex items-center justify-center">
                                <img src="{{ asset('img/logo-url.png') }}"
                                    alt="SunuPharma"
                                    class="w-full h-full object-contain rounded-2xl">
                            </div>

                            <span class="text-xl font-extrabold">
                                SunuPharma
                            </span>

                        </a>

                        <p class="text-gray-400 text-sm leading-relaxed mt-5 max-w-xs">
                            Une solution moderne et intelligente pour simplifier
                            la gestion quotidienne des pharmacies.
                        </p>

                        <div class="flex items-center gap-2 mt-5 text-xs text-green-400 font-semibold">
                            <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                            Votre pharmacie, mieux organisée.
                        </div>

                    </div>


                    <!-- NAVIGATION -->

                    <div>

                        <h3 class="font-bold text-lg mb-5">Navigation</h3>

                        <div class="space-y-3 text-sm text-gray-400">

                            <p>
                                <a href="#accueil" class="hover:text-green-400 transition">
                                    Accueil
                                </a>
                            </p>

                            <p>
                                <a href="#fonctionnalites" class="hover:text-green-400 transition">
                                    Fonctionnalités
                                </a>
                            </p>

                            <p>
                                <a href="#avantages" class="hover:text-green-400 transition">
                                    Avantages
                                </a>
                            </p>

                            <p>
                                <a href="#avantages" class="hover:text-green-400 transition">
                                    Découvrir les avantages
                                </a>
                            </p>

                        </div>

                    </div>


                    <!-- ESPACE CLIENT -->

                    <div>

                        <h3 class="font-bold text-lg mb-5">Votre espace</h3>

                        <div class="space-y-3 text-sm text-gray-400">

                            <p>
                                <a href="{{ route('login') }}" class="hover:text-green-400 transition">
                                    Se connecter
                                </a>
                            </p>

                            <p>
                                <a href="{{ route('register') }}" class="hover:text-green-400 transition">
                                    Créer un compte
                                </a>
                            </p>

                        </div>

                        <div class="mt-6 p-4 rounded-xl bg-white/5 border border-white/10">

                            <p class="text-xs text-gray-400 leading-relaxed">
                                Rejoignez SunuPharma et profitez de 14 jours d'essai gratuit.
                            </p>

                            <a href="{{ route('register') }}"
                                class="inline-flex items-center gap-2 text-green-400 text-xs font-bold mt-3 hover:text-green-300 transition">

                                Commencer maintenant

                                <i data-lucide="arrow-right" class="w-4 h-4"></i>

                            </a>

                        </div>

                    </div>


                    <!-- CONTACT -->

                    <div>

                        <h3 class="font-bold text-lg mb-5">Contact & Assistance</h3>

                        <div class="space-y-4">

                            <!-- TÉLÉPHONE -->

                            <a href="tel:+221780100239"
                                class="flex items-center gap-3 text-sm text-gray-400 hover:text-green-400 transition">

                                <span class="w-9 h-9 rounded-lg bg-white/5 flex items-center justify-center shrink-0">
                                    <i data-lucide="phone" class="w-4 h-4 text-green-400"></i>
                                </span>

                                <span>
                                    Téléphone
                                    <span class="block text-white font-semibold mt-1">
                                        +221 78 010 02 39
                                    </span>
                                </span>

                            </a>


                            <!-- WHATSAPP -->

                            <a href="https://wa.me/+221780100239"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="flex items-center gap-3 text-sm text-gray-400 hover:text-green-400 transition">

                                <span class="w-9 h-9 rounded-lg bg-white/5 flex items-center justify-center shrink-0">
                                    <i data-lucide="message-circle" class="w-4 h-4 text-green-400"></i>
                                </span>

                                <span>
                                    WhatsApp
                                    <span class="block text-white font-semibold mt-1">
                                        +221 78 010 02 39
                                    </span>
                                </span>

                            </a>


                            <!-- EMAIL -->

                            <a href="mailto:babaniangsn@gmail.com"
                                class="flex items-center gap-3 text-sm text-gray-400 hover:text-green-400 transition">

                                <span class="w-9 h-9 rounded-lg bg-white/5 flex items-center justify-center shrink-0">
                                    <i data-lucide="mail" class="w-4 h-4 text-green-400"></i>
                                </span>

                                <span class="min-w-0">
                                    E-mail
                                    <span class="block text-white font-semibold mt-1 break-all">
                                        babaniangsn@gmail.com
                                    </span>
                                </span>

                            </a>

                        </div>

                        <p class="text-xs text-gray-500 mt-5">
                            Sénégal
                        </p>

                    </div>

                </div>


                <!-- COPYRIGHT -->

                <div class="pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-gray-500">

                    <p>
                        © {{ date('Y') }} SunuPharma. Tous droits réservés.
                    </p>

                    <p class="flex items-center gap-2 text-center">
                        Conçu pour simplifier la gestion pharmaceutique.
                        <i data-lucide="heart" class="w-4 h-4 text-green-500"></i>
                    </p>

                </div>

            </div>

        </footer>


        <!-- INITIALISATION DES ICONES -->
        <script>
            const navLinks = [...document.querySelectorAll('.welcome-nav .nav-link')];

            const sectionObserver = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) return;

                    navLinks.forEach(link => {
                        const isActive = link.hash === `#${entry.target.id}`;
                        link.classList.toggle('active', isActive);

                        if (isActive) {
                            link.setAttribute('aria-current', 'location');
                        } else {
                            link.removeAttribute('aria-current');
                        }
                    });
                });
            }, {
                rootMargin: '-30% 0px -55% 0px'
            });

            navLinks.forEach(link => {
                const section = document.querySelector(link.hash);
                if (section) sectionObserver.observe(section);
            });
        </script>

        <script>
            document.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', () => {
                    document.querySelectorAll('.nav-link').forEach(item => {
                        item.classList.remove('active');
                    });

                    link.classList.add('active');
                });
            });
        </script>

        <script>
            lucide.createIcons();

            const siteHeader = document.getElementById('site-header');
            const syncHeader = () => siteHeader?.classList.toggle('is-scrolled', window.scrollY > 18);
            syncHeader();
            window.addEventListener('scroll', syncHeader, {
                passive: true
            });

            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const revealItems = document.querySelectorAll('.reveal, .feature-card');

            if (!reduceMotion && revealItems.length) {
                document.documentElement.classList.add('motion-ready');

                if ('IntersectionObserver' in window) {
                    const revealObserver = new IntersectionObserver((entries, observer) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                observer.unobserve(entry.target);
                            }
                        });
                    }, {
                        threshold: 0.14,
                        rootMargin: '0px 0px -35px 0px'
                    });

                    revealItems.forEach((element, index) => {
                        if (element.classList.contains('feature-card')) {
                            element.style.transitionDelay = `${(index % 3) * 90}ms`;
                        }
                        revealObserver.observe(element);
                    });
                } else {
                    revealItems.forEach((element) => element.classList.add('is-visible'));
                }
            }

            const dashboard = document.querySelector('.dashboard-tilt');
            if (dashboard && !reduceMotion && window.matchMedia('(pointer: fine)').matches) {
                dashboard.addEventListener('pointermove', (event) => {
                    const bounds = dashboard.getBoundingClientRect();
                    const x = (event.clientX - bounds.left) / bounds.width - 0.5;
                    const y = (event.clientY - bounds.top) / bounds.height - 0.5;
                    dashboard.style.setProperty('--tilt-x', `${-y * 5}deg`);
                    dashboard.style.setProperty('--tilt-y', `${x * 6}deg`);
                });
                dashboard.addEventListener('pointerleave', () => {
                    dashboard.style.setProperty('--tilt-x', '0deg');
                    dashboard.style.setProperty('--tilt-y', '0deg');
                });
            }
        </script>

</body>

</html>