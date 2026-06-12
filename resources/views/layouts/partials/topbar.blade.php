{{-- resources/views/layouts/partials/topbar.blade.php --}}
<div class="flex h-16 shrink-0 items-center gap-x-4 border-b border-gray-200 bg-white px-4 shadow-sm sm:gap-x-6 sm:px-6 lg:px-8">

    <!-- ═══ GAUCHE : Titre + Bouton mobile ═══ -->
    <div class="flex items-center gap-x-3 flex-shrink-0 min-w-0">
        <button id="mobile-menu-btn" onclick="toggleSidebar()" type="button" title="Menu"
            class="flex items-center justify-center w-9 h-9 rounded-lg border border-gray-200 bg-white text-gray-600 hover:bg-gray-50 hover:text-gray-900 hover:shadow-sm transition-all lg:hidden">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </button>

        <div class="flex items-center gap-x-2.5">
            <div class="hidden lg:flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-gray-600 to-gray-800 shadow-sm">
                <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
            </div>
            <h1 class="text-lg font-bold text-gray-900 tracking-tight truncate">
                @yield('title', 'Tableau de bord')
            </h1>
        </div>
    </div>

    <!-- ═══ CENTRE : Espace flexible ═══ -->
    <div class="flex-1"></div>

    <!-- ═══ DROITE : Entite + Notifications + User ═══ -->
    <div class="flex items-center gap-x-4 sm:gap-x-5">

        <!-- Nom entite + badge statut -->
        @php
            $entity = auth()->user()->entity;
            $isActive = !$entity->subscription_end_date || \Carbon\Carbon::parse($entity->subscription_end_date)->isFuture();
        @endphp
        <div class="hidden sm:flex items-center gap-x-2">
            <span class="text-sm font-semibold text-gray-800 truncate max-w-[160px]">{{ $entity->name }}</span>
            @if($isActive)
                <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700">
                    Actif
                </span>
            @else
                <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700">
                    Expiré
                </span>
            @endif
        </div>

        <!-- Separator -->
        <div class="hidden md:block h-5 w-px bg-gray-200"></div>

        <!-- Notifications -->
        <button type="button" class="relative p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-xl transition-all group">
            <span class="absolute top-1.5 right-1.5 h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></span>
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
        </button>

        <!-- Separator -->
        <div class="hidden md:block h-5 w-px bg-gray-200"></div>

        <!-- User -->
        <div class="flex items-center gap-x-3">
            <div class="hidden md:block text-right leading-none">
                <p class="text-sm font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                <p class="text-[11px] text-gray-400 mt-0.5 uppercase tracking-wider">{{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}</p>
            </div>
            <div class="h-9 w-9 rounded-full bg-blue-700 flex items-center justify-center text-white font-semibold text-sm ring-2 ring-white">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
        </div>

    </div>
</div>