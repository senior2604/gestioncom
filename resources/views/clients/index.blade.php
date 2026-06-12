{{-- resources/views/clients/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Clients')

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

.db { max-width: 1480px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }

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
    font-size: clamp(2rem, 4vw, 3.25rem);
    font-weight: 800;
    letter-spacing: -.02em;
    line-height: 1;
    color: var(--ink);
}

.db-title em { font-style: italic; color: var(--amber); }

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

/* ══ SEGMENTS KPI — identique dashboard ══ */
.seg-grid {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr;
    gap: 1rem;
    margin-bottom: 1rem;
}

/* Hero segment — fond noir comme le dashboard */
.seg-hero {
    background: var(--ink);
    border-radius: var(--r-lg);
    padding: 1.75rem 1.75rem 1.5rem;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 160px;
    position: relative;
    overflow: hidden;
    box-shadow: var(--shadow-lg);
}

.seg-hero::before {
    content: '';
    position: absolute;
    top: -60px; right: -60px;
    width: 180px; height: 180px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(109,40,217,.45) 0%, transparent 70%);
    pointer-events: none;
}

.seg-hero::after {
    content: '';
    position: absolute;
    bottom: -30px; left: 30px;
    width: 110px; height: 110px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(61,78,172,.2) 0%, transparent 70%);
    pointer-events: none;
}

.seg-hero-label {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .18em;
    text-transform: uppercase;
    color: rgba(255,255,255,.4);
    margin-bottom: .4rem;
}

.seg-hero-value {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2.25rem, 3.5vw, 3rem);
    font-weight: 800;
    letter-spacing: -.03em;
    color: #fff;
    line-height: 1;
}

.seg-hero-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 1.5rem;
    padding-top: 1rem;
    border-top: 1px solid rgba(255,255,255,.1);
}

.seg-hero-stat {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    color: rgba(255,255,255,.3);
}

.seg-hero-badge {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    font-weight: 500;
    letter-spacing: .1em;
    padding: .25rem .625rem;
    border-radius: 100px;
    background: rgba(109,40,217,.4);
    border: 1px solid rgba(196,181,253,.35);
    color: #fff;
}

/* Cartes segments standard */
.seg-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 1.375rem 1.25rem;
    display: flex;
    flex-direction: column;
    gap: .875rem;
    box-shadow: var(--shadow-sm);
    transition: box-shadow .2s, transform .2s;
    position: relative;
    overflow: hidden;
}

.seg-card:hover { box-shadow: var(--shadow-md); transform: translateY(-2px); }

.seg-card::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0;
    height: 3px; width: 0;
    border-radius: 0 2px 0 0;
    transition: width .35s ease;
}

.seg-card:hover::after { width: 100%; }
.seg-card.a-indigo::after { background: var(--indigo); }
.seg-card.a-slate::after  { background: var(--slate); }

.seg-card-top { display: flex; align-items: flex-start; justify-content: space-between; }

.seg-icon {
    width: 2.25rem; height: 2.25rem;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}

.seg-icon svg { width: 1.125rem; height: 1.125rem; }
.ic-indigo { background: var(--indigo-lt); color: var(--indigo); }
.ic-slate  { background: var(--slate-lt);  color: var(--slate); }

.seg-pill {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    font-weight: 500;
    letter-spacing: .08em;
    padding: .2rem .5rem;
    border-radius: 100px;
    border: 1px solid;
}

.p-indigo { color: var(--indigo); background: var(--indigo-lt); border-color: var(--indigo-md); }
.p-slate  { color: var(--slate);  background: var(--slate-lt);  border-color: #d4dae0; }

.seg-value {
    font-family: 'Playfair Display', serif;
    font-size: 1.875rem;
    font-weight: 700;
    letter-spacing: -.03em;
    line-height: 1;
    color: var(--ink);
}

.seg-label    { font-size: .6875rem; font-weight: 500; color: var(--ink-3); }

/* ══ FILTRE PANEL ══ */
.filter-panel {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 1.25rem 1.375rem;
    box-shadow: var(--shadow-sm);
    margin-bottom: 1rem;
}

.filter-grid {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr 1fr auto;
    gap: 1rem;
    align-items: end;
}

.filter-field { display: flex; flex-direction: column; gap: .375rem; }

.filter-label {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-3);
}

