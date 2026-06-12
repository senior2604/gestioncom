{{-- resources/views/users/show.blade.php --}}
@extends('layouts.app')

@section('title', $user->name)

@push('styles')
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@300;400;500&display=swap');

:root {
    --white:       #ffffff;
    --bg:          #f7f7f5;
    --bg-subtle:   #f0f0ec;
    --border:      #e4e4de;
    --border-dark: #ccccc4;
    --ink:         #141412;
    --ink-2:       #4a4a44;
    --ink-3:       #9a9a90;
    --ink-4:       #c8c8c0;
    --indigo:      #3d4eac;
    --indigo-lt:   #eef0fb;
    --indigo-md:   #c5caee;
    --green:       #1a7a4a;
    --green-lt:    #eaf5ef;
    --green-md:    #a8d9bc;
    --red:         #c0392b;
    --red-lt:      #fdf0ee;
    --red-md:      #f0b8b2;
    --amber:       #b05c00;
    --amber-lt:    #fdf4e7;
    --amber-md:    #f2c98a;
    --purple:      #6d28d9;
    --purple-lt:   #f3f0ff;
    --purple-md:   #c4b5fd;
    --slate:       #5b6672;
    --slate-lt:    #f0f2f4;
    --r:           10px;
    --r-lg:        16px;
    --shadow-sm:   0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
    --shadow-md:   0 4px 16px rgba(0,0,0,.07), 0 1px 4px rgba(0,0,0,.04);
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
    background: var(--bg);
    color: var(--ink);
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    line-height: 1.5;
    -webkit-font-smoothing: antialiased;
}

.db { max-width: 720px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }

/* ══ HEADER ══ */
.db-header {
    display: grid;
    grid-template-columns: 1fr auto;
    align-items: end;
    gap: 1rem;
    margin-bottom: 2.5rem;
    padding-bottom: 2rem;
    border-bottom: 2px solid var(--ink);
}

.db-header-left { display: flex; flex-direction: column; gap: .25rem; }

.db-overline {
    font-family: 'DM Mono', monospace;
    font-size: .6875rem;
    letter-spacing: .18em;
    text-transform: uppercase;
    color: var(--ink-3);
}

.db-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.75rem, 3.5vw, 2.75rem);
    font-weight: 800;
    letter-spacing: -.02em;
    line-height: 1;
    color: var(--ink);
}

.db-actions { display: flex; align-items: center; gap: .625rem; flex-wrap: wrap; justify-content: flex-end; }

/* ══ BOUTONS ══ */
.ac-btn {
    font-family: 'DM Sans', sans-serif;
    font-size: .8rem;
    font-weight: 600;
    padding: .5rem 1.125rem;
    border-radius: var(--r);
    border: none;
    cursor: pointer;
    transition: transform .15s, box-shadow .15s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: .375rem;
    letter-spacing: .01em;
    white-space: nowrap;
}

.ac-btn svg { width: .875rem; height: .875rem; }
.ac-btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-md); }
.ac-btn:active { transform: translateY(0); }
.ac-btn-primary { background: var(--ink); color: var(--white); }
.ac-btn-ghost   { background: var(--white); color: var(--ink-2); border: 1px solid var(--border); }

/* ══ HERO CARD ══ */
.hero-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
    padding: 1.75rem;
    display: flex;
    align-items: center;
    gap: 1.25rem;
    margin-bottom: 1rem;
}

.hero-avatar {
    width: 3.5rem; height: 3.5rem;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-family: 'Playfair Display', serif;
    font-size: 1.375rem;
    font-weight: 800;
    flex-shrink: 0;
    border: 2px solid;
}

.av-admin      { background: var(--red-lt);    color: var(--red);    border-color: var(--red-md); }
.av-accountant { background: var(--indigo-lt); color: var(--indigo); border-color: var(--indigo-md); }
.av-stock      { background: var(--green-lt);  color: var(--green);  border-color: var(--green-md); }
.av-commercial { background: var(--purple-lt); color: var(--purple); border-color: var(--purple-md); }
.av-cashier    { background: var(--amber-lt);  color: var(--amber);  border-color: var(--amber-md); }
.av-default    { background: var(--slate-lt);  color: var(--slate);  border-color: #d4dae0; }

.hero-info { flex: 1; min-width: 0; }
.hero-name { font-family: 'Playfair Display', serif; font-size: 1.25rem; font-weight: 800; color: var(--ink); letter-spacing: -.01em; }
.hero-email { font-family: 'DM Mono', monospace; font-size: .7rem; color: var(--ink-3); margin-top: .2rem; letter-spacing: .04em; }
.hero-since { font-family: 'DM Mono', monospace; font-size: .6rem; color: var(--ink-4); margin-top: .175rem; letter-spacing: .06em; }

/* ══ INFO CARD ══ */
.info-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}

