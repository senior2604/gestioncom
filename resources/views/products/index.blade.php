{{-- resources/views/products/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Catalogue Produits')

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

/* ══ WRAPPER ══ */
.db { max-width: 1680px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }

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

.db-title em { font-style: italic; color: var(--indigo); }

.db-header-right { display: flex; align-items: center; gap: .625rem; flex-wrap: wrap; justify-content: flex-end; }

/* ── Boutons ── */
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
.ac-btn-green   { background: var(--green-lt); color: var(--green); border: 1px solid var(--green-md); }
.ac-btn-red     { background: var(--red-lt);   color: var(--red);   border: 1px solid var(--red-md); }
.ac-btn-amber   { background: var(--amber-lt); color: var(--amber); border: 1px solid var(--amber-md); }

/* ══ STATS BAR ══ */
.stats-bar {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    margin-bottom: 1.5rem;
}

@media (max-width: 1024px) { .stats-bar { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 640px) { .stats-bar { grid-template-columns: 1fr; } }

.stat-mini {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r);
    padding: .875rem 1rem;
    display: flex;
    align-items: center;
    gap: .75rem;
}

.stat-mini-icon {
    width: 2.25rem; height: 2.25rem;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    font-size: 1.1rem;
}

.stat-mini-icon.green { background: var(--green-lt); color: var(--green); }
.stat-mini-icon.red { background: var(--red-lt); color: var(--red); }
.stat-mini-icon.amber { background: var(--amber-lt); color: var(--amber); }
.stat-mini-icon.indigo { background: var(--indigo-lt); color: var(--indigo); }

.stat-mini-content { flex: 1; min-width: 0; }
.stat-mini-value { font-size: 1.25rem; font-weight: 700; color: var(--ink); line-height: 1; }
.stat-mini-label { font-family: 'DM Mono', monospace; font-size: .575rem; color: var(--ink-4); letter-spacing: .08em; text-transform: uppercase; }

/* ══ ALERTE STOCK FAIBLE ══ */
.stock-alert {
    display: flex;
    align-items: center;
    gap: .875rem;
    background: var(--amber-lt);
    border: 1px solid var(--amber-md);
    border-radius: var(--r);
    padding: .875rem 1.25rem;
    margin-bottom: 1rem;
    position: relative;
    overflow: hidden;
}

.stock-alert::before {
    content: '';
    position: absolute;
    left: 0; top: 0;
    width: 3px; height: 100%;
    background: var(--amber);
}

.stock-alert-icon {
    width: 2rem; height: 2rem;
    background: var(--amber-lt);
    border: 1px solid var(--amber-md);
    border-radius: 7px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    color: var(--amber);
}

.stock-alert-icon svg { width: 1rem; height: 1rem; }

.stock-alert-text { font-size: .8125rem; color: var(--ink-2); }
.stock-alert-text strong { color: var(--amber); font-weight: 700; }

.stock-alert-link {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--amber);
    text-decoration: none;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: .2rem;
    margin-left: auto;
    flex-shrink: 0;
    transition: gap .15s;
}

.stock-alert-link:hover { gap: .45rem; }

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
    grid-template-columns: 2fr 1fr 1fr 1fr auto;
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

/* ── Tableau ── */
.pr-table { width: 100%; border-collapse: collapse; table-layout: fixed; }

.pr-thead th {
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

.pr-thead th:last-child { text-align: right; width: 140px; }

.pr-tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .12s;
}

.pr-tbody tr:last-child { border-bottom: none; }
.pr-tbody tr:hover { background: var(--bg); }

.pr-tbody td {
    padding: .75rem 1.25rem;
    font-size: .8125rem;
    color: var(--ink-2);
    vertical-align: middle;
}

/* Colonnes spécifiques */
.td-ref {
    font-family: 'DM Mono', monospace;
    font-size: .7rem;
    color: var(--indigo);
    letter-spacing: .04em;
    white-space: nowrap;
    font-weight: 600;
}

.td-name {
    font-weight: 600;
    color: var(--ink);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.td-category,
.td-magasin {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    color: var(--ink-4);
    letter-spacing: .04em;
}

/* Stock badge */
.stock-badge {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    padding: .2rem .5rem;
    border-radius: 100px;
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    font-weight: 600;
    letter-spacing: .05em;
}

.stock-ok { background: var(--green-lt); color: var(--green); }
.stock-low { background: var(--amber-lt); color: var(--amber); }
.stock-out { background: var(--red-lt); color: var(--red); }

.stock-badge svg { width: .7rem; height: .7rem; }

/* Prix */
.td-prices { display: flex; flex-direction: column; gap: .15rem; }
.td-price-gros { font-size: .75rem; color: var(--ink-3); }
.td-price-detail { font-size: .875rem; font-weight: 600; color: var(--indigo); }

/* ── Actions ── */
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
    display: inline-block;
}

.action-link:first-child { margin-left: 0; }

.al-view { color: var(--indigo); }
.al-view:hover { background: var(--indigo-lt); }

.al-edit { color: var(--slate); }
.al-edit:hover { background: var(--slate-lt); }

.al-delete { color: var(--red); background: transparent; border: none; cursor: pointer; }
.al-delete:hover { background: var(--red-lt); }

/* ── Pagination ── */
.pagination-wrap {
    padding: .875rem 1.25rem;
    border-top: 1px solid var(--border);
    background: var(--bg);
}

/* ── Empty state ── */
.empty-state {
    padding: 3.5rem 1.25rem;
    text-align: center;
}

.empty-state-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--ink-3);
    margin-bottom: .5rem;
}

.empty-state-sub {
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    color: var(--ink-4);
    letter-spacing: .1em;
    margin-bottom: 1.25rem;
}

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}

.db-header      { animation: fadeUp .4s ease both; }
.stats-bar      { animation: fadeUp .4s .05s ease both; }
.stock-alert    { animation: fadeUp .4s .08s ease both; }
.filter-panel   { animation: fadeUp .4s .11s ease both; }
.table-panel    { animation: fadeUp .4s .14s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 1200px) {
    .filter-grid { grid-template-columns: 1fr 1fr 1fr auto; }
    .pr-table { table-layout: auto; }
    .td-name { -webkit-line-clamp: 1; }
}

@media (max-width: 900px) {
    .filter-grid { grid-template-columns: 1fr 1fr; }
    .db-header { grid-template-columns: 1fr; }
    .db-header-right { justify-content: flex-start; }
    .stats-bar { grid-template-columns: 1fr 1fr; }
}

@media (max-width: 600px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-title { font-size: 2rem; }
    .filter-grid { grid-template-columns: 1fr; }
    .stats-bar { grid-template-columns: 1fr; }
    .pr-thead { display: none; }
    .pr-tbody tr {
        display: block;
        border: 1px solid var(--border);
        border-radius: var(--r);
        margin-bottom: .75rem;
        padding: .75rem;
    }
    .pr-tbody td {
        display: flex;
        justify-content: space-between;
        padding: .375rem 0;
        border: none;
        font-size: .875rem;
    }
    .pr-tbody td::before {
        content: attr(data-label);
        font-family: 'DM Mono', monospace;
        font-size: .6rem;
        color: var(--ink-4);
        text-transform: uppercase;
        letter-spacing: .08em;
        margin-right: 1rem;
    }
    .td-actions {
        display: flex;
        justify-content: flex-end;
        gap: .25rem;
        padding-top: .5rem;
        border-top: 1px dashed var(--border);
        margin-top: .5rem;
    }
    .td-actions .action-link { margin-left: 0; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Catalogue — {{ auth()->user()->entity->name }}</span>
            <h1 class="db-title">Mes <em>Produits</em></h1>
        </div>
        <div class="db-header-right">
            {{-- Import Excel (Admin/Stock Manager) --}}
            @if(auth()->user()->isAdmin() || auth()->user()->isStockManager())
            <a href="{{ route('stock.import.products.form') }}" class="ac-btn ac-btn-amber" title="Importer depuis Excel">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                </svg>
                Import
            </a>
            <a href="{{ route('products.export.excel') }}" class="ac-btn ac-btn-amber" title="Exporter en Excel">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Export
            </a>
            @endif
            
            {{-- Nouveau produit (si permission) --}}
            @can('create', App\Models\Product::class)
            <a href="{{ route('products.create') }}" class="ac-btn ac-btn-primary">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Nouveau produit
            </a>
            @endcan
        </div>
    </header>

    {{-- ══ STATS RAPIDES ══ — CORRECTION: calcul via pivot pour stock par magasin --}}
    <div class="stats-bar">
        <div class="stat-mini">
            <div class="stat-mini-icon indigo">📦</div>
            <div class="stat-mini-content">
                <div class="stat-mini-value">{{ $products->total() ?? 0 }}</div>
                <div class="stat-mini-label">Total produits</div>
            </div>
        </div>
        <div class="stat-mini">
            <div class="stat-mini-icon green">✅</div>
            <div class="stat-mini-content">
                <div class="stat-mini-value">
                    {{-- ✅ CORRECTION: Compter via la relation Many-to-Many --}}
                    {{ $products->filter(function($p) use ($currentMagasinId) {
                        return $p->getStockForMagasin($currentMagasinId) > ($p->min_stock ?? 10);
                    })->count() ?? 0 }}
                </div>
                <div class="stat-mini-label">Stock OK</div>
            </div>
        </div>
        <div class="stat-mini">
            <div class="stat-mini-icon amber">⚠️</div>
            <div class="stat-mini-content">
                <div class="stat-mini-value">{{ $lowStockCount ?? 0 }}</div>
                <div class="stat-mini-label">Stock faible</div>
            </div>
        </div>
        <div class="stat-mini">
            <div class="stat-mini-icon red">❌</div>
            <div class="stat-mini-content">
                <div class="stat-mini-value">
                    {{-- ✅ CORRECTION: Compter les ruptures via la pivot --}}
                    {{ $products->filter(function($p) use ($currentMagasinId) {
                        return $p->getStockForMagasin($currentMagasinId) <= 0;
                    })->count() ?? 0 }}
                </div>
                <div class="stat-mini-label">Rupture</div>
            </div>
        </div>
    </div>

    {{-- ══ ALERTE STOCK FAIBLE ══ --}}
    @if(($lowStockCount ?? 0) > 0)
    <div class="stock-alert">
        <div class="stock-alert-icon">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <span class="stock-alert-text">
            <strong>{{ $lowStockCount }} produit{{ $lowStockCount > 1 ? 's' : '' }}</strong>
            {{ $lowStockCount > 1 ? 'ont' : 'a' }} un stock faible ou nul.
        </span>
        <a href="{{ route('products.index', array_merge($filters, ['stock_filter' => 'low'])) }}" class="stock-alert-link">
            Voir les alertes →
        </a>
    </div>
    @endif

    {{-- ══ FILTRES ══ — CORRECTION: le filtre magasin fonctionne via la relation pivot --}}
    <div class="filter-panel">
        <form method="GET" action="{{ route('products.index') }}" class="filter-grid">
            {{-- Recherche --}}
            <div class="filter-field">
                <label class="filter-label">Recherche</label>
                <input type="text" name="search" 
                       value="{{ $filters['search'] ?? '' }}"
                       class="filter-input" 
                       placeholder="Nom, référence, catégorie...">
            </div>

            {{-- Catégorie --}}
            <div class="filter-field">
                <label class="filter-label">Catégorie</label>
                <div class="filter-select-wrap">
                    <select name="category_id" class="filter-select">
                        <option value="">Toutes</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ ($filters['category_id'] ?? '') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Magasin — CORRECTION: ce filtre utilise now Has('magasins') dans le contrôleur --}}
            <div class="filter-field">
                <label class="filter-label">Magasin</label>
                <div class="filter-select-wrap">
                    <select name="magasin_id" class="filter-select">
                        <option value="">Tous</option>
                        @foreach($magasins as $mag)
                            <option value="{{ $mag->id }}" {{ ($filters['magasin_id'] ?? '') == $mag->id ? 'selected' : '' }}>
                                {{ $mag->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Stock — CORRECTION: filtre sur le stock de la pivot --}}
            <div class="filter-field">
                <label class="filter-label">Stock</label>
                <div class="filter-select-wrap">
                    <select name="stock_filter" class="filter-select">
                        <option value="">Tous</option>
                        <option value="in_stock" {{ ($filters['stock_filter'] ?? '') === 'in_stock' ? 'selected' : '' }}>En stock</option>
                        <option value="low" {{ ($filters['stock_filter'] ?? '') === 'low' ? 'selected' : '' }}>Stock faible</option>
                        <option value="out" {{ ($filters['stock_filter'] ?? '') === 'out' ? 'selected' : '' }}>Rupture</option>
                    </select>
                </div>
            </div>

            {{-- Bouton Filtrer --}}
            <div class="filter-field">
                <label class="filter-label">&nbsp;</label>
                <button type="submit" class="ac-btn ac-btn-primary" style="width:100%; justify-content:center;">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Filtrer
                </button>
            </div>
        </form>
    </div>

    {{-- ══ TABLEAU PRODUITS ══ — CORRECTION: affichage du stock par magasin --}}
    <div class="table-panel">
        <div style="overflow-x:auto;">
            <table class="pr-table">
                <thead class="pr-thead">
                    <tr>
                        <th>Référence</th>
                        <th>Produit</th>
                        <th>Catégorie</th>
                        <th>Magasin</th>
                        <th>Stock</th>
                        <th>Prix</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody class="pr-tbody">
                    @forelse($products as $product)
                    @php
                        // ✅ CORRECTION: Déterminer le statut du stock POUR LE MAGASIN ACTUEL
                        $magasinId = $filters['magasin_id'] ?? auth()->user()->magasin_id ?? null;
                        $stockInMagasin = $product->getStockForMagasin($magasinId);
                        
                        $stockStatus = $stockInMagasin <= 0 ? 'out' : ($stockInMagasin <= ($product->min_stock ?? 10) ? 'low' : 'ok');
                        $stockLabel = $stockStatus === 'out' ? 'Rupture' : ($stockStatus === 'low' ? 'Faible' : 'OK');
                        $stockClass = $stockStatus === 'out' ? 'stock-out' : ($stockStatus === 'low' ? 'stock-low' : 'stock-ok');
                        
                        // Déterminer le nom du magasin à afficher
                        $displayMagasin = $magasinId 
                            ? $magasins->firstWhere('id', $magasinId)?->name ?? '—'
                            : ($product->magasin?->name ?? '—');
                    @endphp
                    <tr>
                        {{-- Référence --}}
                        <td data-label="Référence">
                            <div class="td-ref">{{ $product->reference }}</div>
                        </td>

                        {{-- Produit --}}
                        <td data-label="Produit">
                            <div class="td-name">{{ $product->name }}</div>
                            @if($product->description)
                            <div style="font-size:.7rem; color:var(--ink-4); margin-top:.1rem;">
                                {{ Str::limit($product->description, 40) }}
                            </div>
                            @endif
                        </td>

                        {{-- Catégorie --}}
                        <td data-label="Catégorie">
                            <div class="td-category">{{ $product->category?->name ?? '—' }}</div>
                        </td>

                        {{-- Magasin — CORRECTION: affichage dynamique selon le filtre --}}
                        <td data-label="Magasin">
                            <div class="td-magasin">{{ $displayMagasin }}</div>
                        </td>

                        {{-- Stock — CORRECTION: affichage du stock POUR CE MAGASIN --}}
                        <td data-label="Stock">
                            <span class="stock-badge {{ $stockClass }}">
                                @if($stockStatus === 'out')
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                @elseif($stockStatus === 'low')
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01"/></svg>
                                @else
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                @endif
                                {{ $stockInMagasin }} {{ $product->unit }}
                            </span>
                        </td>

                        {{-- Prix --}}
                        <td data-label="Prix">
                            <div class="td-prices">
                                <span class="td-price-gros">Gros: {{ number_format($product->sale_price_gros ?? 0, 0, ',', ' ') }} FCFA</span>
                                <span class="td-price-detail">Détail: {{ number_format($product->sale_price_detail ?? 0, 0, ',', ' ') }} FCFA</span>
                            </div>
                        </td>

                        {{-- Actions --}}
                        <td class="td-actions" data-label="Actions">
                            <a href="{{ route('products.show', $product) }}" class="action-link al-view" title="Voir">👁️</a>
                            
                            @can('update', $product)
                            <a href="{{ route('products.edit', $product) }}" class="action-link al-edit" title="Modifier">✏️</a>
                            @endcan
                            
                            @can('delete', $product)
                            <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline;" onsubmit="return confirm('⚠️ Supprimer ce produit ? Cette action est irréversible.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="action-link al-delete" title="Supprimer">🗑️</button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-state-title">Aucun produit trouvé</div>
                                <div class="empty-state-sub">// modifiez les filtres ou ajoutez un produit</div>
                                
                                @can('create', App\Models\Product::class)
                                <a href="{{ route('products.create') }}" class="ac-btn ac-btn-primary" style="display:inline-flex;">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="width:.875rem;height:.875rem">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Ajouter un produit
                                </a>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($products->hasPages())
        <div class="pagination-wrap">
            {{ $products->appends(request()->query())->links() }}
        </div>
        @endif
    </div>

</div>
@endsection