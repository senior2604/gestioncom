<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') - {{ config('app.name', 'Gestion Com') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }

        @keyframes fade-in {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fade-in 0.3s ease-out; }

        /* ════════════════════════════════════════════════
           RESPONSIVE SIDEBAR LAYOUT - COORDONNE AVEC sidebar.blade.php
           ════════════════════════════════════════════════ */

        /* Zone de contenu (header + main) */
        #main-area {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            min-width: 0;
            transition: padding-left 0.3s ease;
        }

        /* 
           HEADER : position fixed pour etre VRAIMENT colle en haut
           Le left/right est gere par le padding-left du parent #main-area
        */
        #top-header {
            position: fixed;
            top: 0;
            right: 0;
            z-index: 30;
            transition: left 0.3s ease, width 0.3s ease;
        }

        /* Contenu principal - padding-top pour laisser la place au header fixe */
        #page-content {
            flex: 1;
            padding: 1.5rem;
            padding-top: calc(1.5rem + 4rem); /* 1.5rem + hauteur header */
        }

        /* ══ DESKTOP (>= 1024px) ══ */
        @media (min-width: 1024px) {
            /* Sidebar expanded : 14rem */
            body.sidebar-expanded #main-area {
                padding-left: 14rem;
            }
            body.sidebar-expanded #top-header {
                left: 14rem;
            }

            /* Sidebar collapsed : 4rem */
            body.sidebar-collapsed #main-area {
                padding-left: 4rem;
            }
            body.sidebar-collapsed #top-header {
                left: 4rem;
            }
        }

        /* ══ MOBILE (< 1024px) ══ */
        @media (max-width: 1023px) {
            #main-area {
                padding-left: 0 !important;
            }
            #top-header {
                left: 0 !important;
            }
        }

        /* Bouton hamburger mobile */
        #mobile-menu-btn {
            display: none;
        }
        @media (max-width: 1023px) {
            #mobile-menu-btn {
                display: flex;
            }
        }
    </style>

    @stack('styles')
</head>
<body class="h-full bg-gray-50">

    <!-- ══ SIDEBAR (position: fixed, hors du flux) ══ -->
    @include('layouts.partials.sidebar')

    <!-- ══ ZONE PRINCIPALE (header + contenu) ══ -->
    <div id="main-area">

        <!-- Header / Topbar - FIXED pour etre colle en haut -->
        <header id="top-header">
            @include('layouts.partials.topbar')
        </header>

        <!-- Page Content -->
        <main id="page-content">
            @include('partials.flash-messages')
            @yield('content')
        </main>
    </div>

    @include('partials.toast-container')

    @stack('modals')
    @stack('scripts')
</body>
</html>
