{{-- resources/views/dashboard.blade.php --}}
{{--
    Page de redirection intelligente vers le dashboard adapté au rôle.
    Si DashboardController@index gère déjà la redirection, ce fichier est un filet de sécurité.
--}}
@extends('layouts.app')

@section('title', 'Redirection...')

@push('styles')
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@300;400;500&display=swap');

:root {
    --white:    #ffffff;
    --bg:       #f7f7f5;
    --border:   #e4e4de;
    --ink:      #141412;
    --ink-4:    #c8c8c0;
    --indigo:   #3d4eac;
    --r:        10px;
    --r-lg:     16px;
    --shadow-sm: 0 1px 3px rgba(0,0,0,.06);
    --shadow-md: 0 4px 16px rgba(0,0,0,.07);
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
    background: var(--bg);
    font-family: 'DM Sans', sans-serif;
    -webkit-font-smoothing: antialiased;
}

.db-center {
    max-width: 480px;
    margin: 6rem auto;
    padding: 0 1.5rem;
    text-align: center;
}

.db-heading {
    font-family: 'Playfair Display', serif;
    font-size: 2.25rem;
    font-weight: 800;
    letter-spacing: -.03em;
    color: var(--ink);
    margin-bottom: 2rem;
}

.db-heading em { font-style: italic; color: var(--indigo); }

.db-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
    padding: 2rem;
}

.db-name {
    font-family: 'Playfair Display', serif;
    font-size: 1.25rem;
    font-weight: 800;
    color: var(--ink);
    margin-bottom: .25rem;
}

.db-role {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-4);
    margin-bottom: 1.5rem;
}

.db-btn {
    font-family: 'DM Sans', sans-serif;
    font-size: .875rem;
    font-weight: 700;
    padding: .75rem 1.5rem;
    border-radius: var(--r);
    background: var(--ink);
    color: #fff;
    text-decoration: none;
    display: inline-flex; align-items: center; gap: .5rem;
    transition: transform .12s, box-shadow .12s;
    border: none; cursor: pointer;
}

.db-btn svg { width: 1rem; height: 1rem; }
.db-btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-md); }

.db-hint {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    color: var(--ink-4);
    letter-spacing: .08em;
    margin-top: .875rem;
}

/* Progress bar de redirection */
.redirect-bar-wrap {
    height: 2px;
    background: var(--border);
    border-radius: 1px;
    overflow: hidden;
    margin-bottom: 1.5rem;
}

.redirect-bar {
    height: 100%;
    background: var(--indigo);
    width: 0%;
    animation: fillBar 1.2s ease forwards;
}

@keyframes fillBar {
    to { width: 100%; }
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(12px); }
    to   { opacity: 1; transform: translateY(0); }
}

.db-center { animation: fadeUp .4s ease both; }
</style>
@endpush

@section('content')
@php
    $user = auth()->user();
    
    // ✅ Déterminer la route de destination selon le rôle
    $destRoute = match(true) {
        $user->isCashier()    => route('sales.caisse'),           // Caissier → Point de vente
        $user->isAccountant() => route('accounting.dashboard'),   // Comptable → Comptabilité
        default               => route('dashboard'),              // Autres → Dashboard principal
    };
    
    $roleLabel = ucfirst(str_replace('_', ' ', $user->role ?? 'utilisateur'));
@endphp

<div class="db-center">
    <h1 class="db-heading">Bonne&nbsp;<em>journée.</em></h1>

    <div class="db-card">
        {{-- Barre de progression animée --}}
        <div class="redirect-bar-wrap">
            <div class="redirect-bar"></div>
        </div>

        <div class="db-name">{{ $user->name }}</div>
        <div class="db-role">{{ $roleLabel }}</div>

        <a href="{{ $destRoute }}" class="db-btn">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Accéder à mon tableau de bord
        </a>

        <div class="db-hint">Redirection automatique…</div>
    </div>
</div>

{{-- ✅ Redirection automatique après l'animation (1.2s) --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(() => {
        window.location.href = '{{ $destRoute }}';
    }, 1200);
});
</script>
@endsection