.filter-input,
.filter-select {
    font-family: 'DM Sans', sans-serif;
    font-size: .8125rem;
    color: var(--ink-2);
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--r);
    padding: .5rem .875rem;
    outline: none;
    transition: border-color .15s, box-shadow .15s;
    width: 100%;
    appearance: none;
    -webkit-appearance: none;
}

.filter-input:focus,
.filter-select:focus {
    border-color: var(--indigo);
    box-shadow: 0 0 0 3px rgba(61,78,172,.08);
    background: var(--white);
}

.filter-input::placeholder { color: var(--ink-4); }

.filter-select-wrap { position: relative; }
.filter-select-wrap::after {
    content: '';
    position: absolute;
    right: .75rem; top: 50%; transform: translateY(-50%);
    width: 0; height: 0;
    border-left: 4px solid transparent;
    border-right: 4px solid transparent;
    border-top: 5px solid var(--ink-3);
    pointer-events: none;
}

/* ══ TABLE PANEL ══ */
.table-panel {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}

.cl-table { width: 100%; border-collapse: collapse; }

.cl-thead th {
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

.cl-thead th:last-child { text-align: right; }

.cl-tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .12s;
}

.cl-tbody tr:last-child { border-bottom: none; }
.cl-tbody tr:hover { background: var(--bg); }

.cl-tbody td {
    padding: .75rem 1.25rem;
    font-size: .8125rem;
    color: var(--ink-2);
    vertical-align: middle;
}

/* Avatar */
.cl-avatar {
    width: 2.25rem; height: 2.25rem;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-family: 'Playfair Display', serif;
    font-size: .875rem;
    font-weight: 800;
    flex-shrink: 0;
    border: 1px solid;
}

.av-purple { background: var(--purple-lt); color: var(--purple); border-color: var(--purple-md); }
.av-indigo { background: var(--indigo-lt); color: var(--indigo); border-color: var(--indigo-md); }
.av-slate  { background: var(--slate-lt);  color: var(--slate);  border-color: #d4dae0; }

.cl-name { font-weight: 600; color: var(--ink); }
.cl-fiscal { font-family: 'DM Mono', monospace; font-size: .6rem; color: var(--ink-4); letter-spacing: .04em; margin-top: .1rem; }

.cl-contact-email { font-size: .8rem; color: var(--ink-2); }
.cl-contact-phone { font-family: 'DM Mono', monospace; font-size: .7rem; color: var(--ink-3); margin-top: .1rem; }

/* Category + status tags */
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

/* Solde */
.td-balance-neg { font-family: 'Playfair Display', serif; font-size: .9375rem; font-weight: 700; color: var(--red); }
.td-balance-pos { font-family: 'Playfair Display', serif; font-size: .9375rem; font-weight: 700; color: var(--green); }
.td-balance-unit { font-family: 'DM Mono', monospace; font-size: .575rem; color: var(--ink-4); display: block; letter-spacing: .05em; }

/* Actions */
.td-actions { text-align: right; white-space: nowrap; }

.action-link {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .08em;
    text-transform: uppercase;
    font-weight: 500;
    text-decoration: none;
    padding: .25rem .5rem;
    border-radius: 5px;
    transition: background .12s, color .12s;
    margin-left: .25rem;
}

.action-link:first-child { margin-left: 0; }
.al-view    { color: var(--indigo); }
.al-view:hover { background: var(--indigo-lt); }
.al-edit    { color: var(--slate); }
.al-edit:hover { background: var(--slate-lt); }
.al-stmt    { color: var(--green); }
.al-stmt:hover { background: var(--green-lt); }
.al-delete  { color: var(--red); background: transparent; border: none; cursor: pointer; font-family: 'DM Mono', monospace; font-size: .6rem; letter-spacing: .08em; text-transform: uppercase; font-weight: 500; padding: .25rem .5rem; border-radius: 5px; transition: background .12s; }
.al-delete:hover { background: var(--red-lt); }

.pagination-wrap { padding: .875rem 1.25rem; border-top: 1px solid var(--border); background: var(--bg); }

.empty-state { padding: 3rem 1.25rem; text-align: center; }
.empty-state-title { font-family: 'Playfair Display', serif; font-size: 1.125rem; font-weight: 700; color: var(--ink-3); margin-bottom: .4rem; }
.empty-state-sub   { font-family: 'DM Mono', monospace; font-size: .65rem; color: var(--ink-4); letter-spacing: .1em; margin-bottom: 1.25rem; }

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}

