{{-- resources/views/clients/show.blade.php --}}
@extends('layouts.app')

@section('title', $client->name)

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
    --shadow-lg:   0 12px 40px rgba(0,0,0,.1), 0 2px 8px rgba(0,0,0,.05);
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

.db { max-width: 1200px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }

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

.db-header-left { display: flex; align-items: center; gap: 1.125rem; }

.db-overline {
    font-family: 'DM Mono', monospace;
    font-size: .6875rem;
    letter-spacing: .18em;
    text-transform: uppercase;
    color: var(--ink-3);
    margin-bottom: .2rem;
}

.db-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.625rem, 3vw, 2.5rem);
    font-weight: 800;
    letter-spacing: -.02em;
    line-height: 1.05;
    color: var(--ink);
}

.db-meta {
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    letter-spacing: .08em;
    color: var(--ink-3);
    margin-top: .3rem;
    display: flex;
    align-items: center;
    gap: .5rem;
    flex-wrap: wrap;
}

.db-meta-dot { width: 3px; height: 3px; border-radius: 50%; background: var(--ink-4); }

/* Avatar grand */
.cl-avatar-lg {
    width: 4rem; height: 4rem;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-family: 'Playfair Display', serif;
    font-size: 1.375rem;
    font-weight: 800;
    flex-shrink: 0;
    border: 2px solid;
}

.av-purple { background: var(--purple-lt); color: var(--purple); border-color: var(--purple-md); }
.av-indigo { background: var(--indigo-lt); color: var(--indigo); border-color: var(--indigo-md); }
.av-slate  { background: var(--slate-lt);  color: var(--slate);  border-color: #d4dae0; }

.db-header-right { display: flex; align-items: center; gap: .625rem; }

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
.ac-btn-green   { background: var(--green-lt); color: var(--green); border: 1px solid var(--green-md); }

/* ══ KPI STATS — même structure que dashboard ══ */
.kpi-grid {
    display: grid;
    grid-template-columns: 1.6fr 1fr 1fr 1fr;
    gap: 1rem;
    margin-bottom: 1rem;
}

.kpi-hero {
    background: var(--ink);
    border-radius: var(--r-lg);
    padding: 1.75rem 1.75rem 1.5rem;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 170px;
    position: relative;
    overflow: hidden;
    box-shadow: var(--shadow-lg);
}

.kpi-hero::before {
    content: '';
    position: absolute;
    top: -60px; right: -60px;
    width: 180px; height: 180px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(26,122,74,.4) 0%, transparent 70%);
    pointer-events: none;
}

.kpi-hero-label {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .18em;
    text-transform: uppercase;
    color: rgba(255,255,255,.4);
    margin-bottom: .4rem;
}

.kpi-hero-value {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.75rem, 3vw, 2.5rem);
    font-weight: 800;
    letter-spacing: -.03em;
    color: #fff;
    line-height: 1;
}

.kpi-hero-unit {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    color: rgba(255,255,255,.3);
    letter-spacing: .1em;
    text-transform: uppercase;
    margin-top: .3rem;
}

.kpi-hero-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 1.25rem;
    padding-top: .875rem;
    border-top: 1px solid rgba(255,255,255,.1);
}

.kpi-hero-stat { font-family: 'DM Mono', monospace; font-size: .575rem; color: rgba(255,255,255,.3); }

.kpi-hero-badge {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    padding: .25rem .625rem;
    border-radius: 100px;
    background: rgba(26,122,74,.35);
    border: 1px solid rgba(110,220,158,.35);
    color: #fff;
}

.kpi-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 1.25rem;
    display: flex;
    flex-direction: column;
    gap: .75rem;
    box-shadow: var(--shadow-sm);
    transition: box-shadow .2s, transform .2s;
    position: relative;
    overflow: hidden;
}

.kpi-card:hover { box-shadow: var(--shadow-md); transform: translateY(-2px); }

.kpi-card::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0;
    height: 3px; width: 0;
    border-radius: 0 2px 0 0;
    transition: width .35s ease;
}

.kpi-card:hover::after { width: 100%; }
.kpi-card.a-indigo::after { background: var(--indigo); }
.kpi-card.a-amber::after  { background: var(--amber); }
.kpi-card.a-slate::after  { background: var(--slate); }

.kpi-icon {
    width: 2rem; height: 2rem;
    border-radius: 7px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}

.kpi-icon svg { width: 1rem; height: 1rem; }
.ic-indigo { background: var(--indigo-lt); color: var(--indigo); }
.ic-amber  { background: var(--amber-lt);  color: var(--amber); }
.ic-slate  { background: var(--slate-lt);  color: var(--slate); }

.kpi-value {
    font-family: 'Playfair Display', serif;
    font-size: 1.625rem;
    font-weight: 700;
    letter-spacing: -.03em;
    line-height: 1;
    color: var(--ink);
}

.kpi-label { font-size: .6875rem; font-weight: 500; color: var(--ink-3); }

/* ══ LAYOUT 2 COLONNES ══ */
.db-content { display: grid; grid-template-columns: 1.25fr 1fr; gap: 1rem; margin-bottom: 1rem; }

/* ══ PANELS ══ */
.panel {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}

.panel-hd {
    display: flex; align-items: center; justify-content: space-between;
    padding: 1rem 1.375rem;
    border-bottom: 1px solid var(--border);
}

.panel-ttl-wrap { display: flex; align-items: center; gap: .625rem; }
.pmk { width: 3px; height: 1.125rem; border-radius: 2px; flex-shrink: 0; }
.pmk-indigo { background: var(--indigo); }
.pmk-green  { background: var(--green); }
.pmk-amber  { background: var(--amber); }
.pmk-purple { background: var(--purple); }
.panel-ttl  { font-size: .8125rem; font-weight: 700; color: var(--ink); letter-spacing: -.01em; }

/* ── Lignes dl ── */
.dl-list { padding: .375rem 0; }

.dl-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: .5625rem 1.375rem;
    border-bottom: 1px solid var(--border);
    gap: 1rem;
    transition: background .12s;
}

.dl-row:last-child { border-bottom: none; }
.dl-row:hover { background: var(--bg); }

.dl-key {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--ink-3);
    flex-shrink: 0;
}

.dl-val      { font-size: .8125rem; font-weight: 600; color: var(--ink); text-align: right; }
.dl-val-mono { font-family: 'DM Mono', monospace; font-size: .75rem; color: var(--ink-2); text-align: right; }

.dl-val-price {
    font-family: 'Playfair Display', serif;
    font-size: 1rem;
    font-weight: 700;
    text-align: right;
    line-height: 1;
}

.dl-unit { font-family: 'DM Mono', monospace; font-size: .575rem; color: var(--ink-4); display: block; letter-spacing: .05em; text-align: right; }

/* tags */
.cat-tag {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    padding: .2rem .55rem;
    border-radius: 100px;
    border: 1px solid;
}

