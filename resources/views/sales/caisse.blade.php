{{-- resources/views/sales/caisse.blade.php --}}
@extends('layouts.app')

@section('title', 'Caisse')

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
    --green:       #1a7a4a;
    --green-lt:    #eaf5ef;
    --green-md:    #a8d9bc;
    --red:         #c0392b;
    --red-lt:      #fdf0ee;
    --red-md:      #f0b8b2;
    --amber:       #b05c00;
    --amber-lt:    #fdf4e7;
    --amber-md:    #f2c98a;
    --indigo:      #3d4eac;
    --indigo-lt:   #eef0fb;
    --indigo-md:   #c5caee;
    --teal:        #0f766e;
    --teal-lt:     #f0fdfa;
    --teal-md:     #99f6e4;
    --slate:       #5b6672;
    --slate-lt:    #f0f2f4;
    --r:           10px;
    --r-lg:        16px;
    --shadow-sm:   0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
    --shadow-md:   0 4px 16px rgba(0,0,0,.07), 0 1px 4px rgba(0,0,0,.04);
    --shadow-lg:   0 12px 40px rgba(0,0,0,.1),  0 4px 12px rgba(0,0,0,.06);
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

/* ══ LAYOUT FULLSCREEN ══ */
.pos-shell {
    display: flex;
    flex-direction: column;
    height: calc(100vh - 4rem);
    overflow: hidden;
}

/* ══ TOP BAR ══ */
.pos-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: .75rem 1.5rem;
    background: var(--ink);
    border-bottom: 1px solid rgba(255,255,255,.08);
    flex-shrink: 0;
}

.pos-topbar-left { display: flex; align-items: center; gap: .875rem; }

.pos-logo {
    font-family: 'Playfair Display', serif;
    font-size: 1.125rem;
    font-weight: 800;
    color: var(--white);
    letter-spacing: -.02em;
    display: flex; align-items: center; gap: .375rem;
}

.pos-logo em { font-style: italic; color: var(--teal-md); }

.pos-separator { width: 1px; height: 1.25rem; background: rgba(255,255,255,.15); }

.pos-shop {
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    color: rgba(255,255,255,.45);
    letter-spacing: .1em;
}

.pos-history-link {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: rgba(255,255,255,.4);
    text-decoration: none;
    transition: color .15s;
    display: flex; align-items: center; gap: .3rem;
}

.pos-history-link:hover { color: rgba(255,255,255,.8); }
.pos-history-link svg { width: .75rem; height: .75rem; }

/* ══ MAIN AREA ══ */
.pos-main {
    display: flex;
    flex: 1;
    overflow: hidden;
}

/* ══ COLONNE GAUCHE : PRODUITS ══ */
.pos-products {
    flex: 1;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    padding: 1.25rem 1.25rem 1.25rem 1.5rem;
    gap: 1rem;
}

.search-wrap { position: relative; flex-shrink: 0; }

.search-icon {
    position: absolute;
    left: .875rem; top: 50%; transform: translateY(-50%);
    width: .875rem; height: .875rem;
    color: var(--ink-4);
    pointer-events: none;
}

.search-input {
    font-family: 'DM Sans', sans-serif;
    font-size: .8125rem;
    color: var(--ink);
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r);
    padding: .625rem .875rem .625rem 2.25rem;
    outline: none;
    width: 100%;
    transition: border-color .15s, box-shadow .15s;
}

.search-input:focus {
    border-color: var(--teal);
    box-shadow: 0 0 0 3px rgba(15,118,110,.08);
}

.search-input::placeholder { color: var(--ink-4); }

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(11rem, 1fr));
    gap: .625rem;
    overflow-y: auto;
    padding-right: .25rem;
    align-content: start;
}

.products-grid::-webkit-scrollbar { width: 4px; }
.products-grid::-webkit-scrollbar-track { background: transparent; }
.products-grid::-webkit-scrollbar-thumb { background: var(--border-dark); border-radius: 2px; }

.product-card {
    background: var(--white);
    border: 1.5px solid var(--border);
    border-radius: var(--r);
    padding: .875rem;
    cursor: pointer;
    text-align: left;
    transition: border-color .15s, transform .1s, box-shadow .15s;
    display: flex;
    flex-direction: column;
    gap: .375rem;
    position: relative;
    overflow: hidden;
}

.product-card::before {
    content: '';
    position: absolute;
    inset: 0;
    background: var(--teal);
    opacity: 0;
    transition: opacity .15s;
}

.product-card:hover {
    border-color: var(--teal);
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.product-card:hover::before { opacity: .02; }
.product-card:active { transform: translateY(0); }

.product-card.is-empty {
    opacity: .5;
    cursor: not-allowed;
    pointer-events: none;
}

.pc-name {
    font-size: .8rem;
    font-weight: 700;
    color: var(--ink);
    letter-spacing: -.01em;
    line-height: 1.3;
}

.pc-ref {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    color: var(--ink-4);
    letter-spacing: .08em;
}

.pc-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: .25rem;
}

.pc-price {
    font-family: 'Playfair Display', serif;
    font-size: .875rem;
    font-weight: 700;
    color: var(--teal);
    letter-spacing: -.01em;
}

.pc-stock {
    font-family: 'DM Mono', monospace;
    font-size: .55rem;
    font-weight: 500;
    letter-spacing: .08em;
    padding: .15rem .4rem;
    border-radius: 100px;
    border: 1px solid;
}

.pc-stock.ok      { color: var(--green); background: var(--green-lt); border-color: var(--green-md); }
.pc-stock.low     { color: var(--amber); background: var(--amber-lt); border-color: var(--amber-md); }
.pc-stock.empty   { color: var(--red);   background: var(--red-lt);   border-color: var(--red-md); }

.products-empty {
    grid-column: 1 / -1;
    text-align: center;
    padding: 3rem 1rem;
}

.products-empty-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--ink-4);
    margin-bottom: .375rem;
}

.products-empty-sub {
    font-family: 'DM Mono', monospace;
    font-size: .625rem;
    color: var(--ink-4);
    letter-spacing: .1em;
}

/* ══ COLONNE DROITE : PANIER ══ */
.pos-cart {
    width: 22rem;
    background: var(--white);
    border-left: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    flex-shrink: 0;
}

.cart-header {
    padding: .875rem 1.25rem;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.cart-title {
    font-size: .875rem;
    font-weight: 700;
    color: var(--ink);
    letter-spacing: -.01em;
    display: flex; align-items: center; gap: .5rem;
}

.cart-count {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    font-weight: 500;
    color: var(--white);
    background: var(--teal);
    border-radius: 100px;
    padding: .15rem .5rem;
    letter-spacing: .06em;
}

.cart-clear-btn {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    letter-spacing: .08em;
    color: var(--ink-4);
    background: none;
    border: none;
    cursor: pointer;
    transition: color .12s;
    padding: 0;
}

.cart-clear-btn:hover { color: var(--red); }

.cart-items-list {
    flex: 1;
    overflow-y: auto;
    padding: .75rem;
    display: flex;
    flex-direction: column;
    gap: .5rem;
}

.cart-items-list::-webkit-scrollbar { width: 3px; }
.cart-items-list::-webkit-scrollbar-track { background: transparent; }
.cart-items-list::-webkit-scrollbar-thumb { background: var(--border); border-radius: 2px; }

.cart-empty {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: .375rem;
    color: var(--ink-4);
    padding: 2rem;
    text-align: center;
}

.cart-empty svg { width: 2rem; height: 2rem; color: var(--ink-4); }
.cart-empty-title { font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 700; color: var(--ink-4); }
.cart-empty-sub   { font-family: 'DM Mono', monospace; font-size: .6rem; color: var(--ink-4); letter-spacing: .08em; }

.cart-item {
    display: flex;
    align-items: center;
    gap: .5rem;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--r);
    padding: .625rem .75rem;
    transition: border-color .12s;
}

.cart-item:hover { border-color: var(--border-dark); }

.cart-item-info { flex: 1; min-width: 0; }

.ci-name {
    font-size: .775rem;
    font-weight: 600;
    color: var(--ink);
    letter-spacing: -.01em;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.ci-price {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    color: var(--ink-4);
    letter-spacing: .04em;
    margin-top: .1rem;
}

.cart-item-qty {
    display: flex;
    align-items: center;
    gap: .25rem;
    flex-shrink: 0;
}

.qty-btn {
    width: 1.375rem; height: 1.375rem;
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 5px;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    color: var(--ink-3);
    font-size: .875rem;
    line-height: 1;
    transition: background .12s, color .12s, border-color .12s;
    flex-shrink: 0;
}

.qty-btn:hover { background: var(--bg-subtle); border-color: var(--border-dark); color: var(--ink); }

.qty-val {
    font-family: 'DM Mono', monospace;
    font-size: .75rem;
    font-weight: 600;
    color: var(--ink);
    width: 1.5rem;
    text-align: center;
}

.cart-item-total {
    text-align: right;
    flex-shrink: 0;
    min-width: 4.5rem;
}

.ci-total {
    font-family: 'Playfair Display', serif;
    font-size: .875rem;
    font-weight: 700;
    color: var(--teal);
    letter-spacing: -.01em;
}

.ci-remove {
    font-family: 'DM Mono', monospace;
    font-size: .5rem;
    letter-spacing: .06em;
    color: var(--ink-4);
    background: none;
    border: none;
    cursor: pointer;
    transition: color .12s;
    padding: 0;
    margin-top: .15rem;
    display: block;
}

.ci-remove:hover { color: var(--red); }

/* ══ FORMULAIRE PANIER ══ */
.cart-form {
    border-top: 1px solid var(--border);
    background: var(--bg);
    padding: .875rem 1rem 1rem;
    display: flex;
    flex-direction: column;
    gap: .625rem;
    flex-shrink: 0;
}

.form-field { display: flex; flex-direction: column; gap: .3rem; }

.form-label {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-3);
}

.form-input,
.form-select {
    font-family: 'DM Sans', sans-serif;
    font-size: .8rem;
    color: var(--ink);
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r);
    padding: .4375rem .75rem;
    outline: none;
    width: 100%;
    appearance: none;
    -webkit-appearance: none;
    transition: border-color .15s, box-shadow .15s;
}

.form-input:focus, .form-select:focus {
    border-color: var(--teal);
    box-shadow: 0 0 0 3px rgba(15,118,110,.08);
}

.form-select-wrap { position: relative; }
.form-select-wrap::after {
    content: '';
    position: absolute;
    right: .75rem; top: 50%; transform: translateY(-50%);
    width: 0; height: 0;
    border-left: 4px solid transparent;
    border-right: 4px solid transparent;
    border-top: 5px solid var(--ink-3);
    pointer-events: none;
}

/* Totaux */
.totals-block {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r);
    overflow: hidden;
}

.total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: .4rem .75rem;
    border-bottom: 1px solid var(--border);
}

.total-row:last-child { border-bottom: none; }

.total-lbl {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    letter-spacing: .1em;
    color: var(--ink-3);
}

.total-amt {
    font-family: 'DM Mono', monospace;
    font-size: .725rem;
    font-weight: 500;
    color: var(--ink-2);
}

.total-row.is-grand {
    background: var(--ink);
    padding: .5rem .75rem;
}

.total-row.is-grand .total-lbl { color: rgba(255,255,255,.5); font-size: .6rem; }

.total-grand-val {
    font-family: 'Playfair Display', serif;
    font-size: 1.25rem;
    font-weight: 800;
    color: var(--white);
    letter-spacing: -.02em;
}

.total-grand-curr {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    font-weight: 400;
    color: rgba(255,255,255,.4);
    margin-left: .25rem;
}

/* Rendu monnaie */
.change-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: .3rem .75rem;
    background: var(--green-lt);
    border-radius: var(--r);
    border: 1px solid var(--green-md);
    display: none;
}

.change-row.is-visible { display: flex; }
.change-lbl { font-family: 'DM Mono', monospace; font-size: .575rem; letter-spacing: .1em; color: var(--green); }
.change-val { font-family: 'Playfair Display', serif; font-size: .9rem; font-weight: 700; color: var(--green); }

/* Bouton valider */
.btn-validate {
    font-family: 'DM Sans', sans-serif;
    font-size: .875rem;
    font-weight: 700;
    color: var(--white);
    background: var(--green);
    border: none;
    border-radius: var(--r);
    padding: .75rem 1rem;
    width: 100%;
    cursor: pointer;
    transition: transform .12s, box-shadow .12s, opacity .15s;
    display: flex; align-items: center; justify-content: center; gap: .5rem;
    letter-spacing: .01em;
}

.btn-validate svg { width: 1rem; height: 1rem; }
.btn-validate:hover:not(:disabled) { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(26,122,74,.3); }
.btn-validate:active:not(:disabled) { transform: translateY(0); }
.btn-validate:disabled { background: var(--border-dark); color: var(--ink-4); cursor: not-allowed; }

/* ══ RESPONSIVE ══ */
@media (max-width: 900px) {
    .pos-cart { width: 18rem; }
    .products-grid { grid-template-columns: repeat(auto-fill, minmax(9rem, 1fr)); }
}
</style>
@endpush

@section('content')
<div class="pos-shell">

    {{-- ══ TOP BAR ══ --}}
    <header class="pos-topbar">
        <div class="pos-topbar-left">
            <div class="pos-logo">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:1rem;height:1rem;color:rgba(255,255,255,.4)">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                Point de <em>Vente</em>
            </div>
            <div class="pos-separator"></div>
            <span class="pos-shop">{{ auth()->user()->magasin?->name ?? 'Non assigné' }}</span>
        </div>
        <a href="{{ route('sales.index') }}" class="pos-history-link">
            Historique
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </header>

    {{-- ══ MAIN ══ --}}
    <div class="pos-main">

        {{-- ── Colonne produits ── --}}
        <div class="pos-products">

            <div class="search-wrap">
                <svg class="search-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" id="pos-search"
                       class="search-input"
                       placeholder="Rechercher un produit (nom, référence)…">
            </div>

            <div class="products-grid" id="products-grid">
                @forelse($products as $product)
                @php
                    $stockClass = $product->stock_qty <= 0 ? 'empty' : ($product->stock_qty <= 10 ? 'low' : 'ok');
                    $stockLabel = $product->stock_qty <= 0 ? 'Épuisé' : ($product->stock_qty . ' ' . ($product->unit ?? 'u.'));
                    // Utilisation de sale_price_detail ou fallback
                    $price = $product->sale_price_detail ?? $product->purchase_price ?? 0;
                @endphp
                <button
                    onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $price }}, {{ $product->stock_qty }})"
                    class="product-card {{ $product->stock_qty <= 0 ? 'is-empty' : '' }}"
                    data-name="{{ strtolower($product->name) }}"
                    data-ref="{{ strtolower($product->reference) }}"
                    {{ $product->stock_qty <= 0 ? 'disabled' : '' }}
                >
                    <div class="pc-name">{{ $product->name }}</div>
                    <div class="pc-ref">{{ $product->reference }}</div>
                    <div class="pc-footer">
                        <div class="pc-price">{{ number_format($price, 0, ',', ' ') }}&thinsp;F</div>
                        <span class="pc-stock {{ $stockClass }}">{{ $stockLabel }}</span>
                    </div>
                </button>
                @empty
                <div class="products-empty">
                    <svg style="width:2.5rem;height:2.5rem;color:var(--ink-4);margin:0 auto .75rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <div class="products-empty-title">Aucun produit en stock</div>
                    <div class="products-empty-sub">// ajoutez des produits depuis le module stock</div>
                </div>
                @endforelse
            </div>

        </div>

        {{-- ── Colonne panier ── --}}
        <div class="pos-cart">

            <div class="cart-header">
                <div class="cart-title">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:.9rem;height:.9rem;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Panier
                    <span class="cart-count" id="cart-count">0</span>
                </div>
                <button class="cart-clear-btn" onclick="clearCart()">Vider</button>
            </div>

            {{-- Liste items --}}
            <div id="cart-area" class="cart-items-list">
                <div class="cart-empty" id="cart-empty-state">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/>
                    </svg>
                    <div class="cart-empty-title">Panier vide</div>
                    <div class="cart-empty-sub">Cliquez sur un produit pour l'ajouter</div>
                </div>
            </div>

            {{-- Formulaire + totaux --}}
            <form id="sale-form" action="{{ route('sales.store') }}" method="POST" class="cart-form">
                @csrf
                <div id="cart-items-input"></div>

                {{-- Client --}}
                <div class="form-field">
                    <label class="form-label">Client</label>
                    <div class="form-select-wrap">
                        <select name="client_id" id="cart-client" class="form-select">
                            <option value="">Client libre</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Mode paiement + Remise côte à côte --}}
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:.5rem;">
                    <div class="form-field">
                        <label class="form-label">Paiement</label>
                        <div class="form-select-wrap">
                            <select name="payment_method" class="form-select">
                                <option value="cash">Espèces</option>
                                <option value="mobile_money">Mobile Money</option>
                                <option value="card">Carte</option>
                                <option value="credit">Crédit</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-field">
                        <label class="form-label">Remise (FCFA)</label>
                        <input type="number" name="discount_value" id="cart-discount"
                               class="form-input" value="0" min="0" step="1"
                               oninput="updateTotals()">
                        <input type="hidden" name="discount_type" value="fixed"> 
                        {{-- Par défaut en caisse on fait souvent une remise fixe en FCFA, 
                             mais tu peux changer la logique si besoin --}}
                    </div>
                </div>

                {{-- Totaux --}}
                <div class="totals-block">
                    <div class="total-row">
                        <span class="total-lbl">Sous-total</span>
                        <span class="total-amt" id="cart-subtotal">0 FCFA</span>
                    </div>
                    <div class="total-row">
                        <span class="total-lbl">Remise</span>
                        <span class="total-amt" id="cart-discount-display" style="color:var(--amber);">— 0 FCFA</span>
                    </div>
                    <div class="total-row is-grand">
                        <span class="total-lbl">Total dû</span>
                        <span>
                            <span class="total-grand-val" id="cart-total">0</span>
                            <span class="total-grand-curr">FCFA</span>
                        </span>
                    </div>
                </div>

                {{-- Montant reçu --}}
                <div class="form-field">
                    <label class="form-label">Montant reçu</label>
                    <input type="number" name="paid_amount" id="payment-amount"
                           class="form-input" value="0" min="0" step="1"
                           oninput="updateChange()">
                </div>

                {{-- Rendu monnaie --}}
                <div class="change-row" id="change-row">
                    <span class="change-lbl">Monnaie à rendre</span>
                    <span class="change-val" id="change-amount">0 FCFA</span>
                </div>

                {{-- Notes --}}
                <div class="form-field">
                    <label class="form-label">Notes</label>
                    <input type="text" name="notes" class="form-input" placeholder="Notes internes…">
                </div>

                {{-- Champs cachés pour le controller --}}
                <input type="hidden" name="subtotal" id="hidden-subtotal" value="0">
                <input type="hidden" name="total" id="hidden-total" value="0">

                {{-- Valider --}}
                <button type="submit" id="btn-validate" disabled class="btn-validate">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Valider la vente
                </button>
            </form>

        </div>
    </div>

</div>

@push('scripts')
<script>
let cart = [];

function addToCart(productId, productName, price, stock) {
    const existing = cart.find(i => i.id === productId);
    if (existing) {
        if (existing.quantity < stock) existing.quantity++;
    } else {
        cart.push({ id: productId, name: productName, price: price, quantity: 1, maxStock: stock });
    }
    renderCart();
}

function removeFromCart(index) {
    cart.splice(index, 1);
    renderCart();
}

function updateQuantity(index, change) {
    if (!cart[index]) return;
    cart[index].quantity += change;
    if (cart[index].quantity <= 0) removeFromCart(index);
    else if (cart[index].quantity > cart[index].maxStock) cart[index].quantity = cart[index].maxStock;
    else renderCart();
}

function clearCart() {
    cart = [];
    renderCart();
}

function fmt(n) {
    return Math.round(n).toLocaleString('fr-FR');
}

function renderCart() {
    const list     = document.getElementById('cart-area');
    const inputs   = document.getElementById('cart-items-input');
    const emptyEl  = document.getElementById('cart-empty-state');
    const countEl  = document.getElementById('cart-count');
    const btnVal   = document.getElementById('btn-validate');

    if (cart.length === 0) {
        list.innerHTML = '';
        list.appendChild(emptyEl);
        emptyEl.style.display = 'flex';
        inputs.innerHTML = '';
        countEl.textContent = '0';
        btnVal.disabled = true;
        updateTotals(0);
        return;
    }

    emptyEl.style.display = 'none';

    let html = '', inputsHtml = '', subtotal = 0;
    const totalQty = cart.reduce((s, i) => s + i.quantity, 0);

    cart.forEach((item, idx) => {
        const lineTotal = item.price * item.quantity;
        subtotal += lineTotal;

        html += `
        <div class="cart-item">
            <div class="cart-item-info">
                <div class="ci-name">${item.name}</div>
                <div class="ci-price">${fmt(item.price)}&thinsp;FCFA / u.</div>
            </div>
            <div class="cart-item-qty">
                <button type="button" class="qty-btn" onclick="updateQuantity(${idx}, -1)">−</button>
                <span class="qty-val">${item.quantity}</span>
                <button type="button" class="qty-btn" onclick="updateQuantity(${idx}, 1)">+</button>
            </div>
            <div class="cart-item-total">
                <div class="ci-total">${fmt(lineTotal)}&thinsp;F</div>
                <button type="button" class="ci-remove" onclick="removeFromCart(${idx})">Retirer</button>
            </div>
        </div>`;

        inputsHtml += `
            <input type="hidden" name="lines[${idx}][product_id]" value="${item.id}">
            <input type="hidden" name="lines[${idx}][quantity]" value="${item.quantity}">`;
    });

    list.innerHTML = html;
    inputs.innerHTML = inputsHtml;
    countEl.textContent = totalQty;
    btnVal.disabled = false;

    updateTotals(subtotal);
}

function updateTotals(subtotalParam) {
    // Si pas de paramètre, on recalcule depuis le panier
    let subtotal = (subtotalParam !== undefined) ? subtotalParam : cart.reduce((s, i) => s + i.price * i.quantity, 0);
    
    const discount = Math.max(0, parseFloat(document.getElementById('cart-discount').value) || 0);
    const total    = Math.max(0, subtotal - discount);

    document.getElementById('cart-subtotal').textContent        = fmt(subtotal) + ' FCFA';
    document.getElementById('cart-discount-display').textContent = '— ' + fmt(discount) + ' FCFA';
    document.getElementById('cart-total').textContent           = fmt(total);

    // Mise à jour des champs cachés pour le controller
    document.getElementById('hidden-subtotal').value = subtotal;
    document.getElementById('hidden-total').value = total;

    updateChange(total);
}

function updateChange(totalParam) {
    const totalText = document.getElementById('cart-total').textContent.replace(/\s/g,'').replace(',','.');
    const total    = parseFloat(totalText) || 0;
    const received = parseFloat(document.getElementById('payment-amount').value) || 0;
    const change   = received - total;
    const row      = document.getElementById('change-row');
    const el       = document.getElementById('change-amount');

    if (received > 0 && change >= 0) {
        el.textContent = fmt(change) + ' FCFA';
        row.classList.add('is-visible');
    } else {
        row.classList.remove('is-visible');
    }
}

// Recherche
document.getElementById('pos-search').addEventListener('input', function () {
    const term = this.value.toLowerCase().trim();
    document.querySelectorAll('.product-card').forEach(card => {
        const match = !term
            || card.dataset.name?.includes(term)
            || card.dataset.ref?.includes(term);
        card.style.display = match ? '' : 'none';
    });
});

document.addEventListener('DOMContentLoaded', () => renderCart());
</script>
@endpush
@endsection