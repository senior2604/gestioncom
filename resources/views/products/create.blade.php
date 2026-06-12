{{-- resources/views/products/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Nouveau Produit')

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

.db-title em { font-style: italic; color: var(--indigo); }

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
    margin-bottom: 0;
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
    letter-spacing: 0;
}

.section-title {
    font-size: .875rem;
    font-weight: 700;
    color: var(--ink);
    letter-spacing: -.01em;
}

/* ══ GRID CHAMPS ══ */
.field-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.125rem; padding-bottom: 1.75rem; }
.field-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.125rem; padding-bottom: 1.75rem; }
.field-grid-4 { display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 1.125rem; padding-bottom: 1.75rem; }
.col-span-2 { grid-column: span 2; }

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

.field-required {
    color: var(--red);
    font-size: .7rem;
    line-height: 1;
}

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

/* Select arrow */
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
    display: flex;
    align-items: center;
    gap: .25rem;
}

.field-hint {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    color: var(--ink-4);
    letter-spacing: .06em;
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
    height: 100%;
    min-height: 2.5rem;
}

.checkbox-wrap:hover {
    border-color: var(--indigo);
    background: var(--indigo-lt);
}

.checkbox-wrap input[type="checkbox"] {
    width: 1rem; height: 1rem;
    accent-color: var(--indigo);
    flex-shrink: 0;
    cursor: pointer;
}

.checkbox-label {
    font-size: .8125rem;
    font-weight: 500;
    color: var(--ink-2);
}

/* ══ FILE INPUT ══ */
.file-wrap {
    position: relative;
    background: var(--bg);
    border: 1px dashed var(--border-dark);
    border-radius: var(--r);
    padding: 1.125rem;
    display: flex;
    align-items: center;
    gap: .875rem;
    transition: border-color .15s, background .15s;
    cursor: pointer;
}

.file-wrap:hover {
    border-color: var(--indigo);
    background: var(--indigo-lt);
}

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

.file-text { flex: 1; min-width: 0; }
.file-text-main { font-size: .8rem; font-weight: 500; color: var(--ink-2); }
.file-text-sub  { font-family: 'DM Mono', monospace; font-size: .575rem; color: var(--ink-4); letter-spacing: .05em; margin-top: .125rem; }

.file-input-hidden {
    position: absolute;
    inset: 0;
    width: 100%; height: 100%;
    opacity: 0;
    cursor: pointer;
    z-index: 1;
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
    display: inline-flex;
    align-items: center;
    gap: .375rem;
    letter-spacing: .01em;
}

.ac-btn svg { width: .875rem; height: .875rem; }
.ac-btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-md); }
.ac-btn:active { transform: translateY(0); }

.ac-btn-ghost   { background: var(--white); color: var(--ink-2); border: 1px solid var(--border); }
.ac-btn-ghost:hover { border-color: var(--border-dark); }
.ac-btn-primary { background: var(--ink); color: var(--white); }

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
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Stock — Catalogue</span>
            <h1 class="db-title">Nouveau <em>Produit</em></h1>
        </div>
        <a href="{{ route('products.index') }}" class="back-link">
            ← Retour à la liste
        </a>
    </header>

    {{-- ══ FORMULAIRE ══ — CORRECTION: champs cohérents avec le modèle Product --}}
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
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
                            value="{{ old('reference') }}"
                            class="field-input @error('reference') is-error @enderror"
                            placeholder="REF-001"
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
                            value="{{ old('barcode') }}"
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
                            value="{{ old('name') }}"
                            class="field-input @error('name') is-error @enderror"
                            placeholder="Ex. Ciment Portland 50kg"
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
                        >{{ old('description') }}</textarea>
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
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                        <div class="field-select-wrap">
                            <select name="magasin_id" id="magasin_id" class="field-select @error('magasin_id') is-error @enderror" required>
                                <option value="">Sélectionner un magasin</option>
                                @foreach($magasins as $magasin)
                                    <option value="{{ $magasin->id }}" {{ old('magasin_id') == $magasin->id || (isset($defaultMagasin) && $defaultMagasin == $magasin->id) ? 'selected' : '' }}>
                                        {{ $magasin->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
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
                            value="{{ old('unit', 'unité') }}"
                            class="field-input @error('unit') is-error @enderror"
                            placeholder="unité, kg, litre…"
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
                            value="{{ old('purchase_price') }}" step="1" min="0"
                            class="field-input @error('purchase_price') is-error @enderror"
                            placeholder="0"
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
                            value="{{ old('sale_price_gros') }}" step="1" min="0"
                            class="field-input @error('sale_price_gros') is-error @enderror"
                            placeholder="0"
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
                            value="{{ old('sale_price_detail') }}" step="1" min="0"
                            class="field-input @error('sale_price_detail') is-error @enderror"
                            placeholder="0"
                            required
                        >
                        <span class="field-hint">FCFA</span>
                        @error('sale_price_detail')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ── Section 4 : Stock — CORRECTION: suppression des champs inexistants --}}
            <div class="form-section">
                <div class="section-head">
                    <span class="section-num">4</span>
                    <span class="section-title">Gestion de stock</span>
                </div>
                <div class="field-grid-2">
                    {{-- Stock initial --}}
                    <div class="field">
                        <label for="stock_qty" class="field-label">Stock initial</label>
                        <input
                            type="number" name="stock_qty" id="stock_qty"
                            value="{{ old('stock_qty', 0) }}" min="0"
                            class="field-input @error('stock_qty') is-error @enderror"
                        >
                        @error('stock_qty')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Seuil min --}}
                    <div class="field">
                        <label for="min_stock" class="field-label">
                            Seuil min <span class="field-required">*</span>
                        </label>
                        <input
                            type="number" name="min_stock" id="min_stock"
                            value="{{ old('min_stock', 5) }}" min="0"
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
                        <label class="file-wrap" for="image">
                            <input type="file" name="image" id="image" accept="image/*" class="file-input-hidden">
                            <div class="file-icon">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div class="file-text">
                                <div class="file-text-main">Choisir une image</div>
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
                                {{ old('is_active', true) ? 'checked' : '' }}
                            >
                            <span class="checkbox-label">Produit actif</span>
                        </label>
                    </div>
                </div>
            </div>

            {{-- ── Footer ── --}}
            <div class="form-footer">
                <a href="{{ route('products.index') }}" class="ac-btn ac-btn-ghost">Annuler</a>
                <button type="submit" class="ac-btn ac-btn-primary">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Créer le produit
                </button>
            </div>

        </div>
    </form>

</div>
@endsection