@keyframes blink {
    0%, 100% { opacity: 1; }
    50%       { opacity: .35; }
}

.db-header    { animation: fadeUp .4s ease both; }
.seg-grid     { animation: fadeUp .4s .06s ease both; }
.filter-panel { animation: fadeUp .4s .1s ease both; }
.table-panel  { animation: fadeUp .4s .15s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 1100px) {
    .seg-grid    { grid-template-columns: 1fr 1fr; }
    .seg-hero    { grid-column: span 2; }
    .filter-grid { grid-template-columns: 1fr 1fr 1fr; }
}

@media (max-width: 700px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-title { font-size: 2rem; }
    .db-header { grid-template-columns: 1fr; }
    .seg-grid    { grid-template-columns: 1fr; }
    .seg-hero    { grid-column: span 1; }
    .filter-grid { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// CRM — Base clients</span>
            <h1 class="db-title">Mes <em>Clients</em></h1>
        </div>
        <a href="{{ route('clients.create') }}" class="ac-btn ac-btn-primary">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Nouveau client
        </a>
    </header>

    {{-- ══ SEGMENTS ══ --}}
    @php
        $vipCount        = $clients->where('category', 'vip')->count();
        $regularCount    = $clients->where('category', 'regular')->count();
        $occasionalCount = $clients->where('category', 'occasional')->count();
        $totalCount      = $clients->total() ?? $clients->count();
    @endphp

    <div class="seg-grid">

        {{-- Hero — VIP ══ fond noir --}}
        <div class="seg-hero">
            <div>
                <div class="seg-hero-label">Clients VIP</div>
                <div class="seg-hero-value">{{ $vipCount }}</div>
            </div>
            <div class="seg-hero-footer">
                <span class="seg-hero-stat">sur {{ $totalCount }} clients au total</span>
                <span class="seg-hero-badge">VIP</span>
            </div>
        </div>

        {{-- Réguliers --}}
        <div class="seg-card a-indigo">
            <div class="seg-card-top">
                <div class="seg-icon ic-indigo">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <span class="seg-pill p-indigo">Réguliers</span>
            </div>
            <div>
                <div class="seg-label">Clients réguliers</div>
                <div class="seg-value">{{ $regularCount }}</div>
            </div>
        </div>

        {{-- Occasionnels --}}
        <div class="seg-card a-slate">
            <div class="seg-card-top">
                <div class="seg-icon ic-slate">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <span class="seg-pill p-slate">Occasionnels</span>
            </div>
            <div>
                <div class="seg-label">Clients occasionnels</div>
                <div class="seg-value">{{ $occasionalCount }}</div>
            </div>
        </div>
    </div>

    {{-- ══ FILTRES ══ --}}
    <div class="filter-panel">
        <form method="GET" action="{{ route('clients.index') }}" class="filter-grid">
            <div class="filter-field">
                <label class="filter-label">Recherche</label>
                <input
                    type="text" name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    class="filter-input"
                    placeholder="Nom, email, téléphone…"
                >
            </div>
            <div class="filter-field">
                <label class="filter-label">Catégorie</label>
                <div class="filter-select-wrap">
                    <select name="category" class="filter-select">
                        <option value="">Toutes</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ ($filters['category'] ?? '') == $cat ? 'selected' : '' }}>
                                {{ ucfirst($cat) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="filter-field">
                <label class="filter-label">Paiement</label>
                <div class="filter-select-wrap">
                    <select name="payment_mode" class="filter-select">
                        <option value="">Tous</option>
                        @foreach($paymentModes as $mode)
                            <option value="{{ $mode }}" {{ ($filters['payment_mode'] ?? '') == $mode ? 'selected' : '' }}>
                                {{ ucfirst($mode) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="filter-field">
                <label class="filter-label">Statut</label>
                <div class="filter-select-wrap">
                    <select name="status" class="filter-select">
                        <option value="">Tous</option>
                        <option value="active"   {{ ($filters['status'] ?? '') === 'active'   ? 'selected' : '' }}>Actif</option>
                        <option value="inactive" {{ ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' }}>Inactif</option>
                    </select>
                </div>
            </div>
            <div class="filter-field">
                <label class="filter-label">&nbsp;</label>
                <button type="submit" class="ac-btn ac-btn-primary" style="justify-content:center; height:2.375rem;">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Filtrer
                </button>
            </div>
        </form>
    </div>

    {{-- ══ TABLE ══ --}}
    <div class="table-panel">
        <div style="overflow-x:auto;">
            <table class="cl-table">
                <thead class="cl-thead">
                    <tr>
                        <th>Client</th>
                        <th>Contact</th>
                        <th>Catégorie</th>
                        <th>Paiement</th>
                        <th>Solde</th>
                        <th>Limite crédit</th>
                        <th>Statut</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody class="cl-tbody">
                    @forelse($clients as $client)
                    @php
                        $avatarClass = match($client->category) {
                            'vip'        => 'av-purple',
                            'regular'    => 'av-indigo',
                            default      => 'av-slate',
                        };
                        $catClass = match($client->category) {
                            'vip'        => 'cat-vip',
                            'regular'    => 'cat-regular',
                            default      => 'cat-occasional',
                        };
                    @endphp
                    <tr>
                        {{-- Client --}}
                        <td>
                            <div style="display:flex; align-items:center; gap:.75rem;">
                                <div class="cl-avatar {{ $avatarClass }}">
                                    {{ strtoupper(substr($client->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="cl-name">{{ $client->name }}</div>
                                    @if($client->num_fiscal)
                                        <div class="cl-fiscal">{{ $client->num_fiscal }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>

                        {{-- Contact --}}
                        <td>
                            <div class="cl-contact-email">{{ $client->email }}</div>
                            <div class="cl-contact-phone">{{ $client->phone }}</div>
                        </td>

                        {{-- Catégorie --}}
                        <td>
                            <span class="cat-tag {{ $catClass }}">{{ ucfirst($client->category) }}</span>
                        </td>

                        {{-- Paiement --}}
                        <td style="font-size:.8rem; color:var(--ink-2);">{{ ucfirst($client->payment_mode) }}</td>

                        {{-- Solde --}}
                        <td>
                            <div class="{{ $client->current_balance > 0 ? 'td-balance-neg' : 'td-balance-pos' }}">
                                {{ number_format(abs($client->current_balance), 0, ',', ' ') }}
                            </div>
                            <span class="td-balance-unit">FCFA</span>
                        </td>

                        {{-- Limite crédit --}}
                        <td>
                            <div style="font-family:'DM Mono',monospace; font-size:.75rem; color:var(--ink-2);">
                                {{ number_format($client->credit_limit, 0, ',', ' ') }}
                            </div>
                            <span style="font-family:'DM Mono',monospace; font-size:.575rem; color:var(--ink-4); letter-spacing:.05em;">FCFA</span>
                        </td>

                        {{-- Statut --}}
                        <td>
                            <span class="status-tag {{ $client->is_active ? 'tag-active' : 'tag-inactive' }}">
                                {{ $client->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </td>

                        {{-- Actions --}}
                        <td class="td-actions">
                            <a href="{{ route('clients.show', $client) }}"      class="action-link al-view">Voir</a>
                            <a href="{{ route('clients.edit', $client) }}"      class="action-link al-edit">Éditer</a>
                            <a href="{{ route('clients.statements', $client) }}" class="action-link al-stmt">Relevé</a>
                            @can('delete', $client)
                            <form action="{{ route('clients.destroy', $client) }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer ce client ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="al-delete">Supprimer</button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="empty-state-title">Aucun client trouvé</div>
                                <div class="empty-state-sub">// modifiez les filtres ou créez le premier client</div>
                                <a href="{{ route('clients.create') }}" class="ac-btn ac-btn-primary" style="display:inline-flex;">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="width:.875rem;height:.875rem">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Créer un client
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($clients->hasPages())
        <div class="pagination-wrap">
            {{ $clients->links() }}
        </div>
        @endif
    </div>

</div>
@endsection