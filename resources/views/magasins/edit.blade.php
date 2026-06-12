{{-- resources/views/magasins/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Modifier le Magasin')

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

/* ══ CHECKBOX ══ — CORRECTION: style cohérent avec create.blade.php */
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
    max-width: 18rem;
}

.checkbox-wrap:hover { border-color: var(--indigo); background: var(--indigo-lt); }
.checkbox-wrap input[type="checkbox"] { width: 1rem; height: 1rem; accent-color: var(--indigo); flex-shrink: 0; cursor: pointer; }
.checkbox-label { font-size: .8125rem; font-weight: 500; color: var(--ink-2); }

/* ══ TYPE READ-ONLY BADGE ══ */
.type-badge {
    display: inline-flex;
    align-items: center;
    gap: .375rem;
    padding: .375rem .75rem;
    border-radius: var(--r);
    font-family: 'DM Mono', monospace;
    font-size: .7rem;
    font-weight: 500;
    letter-spacing: .05em;
}

.type-badge-entrepot { background: var(--indigo-lt); color: var(--indigo); border: 1px solid var(--indigo-md); }
.type-badge-magasin  { background: var(--green-lt); color: var(--green); border: 1px solid var(--green-md); }
.type-badge-pdv      { background: var(--amber-lt); color: var(--amber); border: 1px solid var(--amber-md); }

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
    .field-grid-2, .field-grid-3 { grid-template-columns: 1fr; }
    .col-span-2 { grid-column: span 1; }
    .db-header { grid-template-columns: 1fr; }
    .form-footer { flex-direction: column; align-items: stretch; }
    .form-footer-right { flex-direction: column; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ — CORRECTION: titre et retour cohérents --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Administration — Magasins</span>
            <h1 class="db-title">Modifier <em>le magasin</em></h1>
            <span class="db-subtitle">{{ $magasin->name }} · {{ ucfirst($magasin->type) }}</span>
        </div>
        <a href="{{ route('magasins.show', $magasin) }}" class="back-link">← Retour au magasin</a>
    </header>

    {{-- ══ FORMULAIRE ══ — CORRECTION: champs cohérents avec le modèle et règles métier --}}
    <form action="{{ route('magasins.update', $magasin) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-card">

            {{-- ── Section 1 : Informations de base ── — CORRECTION: type en lecture seule --}}
            <div class="form-section">
                <div class="section-head">
                    <span class="section-num">1</span>
                    <span class="section-title">Informations de base</span>
                </div>
                <div class="field-grid-2">
                    {{-- Nom --}}
                    <div class="field">
                        <label for="name" class="field-label">
                            Nom du magasin <span class="field-required">*</span>
                        </label>
                        <input
                            type="text" name="name" id="name"
                            value="{{ old('name', $magasin->name) }}"
                            class="field-input @error('name') is-error @enderror"
                            required
                        >
                        @error('name')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Code — CORRECTION: majuscules auto + maxlength --}}
                    <div class="field">
                        <label for="code" class="field-label">
                            Code <span class="field-required">*</span>
                        </label>
                        <input
                            type="text" name="code" id="code"
                            value="{{ old('code', $magasin->code) }}"
                            class="field-input field-input-code @error('code') is-error @enderror"
                            required
                            placeholder="EX: MAG-001"
                            oninput="this.value = this.value.toUpperCase()"
                            maxlength="10"
                        >
                        @error('code')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                        <span class="field-hint">Code unique pour identification</span>
                    </div>

                    {{-- Type — CORRECTION: affichage lecture seule (on ne change pas le type après création) --}}
                    <div class="field">
                        <label class="field-label">
                            Type <span class="field-required">*</span>
                        </label>
                        <span class="type-badge type-badge-{{ $magasin->type }}">
                            {{ $magasin->type === 'entrepot' ? '🏭' : ($magasin->type === 'magasin' ? '🏪' : '🛒') }}
                            {{ ucfirst($magasin->type) }}
                        </span>
                        <span class="field-hint" style="margin-top: .25rem;">
                            Le type ne peut pas être modifié après la création. Créez une nouvelle structure si nécessaire.
                        </span>
                        {{-- Hidden input pour conserver la valeur --}}
                        <input type="hidden" name="type" value="{{ $magasin->type }}">
                    </div>

                    {{-- Magasin parent — CORRECTION: logique conditionnelle selon le type --}}
                    <div class="field">
                        <label for="parent_id" class="field-label">
                            Magasin parent
                            @if($magasin->type === 'pdv') <span class="field-required">*</span> @endif
                        </label>
                        <div class="field-select-wrap">
                            <select name="parent_id" id="parent_id" 
                                    class="field-select @error('parent_id') is-error @enderror"
                                    {{ $magasin->type === 'entrepot' ? 'disabled' : ($magasin->type === 'pdv' ? 'required' : '') }}
                                    onchange="validateParentField()">
                                <option value="">
                                    {{ $magasin->type === 'entrepot' ? 'Non applicable (entrepôt)' : ($magasin->type === 'pdv' ? 'Sélectionner un parent…' : 'Aucun (racine)') }}
                                </option>
                                @foreach($magasins as $parent)
                                    @if($parent->id !== $magasin->id && ($parent->type === 'entrepot' || $parent->type === 'magasin'))
                                    <option value="{{ $parent->id }}"
                                        {{ old('parent_id', $magasin->parent_id) == $parent->id ? 'selected' : '' }}>
                                        {{ $parent->name }} ({{ ucfirst($parent->type) }})
                                    </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        @error('parent_id')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                        <span class="field-hint" id="parent-hint">
                            @if($magasin->type === 'entrepot')
                                Un entrepôt est toujours à la racine de la hiérarchie.
                            @elseif($magasin->type === 'pdv')
                                Un point de vente doit être rattaché à un magasin ou entrepôt.
                            @else
                                Laisser vide pour un magasin racine, ou sélectionner un entrepôt comme parent.
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            {{-- ── Section 2 : Contact & Adresse ── --}}
            <div class="form-section">
                <div class="section-head">
                    <span class="section-num">2</span>
                    <span class="section-title">Contact &amp; Adresse</span>
                </div>
                <div class="field-grid-2">
                    {{-- Adresse --}}
                    <div class="field col-span-2">
                        <label for="address" class="field-label">Adresse</label>
                        <input
                            type="text" name="address" id="address"
                            value="{{ old('address', $magasin->address) }}"
                            class="field-input @error('address') is-error @enderror"
                            placeholder="Adresse complète du magasin"
                        >
                        @error('address')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Téléphone — CORRECTION: type="tel" pour clavier mobile --}}
                    <div class="field">
                        <label for="phone" class="field-label">Téléphone</label>
                        <input
                            type="tel" name="phone" id="phone"
                            value="{{ old('phone', $magasin->phone) }}"
                            class="field-input @error('phone') is-error @enderror"
                            placeholder="+228 XX XX XX XX"
                        >
                        @error('phone')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Email — CORRECTION: type="email" pour validation native --}}
                    <div class="field">
                        <label for="email" class="field-label">Email</label>
                        <input
                            type="email" name="email" id="email"
                            value="{{ old('email', $magasin->email) }}"
                            class="field-input @error('email') is-error @enderror"
                            placeholder="contact@magasin.com"
                        >
                        @error('email')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ── Section 3 : Statut — CORRECTION: checkbox avec style cohérent --}}
            <div class="form-section" style="border-bottom: none;">
                <div class="section-head">
                    <span class="section-num">3</span>
                    <span class="section-title">Statut</span>
                </div>
                <div style="padding-bottom: 1.75rem;">
                    <div class="field">
                        <label class="field-label">Activation</label>
                        {{-- ✅ CORRECTION: utilise .checkbox-wrap pour style cohérent --}}
                        <label class="checkbox-wrap" for="is_active">
                            <input
                                type="checkbox" name="is_active" id="is_active" value="1"
                                {{ old('is_active', $magasin->is_active) ? 'checked' : '' }}
                            >
                            <span class="checkbox-label">Magasin actif</span>
                        </label>
                        <span class="field-hint" style="margin-top: .25rem;">
                            Un magasin inactif n'apparaîtra pas dans les listes de sélection
                        </span>
                    </div>
                </div>
            </div>

            {{-- ── Footer — CORRECTION: bouton supprimer pour admin uniquement --}}
            <div class="form-footer">
                {{-- Bouton supprimer (Admin uniquement) --}}
                @if(auth()->user()->isAdmin())
                <form action="{{ route('magasins.destroy', $magasin) }}" method="POST" 
                      onsubmit="return confirm('⚠️ Supprimer définitivement le magasin \'{{ $magasin->name }}\' ?\n\nCette action est irréversible et supprimera aussi tous les produits et historiques associés.')"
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
                
                <div class="form-footer-right">
                    <a href="{{ route('magasins.show', $magasin) }}" class="ac-btn ac-btn-ghost">Annuler</a>
                    <button type="submit" class="ac-btn ac-btn-primary">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        Mettre à jour
                    </button>
                </div>
            </div>

        </div>
    </form>
</div>

@push('scripts')
<script>
// Validation dynamique du champ parent selon le type
function validateParentField() {
    const type = '{{ $magasin->type }}'; // Type actuel (ne change pas en édition)
    const select = document.getElementById('parent_id');
    const hint = document.getElementById('parent-hint');
    
    if (type === 'entrepot') {
        select.disabled = true;
        select.value = '';
        hint.textContent = 'Un entrepôt est toujours à la racine de la hiérarchie.';
    } else if (type === 'pdv') {
        select.disabled = false;
        select.required = true;
        hint.textContent = 'Un point de vente doit être rattaché à un magasin ou entrepôt.';
    } else {
        select.disabled = false;
        select.required = false;
        hint.textContent = 'Laisser vide pour un magasin racine, ou sélectionner un entrepôt comme parent.';
    }
}

// Initialisation au chargement
document.addEventListener('DOMContentLoaded', function() {
    validateParentField();
});
</script>
@endpush
@endsection