.cat-vip       { color: var(--purple); background: var(--purple-lt); border-color: var(--purple-md); }
.cat-regular   { color: var(--indigo); background: var(--indigo-lt); border-color: var(--indigo-md); }
.cat-occasional{ color: var(--slate);  background: var(--slate-lt);  border-color: #d4dae0; }

.status-tag {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    padding: .2rem .55rem;
    border-radius: 100px;
    border: 1px solid;
}

.tag-active   { color: var(--green); background: var(--green-lt); border-color: var(--green-md); }
.tag-inactive { color: var(--slate); background: var(--slate-lt); border-color: #d4dae0; }

/* Barre crédit */
.credit-bar-wrap { padding: .875rem 1.375rem 1.125rem; border-top: 1px solid var(--border); }
.credit-bar-labels { display: flex; justify-content: space-between; font-family: 'DM Mono', monospace; font-size: .6rem; color: var(--ink-3); letter-spacing: .06em; margin-bottom: .5rem; }
.credit-bar-track  { height: 6px; background: var(--bg-subtle); border-radius: 3px; overflow: hidden; }
.credit-bar-fill   { height: 100%; border-radius: 3px; transition: width .8s cubic-bezier(.4,0,.2,1); }
.fill-green  { background: linear-gradient(90deg, var(--green), #5bc98a); }
.fill-red    { background: linear-gradient(90deg, var(--red), #e06b60); }

/* ══ TABLE TRANSACTIONS ══ */
.tx-table { width: 100%; border-collapse: collapse; }

.tx-thead th {
    padding: .625rem 1.25rem;
    text-align: left;
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-3);
    background: var(--bg);
    border-bottom: 1px solid var(--border);
    font-weight: 500;
    white-space: nowrap;
}

.tx-tbody tr { border-bottom: 1px solid var(--border); transition: background .12s; }
.tx-tbody tr:last-child { border-bottom: none; }
.tx-tbody tr:hover { background: var(--bg); }

.tx-tbody td { padding: .75rem 1.25rem; font-size: .8125rem; color: var(--ink-2); white-space: nowrap; }
.td-date  { font-family: 'DM Mono', monospace; font-size: .7rem; color: var(--ink-3); }
.td-amt   { font-family: 'Playfair Display', serif; font-size: .9375rem; font-weight: 700; color: var(--ink); }

.tx-tag {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    padding: .2rem .55rem;
    border-radius: 100px;
    border: 1px solid;
}

.tag-paid { color: var(--green); background: var(--green-lt); border-color: var(--green-md); }

.panel-link {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--indigo);
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: .25rem;
    transition: gap .15s;
}

.panel-link:hover { gap: .45rem; }

.empty {
    padding: 2.5rem 1.25rem;
    text-align: center;
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    color: var(--ink-4);
    letter-spacing: .1em;
}

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}

.db-header  { animation: fadeUp .4s ease both; }
.kpi-grid   { animation: fadeUp .4s .06s ease both; }
.db-content { animation: fadeUp .4s .1s ease both; }
.panel-full { animation: fadeUp .4s .15s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 1000px) {
    .kpi-grid   { grid-template-columns: 1fr 1fr; }
    .kpi-hero   { grid-column: span 2; min-height: 140px; }
    .db-content { grid-template-columns: 1fr; }
}

@media (max-width: 600px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-title { font-size: 1.625rem; }
    .db-header { grid-template-columns: 1fr; }
    .db-header-right { justify-content: flex-start; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ --}}
    @php
        $avatarClass = match($client->category) {
            'vip'     => 'av-purple',
            'regular' => 'av-indigo',
            default   => 'av-slate',
        };
        $catClass = match($client->category) {
            'vip'     => 'cat-vip',
            'regular' => 'cat-regular',
            default   => 'cat-occasional',
        };
    @endphp

    <header class="db-header">
        <div class="db-header-left">
            <div class="cl-avatar-lg {{ $avatarClass }}">
                {{ strtoupper(substr($client->name, 0, 1)) }}
            </div>
            <div>
                <div class="db-overline">// CRM — Fiche client</div>
                <h1 class="db-title">{{ $client->name }}</h1>
                <div class="db-meta">
                    @if($client->email)
                        <span>{{ $client->email }}</span>
                        <span class="db-meta-dot"></span>
                    @endif
                    @if($client->phone)
                        <span>{{ $client->phone }}</span>
                    @endif
                </div>
            </div>
        </div>
        <div class="db-header-right">
            <a href="{{ route('clients.statements', $client) }}" class="ac-btn ac-btn-green">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Relevé
            </a>
            <a href="{{ route('clients.edit', $client) }}" class="ac-btn ac-btn-primary">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Modifier
            </a>
            <a href="{{ route('clients.index') }}" class="ac-btn ac-btn-ghost">← Retour</a>
        </div>
    </header>

    {{-- ══ KPI STATS ══ --}}
    <div class="kpi-grid">

        {{-- Hero — CA total --}}
        <div class="kpi-hero">
            <div>
                <div class="kpi-hero-label">Chiffre d'affaires total</div>
                <div class="kpi-hero-value">{{ number_format($stats['total_revenue'], 0, ',', ' ') }}</div>
                <div class="kpi-hero-unit">Franc CFA — FCFA</div>
            </div>
            <div class="kpi-hero-footer">
                <span class="kpi-hero-stat">{{ $stats['total_purchases'] }} achat{{ $stats['total_purchases'] > 1 ? 's' : '' }}</span>
                <span class="kpi-hero-badge">Client</span>
            </div>
        </div>

        {{-- Nb achats --}}
        <div class="kpi-card a-indigo">
            <div class="kpi-icon ic-indigo">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
            <div>
                <div class="kpi-label">Total achats</div>
                <div class="kpi-value">{{ $stats['total_purchases'] }}</div>
            </div>
        </div>

        {{-- Panier moyen --}}
        <div class="kpi-card a-amber">
            <div class="kpi-icon ic-amber">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <div class="kpi-label">Panier moyen</div>
                <div class="kpi-value">{{ number_format($stats['average_purchase'], 0, ',', ' ') }}</div>
            </div>
        </div>

        {{-- Dernier achat --}}
        <div class="kpi-card a-slate">
            <div class="kpi-icon ic-slate">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <div class="kpi-label">Dernier achat</div>
                <div class="kpi-value" style="font-size:1.125rem;">
                    {{ $stats['last_purchase'] ? $stats['last_purchase']->format('d/m/Y') : '—' }}
                </div>
            </div>
        </div>
    </div>

    {{-- ══ INFOS EN 2 COLONNES ══ --}}
    <div class="db-content">

        {{-- Informations générales --}}
        <div class="panel">
            <div class="panel-hd">
                <div class="panel-ttl-wrap">
                    <div class="pmk pmk-indigo"></div>
                    <span class="panel-ttl">Informations générales</span>
                </div>
                <span class="status-tag {{ $client->is_active ? 'tag-active' : 'tag-inactive' }}">
                    {{ $client->is_active ? 'Actif' : 'Inactif' }}
                </span>
            </div>
            <div class="dl-list">
                <div class="dl-row">
                    <span class="dl-key">Nom</span>
                    <span class="dl-val">{{ $client->name }}</span>
                </div>
                <div class="dl-row">
                    <span class="dl-key">Email</span>
                    <span class="dl-val-mono">{{ $client->email ?? '—' }}</span>
                </div>
                <div class="dl-row">
                    <span class="dl-key">Téléphone</span>
                    <span class="dl-val-mono">{{ $client->phone ?? '—' }}</span>
                </div>
                <div class="dl-row">
                    <span class="dl-key">N° Fiscal</span>
                    <span class="dl-val-mono">{{ $client->num_fiscal ?? '—' }}</span>
                </div>
                <div class="dl-row" style="align-items:flex-start;">
                    <span class="dl-key">Adresse</span>
                    <span class="dl-val" style="text-align:right; max-width:18rem; white-space:normal; font-weight:400; color:var(--ink-2);">
                        {{ $client->address ?? '—' }}
                    </span>
                </div>
                @if($client->notes)
                <div class="dl-row" style="align-items:flex-start;">
                    <span class="dl-key">Notes</span>
                    <span class="dl-val" style="text-align:right; max-width:18rem; white-space:normal; font-weight:400; font-style:italic; color:var(--ink-3);">
                        {{ $client->notes }}
                    </span>
                </div>
                @endif
            </div>
        </div>

        {{-- Informations financières --}}
        <div class="panel">
            <div class="panel-hd">
                <div class="panel-ttl-wrap">
                    <div class="pmk pmk-green"></div>
                    <span class="panel-ttl">Informations financières</span>
                </div>
                <span class="cat-tag {{ $catClass }}">{{ ucfirst($client->category) }}</span>
            </div>
            <div class="dl-list">
                <div class="dl-row">
                    <span class="dl-key">Mode de paiement</span>
                    <span class="dl-val">{{ ucfirst($client->payment_mode) }}</span>
                </div>
                <div class="dl-row">
                    <span class="dl-key">Solde actuel</span>
                    <div style="text-align:right;">
                        <div class="dl-val-price" style="color:{{ $client->current_balance > 0 ? 'var(--red)' : 'var(--green)' }};">
                            {{ number_format(abs($client->current_balance), 0, ',', ' ') }}
                        </div>
                        <span class="dl-unit">FCFA</span>
                    </div>
                </div>
                <div class="dl-row">
                    <span class="dl-key">Limite crédit</span>
                    <div style="text-align:right;">
                        <div class="dl-val-price">{{ number_format($client->credit_limit, 0, ',', ' ') }}</div>
                        <span class="dl-unit">FCFA</span>
                    </div>
                </div>
                <div class="dl-row">
                    <span class="dl-key">Crédit disponible</span>
                    <div style="text-align:right;">
                        <div class="dl-val-price" style="color:{{ $client->hasCreditAvailable() ? 'var(--green)' : 'var(--red)' }};">
                            {{ number_format($client->available_credit, 0, ',', ' ') }}
                        </div>
                        <span class="dl-unit">FCFA</span>
                    </div>
                </div>
            </div>
            {{-- Barre utilisation crédit --}}
            @php
                $creditUsed = $client->credit_limit > 0
                    ? min(100, round((($client->credit_limit - $client->available_credit) / $client->credit_limit) * 100))
                    : 0;
                $creditOk = $client->hasCreditAvailable();
            @endphp
            <div class="credit-bar-wrap">
                <div class="credit-bar-labels">
                    <span>Crédit utilisé</span>
                    <span>{{ $creditUsed }} %</span>
                </div>
                <div class="credit-bar-track">
                    <div class="credit-bar-fill {{ $creditOk ? 'fill-green' : 'fill-red' }}"
                         style="width:{{ $creditUsed }}%"></div>
                </div>
            </div>
        </div>

    </div>

    {{-- ══ TRANSACTIONS ══ --}}
    <div class="panel-full panel">
        <div class="panel-hd">
            <div class="panel-ttl-wrap">
                <div class="pmk pmk-amber"></div>
                <span class="panel-ttl">Dernières transactions</span>
            </div>
            <a href="{{ route('clients.statements', $client) }}" class="panel-link">Voir tout →</a>
        </div>
        <div style="overflow-x:auto;">
            <table class="tx-table">
                <thead class="tx-thead">
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Magasin</th>
                        <th>Montant</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody class="tx-tbody">
                    @forelse($client->purchases ?? [] as $purchase)
                    <tr>
                        <td class="td-date">{{ $purchase->created_at->format('d/m/Y') }}</td>
                        <td style="font-size:.8rem;">Achat</td>
                        <td style="font-size:.8rem;">{{ $purchase->magasin?->name ?? '—' }}</td>
                        <td>
                            <div class="td-amt">{{ number_format($purchase->total ?? 0, 0, ',', ' ') }}</div>
                            <span style="font-family:'DM Mono',monospace;font-size:.575rem;color:var(--ink-4);letter-spacing:.05em;">FCFA</span>
                        </td>
                        <td><span class="tx-tag tag-paid">Payé</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="empty">// aucune transaction enregistrée</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection