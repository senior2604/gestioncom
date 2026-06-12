{{-- resources/views/categories/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Modifier la Catégorie')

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
    --teal:        #0f766e;
    --teal-lt:     #f0fdfa;
    --teal-md:     #99f6e4;
    --amber:       #b05c00;
    --amber-lt:    #fdf4e7;
    --amber-md:    #f2c98a;
    --green:       #1a7a4a;
    --green-lt:    #eaf5ef;
    --green-md:    #a8d9bc;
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

.db { max-width: 600px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }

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
    display: flex; align-items: center; gap: .5rem;
}

.db-badge-edit {
    font-family: 'DM Mono', monospace;
    font-size: .55rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--amber);
    background: var(--amber-lt);
    border: 1px solid var(--amber-md);
    border-radius: 100px;
    padding: .1rem .5rem;
}

.db-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.75rem, 3.5vw, 2.75rem);
    font-weight: 800;
    letter-spacing: -.02em;
    line-height: 1;
    color: var(--ink);
}

.db-title em { font-style: italic; color: var(--teal); }
.db-subtitle { font-family: 'DM Mono', monospace; font-size: .625rem; color: var(--ink-4); letter-spacing: .08em; margin-top: .25rem; }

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
}

.field-input:focus,
.field-textarea:focus {
    border-color: var(--amber);
    box-shadow: 0 0 0 3px rgba(176,92,0,.08);
    background: var(--white);
}

.field-input.is-error { border-color: var(--red); background: var(--red-lt); }

.field-input-code {
    font-family: 'DM Mono', monospace;
    font-size: .8rem;
    letter-spacing: .08em;
    text-transform: uppercase;
}

.field-hint  { font-family: 'DM Mono', monospace; font-size: .575rem; color: var(--ink-4); letter-spacing: .06em; }
.field-error { font-family: 'DM Mono', monospace; font-size: .6rem; color: var(--red); letter-spacing: .04em; }
.field-textarea { resize: vertical; min-height: 5rem; }

/* ══ COULEUR ══ */
.color-row {
    display: flex;
    align-items: center;
    gap: .875rem;
}

.color-picker-wrap {
    position: relative;
    width: 2.75rem; height: 2.75rem;
    border-radius: var(--r);
    overflow: hidden;
    border: 2px solid var(--border);
    flex-shrink: 0;
    cursor: pointer;
    transition: border-color .15s;
}

.color-picker-wrap:hover { border-color: var(--amber); }

.color-picker-wrap input[type="color"] {
    position: absolute;
    inset: -4px;
    width: calc(100% + 8px);
    height: calc(100% + 8px);
    border: none;
    padding: 0;
    cursor: pointer;
}

.color-preview {
    display: flex;
    align-items: center;
    gap: .625rem;
    padding: .5rem .875rem;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--r);
    flex: 1;
}

.color-dot {
    width: .875rem; height: .875rem;
    border-radius: 50%;
    border: 2px solid rgba(0,0,0,.08);
    flex-shrink: 0;
    transition: background .1s;
}

.color-hex  { font-family: 'DM Mono', monospace; font-size: .75rem; font-weight: 500; color: var(--ink-3); letter-spacing: .08em; }
.color-name { font-family: 'DM Mono', monospace; font-size: .625rem; color: var(--ink-4); letter-spacing: .08em; margin-left: auto; }

.color-presets {
    display: flex;
    flex-wrap: wrap;
    gap: .375rem;
    margin-top: .5rem;
}

.color-preset {
    width: 1.375rem; height: 1.375rem;
    border-radius: 50%;
    border: 2px solid rgba(0,0,0,.08);
    cursor: pointer;
    transition: transform .12s, box-shadow .12s;
    flex-shrink: 0;
}

.color-preset:hover { transform: scale(1.2); box-shadow: 0 2px 6px rgba(0,0,0,.15); }
.color-preset.is-active { border-color: var(--ink); box-shadow: 0 0 0 2px var(--ink); }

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
}

.checkbox-wrap:hover { border-color: var(--amber); background: var(--amber-lt); }
.checkbox-wrap input[type="checkbox"] { width: 1rem; height: 1rem; accent-color: var(--amber); flex-shrink: 0; cursor: pointer; }
.checkbox-label { font-size: .8125rem; font-weight: 500; color: var(--ink-2); }
.checkbox-hint { font-family: 'DM Mono', monospace; font-size: .575rem; color: var(--ink-4); letter-spacing: .06em; margin-top: .375rem; }

/* Alerte produits actifs */
.products-alert {
    display: flex;
    align-items: flex-start;
    gap: .5rem;
    padding: .625rem .875rem;
    background: var(--amber-lt);
    border: 1px solid var(--amber-md);
    border-radius: var(--r);
    margin-top: .5rem;
}

.products-alert svg { width: .875rem; height: .875rem; color: var(--amber); flex-shrink: 0; margin-top: .1rem; }
.products-alert-text { font-family: 'DM Mono', monospace; font-size: .6rem; color: var(--amber); letter-spacing: .04em; line-height: 1.5; }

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

/* ══ RESPONSIVE ══ */
@media (max-width: 560px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-header { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">
                // Stock — Taxonomie produits
                <span class="db-badge-edit">Édition</span>
            </span>
            <h1 class="db-title">Modifier <em>Catégorie</em></h1>
            <div class="db-subtitle">{{ $category->name }}</div>
        </div>
        <a href="{{ route('categories.show', $category) }}" class="back-link">← Retour</a>
    </header>

    {{-- ══ FORMULAIRE ══ --}}
    <form action="{{ route('categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-card">

            {{-- ── Section 1 : Informations de base ── --}}
            <div class="form-section">
                <div class="section-head">
                    <span class="section-num">1</span>
                    <span class="section-title">Informations de base</span>
                </div>
                <div class="fields-stack">

                    <div class="field">
                        <label for="name" class="field-label">
                            Nom <span class="field-required">*</span>
                        </label>
                        <input
                            type="text" name="name" id="name"
                            value="{{ old('name', $category->name) }}"
                            class="field-input @error('name') is-error @enderror"
                            required
                        >
                        @error('name') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="code" class="field-label">Code</label>
                        <input
                            type="text" name="code" id="code"
                            value="{{ old('code', $category->code) }}"
                            class="field-input field-input-code @error('code') is-error @enderror"
                            maxlength="50"
                            oninput="this.value = this.value.toUpperCase()"
                        >
                        <span class="field-hint">Optionnel · identifiant court unique</span>
                        @error('code') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="description" class="field-label">Description</label>
                        <textarea name="description" id="description" class="field-textarea">{{ old('description', $category->description) }}</textarea>
                        @error('description') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                </div>
            </div>

            {{-- ── Section 2 : Couleur ── --}}
            <div class="form-section">
                <div class="section-head">
                    <span class="section-num">2</span>
                    <span class="section-title">Couleur d'identification</span>
                </div>
                <div class="fields-stack">

                    <div class="field">
                        <label class="field-label">Couleur</label>
                        @php $currentColor = old('color', $category->color ?? '#0f766e'); @endphp
                        <div class="color-row">
                            <div class="color-picker-wrap" title="Ouvrir le sélecteur de couleur">
                                <input
                                    type="color" name="color" id="color"
                                    value="{{ $currentColor }}"
                                    oninput="syncColor(this.value)"
                                >
                            </div>
                            <div class="color-preview">
                                <span class="color-dot" id="color-dot" style="background:{{ $currentColor }}"></span>
                                <span class="color-hex" id="color-hex">{{ strtoupper($currentColor) }}</span>
                                <span class="color-name" id="color-name">—</span>
                            </div>
                        </div>

                        <div class="color-presets" id="color-presets">
                            @php
                                $presets = [
                                    '#0f766e' => 'teal',
                                    '#3d4eac' => 'indigo',
                                    '#1a7a4a' => 'green',
                                    '#b05c00' => 'amber',
                                    '#c0392b' => 'red',
                                    '#c2410c' => 'orange',
                                    '#6d28d9' => 'purple',
                                    '#be185d' => 'rose',
                                    '#0284c7' => 'sky',
                                    '#5b6672' => 'slate',
                                    '#141412' => 'ink',
                                    '#9a9a90' => 'muted',
                                ];
                            @endphp
                            @foreach($presets as $hex => $label)
                                <button
                                    type="button"
                                    class="color-preset {{ strtolower($currentColor) === $hex ? 'is-active' : '' }}"
                                    style="background:{{ $hex }}"
                                    data-color="{{ $hex }}"
                                    data-name="{{ $label }}"
                                    title="{{ $label }}"
                                    onclick="pickPreset(this)"
                                ></button>
                            @endforeach
                        </div>

                        <span class="field-hint">Utilisée pour identifier visuellement la catégorie dans les listes</span>
                        @error('color') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                </div>
            </div>

            {{-- ── Section 3 : Statut ── --}}
            <div class="form-section" style="border-bottom:none;">
                <div class="section-head">
                    <span class="section-num">3</span>
                    <span class="section-title">Statut</span>
                </div>
                <div style="padding-bottom:1.75rem;">
                    <div class="field">
                        <label class="field-label">Activation</label>
                        <label class="checkbox-wrap" for="is_active">
                            <input
                                type="checkbox" name="is_active" id="is_active" value="1"
                                {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                            >
                            <span class="checkbox-label">Catégorie active</span>
                        </label>

                        @if(!$category->is_active && ($category->products_count ?? 0) > 0)
                        <div class="products-alert">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span class="products-alert-text">
                                Cette catégorie contient {{ $category->products_count }} produit(s).
                                La désactiver les rendra invisibles dans les sélections.
                            </span>
                        </div>
                        @else
                        <span class="checkbox-hint">Une catégorie inactive n'apparaît pas dans les listes de sélection pour les produits</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- ── Footer ── --}}
            <div class="form-footer">
                <a href="{{ route('categories.show', $category) }}" class="ac-btn ac-btn-ghost">Annuler</a>
                <button type="submit" class="ac-btn ac-btn-primary">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Mettre à jour
                </button>
            </div>

        </div>
    </form>
</div>

@push('scripts')
<script>
const colorNames = {
    '#0f766e': 'teal',
    '#3d4eac': 'indigo',
    '#1a7a4a': 'green',
    '#b05c00': 'amber',
    '#c0392b': 'red',
    '#c2410c': 'orange',
    '#6d28d9': 'purple',
    '#be185d': 'rose',
    '#0284c7': 'sky',
    '#5b6672': 'slate',
    '#141412': 'ink',
    '#9a9a90': 'muted',
};

function syncColor(hex) {
    hex = hex.toLowerCase();
    document.getElementById('color-dot').style.background = hex;
    document.getElementById('color-hex').textContent = hex.toUpperCase();
    document.getElementById('color-name').textContent = colorNames[hex] ?? 'custom';
    document.getElementById('color').value = hex;

    document.querySelectorAll('.color-preset').forEach(btn => {
        btn.classList.toggle('is-active', btn.dataset.color === hex);
    });
}

function pickPreset(btn) {
    document.getElementById('color').value = btn.dataset.color;
    syncColor(btn.dataset.color);
    document.getElementById('color-name').textContent = btn.dataset.name;
}

document.addEventListener('DOMContentLoaded', () => {
    syncColor(document.getElementById('color').value);
});
</script>
@endpush
@endsection