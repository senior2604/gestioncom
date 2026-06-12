{{-- resources/views/products/show.blade.php --}}
@extends('layouts.app')

@section('title', $product->name)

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

.prod-hero-img {
    width: 4.5rem; height: 4.5rem;
    border-radius: var(--r);
    object-fit: cover;
    border: 1px solid var(--border);
    flex-shrink: 0;
    box-shadow: var(--shadow-sm);
}

.prod-hero-placeholder {
    width: 4.5rem; height: 4.5rem;
    border-radius: var(--r);
    background: var(--bg-subtle);
    border: 1px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    font-family: 'Playfair Display', serif;
    font-size: 1.375rem;
    font-weight: 800;
    color: var(--ink-4);
    letter-spacing: -.02em;
}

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
}

.db-meta-dot { width: 3px; height: 3px; border-radius: 50%; background: var(--ink-4); }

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

/* ══ ALERTE STOCK ══ */
.stock-critical {
    display: flex;
    align-items: center;
    gap: .875rem;
    background: var(--red-lt);
    border: 1px solid var(--red-md);
    border-radius: var(--r);
    padding: .875rem 1.25rem;
    margin-bottom: 1rem;
    position: relative;
    overflow: hidden;
}

.stock-critical::before {
    content: '';
    position: absolute;
    left: 0; top: 0;
    width: 3px; height: 100%;
    background: var(--red);
}

.stock-critical-icon {
    width: 2rem; height: 2rem;
    background: var(--red-lt);
    border: 1px solid var(--red-md);
    border-radius: 7px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    color: var(--red);
}

.stock-critical-icon svg { width: 1rem; height: 1rem; }
.stock-critical-text { font-size: .8125rem; color: var(--ink-2); }
.stock-critical-text strong { color: var(--red); font-weight: 700; }

/* ══ GRILLE 3 COLONNES ══ */
.info-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; margin-bottom: 1rem; }

/* ══ PANELS INFO ══ */
.info-panel {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}

.panel-hd {
    display: flex; align-items: center; gap: .625rem;
    padding: 1rem 1.25rem;
    border-bottom: 1px solid var(--border);
}

.pmk { width: 3px; height: 1.125rem; border-radius: 2px; flex-shrink: 0; }
.pmk-indigo { background: var(--indigo); }
.pmk-green  { background: var(--green); }
.pmk-amber  { background: var(--amber); }
.pmk-red    { background: var(--red); }

.panel-ttl { font-size: .8125rem; font-weight: 700; color: var(--ink); letter-spacing: -.01em; }

/* ── Lignes dl ── */
.dl-list { padding: .5rem 0; }

.dl-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: .5625rem 1.25rem;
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

.dl-val {
    font-size: .8125rem;
    font-weight: 600;
    color: var(--ink);
    text-align: right;
}

.dl-val-mono {
    font-family: 'DM Mono', monospace;
    font-size: .75rem;
    font-weight: 500;
    color: var(--ink-2);
    text-align: right;
}

.dl-val-price {
    font-family: 'Playfair Display', serif;
    font-size: 1rem;
    font-weight: 700;
    color: var(--ink);
    text-align: right;
}

.dl-val-price .unit {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    color: var(--ink-4);
    letter-spacing: .05em;
    display: block;
    text-align: right;
}

/* ── Status tag ── */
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
.tag-green    { color: var(--green); background: var(--green-lt); border-color: var(--green-md); }
.tag-red      { color: var(--red);   background: var(--red-lt);   border-color: var(--red-md); }

/* ── Marge tag ── */
.margin-tag {
    font-family: 'Playfair Display', serif;
    font-size: .9375rem;
    font-weight: 700;
}

