{{-- resources/views/magasins/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Nouveau Magasin')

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
    --rose:       #be185d;
    --rose-lt:    #fdf2f8;
    --rose-md:    #f9a8d4;
    --indigo:     #3d4eac;
    --indigo-lt:  #eef0fb;
    --indigo-md:  #c5caee;
    --green:      #1a7a4a;
    --green-lt:   #eaf5ef;
    --green-md:   #a8d9bc;
    --purple:     #6d28d9;
    --purple-lt:  #f3f0ff;
    --purple-md:  #c4b5fd;
    --red:        #c0392b;
    --red-lt:     #fdf0ee;
    --red-md:     #f0b8b2;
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

/* ══ WRAPPER ══ */
.db { max-width: 720px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }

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

.db-title em { font-style: italic; color: var(--rose); }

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

/* ══ TYPE SELECTOR ══ */
.type-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: .75rem;
    padding-bottom: 1.25rem;
}

.type-card {
    position: relative;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    gap: .625rem;
    padding: 1rem;
    border: 2px solid var(--border);
    border-radius: var(--r);
    transition: border-color .15s, background .15s, transform .15s;
    user-select: none;
}

.type-card input[type="radio"] {
    position: absolute;
    opacity: 0;
    width: 0; height: 0;
}

.type-card:hover { border-color: var(--border-dark); transform: translateY(-1px); }

.type-card[data-type="entrepot"].is-selected  { border-color: var(--indigo); background: var(--indigo-lt); }
.type-card[data-type="magasin"].is-selected   { border-color: var(--rose);   background: var(--rose-lt); }
.type-card[data-type="pdv"].is-selected       { border-color: var(--purple); background: var(--purple-lt); }

.type-icon {
    width: 2.25rem; height: 2.25rem;
    border-radius: var(--r);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    border: 1px solid;
}

.type-icon svg { width: 1rem; height: 1rem; }

.ti-entrepot { background: var(--indigo-lt); color: var(--indigo); border-color: var(--indigo-md); }
.ti-magasin  { background: var(--rose-lt);   color: var(--rose);   border-color: var(--rose-md); }
.ti-pdv      { background: var(--purple-lt); color: var(--purple); border-color: var(--purple-md); }

.type-name {
    font-size: .8125rem;
    font-weight: 700;
    color: var(--ink);
    letter-spacing: -.01em;
}

.type-desc {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    letter-spacing: .08em;
    color: var(--ink-4);
}

.type-check {
    position: absolute;
    top: .625rem; right: .625rem;
    width: 1.125rem; height: 1.125rem;
    border-radius: 50%;
    background: var(--ink-4);
    display: flex; align-items: center; justify-content: center;
    opacity: 0;
    transition: opacity .15s, background .15s;
}

.type-check svg { width: .625rem; height: .625rem; color: #fff; }
.type-card.is-selected .type-check { opacity: 1; }
.type-card[data-type="entrepot"].is-selected .type-check { background: var(--indigo); }
.type-card[data-type="magasin"].is-selected  .type-check { background: var(--rose); }
.type-card[data-type="pdv"].is-selected      .type-check { background: var(--purple); }

.type-error {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    color: var(--red);
    letter-spacing: .04em;
    padding-bottom: 1rem;
}

/* Champ parent animé */
.parent-field-wrap {
    overflow: hidden;
    max-height: 0;
    opacity: 0;
    transition: max-height .3s ease, opacity .25s ease, padding .25s ease;
    padding-bottom: 0;
}

.parent-field-wrap.is-visible {
    max-height: 8rem;
    opacity: 1;
    padding-bottom: 1.75rem;
}

/* ══ CHAMPS ══ */
.fields-stack  { display: flex; flex-direction: column; gap: 1.125rem; padding-bottom: 1.75rem; }
.field-grid-2  { display: grid; grid-template-columns: 1fr 1fr; gap: 1.125rem; }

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
    border-color: var(--rose);
    box-shadow: 0 0 0 3px rgba(190,24,93,.08);
    background: var(--white);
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

.field-hint {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    color: var(--ink-4);
    letter-spacing: .06em;
}

.field-error {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    color: var(--red);
    letter-spacing: .04em;
}

.field-input-code {
    font-family: 'DM Mono', monospace;
    font-size: .8rem;
    letter-spacing: .08em;
    text-transform: uppercase;
}

.field-textarea { resize: vertical; min-height: 4.5rem; }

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
    max-width: 18rem;
}

.checkbox-wrap:hover { border-color: var(--rose); background: var(--rose-lt); }
.checkbox-wrap input[type="checkbox"] { width: 1rem; height: 1rem; accent-color: var(--rose); flex-shrink: 0; cursor: pointer; }
.checkbox-label { font-size: .8125rem; font-weight: 500; color: var(--ink-2); }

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
@media (max-width: 600px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-title { font-size: 1.75rem; }
    .db-header { grid-template-columns: 1fr; }
    .type-grid { grid-template-columns: 1fr; }
    .field-grid-2 { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ — CORRECTION: titres et retour cohérents --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Magasins — Réseau de distribution</span>
            <h1 class="db-title">Nouveau <em>Magasin</em></h1>
        </div>
        <a href="{{ route('magasins.index') }}" class="back-link">← Retour</a>
    </header>

    {{-- ══ FORMULAIRE ══ — CORRECTION: champs cohérents avec le modèle Magasin --}}
    <form action="{{ route('magasins.store') }}" method="POST">
        @csrf
        <div class="form-card">

            {{-- ── Section 1 : Type de structure ── --}}
            <div class="form-section">
                <div class="section-head">
                    <span class="section-num">1</span>
                    <span class="section-title">Type de structure</span>
                </div>

                <div class="type-grid">

                    {{-- Entrepôt --}}
                    <label class="type-card {{ old('type') === 'entrepot' ? 'is-selected' : '' }}" 
                           data-type="entrepot" 
                           onclick="selectType('entrepot')">
                        <input type="radio" name="type" value="entrepot" {{ old('type') === 'entrepot' ? 'checked' : '' }}>
                        <div class="type-check">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div class="type-icon ti-entrepot">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div>
                            <div class="type-name">Entrepôt</div>
                            <div class="type-desc">Stock principal</div>
                        </div>
                    </label>

                    {{-- Magasin --}}
                    <label class="type-card {{ old('type') === 'magasin' || !old('type') ? 'is-selected' : '' }}" 
                           data-type="magasin" 
                           onclick="selectType('magasin')">
                        <input type="radio" name="type" value="magasin" {{ old('type') === 'magasin' || !old('type') ? 'checked' : '' }}>
                        <div class="type-check">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div class="type-icon ti-magasin">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="type-name">Magasin</div>
                            <div class="type-desc">Reçoit de l'entrepôt</div>
                        </div>
                    </label>

                    {{-- Point de Vente --}}
                    <label class="type-card {{ old('type') === 'pdv' ? 'is-selected' : '' }}" 
                           data-type="pdv" 
                           onclick="selectType('pdv')">
                        <input type="radio" name="type" value="pdv" {{ old('type') === 'pdv' ? 'checked' : '' }}>
                        <div class="type-check">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div class="type-icon ti-pdv">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="type-name">Point de Vente</div>
                            <div class="type-desc">Vend uniquement</div>
                        </div>
                    </label>

                </div>

                @error('type') <div class="type-error">⚠ {{ $message }}</div> @enderror

                {{-- Magasin parent — visible seulement si PDV --}}
                <div class="parent-field-wrap {{ old('type') === 'pdv' ? 'is-visible' : '' }}" id="parent-field-wrap">
                    <div class="field">
                        <label for="parent_id" class="field-label">
                            Magasin parent <span class="field-required">*</span>
                        </label>
                        <div class="field-select-wrap">
                            <select name="parent_id" id="parent_id"
                                    class="field-select @error('parent_id') is-error @enderror"
                                    {{ old('type') === 'pdv' ? 'required' : '' }}>
                                <option value="">Sélectionner un magasin parent…</option>
                                @foreach($magasins as $mag)
                                    @if($mag->type === 'magasin' || $mag->type === 'entrepot')
                                        <option value="{{ $mag->id }}" {{ old('parent_id') == $mag->id ? 'selected' : '' }}>
                                            {{ $mag->name }} · {{ ucfirst($mag->type) }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <span class="field-hint">Un PDV doit être rattaché à un magasin ou entrepôt</span>
                        @error('parent_id') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>
                </div>

            </div>

            {{-- ── Section 2 : Identification ── --}}
            <div class="form-section">
                <div class="section-head">
                    <span class="section-num">2</span>
                    <span class="section-title">Identification</span>
                </div>
                <div class="fields-stack">
                    <div class="field-grid-2">
                        <div class="field">
                            <label for="name" class="field-label">Nom <span class="field-required">*</span></label>
                            <input type="text" name="name" id="name"
                                   value="{{ old('name') }}"
                                   class="field-input @error('name') is-error @enderror"
                                   placeholder="Ex. Entrepôt Principal"
                                   required>
                            @error('name') <span class="field-error">⚠ {{ $message }}</span> @enderror
                        </div>
                        <div class="field">
                            <label for="code" class="field-label">Code <span class="field-required">*</span></label>
                            <input type="text" name="code" id="code"
                                   value="{{ old('code') }}"
                                   class="field-input field-input-code @error('code') is-error @enderror"
                                   placeholder="ENT01"
                                   required
                                   oninput="this.value = this.value.toUpperCase()"
                                   maxlength="10">
                            @error('code') <span class="field-error">⚠ {{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="field">
                        <label for="address" class="field-label">Adresse</label>
                        <textarea name="address" id="address" class="field-textarea"
                                  placeholder="Adresse complète du magasin">{{ old('address') }}</textarea>
                        @error('address') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- ── Section 3 : Contact & Statut ── --}}
            <div class="form-section" style="border-bottom:none;">
                <div class="section-head">
                    <span class="section-num">3</span>
                    <span class="section-title">Contact & Statut</span>
                </div>
                <div class="fields-stack">
                    <div class="field-grid-2">
                        <div class="field">
                            <label for="phone" class="field-label">Téléphone</label>
                            <input type="tel" name="phone" id="phone"
                                   value="{{ old('phone') }}"
                                   class="field-input"
                                   placeholder="+228 90 00 00 00">
                        </div>
                        <div class="field">
                            <label for="email" class="field-label">E-mail</label>
                            <input type="email" name="email" id="email"
                                   value="{{ old('email') }}"
                                   class="field-input"
                                   placeholder="magasin@exemple.com">
                        </div>
                    </div>
                    <div class="field">
                        <label class="field-label">Activation</label>
                        <label class="checkbox-wrap" for="is_active">
                            <input type="checkbox" name="is_active" id="is_active" value="1"
                                   {{ old('is_active', true) ? 'checked' : '' }}>
                            <span class="checkbox-label">Structure active immédiatement</span>
                        </label>
                    </div>
                </div>
            </div>

            {{-- ── Footer ── --}}
            <div class="form-footer">
                <a href="{{ route('magasins.index') }}" class="ac-btn ac-btn-ghost">Annuler</a>
                <button type="submit" class="ac-btn ac-btn-primary">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Créer la structure
                </button>
            </div>

        </div>
    </form>
</div>

@push('scripts')
<script>
// Sélectionner un type de magasin
function selectType(type) {
    // Mettre à jour les cartes visuellement
    document.querySelectorAll('.type-card').forEach(card => {
        card.classList.toggle('is-selected', card.dataset.type === type);
    });

    // Cocher le radio button correspondant
    const radio = document.querySelector(`input[name="type"][value="${type}"]`);
    if (radio) radio.checked = true;

    // Afficher/masquer le champ parent selon le type
    const wrap   = document.getElementById('parent-field-wrap');
    const select = document.getElementById('parent_id');
    const isPdv  = type === 'pdv';

    wrap.classList.toggle('is-visible', isPdv);
    select.required = isPdv;
    
    // Réinitialiser la valeur si ce n'est plus un PDV
    if (!isPdv) {
        select.value = '';
    }
}

// Initialisation au chargement
document.addEventListener('DOMContentLoaded', function () {
    // Appliquer l'état sélectionné au chargement (pour les erreurs de validation)
    const checked = document.querySelector('input[name="type"]:checked');
    if (checked) {
        selectType(checked.value);
    }
    
    // Animation douce pour le champ parent
    const parentWrap = document.getElementById('parent-field-wrap');
    if (parentWrap) {
        parentWrap.style.transition = 'max-height 0.3s ease, opacity 0.25s ease, padding 0.25s ease';
    }
});
</script>
@endpush
@endsection