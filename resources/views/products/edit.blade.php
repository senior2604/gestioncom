{{-- resources/views/products/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Modifier le Produit')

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
.db { max-width: 860px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }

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

.db-title em { font-style: italic; color: var(--amber); }

.db-subtitle {
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    letter-spacing: .08em;
    color: var(--ink-3);
    margin-top: .375rem;
}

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

/* ══ SECTION ══ */
.form-section {
    padding: 1.75rem 1.75rem 0;
    border-bottom: 1px solid var(--border);
}

.form-section:last-of-type { border-bottom: none; }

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

/* ══ GRIDS ══ */
.field-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.125rem; padding-bottom: 1.75rem; }
.field-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.125rem; padding-bottom: 1.75rem; }
.field-grid-4 { display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 1.125rem; padding-bottom: 1.75rem; }
.col-span-2   { grid-column: span 2; }

/* ══ CHAMP ══ */
.field { display: flex; flex-direction: column; gap: .375rem; }

.field-label {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-3);
    display: flex;
    align-items: center;
    gap: .25rem;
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
.field-select.is-error,
.field-textarea.is-error {
    border-color: var(--red);
    background: var(--red-lt);
}

.field-textarea { resize: vertical; min-height: 5rem; line-height: 1.6; }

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

/* ══ IMAGE ACTUELLE ══ */
.current-image-wrap {
    display: flex;
    align-items: center;
    gap: .875rem;
    padding: .75rem;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--r);
    margin-bottom: .5rem;
}

.current-image { width: 3rem; height: 3rem; border-radius: 7px; object-fit: cover; border: 1px solid var(--border); flex-shrink: 0; }

.current-image-info { flex: 1; min-width: 0; }
.current-image-label {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    color: var(--ink-4);
    letter-spacing: .1em;
    text-transform: uppercase;
    margin-bottom: .2rem;
}
.current-image-name { font-size: .75rem; font-weight: 500; color: var(--ink-2); }

/* ══ FILE UPLOAD ══ */
.file-wrap {
    position: relative;
    background: var(--bg);
    border: 1px dashed var(--border-dark);
    border-radius: var(--r);
    padding: 1rem;
    display: flex;
    align-items: center;
    gap: .875rem;
    transition: border-color .15s, background .15s;
    cursor: pointer;
}

.file-wrap:hover { border-color: var(--indigo); background: var(--indigo-lt); }

.file-icon {
    width: 2.25rem; height: 2.25rem;
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    color: var(--ink-3);
}

.file-icon svg { width: 1rem; height: 1rem; }
.file-text-main { font-size: .8rem; font-weight: 500; color: var(--ink-2); }
.file-text-sub  { font-family: 'DM Mono', monospace; font-size: .575rem; color: var(--ink-4); letter-spacing: .05em; margin-top: .1rem; }

.file-input-hidden {
    position: absolute;
    inset: 0;
    width: 100%; height: 100%;
    opacity: 0;
    cursor: pointer;
    z-index: 1;
}

/* ══ CHECKBOX ══ */
.checkbox-wrap {
    display: flex;
    align-items: center;
    gap: .625rem;
    padding: .625rem .875rem;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--r);
    cursor: pointer;
    transition: border-color .15s, background .15s;
    user-select: none;
    min-height: 2.5rem;
}

.checkbox-wrap:hover { border-color: var(--indigo); background: var(--indigo-lt); }
.checkbox-wrap input[type="checkbox"] { width: 1rem; height: 1rem; accent-color: var(--indigo); flex-shrink: 0; cursor: pointer; }
.checkbox-label { font-size: .8125rem; font-weight: 500; color: var(--ink-2); }

/* ══ FOOTER ══ */
.form-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .75rem;
    padding: 1.25rem 1.75rem;
    background: var(--bg);
    border-top: 1px solid var(--border);
}

.form-footer-right { display: flex; align-items: center; gap: .75rem; }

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
    display: inline-flex;
    align-items: center;
    gap: .375rem;
    letter-spacing: .01em;
}

.ac-btn svg { width: .875rem; height: .875rem; }
.ac-btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-md); }
.ac-btn:active { transform: translateY(0); }

.ac-btn-ghost   { background: var(--white); color: var(--ink-2); border: 1px solid var(--border); }
.ac-btn-primary { background: var(--ink); color: var(--white); }
.ac-btn-danger  { background: var(--red-lt); color: var(--red); border: 1px solid var(--red-md); }

/* ══ BADGE EDIT ══ */
.edit-badge {
    display: inline-flex;
    align-items: center;
    gap: .375rem;
    background: var(--amber-lt);
    border: 1px solid var(--amber-md);
    color: var(--amber);
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    padding: .25rem .625rem;
    border-radius: 100px;
}

.edit-badge::before {
    content: '';
    width: 5px; height: 5px;
    border-radius: 50%;
    background: var(--amber);
}

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}

.db-header { animation: fadeUp .4s ease both; }
.form-card  { animation: fadeUp .4s .08s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 700px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-title { font-size: 1.75rem; }
    .field-grid-2,
    .field-grid-3,
    .field-grid-4 { grid-template-columns: 1fr; }
    .col-span-2 { grid-column: span 1; }
    .db-header { grid-template-columns: 1fr; }
    .form-footer { flex-direction: column; align-items: stretch; }
    .form-footer-right { flex-direction: column; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Stock — Catalogue</span>
            <h1 class="db-title">Modifier <em>le produit</em></h1>
            <span class="db-subtitle">{{ $product->reference }} — {{ $product->name }}</span>
        </div>
        <div style="display:flex; flex-direction:column; align-items:flex-end; gap:.625rem;">
            <span class="edit-badge">Édition</span>
            <a href="{{ route('products.show', $product) }}" class="back-link">← Retour au produit</a>
        </div>
    </header>

    {{-- ══ FORMULAIRE PRINCIPAL (Mise à jour) — ID pour ciblage explicite ══ — CORRECTION: champs cohérents avec le modèle --}}
    <form action="{{ route('products.update', $product) }}" 
          method="POST" 
          enctype="multipart/form-data"
          id="product-form">
        @csrf
        @method('PUT')
        <div class="form-card">

            {{-- ── Section 1 : Informations de base ── --}}
            <div class="form-section">
                <div class="section-head">
                    <span class="section-num">1</span>
                    <span class="section-title">Informations de base</span>
                </div>
                <div class="field-grid-2">
                    {{-- Référence --}}
                    <div class="field">
                        <label for="reference" class="field-label">
                            Référence <span class="field-required">*</span>
                        </label>
                        <input
                            type="text" name="reference" id="reference"
                            value="{{ old('reference', $product->reference) }}"
                            class="field-input @error('reference') is-error @enderror"
                            required
                        >
                        @error('reference')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Code-barres --}}
                    <div class="field">
                        <label for="barcode" class="field-label">Code-barres</label>
                        <input
                            type="text" name="barcode" id="barcode"
                            value="{{ old('barcode', $product->barcode) }}"
                            class="field-input @error('barcode') is-error @enderror"
                            placeholder="1234567890123"
                        >
                        @error('barcode')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Nom --}}
                    <div class="field col-span-2">
                        <label for="name" class="field-label">
                            Nom du produit <span class="field-required">*</span>
                        </label>
                        <input
                            type="text" name="name" id="name"
                            value="{{ old('name', $product->name) }}"
                            class="field-input @error('name') is-error @enderror"
                            required
                        >
                        @error('name')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="field col-span-2">
                        <label for="description" class="field-label">Description</label>
                        <textarea
                            name="description" id="description" rows="3"
                            class="field-textarea @error('description') is-error @enderror"
                            placeholder="Description optionnelle du produit…"
                        >{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ── Section 2 : Catégorie & Magasin ── --}}
            <div class="form-section">
                <div class="section-head">
                    <span class="section-num">2</span>
                    <span class="section-title">Catégorie &amp; Magasin</span>
                </div>
                <div class="field-grid-2">
                    {{-- Catégorie --}}
                    <div class="field">
                        <label for="category_id" class="field-label">Catégorie</label>
                        <div class="field-select-wrap">
                            <select name="category_id" id="category_id" class="field-select @error('category_id') is-error @enderror">
                                <option value="">Sélectionner une catégorie</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('category_id')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Magasin --}}
                    <div class="field">
                        <label for="magasin_id" class="field-label">
                            Magasin <span class="field-required">*</span>
                        </label>
                        
                        {{-- ⚠️ AVERTISSEMENT SI CHANGEMENT DE MAGASIN (Admin uniquement) --}}
                        @if(auth()->user()->isAdmin() && $product->magasin_id)
                        <div id="magasin-warning" style="display:none; margin-bottom:0.5rem; padding:0.5rem; background:#fffbeb; border:1px solid #fcd34d; border-radius:8px; color:#92400e; font-size:0.75rem;">
                            ⚠️ Changer le magasin déplacera ce produit. Il pourrait ne plus apparaître dans certaines vues filtrées.
                        </div>
                        @endif
                        
                        <div class="field-select-wrap">
                            <select name="magasin_id" id="magasin_id" class="field-select @error('magasin_id') is-error @enderror" required onchange="checkMagasinChange()" {{ auth()->user()->isStockManager() ? 'disabled' : '' }}>
                                <option value="">Sélectionner un magasin</option>
                                @foreach($magasins as $magasin)
                                    <option value="{{ $magasin->id }}"
                                        {{ old('magasin_id', $product->magasin_id) == $magasin->id ? 'selected' : '' }}>
                                        {{ $magasin->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @if(auth()->user()->isStockManager())
                            <input type="hidden" name="magasin_id" value="{{ $product->magasin_id }}">
                            <span class="field-hint">Vous ne pouvez pas changer le magasin d'un produit</span>
                        @endif
                        @error('magasin_id')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ── Section 3 : Prix (Gros & Détail) — CORRECTION: deux prix séparés --}}
            <div class="form-section">
                <div class="section-head">
                    <span class="section-num">3</span>
                    <span class="section-title">Prix &amp; Unité</span>
                </div>
                <div class="field-grid-3">
                    {{-- Unité --}}
                    <div class="field">
                        <label for="unit" class="field-label">
                            Unité <span class="field-required">*</span>
                        </label>
                        <input
                            type="text" name="unit" id="unit"
                            value="{{ old('unit', $product->unit) }}"
                            class="field-input @error('unit') is-error @enderror"
                            required
                        >
                        @error('unit')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Prix achat --}}
                    <div class="field">
                        <label for="purchase_price" class="field-label">
                            Prix d'achat <span class="field-required">*</span>
                        </label>
                        <input
                            type="number" name="purchase_price" id="purchase_price"
                            value="{{ old('purchase_price', $product->purchase_price) }}"
                            step="1" min="0"
                            class="field-input @error('purchase_price') is-error @enderror"
                            required
                        >
                        <span class="field-hint">FCFA</span>
                        @error('purchase_price')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Prix vente GROS --}}
                    <div class="field">
                        <label for="sale_price_gros" class="field-label">
                            Prix vente gros <span class="field-required">*</span>
                        </label>
                        <input
                            type="number" name="sale_price_gros" id="sale_price_gros"
                            value="{{ old('sale_price_gros', $product->sale_price_gros) }}"
                            step="1" min="0"
                            class="field-input @error('sale_price_gros') is-error @enderror"
                            required
                        >
                        <span class="field-hint">FCFA</span>
                        @error('sale_price_gros')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Prix vente DÉTAIL --}}
                    <div class="field">
                        <label for="sale_price_detail" class="field-label">
                            Prix vente détail <span class="field-required">*</span>
                        </label>
                        <input
                            type="number" name="sale_price_detail" id="sale_price_detail"
                            value="{{ old('sale_price_detail', $product->sale_price_detail) }}"
                            step="1" min="0"
                            class="field-input @error('sale_price_detail') is-error @enderror"
                            required
                        >
                        <span class="field-hint">FCFA</span>
                        @error('sale_price_detail')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ── Section 4 : Stock — CORRECTION: suppression des champs inexistants, stock en lecture seule --}}
            <div class="form-section">
                <div class="section-head">
                    <span class="section-num">4</span>
                    <span class="section-title">Gestion de stock</span>
                </div>
                <div class="field-grid-2">
                    {{-- Stock actuel — lecture seule --}}
                    <div class="field">
                        <label class="field-label">Stock actuel</label>
                        <div style="
                            font-family:'Playfair Display',serif;
                            font-size:1.375rem;
                            font-weight:700;
                            color:{{ $product->isLowStock() ? 'var(--red)' : 'var(--green)' }};
                            background:{{ $product->isLowStock() ? 'var(--red-lt)' : 'var(--green-lt)' }};
                            border:1px solid {{ $product->isLowStock() ? 'var(--red-md)' : 'var(--green-md)' }};
                            border-radius:var(--r);
                            padding:.5625rem .875rem;
                            line-height:1;
                            display:flex; align-items:center; gap:.375rem;
                        ">
                            {{ $product->stock_qty }}
                            <span style="font-family:'DM Mono',monospace;font-size:.575rem;letter-spacing:.06em;opacity:.65;">{{ $product->unit }}</span>
                        </div>
                        <span class="field-hint">Modifiez le stock via les transferts ou les ajustements</span>
                    </div>

                    {{-- Seuil min --}}
                    <div class="field">
                        <label for="min_stock" class="field-label">
                            Seuil min <span class="field-required">*</span>
                        </label>
                        <input
                            type="number" name="min_stock" id="min_stock"
                            value="{{ old('min_stock', $product->min_stock) }}"
                            min="0"
                            class="field-input @error('min_stock') is-error @enderror"
                            required
                        >
                        @error('min_stock')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ── Section 5 : Image & Statut ── --}}
            <div class="form-section" style="border-bottom:none;">
                <div class="section-head">
                    <span class="section-num">5</span>
                    <span class="section-title">Image &amp; Statut</span>
                </div>
                <div class="field-grid-2" style="padding-bottom:1.75rem;">
                    {{-- Image --}}
                    <div class="field">
                        <label class="field-label">Image du produit</label>
                        @if($product->image_path)
                            <div class="current-image-wrap">
                                <img src="{{ Storage::url($product->image_path) }}" class="current-image" alt="{{ $product->name }}">
                                <div class="current-image-info">
                                    <div class="current-image-label">Image actuelle</div>
                                    <div class="current-image-name">{{ basename($product->image_path) }}</div>
                                </div>
                            </div>
                        @endif
                        <label class="file-wrap" for="image">
                            <input type="file" name="image" id="image" accept="image/*" class="file-input-hidden">
                            <div class="file-icon">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="file-text-main">{{ $product->image_path ? 'Remplacer l\'image' : 'Choisir une image' }}</div>
                                <div class="file-text-sub">PNG, JPG, WEBP — max 2 Mo</div>
                            </div>
                        </label>
                        @error('image')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Statut --}}
                    <div class="field">
                        <label class="field-label">Statut</label>
                        <label class="checkbox-wrap" for="is_active">
                            <input
                                type="checkbox" name="is_active" id="is_active" value="1"
                                {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                            >
                            <span class="checkbox-label">Produit actif</span>
                        </label>
                    </div>
                </div>
            </div>

        </div>
        {{-- FIN DU FORMULAIRE PRINCIPAL --}}
    </form>

    {{-- ══ FOOTER — HORS du formulaire principal ══ --}}
    <div class="form-footer">
        
        {{-- ✅ Bouton Supprimer — Formulaire SÉPARÉ (pas imbriqué) — Admin uniquement --}}
        @if(auth()->user()->canDeleteProduct())
        <form action="{{ route('products.destroy', $product) }}" 
              method="POST" 
              onsubmit="return confirm('⚠️ Supprimer définitivement le produit \'{{ $product->name }}\' ?\n\nCette action est irréversible.')" 
              style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="ac-btn ac-btn-danger">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                Supprimer
            </button>
        </form>
        @endif
        
        {{-- ✅ Boutons Annuler / Mettre à jour --}}
        <div class="form-footer-right">
            <a href="{{ route('products.show', $product) }}" class="ac-btn ac-btn-ghost">Annuler</a>
            
            {{-- ✅ Bouton "Mettre à jour" cible EXPLICITEMENT le formulaire principal via l'attribut form="" --}}
            <button type="submit" form="product-form" class="ac-btn ac-btn-primary">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                Mettre à jour
            </button>
        </div>
        
    </div>

</div>
@endsection

{{-- ══ SCRIPTS ══ --}}
@push('scripts')
<script>
// Fonction pour avertir du changement de magasin
function checkMagasinChange() {
    const originalMagasin = {{ $product->magasin_id ?? 'null' }};
    const newMagasin = document.getElementById('magasin_id').value;
    const warning = document.getElementById('magasin-warning');
    
    if (originalMagasin && newMagasin && originalMagasin != newMagasin) {
        if (warning) warning.style.display = 'block';
    } else {
        if (warning) warning.style.display = 'none';
    }
}

// Exécuter au chargement pour initialiser l'avertissement
document.addEventListener('DOMContentLoaded', function() {
    checkMagasinChange();
});
</script>
@endpush