.info-row {
    display: grid;
    grid-template-columns: 10rem 1fr;
    align-items: center;
    padding: .875rem 1.375rem;
    border-bottom: 1px solid var(--border);
    gap: 1rem;
}

.info-row:last-child { border-bottom: none; }

.info-label {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-4);
}

.info-value {
    font-size: .8375rem;
    font-weight: 500;
    color: var(--ink-2);
}

.info-value-mono {
    font-family: 'DM Mono', monospace;
    font-size: .75rem;
    color: var(--ink-3);
}

/* Rôle tag */
.role-tag {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    padding: .2rem .55rem;
    border-radius: 100px;
    border: 1px solid;
    display: inline-block;
}

.rt-admin      { color: var(--red);    background: var(--red-lt);    border-color: var(--red-md); }
.rt-accountant { color: var(--indigo); background: var(--indigo-lt); border-color: var(--indigo-md); }
.rt-stock      { color: var(--green);  background: var(--green-lt);  border-color: var(--green-md); }
.rt-commercial { color: var(--purple); background: var(--purple-lt); border-color: var(--purple-md); }
.rt-cashier    { color: var(--amber);  background: var(--amber-lt);  border-color: var(--amber-md); }
.rt-default    { color: var(--slate);  background: var(--slate-lt);  border-color: #d4dae0; }

/* Statut tag */
.status-tag {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    padding: .2rem .55rem;
    border-radius: 100px;
    border: 1px solid;
    display: inline-block;
}

.tag-active   { color: var(--green); background: var(--green-lt); border-color: var(--green-md); }
.tag-inactive { color: var(--slate); background: var(--slate-lt); border-color: #d4dae0; }

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}

.db-header { animation: fadeUp .4s ease both; }
.hero-card  { animation: fadeUp .4s .06s ease both; }
.info-card  { animation: fadeUp .4s .12s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 600px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-header { grid-template-columns: 1fr; }
    .db-actions { justify-content: flex-start; }
    .info-row { grid-template-columns: 1fr; gap: .25rem; }
    .hero-card { flex-direction: column; text-align: center; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ --}}
    @php
        $avatarClass = match($user->role) {
            'admin'         => 'av-admin',
            'accountant'    => 'av-accountant',
            'stock_manager' => 'av-stock',
            'commercial'    => 'av-commercial',
            'cashier'       => 'av-cashier',
            default         => 'av-default',
        };
        $roleClass = match($user->role) {
            'admin'         => 'rt-admin',
            'accountant'    => 'rt-accountant',
            'stock_manager' => 'rt-stock',
            'commercial'    => 'rt-commercial',
            'cashier'       => 'rt-cashier',
            default         => 'rt-default',
        };
    @endphp

    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Administration — Accès & permissions</span>
            <h1 class="db-title">{{ $user->name }}</h1>
        </div>
        <div class="db-actions">
            <a href="{{ route('users.edit', $user) }}" class="ac-btn ac-btn-primary">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Modifier
            </a>
            <a href="{{ route('users.index') }}" class="ac-btn ac-btn-ghost">Retour</a>
        </div>
    </header>

    {{-- ══ HERO : avatar + nom + email ══ --}}
    <div class="hero-card">
        <div class="hero-avatar {{ $avatarClass }}">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <div class="hero-info">
            <div class="hero-name">{{ $user->name }}</div>
            <div class="hero-email">{{ $user->email }}</div>
            <div class="hero-since">Membre depuis {{ $user->created_at->format('d/m/Y') }}</div>
        </div>
        <span class="role-tag {{ $roleClass }}">
            {{ ucfirst(str_replace('_', ' ', $user->role)) }}
        </span>
    </div>

    {{-- ══ INFOS DÉTAIL ══ --}}
    <div class="info-card">

        <div class="info-row">
            <span class="info-label">Rôle</span>
            <span class="info-value">
                <span class="role-tag {{ $roleClass }}">{{ ucfirst(str_replace('_', ' ', $user->role)) }}</span>
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Magasin</span>
            <span class="info-value">{{ $user->magasin?->name ?? 'Tous les magasins' }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Statut</span>
            <span class="info-value">
                <span class="status-tag {{ $user->is_active ? 'tag-active' : 'tag-inactive' }}">
                    {{ $user->is_active ? 'Actif' : 'Inactif' }}
                </span>
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Dernière connexion</span>
            <span class="info-value-mono">
                @if($user->last_login_at)
                    {{ $user->last_login_at->format('d/m/Y à H:i') }}
                    <span style="color:var(--ink-4); margin-left:.375rem;">({{ $user->last_login_at->diffForHumans() }})</span>
                @else
                    <span style="color:var(--ink-4); font-style:italic;">Jamais connecté</span>
                @endif
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Compte créé le</span>
            <span class="info-value-mono">{{ $user->created_at->format('d/m/Y à H:i') }}</span>
        </div>

    </div>

</div>
@endsection