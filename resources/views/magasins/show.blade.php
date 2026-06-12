{{-- resources/views/magasins/show.blade.php --}}
@extends('layouts.app')

@section('title', $magasin->name)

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
    --rose:        #be185d;
    --rose-lt:     #fdf2f8;
    --rose-md:     #f9a8d4;
    --indigo:      #3d4eac;
    --indigo-lt:   #eef0fb;
    --indigo-md:   #c5caee;
    --green:       #1a7a4a;
    --green-lt:    #eaf5ef;
    --green-md:    #a8d9bc;
    --purple:      #6d28d9;
    --purple-lt:   #f3f0ff;
    --purple-md:   #c4b5fd;
    --amber:       #b05c00;
    --amber-lt:    #fdf4e7;
    --amber-md:    #f2c98a;
    --red:         #c0392b;
    --red-lt:      #fdf0ee;
    --red-md:      #f0b8b2;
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

/* ══ WRAPPER ══ */
.db { max-width: 1100px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }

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

.db-header-left { display: flex; flex-direction: column; gap: .375rem; }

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

.db-title em { font-style: italic; color: var(--rose); }

.db-meta {
    display: flex;
    align-items: center;
    gap: .625rem;
    flex-wrap: wrap;
    margin-top: .125rem;
}

/* Type badge */
.type-badge {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    font-weight: 500;
    letter-spacing: .12em;
    text-transform: uppercase;
    padding: .2rem .6rem;
    border-radius: 100px;
    border: 1px solid;
    white-space: nowrap;
    display: inline-block;
}

.tb-entrepot { color: var(--indigo); background: var(--indigo-lt); border-color: var(--indigo-md); }
.tb-magasin  { color: var(--rose);   background: var(--rose-lt);   border-color: var(--rose-md); }
.tb-pdv      { color: var(--purple); background: var(--purple-lt); border-color: var(--purple-md); }

/* Code badge */
.code-badge {
    font-family: 'DM Mono', monospace;
    font-size: .675rem;
    font-weight: 500;
    letter-spacing: .1em;
    color: var(--rose);
    background: var(--rose-lt);
    border: 1px solid var(--rose-md);
    border-radius: 100px;
    padding: .15rem .625rem;
}

/* Statut */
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

.st-active   { color: var(--green); background: var(--green-lt); border-color: var(--green-md); }
.st-inactive { color: var(--slate); background: var(--slate-lt); border-color: #d4dae0; }

/* Boutons */
.db-actions { display: flex; align-items: center; gap: .625rem; }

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
    display: inline-flex; align-items: center; gap: .375rem;
    letter-spacing: .01em;
    white-space: nowrap;
}

.ac-btn svg { width: .875rem; height: .875rem; }
.ac-btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-md); }
.ac-btn:active { transform: translateY(0); }
.ac-btn-ghost   { background: var(--white); color: var(--ink-2); border: 1px solid var(--border); }
.ac-btn-primary { background: var(--ink); color: var(--white); }

/* ══ KPI ══ */
.kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: .75rem;
    margin-bottom: 1.5rem;
}

.kpi-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 1.125rem 1.25rem;
    box-shadow: var(--shadow-sm);
    display: flex; flex-direction: column; gap: .25rem;
}

.kpi-label {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-4);
}

.kpi-value {
    font-family: 'Playfair Display', serif;
    font-size: 1.75rem;
    font-weight: 800;
    letter-spacing: -.03em;
    line-height: 1;
    color: var(--ink);
}

.kpi-value.is-warning { color: var(--amber); }
.kpi-value.is-neutral { color: var(--ink-4); }
.kpi-value.is-small   { font-size: 1.375rem; }

.kpi-currency {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    font-weight: 400;
    color: var(--ink-4);
    margin-left: .2rem;
}

.kpi-sub {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    color: var(--ink-4);
    letter-spacing: .06em;
    margin-top: .125rem;
}

/* ══ PANELS ══ */
.panel {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    margin-bottom: 1rem;
}

.panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 1.375rem;
    border-bottom: 1px solid var(--border);
}

.panel-title { font-size: .875rem; font-weight: 700; color: var(--ink); letter-spacing: -.01em; }

.panel-count {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    color: var(--ink-4);
    letter-spacing: .08em;
    margin-left: .375rem;
}

.add-link {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--rose);
    text-decoration: none;
    display: flex; align-items: center; gap: .25rem;
    transition: color .12s;
}

.add-link:hover { color: var(--ink); }
.add-link svg { width: .7rem; height: .7rem; }

/* ══ INFOS GRID ══ */
.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0;
}

.info-cell {
    padding: .875rem 1.375rem;
    border-bottom: 1px solid var(--border);
    border-right: 1px solid var(--border);
}

.info-cell:nth-child(even) { border-right: none; }
.info-cell.full-width { grid-column: 1 / -1; border-right: none; }
.info-cell:last-child,
.info-cell:nth-last-child(2):nth-child(odd) { border-bottom: none; }

.info-lbl {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-4);
    margin-bottom: .25rem;
}

.info-val {
    font-size: .8125rem;
    font-weight: 500;
    color: var(--ink-2);
}

.info-val.is-mono {
    font-family: 'DM Mono', monospace;
    font-size: .75rem;
    letter-spacing: .06em;
    color: var(--rose);
}

.info-val.is-empty { color: var(--ink-4); }

/* ══ TABLE PRODUITS ══ */
.ct-table { width: 100%; border-collapse: collapse; }

.ct-thead th {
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

.ct-thead th.align-right { text-align: right; }

.ct-tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .12s;
}

.ct-tbody tr:last-child { border-bottom: none; }
.ct-tbody tr:hover { background: var(--bg); }

.ct-tbody td {
    padding: .875rem 1.25rem;
    font-size: .8125rem;
    color: var(--ink-2);
    vertical-align: middle;
}

.ct-tbody td.align-right { text-align: right; }

.prod-name { font-size: .8125rem; font-weight: 600; color: var(--ink); letter-spacing: -.01em; }
.prod-ref  { font-family: 'DM Mono', monospace; font-size: .6rem; color: var(--ink-4); letter-spacing: .06em; margin-top: .1rem; }

.cat-chip {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    color: var(--ink-3);
    background: var(--bg-subtle);
    border: 1px solid var(--border);
    border-radius: 100px;
    padding: .15rem .5rem;
    display: inline-block;
}

.stock-val { font-weight: 600; }
.stock-val.is-low   { color: var(--amber); }
.stock-val.is-empty { color: var(--red); }
.stock-threshold { font-family: 'DM Mono', monospace; font-size: .575rem; color: var(--amber); letter-spacing: .06em; margin-top: .1rem; }

.td-price { font-family: 'DM Mono', monospace; font-size: .7rem; color: var(--ink-3); letter-spacing: .04em; }

.td-value { font-family: 'Playfair Display', serif; font-size: .9rem; font-weight: 700; color: var(--ink); letter-spacing: -.01em; }
.td-currency { font-family: 'DM Mono', monospace; font-size: .55rem; font-weight: 400; color: var(--ink-4); margin-left: .2rem; }

.prod-status {
    font-family: 'DM Mono', monospace;
    font-size: .575rem; font-weight: 500; letter-spacing: .1em; text-transform: uppercase;
    padding: .2rem .55rem; border-radius: 100px; border: 1px solid; display: inline-block;
}

.ps-active   { color: var(--green); background: var(--green-lt); border-color: var(--green-md); }
.ps-inactive { color: var(--slate); background: var(--slate-lt); border-color: #d4dae0; }

/* ══ PDV CHILDREN ══ */
.pdv-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: .75rem;
    padding: 1.125rem 1.375rem;
}

.pdv-card {
    display: block;
    text-decoration: none;
    border: 1.5px solid var(--border);
    border-radius: var(--r);
    padding: .875rem 1rem;
    background: var(--bg);
    transition: border-color .15s, transform .1s, box-shadow .15s;
}

.pdv-card:hover {
    border-color: var(--purple);
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.pdv-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: .375rem;
}

.pdv-card-name { font-size: .8125rem; font-weight: 700; color: var(--ink); letter-spacing: -.01em; }
.pdv-card-code { font-family: 'DM Mono', monospace; font-size: .6rem; color: var(--ink-4); letter-spacing: .06em; margin-top: .1rem; }
.pdv-card-count { font-family: 'DM Mono', monospace; font-size: .575rem; color: var(--ink-4); letter-spacing: .08em; margin-top: .25rem; }

/* Empty state */
.empty-state { padding: 2.5rem 1.25rem; text-align: center; }
.empty-icon  { width: 2.5rem; height: 2.5rem; color: var(--ink-4); margin: 0 auto .625rem; }
.empty-title { font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 700; color: var(--ink-3); margin-bottom: .25rem; }
.empty-sub   { font-family: 'DM Mono', monospace; font-size: .625rem; color: var(--ink-4); letter-spacing: .1em; margin-bottom: 1rem; }

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}

.db-header { animation: fadeUp .4s ease both; }
.kpi-grid  { animation: fadeUp .4s .07s ease both; }
.panel     { animation: fadeUp .4s .12s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 800px) {
    .kpi-grid { grid-template-columns: repeat(2, 1fr); }
    .pdv-grid { grid-template-columns: repeat(2, 1fr); }
    .db-header { grid-template-columns: 1fr; }
}

@media (max-width: 560px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .info-grid { grid-template-columns: 1fr; }
    .info-cell { border-right: none; }
    .pdv-grid { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ — CORRECTION: badges et métadonnées cohérents --}}
    @php
        $typeClass = match($magasin->type) {
            'entrepot' => 'tb-entrepot',
            'magasin'  => 'tb-magasin',
            'pdv'      => 'tb-pdv',
            default    => 'tb-magasin',
        };
        $typeLabel = match($magasin->type) {
            'entrepot' => 'Entrepôt',
            'magasin'  => 'Magasin',
            'pdv'      => 'Point de Vente',
            default    => ucfirst($magasin->type),
        };
    @endphp

    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Magasins — Réseau de distribution</span>
            <h1 class="db-title"><em>{{ $magasin->name }}</em></h1>
            <div class="db-meta">
                <span class="type-badge {{ $typeClass }}">{{ $typeLabel }}</span>
                @if($magasin->code)
                    <span class="code-badge">{{ $magasin->code }}</span>
                @endif
                <span class="status-tag {{ $magasin->is_active ? 'st-active' : 'st-inactive' }}">
                    {{ $magasin->is_active ? 'Actif' : 'Inactif' }}
                </span>
            </div>
        </div>
        <div class="db-actions">
            <a href="{{ route('magasins.index') }}" class="ac-btn ac-btn-ghost">← Retour</a>
            @can('update', $magasin)
            <a href="{{ route('magasins.edit', $magasin) }}" class="ac-btn ac-btn-primary">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Modifier
            </a>
            @endcan
        </div>
    </header>

    {{-- ══ KPI ══ — CORRECTION: stats calculées dans le controller --}}
    <div class="kpi-grid">
        <div class="kpi-card">
            <span class="kpi-label">Produits</span>
            <span class="kpi-value">{{ $stats['total_products'] ?? 0 }}</span>
            <span class="kpi-sub">références en stock</span>
        </div>
        <div class="kpi-card">
            <span class="kpi-label">Valeur stock</span>
            <span class="kpi-value is-small">
                {{ number_format($stats['total_stock_value'] ?? 0, 0, ',', ' ') }}
                <span class="kpi-currency">FCFA</span>
            </span>
            <span class="kpi-sub">valorisation totale</span>
        </div>
        <div class="kpi-card">
            <span class="kpi-label">En rupture</span>
            <span class="kpi-value {{ ($stats['low_stock_count'] ?? 0) > 0 ? 'is-warning' : 'is-neutral' }}">
                {{ $stats['low_stock_count'] ?? 0 }}
            </span>
            <span class="kpi-sub">sous seuil minimum</span>
        </div>
        <div class="kpi-card">
            <span class="kpi-label">Points de vente</span>
            <span class="kpi-value {{ ($stats['children_count'] ?? 0) === 0 ? 'is-neutral' : '' }}">
                {{ $stats['children_count'] ?? 0 }}
            </span>
            <span class="kpi-sub">PDV rattachés</span>
        </div>
    </div>

    {{-- ══ INFOS ══ — CORRECTION: grille responsive --}}
    <div class="panel">
        <div class="panel-header">
            <span class="panel-title">Informations</span>
        </div>
        <div class="info-grid">
            <div class="info-cell">
                <div class="info-lbl">Nom</div>
                <div class="info-val">{{ $magasin->name }}</div>
            </div>
            <div class="info-cell">
                <div class="info-lbl">Code</div>
                <div class="info-val {{ $magasin->code ? 'is-mono' : 'is-empty' }}">{{ $magasin->code ?? '—' }}</div>
            </div>
            <div class="info-cell">
                <div class="info-lbl">Type</div>
                <div class="info-val">{{ $typeLabel }}</div>
            </div>
            @if($magasin->parent)
            <div class="info-cell">
                <div class="info-lbl">Magasin parent</div>
                <div class="info-val">
                    <a href="{{ route('magasins.show', $magasin->parent) }}"
                       style="color:var(--rose); text-decoration:none;">{{ $magasin->parent->name }}</a>
                </div>
            </div>
            @else
            <div class="info-cell">
                <div class="info-lbl">Téléphone</div>
                <div class="info-val {{ $magasin->phone ? '' : 'is-empty' }}">{{ $magasin->phone ?? '—' }}</div>
            </div>
            @endif
            <div class="info-cell full-width">
                <div class="info-lbl">Adresse</div>
                <div class="info-val {{ $magasin->address ? '' : 'is-empty' }}">{{ $magasin->address ?? '—' }}</div>
            </div>
            @if($magasin->parent)
            <div class="info-cell">
                <div class="info-lbl">Téléphone</div>
                <div class="info-val {{ $magasin->phone ? '' : 'is-empty' }}">{{ $magasin->phone ?? '—' }}</div>
            </div>
            @endif
            <div class="info-cell {{ $magasin->parent ? '' : '' }}">
                <div class="info-lbl">E-mail</div>
                <div class="info-val {{ $magasin->email ? '' : 'is-empty' }}">{{ $magasin->email ?? '—' }}</div>
            </div>
        </div>
    </div>

    {{-- ══ PRODUITS ══ — CORRECTION: tableau détaillé avec alertes --}}
    <div class="panel">
        <div class="panel-header">
            <span class="panel-title">
                Produits en stock
                <span class="panel-count">{{ $magasin->products->count() }}</span>
            </span>
            @can('create', App\Models\Product::class)
            <a href="{{ route('products.create', ['magasin_id' => $magasin->id]) }}" class="add-link">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Ajouter un produit
            </a>
            @endcan
        </div>

        @if($magasin->products->count() > 0)
        <div style="overflow-x:auto;">
            <table class="ct-table">
                <thead class="ct-thead">
                    <tr>
                        <th>Produit</th>
                        <th>Catégorie</th>
                        <th class="align-right">Stock</th>
                        <th class="align-right">Prix achat</th>
                        <th class="align-right">Valeur</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody class="ct-tbody">
                    @foreach($magasin->products as $product)
                    @php
                        $isEmpty = $product->stock_qty <= 0;
                        $isLow   = !$isEmpty && $product->stock_qty <= ($product->min_stock ?? 0);
                        $stockClass = $isEmpty ? 'is-empty' : ($isLow ? 'is-low' : '');
                        $lineVal = ($product->stock_qty ?? 0) * ($product->purchase_price ?? 0);
                    @endphp
                    <tr>
                        <td>
                            <div class="prod-name">{{ $product->name }}</div>
                            <div class="prod-ref">{{ $product->reference }}</div>
                        </td>
                        <td>
                            @if($product->category)
                                <span class="cat-chip">{{ $product->category->name }}</span>
                            @else
                                <span style="color:var(--ink-4); font-family:'DM Mono',monospace; font-size:.7rem;">—</span>
                            @endif
                        </td>
                        <td class="align-right">
                            <div class="stock-val {{ $stockClass }}">
                                {{ number_format($product->stock_qty, 0, ',', ' ') }}
                                <span style="font-family:'DM Mono',monospace; font-size:.6rem; margin-left:.15rem;">{{ $product->unit ?? 'u.' }}</span>
                            </div>
                            @if($isLow || $isEmpty)
                                <div class="stock-threshold">seuil {{ $product->min_stock }}</div>
                            @endif
                        </td>
                        <td class="align-right">
                            <span class="td-price">{{ number_format($product->purchase_price ?? 0, 0, ',', ' ') }} FCFA</span>
                        </td>
                        <td class="align-right">
                            <span class="td-value">{{ number_format($lineVal, 0, ',', ' ') }}</span>
                            <span class="td-currency">FCFA</span>
                        </td>
                        <td>
                            <span class="prod-status {{ $product->is_active ? 'ps-active' : 'ps-inactive' }}">
                                {{ $product->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state">
            <svg class="empty-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            <div class="empty-title">Aucun produit</div>
            <div class="empty-sub">// ce magasin n'a pas encore de stock</div>
            @can('create', App\Models\Product::class)
            <a href="{{ route('products.create', ['magasin_id' => $magasin->id]) }}" class="ac-btn ac-btn-primary" style="display:inline-flex;">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="width:.875rem;height:.875rem">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Ajouter le premier produit
            </a>
            @endcan
        </div>
        @endif
    </div>

    {{-- ══ PDV ENFANTS ══ — CORRECTION: affichage conditionnel --}}
    @if($magasin->children->count() > 0)
    <div class="panel">
        <div class="panel-header">
            <span class="panel-title">
                Points de vente rattachés
                <span class="panel-count">{{ $magasin->children->count() }}</span>
            </span>
        </div>
        <div class="pdv-grid">
            @foreach($magasin->children as $child)
            <a href="{{ route('magasins.show', $child) }}" class="pdv-card">
                <div class="pdv-card-head">
                    <span class="pdv-card-name">{{ $child->name }}</span>
                    <span class="type-badge tb-pdv">PDV</span>
                </div>
                @if($child->code)
                    <div class="pdv-card-code">{{ $child->code }}</div>
                @endif
                <div class="pdv-card-count">{{ $child->products->count() }} produit(s)</div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection