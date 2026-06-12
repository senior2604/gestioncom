{{-- resources/views/stock/transfers/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Nouveau Transfert')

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
    --sky:         #0284c7;
    --sky-lt:      #f0f9ff;
    --sky-md:      #bae6fd;
    --green:       #1a7a4a;
    --green-lt:    #eaf5ef;
    --green-md:    #a8d9bc;
    --red:         #c0392b;
    --red-lt:      #fdf0ee;
    --red-md:      #f0b8b2;
    --amber:       #b05c00;
    --amber-lt:    #fdf4e7;
    --amber-md:    #f2c98a;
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

.db { max-width: 900px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }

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
.db-subtitle  { font-family: 'DM Mono', monospace; font-size: .65rem; color: var(--ink-4); letter-spacing: .08em; margin-top: .25rem; }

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
    gap: .75rem;
    margin-bottom: 1.375rem;
}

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

.field-input.is-error,
.field-select.is-error { border-color: var(--red); background: var(--red-lt); }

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

.field-hint  { font-family: 'DM Mono', monospace; font-size: .575rem; color: var(--ink-4); letter-spacing: .06em; }
.field-error { font-family: 'DM Mono', monospace; font-size: .6rem; color: var(--red); letter-spacing: .04em; }
.field-textarea { resize: vertical; min-height: 5rem; }

/* Entrepôt source */
.source-field {
    display: flex; align-items: center; gap: .5rem;
    background: var(--bg-subtle);
    border: 1px solid var(--border);
    border-radius: var(--r);
    padding: .5rem .875rem;
}

.source-icon {
    width: 1.375rem; height: 1.375rem;
    background: var(--sky-lt);
    border: 1px solid var(--sky-md);
    border-radius: 5px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}

.source-icon svg { width: .75rem; height: .75rem; color: var(--sky); }
.source-name { font-size: .8125rem; font-weight: 500; color: var(--ink-2); }
.source-meta { font-family: 'DM Mono', monospace; font-size: .575rem; color: var(--ink-4); letter-spacing: .06em; }

/* ══ VALIDATION HIÉRARCHIE ══ */
.hierarchy-warn {
    display: none;
    align-items: flex-start;
    gap: .5rem;
    padding: .625rem .875rem;
    background: var(--red-lt);
    border: 1px solid var(--red-md);
    border-radius: var(--r);
    margin-top: .5rem;
}

.hierarchy-warn.is-visible { display: flex; }
.hierarchy-warn svg { width: .875rem; height: .875rem; color: var(--red); flex-shrink: 0; margin-top: .1rem; }
.hierarchy-warn-text { font-family: 'DM Mono', monospace; font-size: .6rem; color: var(--red); letter-spacing: .04em; line-height: 1.5; }

/* ══ LIGNES PRODUITS ══ */
.products-container { display: flex; flex-direction: column; gap: .625rem; }

.product-line {
    display: grid;
    grid-template-columns: 1fr .4fr 2rem;
    gap: .75rem;
    align-items: end;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--r);
    padding: .875rem 1rem;
    transition: border-color .15s;
}

.product-line:hover { border-color: var(--border-dark); }

.product-line-info { display: flex; gap: .375rem; margin-top: .3rem; }

.info-pill {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    font-weight: 500;
    letter-spacing: .08em;
    padding: .15rem .5rem;
    border-radius: 100px;
    border: 1px solid;
    white-space: nowrap;
}

.pill-stock          { color: var(--green);  background: var(--green-lt); border-color: var(--green-md); }
.pill-stock.is-low   { color: var(--amber);  background: var(--amber-lt); border-color: var(--amber-md); }
.pill-stock.is-empty { color: var(--red);    background: var(--red-lt);   border-color: var(--red-md); }
.pill-qty-warn       { color: var(--red);    background: var(--red-lt);   border-color: var(--red-md); display:none; }
.pill-qty-warn.is-visible { display: inline-block; }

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

.add-line-btn:disabled {
    opacity: .5;
    cursor: not-allowed;
    border-style: solid;
}

.add-line-btn svg { width: .75rem; height: .75rem; }
.add-line-btn:hover:not(:disabled) { background: #e0f2fe; border-color: var(--sky); }

/* ══ MESSAGE AUCUN PRODUIT ══ */
.no-products-msg {
    padding: 1rem;
    background: var(--amber-lt);
    border: 1px solid var(--amber-md);
    border-radius: var(--r);
    margin-bottom: 1rem;
    font-family: 'DM Sans', sans-serif;
    font-size: .8125rem;
    color: var(--ink-2);
}

.no-products-msg strong { color: var(--amber); }
.no-products-msg ul { margin: .5rem 0 0 1rem; padding: 0; }
.no-products-msg li { margin: .25rem 0; }

/* ══ DEBUG BADGE ══ */
.debug-badge {
    display: inline-block;
    font-family: 'DM Mono', monospace;
    font-size: .55rem;
    background: var(--slate-lt);
    color: var(--slate);
    padding: .1rem .4rem;
    border-radius: 4px;
    margin-left: .5rem;
    vertical-align: middle;
}

/* ══ TOTAUX ══ */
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
    display: flex; flex-direction: column; gap: .25rem;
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
.ac-btn-primary:disabled { background: var(--border-dark); color: var(--ink-4); cursor: not-allowed; transform: none; box-shadow: none; }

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
@media (max-width: 680px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-header { grid-template-columns: 1fr; }
    .field-grid-3, .field-grid-2 { grid-template-columns: 1fr; }
    .product-line { grid-template-columns: 1fr 1fr; }
    .totals-band  { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Stock — Mouvements inter-magasins</span>
            <h1 class="db-title">Nouveau <em>Transfert</em></h1>
            <div class="db-subtitle">
                @if(auth()->user()->magasin?->type === 'entrepot')
                    Approvisionner un magasin depuis l'entrepôt
                @elseif(auth()->user()->magasin?->type === 'magasin')
                    Approvisionner un point de vente depuis votre magasin
                @else
                    Créer une demande de transfert de stock
                @endif
            </div>
        </div>
        <a href="{{ route('stock.transfers.index') }}" class="back-link">← Retour</a>
    </header>

    {{-- ══ FORMULAIRE ══ --}}
    <form action="{{ route('stock.transfers.store') }}" method="POST" id="transferForm">
        @csrf
        <div class="form-card">

            {{-- ── Section 1 : Informations du transfert ── --}}
            <div class="form-section">
                <div class="section-head">
                    <span class="section-num">1</span>
                    <span class="section-title">Informations du transfert</span>
                </div>
                <div class="fields-stack">

                    <div class="field-grid-3">

                        {{-- Source (readonly ou select si multiple) --}}
                        <div class="field">
                            <label class="field-label">Depuis</label>
                            <div class="source-field">
                                <div class="source-icon">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </div>
                                <div>
                                    @if($fromMagasins->count() === 1)
                                        <div class="source-name">{{ $fromMagasins->first()->name }}</div>
                                        <div class="source-meta">{{ ucfirst($fromMagasins->first()->type) }}</div>
                                        <input type="hidden" name="from_magasin_id" value="{{ $fromMagasins->first()->id }}">
                                    @else
                                        <div class="field-select-wrap">
                                            <select name="from_magasin_id"
                                                    class="field-select @error('from_magasin_id') is-error @enderror"
                                                    required>
                                                <option value="">Sélectionner la source…</option>
                                                @foreach($fromMagasins as $src)
                                                    <option value="{{ $src->id }}" {{ old('from_magasin_id') == $src->id ? 'selected' : '' }}>
                                                        {{ $src->name }} ({{ ucfirst($src->type) }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('from_magasin_id') <span class="field-error">⚠ {{ $message }}</span> @enderror
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Destination --}}
                        <div class="field">
                            <label for="to_magasin_id" class="field-label">
                                Vers <span class="field-required">*</span>
                            </label>
                            <div class="field-select-wrap">
                                <select name="to_magasin_id" id="to_magasin_id"
                                        class="field-select @error('to_magasin_id') is-error @enderror"
                                        required
                                        onchange="checkHierarchy()">
                                    <option value="">Sélectionner un destinataire…</option>
                                    @foreach($toMagasins as $mag)
                                        <option value="{{ $mag->id }}"
                                                data-type="{{ $mag->type }}"
                                                {{ old('to_magasin_id') == $mag->id ? 'selected' : '' }}>
                                            {{ $mag->name }} ({{ ucfirst($mag->type) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            {{-- Alerte hiérarchie --}}
                            <div class="hierarchy-warn" id="hierarchy-warn">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                <span class="hierarchy-warn-text" id="hierarchy-warn-text"></span>
                            </div>
                            @error('to_magasin_id') <span class="field-error">⚠ {{ $message }}</span> @enderror
                        </div>

                        {{-- Date transfert --}}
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

                    {{-- Livraison prévue --}}
                    <div class="field" style="max-width:17rem;">
                        <label for="expected_delivery_date" class="field-label">Livraison prévue le</label>
                        <input type="date" name="expected_delivery_date" id="expected_delivery_date"
                               value="{{ old('expected_delivery_date') }}"
                               class="field-input @error('expected_delivery_date') is-error @enderror">
                        <span class="field-hint">Doit être postérieure à la date du transfert</span>
                        @error('expected_delivery_date') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                </div>
            </div>

            {{-- ── Section 2 : Produits ── --}}
            <div class="form-section">
                <div class="section-head">
                    <span class="section-num">2</span>
                    <span class="section-title">Produits à transférer</span>
                </div>

                {{-- ✅ MESSAGE SI AUCUN PRODUIT DISPONIBLE --}}
                @if($products->isEmpty())
                <div class="no-products-msg">
                    <strong>⚠️ Aucun produit disponible</strong>
                    <p style="margin: .5rem 0 0 0; font-size: .75rem; color: var(--ink-3);">
                        @if(auth()->user()->magasin_id)
                            Il n'y a pas de produits en stock dans le magasin 
                            <strong>"{{ auth()->user()->magasin?->name }}"</strong>.
                            <br><br>
                            Solutions :
                            <ul>
                                <li>Créer des produits pour ce magasin</li>
                                <li>Effectuer un transfert VERS ce magasin d'abord</li>
                                <li>Vous connecter avec un utilisateur assigné à un magasin avec du stock</li>
                            </ul>
                        @else
                            Votre compte n'est assigné à aucun magasin.
                            <br><br>
                            Contactez un administrateur pour être assigné à un magasin.
                        @endif
                    </p>
                    {{-- DEBUG : Afficher les critères de recherche --}}
                    @if(config('app.debug'))
                    <p style="margin-top: .75rem; font-size: .7rem; color: var(--ink-4); border-top: 1px dashed var(--amber-md); padding-top: .5rem;">
                        <strong>Debug :</strong> entity_id={{ auth()->user()->entity_id }}, 
                        magasin_id={{ auth()->user()->magasin_id ?? 'null' }}, 
                        is_active=1, stock_qty>0
                    </p>
                    @endif
                </div>
                @endif

                <div class="products-container" id="products-container">
                    {{-- Ligne initiale ou repopulation après erreur --}}
                    @if(old('products'))
                        @foreach(old('products') as $idx => $oldProd)
                        <div class="product-line" data-index="{{ $idx }}">
                            <div class="field">
                                <label class="field-label">Produit <span class="field-required">*</span></label>
                                <div class="field-select-wrap">
                                    <select name="products[{{ $idx }}][product_id]"
                                            class="field-select @error("products.$idx.product_id") is-error @enderror"
                                            required onchange="updateLineInfo(this)">
                                        <option value="">Sélectionner un produit…</option>
                                        @foreach($products as $p)
                                            <option value="{{ $p->id }}"
                                                    data-stock="{{ $p->stock_qty }}"
                                                    data-price="{{ $p->purchase_price ?? 0 }}"
                                                    data-unit="{{ $p->unit ?? 'unité' }}"
                                                    {{ $oldProd['product_id'] == $p->id ? 'selected' : '' }}>
                                                [{{ $p->reference }}] {{ $p->name }}
                                                {{-- DEBUG : Afficher le magasin du produit --}}
                                                @if($p->magasin && config('app.debug'))
                                                    <span class="debug-badge">{{ $p->magasin->name }}</span>
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="product-line-info">
                                    <span class="info-pill pill-stock">Stock : —</span>
                                </div>
                                @error("products.$idx.product_id") <span class="field-error">⚠ {{ $message }}</span> @enderror
                            </div>
                            <div class="field">
                                <label class="field-label">Quantité <span class="field-required">*</span></label>
                                <input type="number" name="products[{{ $idx }}][quantity]"
                                       class="field-input quantity-input @error("products.$idx.quantity") is-error @enderror"
                                       value="{{ $oldProd['quantity'] ?? 1 }}"
                                       min="1" required oninput="updateTotals(); checkQty(this)">
                                <span class="info-pill pill-qty-warn">Dépasse le stock</span>
                                @error("products.$idx.quantity") <span class="field-error">⚠ {{ $message }}</span> @enderror
                            </div>
                            <button type="button" class="remove-line-btn" onclick="removeProductLine(this)">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                        @endforeach
                    @else
                    {{-- Ligne vide initiale --}}
                    <div class="product-line" data-index="0">
                        <div class="field">
                            <label class="field-label">Produit <span class="field-required">*</span></label>
                            <div class="field-select-wrap">
                                <select name="products[0][product_id]" class="field-select" required onchange="updateLineInfo(this)">
                                    <option value="">Sélectionner un produit…</option>
                                    @foreach($products as $p)
                                        <option value="{{ $p->id }}"
                                                data-stock="{{ $p->stock_qty }}"
                                                data-price="{{ $p->purchase_price ?? 0 }}"
                                                data-unit="{{ $p->unit ?? 'unité' }}">
                                            [{{ $p->reference }}] {{ $p->name }}
                                            {{-- DEBUG : Afficher le magasin du produit --}}
                                            @if($p->magasin && config('app.debug'))
                                                <span class="debug-badge">{{ $p->magasin->name }}</span>
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="product-line-info">
                                <span class="info-pill pill-stock">Stock : —</span>
                            </div>
                        </div>
                        <div class="field">
                            <label class="field-label">Quantité <span class="field-required">*</span></label>
                            <input type="number" name="products[0][quantity]"
                                   class="field-input quantity-input"
                                   value="1" min="1" required
                                   oninput="updateTotals(); checkQty(this)">
                            <span class="info-pill pill-qty-warn">Dépasse le stock</span>
                        </div>
                        <button type="button" class="remove-line-btn" onclick="removeProductLine(this)">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    @endif
                </div>

                {{-- Bouton Ajouter un produit — désactivé si aucun produit --}}
                @if($products->isNotEmpty())
                <button type="button" class="add-line-btn" onclick="addProductLine()">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Ajouter un produit
                </button>
                @else
                <button type="button" class="add-line-btn" disabled title="Aucun produit disponible">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Ajouter un produit
                </button>
                @endif

                {{-- Totaux --}}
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
                    <span class="section-num">3</span>
                    <span class="section-title">Notes internes</span>
                </div>
                <div style="padding-bottom:1.75rem;">
                    <div class="field">
                        <label for="notes" class="field-label">Informations logistiques</label>
                        <textarea name="notes" id="notes" class="field-textarea"
                                  maxlength="500"
                                  placeholder="Ex : urgent, fragile, livraison en matinée…">{{ old('notes') }}</textarea>
                        <span class="field-hint">Max 500 caractères</span>
                        @error('notes') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- ── Footer ── --}}
            <div class="form-footer">
                <a href="{{ route('stock.transfers.index') }}" class="ac-btn ac-btn-ghost">Annuler</a>
                <button type="submit" id="submit-btn" class="ac-btn ac-btn-primary" {{ $products->isEmpty() ? 'disabled' : '' }}>
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    </svg>
                    Créer le transfert
                </button>
            </div>

        </div>
    </form>
</div>

{{-- Template ligne produit --}}
<template id="product-line-template">
    <div class="product-line" data-index="__INDEX__">
        <div class="field">
            <label class="field-label">Produit <span class="field-required">*</span></label>
            <div class="field-select-wrap">
                <select name="products[__INDEX__][product_id]" class="field-select" required onchange="updateLineInfo(this)">
                    <option value="">Sélectionner un produit…</option>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}"
                                data-stock="{{ $p->stock_qty }}"
                                data-price="{{ $p->purchase_price ?? 0 }}"
                                data-unit="{{ $p->unit ?? 'unité' }}">
                            [{{ $p->reference }}] {{ $p->name }}
                            @if($p->magasin && config('app.debug'))
                                <span class="debug-badge">{{ $p->magasin->name }}</span>
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="product-line-info">
                <span class="info-pill pill-stock">Stock : —</span>
            </div>
        </div>
        <div class="field">
            <label class="field-label">Quantité <span class="field-required">*</span></label>
            <input type="number" name="products[__INDEX__][quantity]"
                   class="field-input quantity-input"
                   value="1" min="1" required
                   oninput="updateTotals(); checkQty(this)">
            <span class="info-pill pill-qty-warn">Dépasse le stock</span>
        </div>
        <button type="button" class="remove-line-btn" onclick="removeProductLine(this)">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
</template>

@push('scripts')
<script>
let lineIndex = {{ old('products') ? count(old('products')) : 1 }};

// ── Ajouter une ligne ──
function addProductLine() {
    const tpl = document.getElementById('product-line-template').innerHTML;
    const wrapper = document.createElement('div');
    wrapper.innerHTML = tpl.replace(/__INDEX__/g, lineIndex);
    const line = wrapper.firstElementChild;
    document.getElementById('products-container').appendChild(line);
    lineIndex++;
    line.querySelector('select')?.focus();
    updateTotals();
}

// ── Supprimer une ligne (minimum 1) ──
function removeProductLine(btn) {
    const lines = document.querySelectorAll('#products-container .product-line');
    if (lines.length <= 1) return;
    btn.closest('.product-line').remove();
    updateTotals();
}

// ── Mettre à jour les infos d'une ligne après sélection produit ──
function updateLineInfo(select) {
    const opt   = select.options[select.selectedIndex];
    const stock = parseInt(opt.dataset.stock) || 0;
    const unit  = opt.dataset.unit || 'unité';

    const row       = select.closest('.product-line');
    const stockPill = row.querySelector('.pill-stock');
    const qtyInput  = row.querySelector('.quantity-input');

    stockPill.textContent = `Stock : ${stock.toLocaleString('fr-FR')} ${unit}`;
    stockPill.classList.remove('is-low', 'is-empty');
    if (stock === 0)      stockPill.classList.add('is-empty');
    else if (stock <= 10) stockPill.classList.add('is-low');

    qtyInput.max = stock;
    if (parseInt(qtyInput.value) > stock) qtyInput.value = stock;

    checkQty(qtyInput);
    updateTotals();
}

// ── Vérifier quantité vs stock ──
function checkQty(input) {
    const row      = input.closest('.product-line');
    const select   = row.querySelector('select');
    const opt      = select.options[select.selectedIndex];
    const stock    = parseInt(opt?.dataset.stock) || 0;
    const qty      = parseInt(input.value) || 0;
    const warnPill = row.querySelector('.pill-qty-warn');

    if (stock > 0 && qty > stock) {
        warnPill.classList.add('is-visible');
    } else {
        warnPill.classList.remove('is-visible');
    }
}

// ── Calcul totaux ──
function fmt(n) { return Math.round(n).toLocaleString('fr-FR'); }

function updateTotals() {
    let totalItems = 0, totalValue = 0;

    document.querySelectorAll('#products-container .product-line').forEach(row => {
        const qty   = parseInt(row.querySelector('.quantity-input')?.value) || 0;
        const sel   = row.querySelector('select');
        const price = parseFloat(sel?.options[sel.selectedIndex]?.dataset.price) || 0;
        totalItems += qty;
        totalValue += qty * price;
    });

    document.getElementById('total-items').textContent = fmt(totalItems);
    document.getElementById('total-value').textContent = fmt(totalValue);
}

// ── Validation hiérarchie source → destination ──
const fromType = '{{ auth()->user()->magasin?->type ?? "" }}';

function checkHierarchy() {
    const sel     = document.getElementById('to_magasin_id');
    const opt     = sel.options[sel.selectedIndex];
    const toType  = opt?.dataset.type ?? '';
    const warn    = document.getElementById('hierarchy-warn');
    const warnTxt = document.getElementById('hierarchy-warn-text');
    const btn     = document.getElementById('submit-btn');

    let msg = '';

    if (fromType === 'entrepot' && toType === 'pdv') {
        msg = 'Transfert direct Entrepôt → PDV interdit. Passez par un magasin intermédiaire.';
    } else if (fromType === 'magasin' && toType === 'magasin') {
        msg = 'Transfert entre magasins de même niveau interdit. Passez par l\'entrepôt.';
    }

    if (msg) {
        warnTxt.textContent = msg;
        warn.classList.add('is-visible');
        btn.disabled = true;
    } else {
        warn.classList.remove('is-visible');
        btn.disabled = false;
    }
}

document.addEventListener('input', e => {
    if (e.target.classList.contains('quantity-input')) {
        updateTotals();
        checkQty(e.target);
    }
});

document.addEventListener('DOMContentLoaded', () => {
    updateTotals();
    // Init les pills si repopulation old()
    document.querySelectorAll('.product-line select').forEach(sel => {
        if (sel.value) updateLineInfo(sel);
    });
});
</script>
@endpush
@endsection