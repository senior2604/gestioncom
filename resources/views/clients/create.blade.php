{{-- resources/views/clients/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Nouveau Client')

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
    --purple:      #6d28d9;
    --purple-lt:   #f3f0ff;
    --purple-md:   #c4b5fd;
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
.col-span-3   { grid-column: span 3; }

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
    height: 100%;
}

.checkbox-wrap:hover { border-color: var(--indigo); background: var(--indigo-lt); }
.checkbox-wrap input[type="checkbox"] { width: 1rem; height: 1rem; accent-color: var(--indigo); flex-shrink: 0; cursor: pointer; }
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
    .db-header { grid-template-columns: 1fr; }
    .field-grid-2,
    .field-grid-3 { grid-template-columns: 1fr; }
    .col-span-2, .col-span-3 { grid-column: span 1; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// CRM — Base clients</span>
            <h1 class="db-title">Nouveau <em>Client</em></h1>
        </div>
        <a href="{{ route('clients.index') }}" class="back-link">← Retour à la liste</a>
    </header>

    {{-- ══ FORMULAIRE ══ --}}
    <form action="{{ route('clients.store') }}" method="POST">
        @csrf
        <div class="form-card">

            {{-- ── Section 1 : Identité ── --}}
            <div class="form-section">
                <div class="section-head">
                    <span class="section-num">1</span>
                    <span class="section-title">Identité</span>
                </div>
                <div class="field-grid-2">
                    {{-- Nom --}}
                    <div class="field col-span-2">
                        <label for="name" class="field-label">
                            Nom / Raison sociale <span class="field-required">*</span>
                        </label>
                        <input
                            type="text" name="name" id="name"
                            value="{{ old('name') }}"
                            class="field-input @error('name') is-error @enderror"
                            placeholder="Ex. Société ABC ou Jean Dupont"
                            required
                        >
                        @error('name') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                    {{-- Numéro fiscal --}}
                    <div class="field">
                        <label for="num_fiscal" class="field-label">Numéro fiscal</label>
                        <input
                            type="text" name="num_fiscal" id="num_fiscal"
                            value="{{ old('num_fiscal') }}"
                            class="field-input @error('num_fiscal') is-error @enderror"
                            placeholder="IF-000000"
                        >
                        @error('num_fiscal') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                    {{-- Catégorie --}}
                    <div class="field">
                        <label for="category" class="field-label">
                            Catégorie <span class="field-required">*</span>
                        </label>
                        <div class="field-select-wrap">
                            <select name="category" id="category" class="field-select @error('category') is-error @enderror" required>
                                <option value="">Sélectionner…</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>
                                        {{ ucfirst($cat) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('category') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- ── Section 2 : Coordonnées ── --}}
            <div class="form-section">
                <div class="section-head">
                    <span class="section-num">2</span>
                    <span class="section-title">Coordonnées</span>
                </div>
                <div class="field-grid-2">
                    {{-- Email --}}
                    <div class="field">
                        <label for="email" class="field-label">Adresse e-mail</label>
                        <input
                            type="email" name="email" id="email"
                            value="{{ old('email') }}"
                            class="field-input @error('email') is-error @enderror"
                            placeholder="contact@exemple.com"
                        >
                        @error('email') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                    {{-- Téléphone --}}
                    <div class="field">
                        <label for="phone" class="field-label">Téléphone</label>
                        <input
                            type="text" name="phone" id="phone"
                            value="{{ old('phone') }}"
                            class="field-input @error('phone') is-error @enderror"
                            placeholder="+228 90 000 000"
                        >
                        @error('phone') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                    {{-- Adresse --}}
                    <div class="field col-span-2">
                        <label for="address" class="field-label">Adresse</label>
                        <textarea
                            name="address" id="address" rows="2"
                            class="field-textarea @error('address') is-error @enderror"
                            placeholder="Rue, quartier, ville…"
                        >{{ old('address') }}</textarea>
                        @error('address') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- ── Section 3 : Conditions commerciales ── --}}
            <div class="form-section">
                <div class="section-head">
                    <span class="section-num">3</span>
                    <span class="section-title">Conditions commerciales</span>
                </div>
                <div class="field-grid-3">
                    {{-- Mode de paiement --}}
                    <div class="field">
                        <label for="payment_mode" class="field-label">
                            Mode de paiement <span class="field-required">*</span>
                        </label>
                        <div class="field-select-wrap">
                            <select name="payment_mode" id="payment_mode" class="field-select @error('payment_mode') is-error @enderror" required>
                                <option value="">Sélectionner…</option>
                                @foreach($paymentModes as $mode)
                                    <option value="{{ $mode }}" {{ old('payment_mode') == $mode ? 'selected' : '' }}>
                                        {{ ucfirst($mode) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('payment_mode') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                    {{-- Limite de crédit --}}
                    <div class="field">
                        <label for="credit_limit" class="field-label">Limite de crédit</label>
                        <input
                            type="number" name="credit_limit" id="credit_limit"
                            value="{{ old('credit_limit', 0) }}"
                            min="0" step="1"
                            class="field-input @error('credit_limit') is-error @enderror"
                            placeholder="0"
                        >
                        <span class="field-hint">FCFA</span>
                        @error('credit_limit') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                    {{-- Statut --}}
                    <div class="field">
                        <label class="field-label">Statut</label>
                        <label class="checkbox-wrap" for="is_active">
                            <input
                                type="checkbox" name="is_active" id="is_active" value="1"
                                {{ old('is_active', true) ? 'checked' : '' }}
                            >
                            <span class="checkbox-label">Client actif</span>
                        </label>
                    </div>
                </div>
            </div>

            {{-- ── Section 4 : Notes ── --}}
            <div class="form-section" style="border-bottom:none;">
                <div class="section-head">
                    <span class="section-num">4</span>
                    <span class="section-title">Notes internes</span>
                </div>
                <div style="padding-bottom:1.75rem;">
                    <div class="field">
                        <label for="notes" class="field-label">Notes</label>
                        <textarea
                            name="notes" id="notes" rows="3"
                            class="field-textarea @error('notes') is-error @enderror"
                            placeholder="Informations internes, préférences, historique…"
                        >{{ old('notes') }}</textarea>
                        @error('notes') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- ── Footer ── --}}
            <div class="form-footer">
                <a href="{{ route('clients.index') }}" class="ac-btn ac-btn-ghost">Annuler</a>
                <button type="submit" class="ac-btn ac-btn-primary">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Créer le client
                </button>
            </div>

        </div>
    </form>

</div>
@endsection