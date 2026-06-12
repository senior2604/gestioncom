{{-- resources/views/stock/transfers/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Nouveau Transfert')

@push('styles')
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@300;400;500&display=swap');

:root {
    --white:      #ffffff;
    --bg:         #f7f7f5;
    --bg-subtle:  #f0f0ec;
    --border:     #e4e4de;
    --border-dark:#ccccc4;
    --ink:        #141412;
    --ink-2:      #4a4a44;
    --ink-3:      #9a9a90;
    --ink-4:      #c8c8c0;
    --sky:        #0284c7;
    --sky-lt:     #f0f9ff;
    --sky-md:     #bae6fd;
    --green:      #1a7a4a;
    --green-lt:   #eaf5ef;
    --green-md:   #a8d9bc;
    --red:        #c0392b;
    --red-lt:     #fdf0ee;
    --red-md:     #f0b8b2;
    --amber:      #b05c00;
    --amber-lt:   #fdf4e7;
    --amber-md:   #f2c98a;
    --r:          10px;
    --r-lg:       16px;
    --shadow-sm:  0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
    --shadow-md:  0 4px 16px rgba(0,0,0,.07), 0 1px 4px rgba(0,0,0,.04);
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

.db { max-width: 960px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }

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

.db-title em { font-style: italic; color: var(--sky); }
.db-subtitle { font-family: 'DM Mono', monospace; font-size: .65rem; color: var(--ink-4); letter-spacing: .08em; margin-top: .3rem; }

.back-link {
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--ink-3);
    text-decoration: none;
    display: flex; align-items: center; gap: .375rem;
    transition: color .15s, gap .15s;
    white-space: nowrap;
}

.back-link:hover { color: var(--ink); gap: .5rem; }

/* ══ FORM CARD ══ */
.form-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}

/* ══ SECTIONS ══ */
.form-section {
    padding: 1.75rem 1.75rem 0;
    border-bottom: 1px solid var(--border);
}

.section-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .75rem;
    margin-bottom: 1.375rem;
}

.section-head-left { display: flex; align-items: center; gap: .75rem; }

.section-num {
    font-family: 'DM Mono', monospace;
    font-size: .625rem;
    font-weight: 500;
    color: var(--white);
    background: var(--ink);
    width: 1.375rem; height: 1.375rem;
    border-radius: 4px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}

.section-title { font-size: .875rem; font-weight: 700; color: var(--ink); letter-spacing: -.01em; }

/* ══ CHAMPS ══ */
.fields-stack { display: flex; flex-direction: column; gap: 1.125rem; padding-bottom: 1.75rem; }
.field-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.125rem; }
.field-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.125rem; }

.field { display: flex; flex-direction: column; gap: .375rem; }

.field-label {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-3);
    display: flex; align-items: center; gap: .25rem;
}

.field-required { color: var(--red); font-size: .7rem; line-height: 1; }

.field-input,
.field-select,
.field-textarea {
    font-family: 'DM Sans', sans-serif;
    font-size: .8125rem;
    color: var(--ink);
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--r);
    padding: .5625rem .875rem;
    outline: none;
    transition: border-color .15s, box-shadow .15s, background .15s;
    width: 100%;
    appearance: none;
    -webkit-appearance: none;
}

.field-input:focus,
.field-select:focus,
.field-textarea:focus {
    border-color: var(--sky);
    box-shadow: 0 0 0 3px rgba(2,132,199,.08);
    background: var(--white);
}

.field-input:disabled {
    background: var(--bg-subtle);
    color: var(--ink-4);
    cursor: not-allowed;
}

.field-select-wrap { position: relative; }
.field-select-wrap::after {
    content: '';
    position: absolute;
    right: .875rem; top: 50%; transform: translateY(-50%);
    width: 0; height: 0;
    border-left: 4px solid transparent;
    border-right: 4px solid transparent;
    border-top: 5px solid var(--ink-3);
    pointer-events: none;
}

.field-hint { font-family: 'DM Mono', monospace; font-size: .575rem; color: var(--ink-4); letter-spacing: .06em; }
.field-error { font-family: 'DM Mono', monospace; font-size: .6rem; color: var(--red); letter-spacing: .04em; }
.field-input.is-error, .field-select.is-error { border-color: var(--red); background: var(--red-lt); }
.field-textarea { resize: vertical; min-height: 5rem; }

/* Entrepôt source */
.warehouse-field {
    display: flex; align-items: center; gap: .5rem;
    background: var(--bg-subtle);
    border: 1px solid var(--border);
    border-radius: var(--r);
    padding: .5rem .875rem;
}

.warehouse-icon {
    width: 1.375rem; height: 1.375rem;
    background: var(--sky-lt);
    border: 1px solid var(--sky-md);
    border-radius: 5px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}

.warehouse-icon svg { width: .75rem; height: .75rem; color: var(--sky); }
.warehouse-name { font-size: .8125rem; font-weight: 500; color: var(--ink-2); }
.warehouse-meta { font-family: 'DM Mono', monospace; font-size: .575rem; color: var(--ink-4); letter-spacing: .06em; }

/* ══ LIGNES PRODUITS ══ */
.products-container { display: flex; flex-direction: column; gap: .625rem; }

.product-line {
    display: grid;
    grid-template-columns: 1fr .45fr 2rem;
    gap: .75rem;
    align-items: end;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--r);
    padding: .875rem 1rem;
    transition: border-color .15s;
}

.product-line:hover { border-color: var(--border-dark); }

.product-line-info {
    display: flex;
    gap: .375rem;
    margin-top: .3rem;
}

.info-pill {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    font-weight: 500;
    letter-spacing: .08em;
    padding: .15rem .5rem;
    border-radius: 100px;
    border: 1px solid;
    white-space: nowrap;
    transition: all .15s;
}

.pill-stock        { color: var(--green);  background: var(--green-lt); border-color: var(--green-md); }
.pill-stock.is-low   { color: var(--amber);  background: var(--amber-lt); border-color: var(--amber-md); }
.pill-stock.is-empty { color: var(--red);    background: var(--red-lt);   border-color: var(--red-md); }
.pill-price        { color: var(--sky);    background: var(--sky-lt);   border-color: var(--sky-md); }

.remove-line-btn {
    width: 2rem; height: 2rem;
    background: none;
    border: 1px solid var(--border);
    border-radius: var(--r);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    color: var(--ink-4);
    transition: background .12s, color .12s, border-color .12s;
    flex-shrink: 0;
    margin-bottom: 1px;
}

.remove-line-btn svg { width: .875rem; height: .875rem; }
.remove-line-btn:hover { background: var(--red-lt); color: var(--red); border-color: var(--red-md); }

.add-line-btn {
    font-family: 'DM Mono', monospace;
    font-size: .625rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--sky);
    background: var(--sky-lt);
    border: 1px dashed var(--sky-md);
    border-radius: var(--r);
    padding: .5rem 1rem;
    cursor: pointer;
    display: flex; align-items: center; justify-content: center; gap: .4rem;
    transition: background .15s, border-color .15s;
    width: 100%;
    margin-top: .25rem;
}

.add-line-btn svg { width: .75rem; height: .75rem; }
.add-line-btn:hover { background: #e0f2fe; border-color: var(--sky); }

/* ══ BANDE TOTAUX ══ */
.totals-band {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1px;
    background: var(--border);
    border: 1px solid var(--border);
    border-radius: var(--r);
    overflow: hidden;
    margin-top: 1rem;
    margin-bottom: 1.75rem;
}

.total-cell {
    background: var(--bg-subtle);
    padding: .75rem 1rem;
    display: flex;
    flex-direction: column;
    gap: .25rem;
}

.total-label {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-4);
}

.total-value {
    font-family: 'Playfair Display', serif;
    font-size: 1.25rem;
    font-weight: 800;
    color: var(--ink);
    letter-spacing: -.02em;
    line-height: 1;
}

.total-currency {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    font-weight: 400;
    color: var(--ink-4);
    margin-left: .25rem;
}

/* ══ FOOTER ══ */
.form-footer {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: .75rem;
    padding: 1.25rem 1.75rem;
    background: var(--bg);
    border-top: 1px solid var(--border);
}

.ac-btn {
    font-family: 'DM Sans', sans-serif;
    font-size: .8rem;
    font-weight: 600;
    padding: .5625rem 1.25rem;
    border-radius: var(--r);
    border: none;
    cursor: pointer;
    transition: transform .15s, box-shadow .15s;
    text-decoration: none;
    display: inline-flex; align-items: center; gap: .375rem;
    letter-spacing: .01em;
}

.ac-btn svg { width: .875rem; height: .875rem; }
.ac-btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-md); }
.ac-btn:active { transform: translateY(0); }
.ac-btn-ghost   { background: var(--white); color: var(--ink-2); border: 1px solid var(--border); }
.ac-btn-primary { background: var(--ink); color: var(--white); }

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}

.db-header { animation: fadeUp .4s ease both; }
.form-card  { animation: fadeUp .4s .08s ease both; }

@keyframes lineIn {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
}

.product-line { animation: lineIn .2s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 700px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-header { grid-template-columns: 1fr; }
    .field-grid-3 { grid-template-columns: 1fr; }
    .product-line { grid-template-columns: 1fr 1fr; }
    .totals-band { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ — CORRECTION: informations contextuelles selon le rôle --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Stock — Mouvements inter-magasins</span>
            <h1 class="db-title">Nouveau <em>Transfert</em></h1>
            <div class="db-subtitle">
                @if(auth()->user()->magasin?->isEntrepot())
                    Approvisionner un magasin depuis l'entrepôt
                @elseif(auth()->user()->magasin?->isMagasin())
                    Approvisionner un point de vente depuis votre magasin
                @else
                    Créer une demande d'approvisionnement
                @endif
            </div>
        </div>
        <a href="{{ route('stock.transfers.index') }}" class="back-link">← Retour</a>
    </header>

    {{-- ══ FORMULAIRE ══ — CORRECTION: champs cohérents avec le controller --}}
    <form action="{{ route('stock.transfers.store') }}" method="POST" id="transferForm">
        @csrf
        <div class="form-card">

            {{-- ── Section 1 : Informations ── — CORRECTION: from_magasin_id en hidden --}}
            <div class="form-section">
                <div class="section-head">
                    <div class="section-head-left">
                        <span class="section-num">1</span>
                        <span class="section-title">Informations du transfert</span>
                    </div>
                </div>
                <div class="fields-stack">

                    <div class="field-grid-3">
                        {{-- Entrepôt source (lecture seule) — CORRECTION: affichage du stock via pivot --}}
                        <div class="field">
                            <label class="field-label">Depuis</label>
                            <div class="warehouse-field">
                                <div class="warehouse-icon">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="warehouse-name">{{ $warehouse->name ?? 'Entrepôt Principal' }}</div>
                                    <div class="warehouse-meta">
                                        {{ ucfirst($warehouse?->type ?? 'entrepot') }}
                                        · 
                                        {{-- ✅ CORRECTION: Compter les produits via la relation Many-to-Many --}}
                                        {{ number_format($warehouse?->products()->where('is_active', true)->wherePivot('stock', '>', 0)->count() ?? 0, 0, ',', ' ') }} art.
                                    </div>
                                </div>
                            </div>
                            {{-- ✅ CORRECTION: hidden input pour from_magasin_id --}}
                            <input type="hidden" name="from_magasin_id" value="{{ $warehouse->id }}">
                        </div>

                        {{-- Destination --}}
                        <div class="field">
                            <label for="to_magasin_id" class="field-label">
                                Vers <span class="field-required">*</span>
                            </label>
                            <div class="field-select-wrap">
                                <select name="to_magasin_id" id="to_magasin_id"
                                        class="field-select @error('to_magasin_id') is-error @enderror"
                                        required>
                                    <option value="">Sélectionner un destinataire…</option>
                                    @foreach($magasins as $magasin)
                                        @if($magasin->id !== $warehouse->id)
                                        <option value="{{ $magasin->id }}" {{ old('to_magasin_id') == $magasin->id ? 'selected' : '' }}>
                                            {{ $magasin->name }} ({{ ucfirst($magasin->type) }})
                                        </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            @error('to_magasin_id') <span class="field-error">⚠ {{ $message }}</span> @enderror
                        </div>

                        {{-- Date --}}
                        <div class="field">
                            <label for="transfer_date" class="field-label">
                                Date du transfert <span class="field-required">*</span>
                            </label>
                            <input type="date" name="transfer_date" id="transfer_date"
                                   value="{{ old('transfer_date', today()->format('Y-m-d')) }}"
                                   class="field-input @error('transfer_date') is-error @enderror"
                                   required>
                            @error('transfer_date') <span class="field-error">⚠ {{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="field" style="max-width:18rem;">
                        <label for="expected_delivery_date" class="field-label">Livraison prévue le</label>
                        <input type="date" name="expected_delivery_date" id="expected_delivery_date"
                               value="{{ old('expected_delivery_date') }}"
                               class="field-input @error('expected_delivery_date') is-error @enderror"
                               min="{{ old('transfer_date', today()->format('Y-m-d')) }}">
                        @error('expected_delivery_date') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                </div>
            </div>

            {{-- ── Section 2 : Produits — CORRECTION: inline partial + calcul avec purchase_price --}}
            <div class="form-section">
                <div class="section-head">
                    <div class="section-head-left">
                        <span class="section-num">2</span>
                        <span class="section-title">Produits à transférer</span>
                    </div>
                </div>

                <div class="products-container" id="products-container">
                    @if(old('products'))
                        @foreach(old('products') as $index => $oldProd)
                            @php
                                $product = $products->firstWhere('id', $oldProd['product_id'] ?? null);
                                // ✅ CORRECTION: Récupérer le stock pour le magasin source via la pivot
                                $stockInSource = $product?->getStockForMagasin($warehouse->id) ?? 0;
                            @endphp
                            @include('stock.transfers._product_line_inline', ['index' => $index, 'product' => $product, 'oldProd' => $oldProd, 'stockInSource' => $stockInSource, 'warehouseId' => $warehouse->id])
                        @endforeach
                    @else
                        {{-- Première ligne par défaut --}}
                        <div class="product-line" data-index="0">
                            <div class="field">
                                <label class="field-label">Produit <span class="field-required">*</span></label>
                                <div class="field-select-wrap">
                                    <select name="products[0][product_id]" class="field-select" required onchange="updateLineInfo(this)">
                                        <option value="">Sélectionner un produit…</option>
                                        @foreach($products as $product)
                                            @php
                                                // ✅ CORRECTION: Stock pour le magasin source via la pivot
                                                $stockInSource = $product->getStockForMagasin($warehouse->id);
                                            @endphp
                                            <option value="{{ $product->id }}"
                                                    data-stock="{{ $stockInSource }}"
                                                    data-price="{{ $product->purchase_price ?? 0 }}"
                                                    data-unit="{{ $product->unit ?? 'unité' }}">
                                                [{{ $product->reference }}] {{ $product->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="product-line-info">
                                    <span class="info-pill pill-stock">Stock : —</span>
                                    <span class="info-pill pill-price">Prix : —</span>
                                </div>
                            </div>
                            <div class="field">
                                <label class="field-label">Quantité <span class="field-required">*</span></label>
                                <input type="number" name="products[0][quantity]"
                                       class="field-input quantity-input"
                                       value="1" min="1" required oninput="updateTotals()">
                            </div>
                            <button type="button" class="remove-line-btn" onclick="removeProductLine(this)" title="Supprimer la ligne">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    @endif
                </div>

                <button type="button" class="add-line-btn" onclick="addProductLine()">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Ajouter un produit
                </button>

                {{-- Totaux — CORRECTION: calcul avec purchase_price (coût) --}}
                <div class="totals-band">
                    <div class="total-cell">
                        <span class="total-label">Articles</span>
                        <span class="total-value" id="total-items">0</span>
                    </div>
                    <div class="total-cell">
                        <span class="total-label">Valeur estimée</span>
                        <span class="total-value">
                            <span id="total-value">0</span>
                            <span class="total-currency">FCFA</span>
                        </span>
                    </div>
                </div>

            </div>

            {{-- ── Section 3 : Notes ── --}}
            <div class="form-section" style="border-bottom:none;">
                <div class="section-head">
                    <div class="section-head-left">
                        <span class="section-num">3</span>
                        <span class="section-title">Notes internes</span>
                    </div>
                </div>
                <div style="padding-bottom:1.75rem;">
                    <div class="field">
                        <label for="notes" class="field-label">Informations logistiques</label>
                        <textarea name="notes" id="notes" class="field-textarea"
                                  placeholder="Ex : urgent, fragile, livraison en matinée…">{{ old('notes') }}</textarea>
                        @error('notes') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- ── Footer ── --}}
            <div class="form-footer">
                <a href="{{ route('stock.transfers.index') }}" class="ac-btn ac-btn-ghost">Annuler</a>
                <button type="submit" class="ac-btn ac-btn-primary">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    </svg>
                    Créer le transfert
                </button>
            </div>

        </div>
    </form>
</div>

{{-- ✅ CORRECTION: Template inline pour les lignes produits (plus besoin de partial séparé) --}}
<template id="product-line-template">
    <div class="product-line" data-index="__INDEX__">
        <div class="field">
            <label class="field-label">Produit <span class="field-required">*</span></label>
            <div class="field-select-wrap">
                <select name="products[__INDEX__][product_id]" class="field-select" required onchange="updateLineInfo(this)">
                    <option value="">Sélectionner un produit…</option>
                    @foreach($products as $product)
                        @php
                            // ✅ CORRECTION: Stock pour le magasin source via la pivot
                            $stockInSource = $product->getStockForMagasin($warehouse->id);
                        @endphp
                        <option value="{{ $product->id }}"
                                data-stock="{{ $stockInSource }}"
                                data-price="{{ $product->purchase_price ?? 0 }}"
                                data-unit="{{ $product->unit ?? 'unité' }}">
                            [{{ $product->reference }}] {{ $product->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="product-line-info">
                <span class="info-pill pill-stock">Stock : —</span>
                <span class="info-pill pill-price">Prix : —</span>
            </div>
        </div>
        <div class="field">
            <label class="field-label">Quantité <span class="field-required">*</span></label>
            <input type="number" name="products[__INDEX__][quantity]"
                   class="field-input quantity-input"
                   value="1" min="1" required oninput="updateTotals()">
        </div>
        <button type="button" class="remove-line-btn" onclick="removeProductLine(this)" title="Supprimer la ligne">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
</template>

@push('scripts')
<script>
// Index global pour les nouvelles lignes
let lineIndex = {{ old('products') ? count(old('products')) : 1 }};

// Ajouter une nouvelle ligne produit
function addProductLine() {
    const container = document.getElementById('products-container');
    const tpl = document.getElementById('product-line-template').innerHTML;
    const wrapper = document.createElement('div');
    wrapper.innerHTML = tpl.replace(/__INDEX__/g, lineIndex);
    const line = wrapper.firstElementChild;
    container.appendChild(line);
    lineIndex++;
    // Focus sur le select nouvellement ajouté
    line.querySelector('select')?.focus();
    updateTotals();
}

// Supprimer une ligne produit
function removeProductLine(btn) {
    const lines = document.querySelectorAll('#products-container .product-line');
    // Garder au moins une ligne
    if (lines.length <= 1) {
        alert('Au moins un produit est requis.');
        return;
    }
    btn.closest('.product-line').remove();
    updateTotals();
}

// Mettre à jour les infos d'une ligne quand un produit est sélectionné
function updateLineInfo(select) {
    const opt   = select.options[select.selectedIndex];
    const stock = parseInt(opt.dataset.stock) || 0;
    const price = parseFloat(opt.dataset.price) || 0;
    const unit  = opt.dataset.unit || 'unité';

    const row   = select.closest('.product-line');
    const stockPill = row.querySelector('.pill-stock');
    const pricePill = row.querySelector('.pill-price');
    const qtyInput  = row.querySelector('.quantity-input');

    // Mise à jour badge stock
    stockPill.textContent = `Stock : ${stock.toLocaleString('fr-FR')} ${unit}`;
    stockPill.classList.remove('is-low', 'is-empty');
    if (stock === 0)      stockPill.classList.add('is-empty');
    else if (stock <= 10) stockPill.classList.add('is-low');

    // Mise à jour badge prix (prix d'achat pour la valeur du transfert)
    if (price > 0) {
        pricePill.textContent = `Prix : ${price.toLocaleString('fr-FR')} FCFA`;
    } else {
        pricePill.textContent = 'Prix : —';
    }

    // Limiter la quantité au stock disponible DANS CE MAGASIN
    qtyInput.max = stock > 0 ? stock : '';
    if (stock > 0 && parseInt(qtyInput.value) > stock) {
        qtyInput.value = stock;
    }

    updateTotals();
}

// Calculer et afficher les totaux
function updateTotals() {
    let totalItems = 0;
    let totalValue = 0;

    document.querySelectorAll('#products-container .product-line').forEach(row => {
        const qtyInput = row.querySelector('.quantity-input');
        const select = row.querySelector('select');
        
        const qty = parseInt(qtyInput?.value) || 0;
        const price = parseFloat(select?.options[select.selectedIndex]?.dataset.price) || 0;
        
        totalItems += qty;
        totalValue += qty * price;
    });

    // Mise à jour affichage avec formatage français
    document.getElementById('total-items').textContent = totalItems.toLocaleString('fr-FR');
    document.getElementById('total-value').textContent = totalValue.toLocaleString('fr-FR');
}

// Écouteurs d'événements
document.addEventListener('input', e => {
    if (e.target.classList.contains('quantity-input')) {
        updateTotals();
    }
});

// Initialisation au chargement
document.addEventListener('DOMContentLoaded', () => {
    updateTotals();
    
    // Validation date livraison >= date transfert
    const transferDate = document.getElementById('transfer_date');
    const deliveryDate = document.getElementById('expected_delivery_date');
    
    if (transferDate && deliveryDate) {
        transferDate.addEventListener('change', () => {
            deliveryDate.min = transferDate.value;
            if (deliveryDate.value && deliveryDate.value < transferDate.value) {
                deliveryDate.value = transferDate.value;
            }
        });
    }
    
    // ✅ Initialiser les infos des lignes existantes au chargement
    document.querySelectorAll('#products-container .product-line select').forEach(select => {
        if (select.value) {
            updateLineInfo(select);
        }
    });
});
</script>
@endpush
@endsection