/* ── Barre de stock ── */
.stock-bar-wrap { padding: .875rem 1.25rem 1rem; border-top: 1px solid var(--border); }
.stock-bar-labels {
    display: flex; justify-content: space-between;
    font-family: 'DM Mono', monospace;
    font-size: .6rem; color: var(--ink-3); letter-spacing: .06em;
    margin-bottom: .5rem;
}
.stock-bar-track  { height: 6px; background: var(--bg-subtle); border-radius: 3px; overflow: hidden; }
.stock-bar-fill   { height: 100%; border-radius: 3px; transition: width .8s cubic-bezier(.4,0,.2,1); }
.fill-green { background: linear-gradient(90deg, var(--green), #5bc98a); }
.fill-red   { background: linear-gradient(90deg, var(--red), #e06b60); }

/* ══ TABLE MOUVEMENTS ══ */
.panel-full {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}

.panel-hd-full {
    display: flex; align-items: center; justify-content: space-between;
    padding: 1rem 1.375rem;
    border-bottom: 1px solid var(--border);
}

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

.mv-table { width: 100%; border-collapse: collapse; }

.mv-thead th {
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

.mv-tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .12s;
}

.mv-tbody tr:last-child { border-bottom: none; }
.mv-tbody tr:hover { background: var(--bg); }

.mv-tbody td {
    padding: .75rem 1.25rem;
    font-size: .8125rem;
    color: var(--ink-2);
    white-space: nowrap;
}

.td-date  { font-family: 'DM Mono', monospace; font-size: .7rem; color: var(--ink-3); }
.td-qty-in  { font-family: 'DM Mono', monospace; font-size: .8rem; font-weight: 700; color: var(--green); }
.td-qty-out { font-family: 'DM Mono', monospace; font-size: .8rem; font-weight: 700; color: var(--red); }
.td-stock   { font-family: 'DM Mono', monospace; font-size: .75rem; color: var(--ink-3); }

.mv-type-tag {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    padding: .2rem .55rem;
    border-radius: 100px;
    border: 1px solid;
}

.mv-in   { color: var(--green); background: var(--green-lt); border-color: var(--green-md); }
.mv-out  { color: var(--red);   background: var(--red-lt);   border-color: var(--red-md); }
.mv-adj  { color: var(--amber); background: var(--amber-lt); border-color: var(--amber-md); }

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

.db-header    { animation: fadeUp .4s ease both; }
.stock-critical { animation: fadeUp .4s .04s ease both; }
.info-grid    { animation: fadeUp .4s .08s ease both; }
.panel-full   { animation: fadeUp .4s .14s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 960px) {
    .info-grid { grid-template-columns: 1fr 1fr; }
}

@media (max-width: 600px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-title { font-size: 1.625rem; }
    .info-grid { grid-template-columns: 1fr; }
    .db-header { grid-template-columns: 1fr; }
    .db-header-right { justify-content: flex-start; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ — CORRECTION: accès cohérent aux attributs du modèle --}}
    <header class="db-header">
        <div class="db-header-left">
            @if($product->image_path)
                <img src="{{ Storage::url($product->image_path) }}" class="prod-hero-img" alt="{{ $product->name }}">
            @else
                <div class="prod-hero-placeholder">{{ strtoupper(substr($product->name, 0, 2)) }}</div>
            @endif
            <div>
                <div class="db-overline">// Stock — Fiche produit</div>
                <h1 class="db-title">{{ $product->name }}</h1>
                <div class="db-meta">
                    <span>{{ $product->reference }}</span>
                    @if($product->barcode)
                        <span class="db-meta-dot"></span>
                        <span>{{ $product->barcode }}</span>
                    @endif
                    @if($product->category)
                        <span class="db-meta-dot"></span>
                        <span>{{ $product->category->name }}</span>
                    @endif
                </div>
            </div>
        </div>
        <div class="db-header-right">
            @can('update', $product)
            <a href="{{ route('products.edit', $product) }}" class="ac-btn ac-btn-primary">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Modifier
            </a>
            @endcan
            <a href="{{ route('products.index') }}" class="ac-btn ac-btn-ghost">← Retour</a>
        </div>
    </header>

    {{-- ══ ALERTE STOCK CRITIQUE ══ — CORRECTION: utilise isLowStock() du modèle --}}
    @if($product->isLowStock())
    <div class="stock-critical">
        <div class="stock-critical-icon">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <span class="stock-critical-text">
            <strong>Stock critique !</strong>
            Stock actuel <strong>({{ $product->stock_qty }} {{ $product->unit }})</strong> en dessous du seuil minimum <strong>({{ $product->min_stock }} {{ $product->unit }})</strong>.
        </span>
    </div>
    @endif

    {{-- ══ GRILLE 3 COLONNES ══ — CORRECTION: utilise les accessors du modèle --}}
    @php
        $marginRate = $product->margin_rate;  // ✅ CORRECTION: margin_rate au lieu de profit_margin
        $stockPct = $product->min_stock > 0
            ? min(100, round(($product->stock_qty / ($product->min_stock * 2)) * 100))
            : 100;
    @endphp

    <div class="info-grid">

        {{-- ── Informations générales ── --}}
        <div class="info-panel">
            <div class="panel-hd">
                <div class="pmk pmk-indigo"></div>
                <span class="panel-ttl">Informations générales</span>
            </div>
            <div class="dl-list">
                <div class="dl-row">
                    <span class="dl-key">Référence</span>
                    <span class="dl-val-mono">{{ $product->reference }}</span>
                </div>
                <div class="dl-row">
                    <span class="dl-key">Code-barres</span>
                    <span class="dl-val-mono">{{ $product->barcode ?? '—' }}</span>
                </div>
                <div class="dl-row">
                    <span class="dl-key">Catégorie</span>
                    <span class="dl-val">{{ $product->category?->name ?? '—' }}</span>
                </div>
                <div class="dl-row">
                    <span class="dl-key">Magasin</span>
                    <span class="dl-val">{{ $product->magasin?->name ?? '—' }}</span>
                </div>
                <div class="dl-row">
                    <span class="dl-key">Unité</span>
                    <span class="dl-val-mono">{{ $product->unit }}</span>
                </div>
                <div class="dl-row">
                    <span class="dl-key">Statut</span>
                    <span class="status-tag {{ $product->is_active ? 'tag-active' : 'tag-inactive' }}">
                        {{ $product->is_active ? 'Actif' : 'Inactif' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- ── Prix & Marge — CORRECTION: deux prix séparés + margin_rate --}}
        <div class="info-panel">
            <div class="panel-hd">
                <div class="pmk pmk-green"></div>
                <span class="panel-ttl">Prix &amp; Marge</span>
            </div>
            <div class="dl-list">
                <div class="dl-row">
                    <span class="dl-key">Prix d'achat</span>
                    <div style="text-align:right;">
                        <div class="dl-val-price">{{ number_format($product->purchase_price, 0, ',', ' ') }}</div>
                        <span class="dl-val-price unit">FCFA</span>
                    </div>
                </div>
                <div class="dl-row">
                    <span class="dl-key">Prix vente gros</span>
                    <div style="text-align:right;">
                        <div class="dl-val-price">{{ number_format($product->sale_price_gros, 0, ',', ' ') }}</div>
                        <span class="dl-val-price unit">FCFA</span>
                    </div>
                </div>
                <div class="dl-row">
                    <span class="dl-key">Prix vente détail</span>
                    <div style="text-align:right;">
                        <div class="dl-val-price">{{ number_format($product->sale_price_detail, 0, ',', ' ') }}</div>
                        <span class="dl-val-price unit">FCFA</span>
                    </div>
                </div>
                <div class="dl-row">
                    <span class="dl-key">Marge brute</span>
                    <span class="margin-tag" style="color:{{ $marginRate >= 0 ? 'var(--green)' : 'var(--red)' }}">
                        {{ ($marginRate >= 0 ? '+' : '') }}{{ number_format($marginRate, 1) }} %
                    </span>
                </div>
                <div class="dl-row">
                    <span class="dl-key">Valeur du stock</span>
                    <div style="text-align:right;">
                        <div class="dl-val-price">{{ number_format($product->stock_value, 0, ',', ' ') }}</div>
                        <span class="dl-val-price unit">FCFA</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Stock — CORRECTION: suppression de max_stock et stock_method --}}
        <div class="info-panel">
            <div class="panel-hd">
                <div class="pmk {{ $product->isLowStock() ? 'pmk-red' : 'pmk-green' }}"></div>
                <span class="panel-ttl">Stock</span>
            </div>
            <div class="dl-list">
                <div class="dl-row">
                    <span class="dl-key">Disponible</span>
                    <div style="text-align:right;">
                        <span style="font-family:'Playfair Display',serif; font-size:1.375rem; font-weight:800; color:{{ $product->isLowStock() ? 'var(--red)' : 'var(--green)' }}; line-height:1;">
                            {{ $product->stock_qty }}
                        </span>
                        <span style="font-family:'DM Mono',monospace; font-size:.575rem; color:var(--ink-4); display:block; letter-spacing:.06em;">{{ $product->unit }}</span>
                    </div>
                </div>
                <div class="dl-row">
                    <span class="dl-key">Seuil min</span>
                    <span class="dl-val-mono">{{ $product->min_stock }} {{ $product->unit }}</span>
                </div>
                <div class="dl-row">
                    <span class="dl-key">Déficit</span>
                    <span class="dl-val-mono {{ $product->stock_deficit > 0 ? 'text-red-600 font-bold' : '' }}">
                        {{ $product->stock_deficit > 0 ? '-' . $product->stock_deficit : 'OK' }} {{ $product->unit }}
                    </span>
                </div>
                <div class="dl-row">
                    <span class="dl-key">Niveau</span>
                    <span class="status-tag {{ $product->isLowStock() ? 'tag-red' : 'tag-green' }}">
                        {{ $product->stock_status_label }}
                    </span>
                </div>
            </div>
            <div class="stock-bar-wrap">
                <div class="stock-bar-labels">
                    <span>0</span>
                    <span>Min : {{ $product->min_stock }}</span>
                    <span>{{ $product->stock_qty }}</span>
                </div>
                <div class="stock-bar-track">
                    <div class="stock-bar-fill {{ $product->isLowStock() ? 'fill-red' : 'fill-green' }}"
                         style="width:{{ $stockPct }}%"></div>
                </div>
            </div>
        </div>

    </div>

    {{-- ══ MOUVEMENTS DE STOCK ══ — CORRECTION: relation stockMovements --}}
    <div class="panel-full">
        <div class="panel-hd-full">
            <div style="display:flex; align-items:center; gap:.625rem;">
                <div class="pmk pmk-amber"></div>
                <span class="panel-ttl">Mouvements de stock récents</span>
            </div>
            <a href="{{ route('stock.movements.index', ['product' => $product->id]) }}" class="panel-link">
                Voir tout →
            </a>
        </div>
        <div style="overflow-x:auto;">
            <table class="mv-table">
                <thead class="mv-thead">
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Quantité</th>
                        <th>Stock avant</th>
                        <th>Stock après</th>
                        <th>Utilisateur</th>
                        <th>Motif</th>
                    </tr>
                </thead>
                <tbody class="mv-tbody">
                    @forelse($product->stockMovements->take(10) as $movement)
                    <tr>
                        <td class="td-date">{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            @php
                                $mvClass = match($movement->type) {
                                    'transfer_in', 'purchase', 'adjustment_in' => 'mv-in',
                                    'transfer_out', 'sale', 'adjustment_out' => 'mv-out',
                                    default => 'mv-adj',
                                };
                                $mvLabel = match($movement->type) {
                                    'transfer_in' => 'Entrée (Transfert)',
                                    'transfer_out' => 'Sortie (Transfert)',
                                    'purchase' => 'Achat',
                                    'sale' => 'Vente',
                                    'adjustment_in' => 'Ajust. +',
                                    'adjustment_out' => 'Ajust. -',
                                    default => $movement->type,
                                };
                            @endphp
                            <span class="mv-type-tag {{ $mvClass }}">{{ $mvLabel }}</span>
                        </td>
                        <td class="{{ $movement->quantity > 0 ? 'td-qty-in' : 'td-qty-out' }}">
                            {{ $movement->quantity > 0 ? '+' : '' }}{{ $movement->quantity }}
                        </td>
                        <td class="td-stock">{{ $movement->stock_before }}</td>
                        <td class="td-stock">{{ $movement->stock_after }}</td>
                        <td style="font-size:.8rem; color:var(--ink-2);">{{ $movement->user?->name ?? 'Système' }}</td>
                        <td style="font-size:.8rem; color:var(--ink-3); max-width:14rem; white-space:normal;">
                            {{ $movement->notes ?? '—' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="empty">// aucun mouvement enregistré pour ce produit</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection