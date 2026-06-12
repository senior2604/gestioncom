{{-- resources/views/purchases/orders/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Nouvelle Commande Fournisseur')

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
    --orange:      #c2410c;
    --orange-lt:   #fff7ed;
    --orange-md:   #fed7aa;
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

.db-title em { font-style: italic; color: var(--orange); }

.back-link {
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--ink-3);
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: .375rem;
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

/* ══ GRIDS ══ */
.field-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.125rem; padding-bottom: 1.375rem; }
.field-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.125rem; padding-bottom: 1.75rem; }
.col-span-2   { grid-column: span 2; }

/* ══ CHAMP ══ */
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
    border-color: var(--indigo);
    box-shadow: 0 0 0 3px rgba(61,78,172,.08);
    background: var(--white);
}

.field-input::placeholder,
.field-textarea::placeholder { color: var(--ink-4); }

.field-input.is-error,
.field-select.is-error { border-color: var(--red); background: var(--red-lt); }

.field-input[readonly] {
    background: var(--bg-subtle);
    color: var(--ink-3);
    cursor: default;
    border-style: dashed;
}

.field-textarea { resize: vertical; min-height: 4.5rem; line-height: 1.6; }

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

.field-error {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    color: var(--red);
    letter-spacing: .04em;
}

.field-hint {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    color: var(--ink-4);
    letter-spacing: .06em;
}

/* ══ LIGNES ARTICLES ══ */
.lines-wrap { padding-bottom: 1.75rem; }

#lines-container { display: flex; flex-direction: column; gap: .625rem; }

.line-row {
    display: grid;
    grid-template-columns: 1fr 7rem 8rem 7rem 2.25rem;
    gap: .75rem;
    align-items: end;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--r);
    padding: .875rem 1rem;
    transition: border-color .15s;
}

.line-row:hover { border-color: var(--border-dark); }

.line-label {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: var(--ink-3);
    margin-bottom: .3rem;
    display: block;
}

.line-input,
.line-select {
    font-family: 'DM Sans', sans-serif;
    font-size: .8rem;
    color: var(--ink);
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 7px;
    padding: .4375rem .75rem;
    outline: none;
    transition: border-color .15s, box-shadow .15s;
    width: 100%;
    appearance: none;
    -webkit-appearance: none;
}

.line-input:focus,
.line-select:focus {
    border-color: var(--indigo);
    box-shadow: 0 0 0 3px rgba(61,78,172,.08);
}

.line-input[readonly] {
    background: var(--bg);
    color: var(--ink-2);
    font-family: 'DM Mono', monospace;
    font-size: .75rem;
    cursor: default;
    border-style: dashed;
    font-weight: 600;
}

.line-select-wrap { position: relative; }
.line-select-wrap::after {
    content: '';
    position: absolute;
    right: .625rem; top: 50%; transform: translateY(-50%);
    width: 0; height: 0;
    border-left: 3px solid transparent;
    border-right: 3px solid transparent;
    border-top: 4px solid var(--ink-3);
    pointer-events: none;
}

.line-del-btn {
    background: none;
    border: 1px solid var(--border);
    border-radius: 7px;
    color: var(--ink-4);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 2.25rem;
    height: 2.25rem;
    transition: background .12s, color .12s, border-color .12s;
    flex-shrink: 0;
}

.line-del-btn svg { width: .875rem; height: .875rem; }
.line-del-btn:hover { background: var(--red-lt); color: var(--red); border-color: var(--red-md); }

.add-line-btn {
    font-family: 'DM Mono', monospace;
    font-size: .625rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--indigo);
    background: var(--indigo-lt);
    border: 1px dashed var(--indigo-md);
    border-radius: var(--r);
    padding: .625rem 1rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: .5rem;
    width: 100%;
    transition: background .15s, border-color .15s;
    margin-top: .25rem;
}

.add-line-btn svg { width: .875rem; height: .875rem; }
.add-line-btn:hover { background: #dde0f7; border-color: var(--indigo); }

/* ══ TOTAUX ══ */
.totals-band {
    margin: 0 1.75rem 1.75rem;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--r);
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    overflow: hidden;
}

.total-cell {
    padding: 1.125rem 1.25rem;
    border-right: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    gap: .25rem;
}

.total-cell:last-child { border-right: none; }

.total-cell-hero {
    background: var(--ink);
}

.total-label {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-3);
}

.total-cell-hero .total-label { color: rgba(255,255,255,.5); }

.total-value {
    font-family: 'Playfair Display', serif;
    font-size: 1.375rem;
    font-weight: 800;
    color: var(--ink);
    letter-spacing: -.02em;
    line-height: 1;
}

.total-cell-hero .total-value { color: var(--white); }
.total-value-unit {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    color: var(--ink-4);
    letter-spacing: .05em;
}

.total-cell-hero .total-value-unit { color: rgba(255,255,255,.4); }

/* ══ FILE UPLOAD ══ */
.file-drop {
    border: 1.5px dashed var(--border-dark);
    border-radius: var(--r);
    padding: 1.125rem;
    background: var(--bg);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: .5rem;
    cursor: pointer;
    transition: border-color .15s, background .15s;
    text-align: center;
}

.file-drop:hover { border-color: var(--indigo); background: var(--indigo-lt); }

.file-drop-icon { color: var(--ink-4); }
.file-drop-icon svg { width: 1.5rem; height: 1.5rem; }

.file-drop-label {
    font-size: .8rem;
    font-weight: 500;
    color: var(--ink-2);
}

.file-drop-hint {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    color: var(--ink-4);
    letter-spacing: .06em;
}

.file-drop input[type="file"] {
    display: none;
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
    transition: transform .15s, box-shadow .15s, opacity .2s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: .375rem;
    letter-spacing: .01em;
}

.ac-btn svg { width: .875rem; height: .875rem; }
.ac-btn:not(:disabled):hover { transform: translateY(-1px); box-shadow: var(--shadow-md); }
.ac-btn:active { transform: translateY(0); }
.ac-btn-ghost   { background: var(--white); color: var(--ink-2); border: 1px solid var(--border); }
.ac-btn-primary { background: var(--ink); color: var(--white); }
.ac-btn-primary:disabled { opacity: .38; cursor: not-allowed; }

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

.line-row { animation: lineIn .2s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 900px) {
    .field-grid-3 { grid-template-columns: 1fr 1fr; }
    .totals-band  { grid-template-columns: 1fr; }
    .total-cell   { border-right: none; border-bottom: 1px solid var(--border); }
    .total-cell:last-child { border-bottom: none; }
}

@media (max-width: 700px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-title { font-size: 1.75rem; }
    .db-header { grid-template-columns: 1fr; }
    .field-grid-3,
    .field-grid-2 { grid-template-columns: 1fr; }
    .col-span-2 { grid-column: span 1; }
    .line-row { grid-template-columns: 1fr 1fr; grid-template-rows: auto auto auto; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Achats — Bon de commande</span>
            <h1 class="db-title">Nouvelle <em>Commande</em></h1>
        </div>
        <a href="{{ route('purchases.orders.index') }}" class="back-link">← Retour à la liste</a>
    </header>

    {{-- ══ FORMULAIRE ══ --}}
    <form action="{{ route('purchases.orders.store') }}" method="POST" enctype="multipart/form-data" id="orderForm">
        @csrf
        <div class="form-card">

            {{-- ── Section 1 : Informations de la commande ── --}}
            <div class="form-section">
                <div class="section-head">
                    <div class="section-head-left">
                        <span class="section-num">1</span>
                        <span class="section-title">Informations de la commande</span>
                    </div>
                </div>

                <div class="field-grid-3">
                    {{-- Fournisseur --}}
                    <div class="field">
                        <label for="fournisseur_id" class="field-label">
                            Fournisseur <span class="field-required">*</span>
                        </label>
                        <div class="field-select-wrap">
                            <select
                                name="fournisseur_id" id="fournisseur_id"
                                class="field-select @error('fournisseur_id') is-error @enderror"
                                required
                                onchange="updatePaymentConditions()"
                            >
                                <option value="">Sélectionner…</option>
                                @foreach($fournisseurs as $fournisseur)
                                    <option
                                        value="{{ $fournisseur->id }}"
                                        data-conditions="{{ $fournisseur->payment_conditions }}"
                                        {{ old('fournisseur_id') == $fournisseur->id ? 'selected' : '' }}
                                    >{{ $fournisseur->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('fournisseur_id') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                    {{-- Magasin --}}
                    <div class="field">
                        <label for="magasin_id" class="field-label">
                            Magasin de destination <span class="field-required">*</span>
                        </label>
                        <div class="field-select-wrap">
                            <select
                                name="magasin_id" id="magasin_id"
                                class="field-select @error('magasin_id') is-error @enderror"
                                required
                            >
                                <option value="">Sélectionner…</option>
                                @foreach($magasins as $magasin)
                                    <option value="{{ $magasin->id }}" {{ old('magasin_id') == $magasin->id ? 'selected' : '' }}>
                                        {{ $magasin->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('magasin_id') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                    {{-- Date de commande --}}
                    <div class="field">
                        <label for="order_date" class="field-label">
                            Date de commande <span class="field-required">*</span>
                        </label>
                        <input
                            type="date" name="order_date" id="order_date"
                            value="{{ old('order_date', today()->format('Y-m-d')) }}"
                            class="field-input @error('order_date') is-error @enderror"
                            required
                        >
                        @error('order_date') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="field-grid-2">
                    {{-- Livraison attendue --}}
                    <div class="field">
                        <label for="expected_delivery_date" class="field-label">Livraison attendue le</label>
                        <input
                            type="date" name="expected_delivery_date" id="expected_delivery_date"
                            value="{{ old('expected_delivery_date') }}"
                            class="field-input @error('expected_delivery_date') is-error @enderror"
                        >
                        @error('expected_delivery_date') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                    {{-- Conditions de paiement (auto-fill) --}}
                    <div class="field">
                        <label for="payment_conditions" class="field-label">Conditions de paiement</label>
                        <input
                            type="text" name="payment_conditions" id="payment_conditions"
                            value="{{ old('payment_conditions') }}"
                            readonly
                            class="field-input"
                            placeholder="Auto — sélectionnez un fournisseur"
                        >
                        <span class="field-hint">Rempli automatiquement depuis le fournisseur</span>
                    </div>
                </div>
            </div>

            {{-- ── Section 2 : Articles commandés ── --}}
            <div class="form-section">
                <div class="section-head">
                    <div class="section-head-left">
                        <span class="section-num">2</span>
                        <span class="section-title">Articles commandés</span>
                    </div>
                </div>

                <div class="lines-wrap">
                    {{-- En-têtes colonnes --}}
                    <div style="display:grid; grid-template-columns:1fr 7rem 8rem 7rem 2.25rem; gap:.75rem; padding: 0 1rem .5rem; margin-bottom:.125rem;">
                        <span style="font-family:'DM Mono',monospace; font-size:.55rem; letter-spacing:.14em; text-transform:uppercase; color:var(--ink-4);">Produit</span>
                        <span style="font-family:'DM Mono',monospace; font-size:.55rem; letter-spacing:.14em; text-transform:uppercase; color:var(--ink-4);">Qté</span>
                        <span style="font-family:'DM Mono',monospace; font-size:.55rem; letter-spacing:.14em; text-transform:uppercase; color:var(--ink-4);">Prix unit. (FCFA)</span>
                        <span style="font-family:'DM Mono',monospace; font-size:.55rem; letter-spacing:.14em; text-transform:uppercase; color:var(--ink-4);">Total</span>
                        <span></span>
                    </div>

                    <div id="lines-container">
                        @php $defaultLines = old('lines') ? old('lines') : [null, null]; @endphp
                        @foreach($defaultLines as $index => $line)
                        <div class="line-row">
                            {{-- Produit --}}
                            <div>
                                <div class="line-select-wrap">
                                    <select
                                        name="lines[{{ $index }}][product_id]"
                                        class="product-select line-select"
                                        required
                                        onchange="updateLinePrice(this)"
                                    >
                                        <option value="">Sélectionner un produit…</option>
                                        @foreach($products as $product)
                                            <option
                                                value="{{ $product->id }}"
                                                data-price="{{ $product->purchase_price }}"
                                                data-unit="{{ $product->unit }}"
                                                {{ old("lines.$index.product_id", $line['product_id'] ?? null) == $product->id ? 'selected' : '' }}
                                            >{{ $product->reference }} — {{ $product->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{-- Quantité --}}
                            <div>
                                <input
                                    type="number"
                                    name="lines[{{ $index }}][quantity]"
                                    class="quantity-input line-input"
                                    min="1"
                                    value="{{ old("lines.$index.quantity", $line['quantity'] ?? 1) }}"
                                    onchange="calculateLineTotal(this)"
                                    oninput="calculateLineTotal(this)"
                                >
                            </div>
                            {{-- Prix unitaire --}}
                            <div>
                                <input
                                    type="number"
                                    name="lines[{{ $index }}][unit_price]"
                                    class="unit-price-input line-input"
                                    step="1" min="0"
                                    value="{{ old("lines.$index.unit_price", $line['unit_price'] ?? 0) }}"
                                    onchange="calculateLineTotal(this)"
                                    oninput="calculateLineTotal(this)"
                                >
                            </div>
                            {{-- Total ligne --}}
                            <div>
                                <input
                                    type="text"
                                    class="line-total line-input"
                                    readonly
                                    value="{{ number_format((old("lines.$index.quantity", $line['quantity'] ?? 1) * old("lines.$index.unit_price", $line['unit_price'] ?? 0)), 0, ',', ' ') }}"
                                >
                            </div>
                            {{-- Supprimer --}}
                            <button type="button" class="line-del-btn" onclick="removeLine(this)" title="Supprimer">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                        @endforeach
                    </div>

                    <button type="button" class="add-line-btn" onclick="addLine()">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                        Ajouter un article
                    </button>
                </div>
            </div>

            {{-- ── Bande totaux ── --}}
            <div class="totals-band">
                <div class="total-cell">
                    <span class="total-label">Total HT</span>
                    <span id="total-ht" class="total-value">0</span>
                    <span class="total-value-unit">FCFA</span>
                </div>
                <div class="total-cell">
                    <span class="total-label">TVA (20 %)</span>
                    <span id="total-tva" class="total-value">0</span>
                    <span class="total-value-unit">FCFA</span>
                </div>
                <div class="total-cell total-cell-hero">
                    <span class="total-label">Total TTC</span>
                    <span id="total-ttc" class="total-value">0</span>
                    <span class="total-value-unit">FCFA</span>
                </div>
            </div>

            {{-- ── Section 3 : Informations complémentaires ── --}}
            <div class="form-section" style="border-bottom:none;">
                <div class="section-head">
                    <div class="section-head-left">
                        <span class="section-num">3</span>
                        <span class="section-title">Informations complémentaires</span>
                    </div>
                </div>
                <div class="field-grid-2">
                    {{-- Notes --}}
                    <div class="field col-span-2">
                        <label for="notes" class="field-label">Notes internes</label>
                        <textarea
                            name="notes" id="notes" rows="3"
                            class="field-textarea @error('notes') is-error @enderror"
                            placeholder="Informations utiles pour le fournisseur ou l'équipe…"
                        >{{ old('notes') }}</textarea>
                        @error('notes') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                    {{-- Pièce jointe --}}
                    <div class="field">
                        <label class="field-label">Pièce jointe</label>
                        <label class="file-drop" for="attachment">
                            <div class="file-drop-icon">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.375 12.739l-7.693 7.693a4.5 4.5 0 01-6.364-6.364l10.94-10.94A3 3 0 1119.5 7.372L8.552 18.32m.009-.01l-.01.01m5.699-9.941l-7.81 7.81a1.5 1.5 0 002.112 2.13"/>
                                </svg>
                            </div>
                            <span class="file-drop-label" id="file-label">Cliquez pour joindre un fichier</span>
                            <span class="file-drop-hint">PDF, images, documents Office — max 5 Mo</span>
                            <input
                                type="file" name="attachment" id="attachment"
                                accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                                onchange="updateFileName(this)"
                            >
                        </label>
                        @error('attachment') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- ── Footer ── --}}
            <div class="form-footer">
                <a href="{{ route('purchases.orders.index') }}" class="ac-btn ac-btn-ghost">Annuler</a>
                <button type="submit" id="submit-btn" class="ac-btn ac-btn-primary" disabled>
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Créer la commande
                </button>
            </div>

        </div>
    </form>
</div>

{{-- ══ TEMPLATE LIGNE ══ --}}
<template id="line-template">
    <div class="line-row">
        {{-- Produit --}}
        <div>
            <div class="line-select-wrap">
                <select
                    name="lines[__INDEX__][product_id]"
                    class="product-select line-select"
                    required
                    onchange="updateLinePrice(this)"
                >
                    <option value="">Sélectionner un produit…</option>
                    @foreach($products as $product)
                        <option
                            value="{{ $product->id }}"
                            data-price="{{ $product->purchase_price }}"
                            data-unit="{{ $product->unit }}"
                        >{{ $product->reference }} — {{ $product->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        {{-- Quantité --}}
        <div>
            <input
                type="number"
                name="lines[__INDEX__][quantity]"
                class="quantity-input line-input"
                min="1" value="1"
                onchange="calculateLineTotal(this)"
                oninput="calculateLineTotal(this)"
            >
        </div>
        {{-- Prix unitaire --}}
        <div>
            <input
                type="number"
                name="lines[__INDEX__][unit_price]"
                class="unit-price-input line-input"
                step="1" min="0" value="0"
                onchange="calculateLineTotal(this)"
                oninput="calculateLineTotal(this)"
            >
        </div>
        {{-- Total ligne --}}
        <div>
            <input type="text" class="line-total line-input" readonly value="0">
        </div>
        {{-- Supprimer --}}
        <button type="button" class="line-del-btn" onclick="removeLine(this)" title="Supprimer cette ligne">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
</template>

@push('scripts')
<script>
let lineIndex = {{ old('lines') ? count(old('lines')) : 2 }};

function addLine() {
    const container = document.getElementById('lines-container');
    const template  = document.getElementById('line-template').innerHTML;
    const html      = template.replace(/__INDEX__/g, lineIndex);
    container.insertAdjacentHTML('beforeend', html);
    lineIndex++;
    calculateTotals();
}

function removeLine(btn) {
    btn.closest('.line-row').remove();
    calculateTotals();
}

function updateLinePrice(select) {
    const option = select.options[select.selectedIndex];
    const price  = option.dataset.price || 0;
    const row    = select.closest('.line-row');
    row.querySelector('.unit-price-input').value = price;
    calculateLineTotal(row.querySelector('.unit-price-input'));
}

function calculateLineTotal(input) {
    const row      = input.closest('.line-row');
    const qty      = parseFloat(row.querySelector('.quantity-input').value)  || 0;
    const price    = parseFloat(row.querySelector('.unit-price-input').value) || 0;
    const total    = qty * price;
    row.querySelector('.line-total').value = formatNum(total);
    calculateTotals();
}

function calculateTotals() {
    let ht = 0;
    document.querySelectorAll('.line-total').forEach(el => {
        ht += parseFloat(el.value.replace(/\s/g,'')) || 0;
    });
    const tva = ht * 0.20;
    const ttc = ht + tva;

    document.getElementById('total-ht').textContent  = formatNum(ht);
    document.getElementById('total-tva').textContent = formatNum(tva);
    document.getElementById('total-ttc').textContent = formatNum(ttc);

    const btn          = document.getElementById('submit-btn');
    const hasValidLine = Array.from(document.querySelectorAll('.line-total')).some(el => (parseFloat(el.value.replace(/\s/g,'')) || 0) > 0);
    btn.disabled = !hasValidLine;
}

function updatePaymentConditions() {
    const sel    = document.getElementById('fournisseur_id');
    const option = sel.options[sel.selectedIndex];
    document.getElementById('payment_conditions').value = option.dataset.conditions || '';
}

function updateFileName(input) {
    const label = document.getElementById('file-label');
    label.textContent = input.files[0] ? input.files[0].name : 'Cliquez pour joindre un fichier';
}

function formatNum(n) {
    return Math.round(n).toLocaleString('fr-FR');
}

document.addEventListener('DOMContentLoaded', () => {
    calculateTotals();
    updatePaymentConditions();
});
</script>
@endpush
@endsection