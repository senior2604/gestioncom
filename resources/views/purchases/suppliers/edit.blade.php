{{-- resources/views/purchases/suppliers/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Modifier ' . $fournisseur->name)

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

.db-title em { font-style: italic; color: var(--orange); }

.db-subtitle {
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    letter-spacing: .08em;
    color: var(--ink-3);
    margin-top: .375rem;
}

.db-header-right {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: .625rem;
}

.edit-badge {
    display: inline-flex;
    align-items: center;
    gap: .375rem;
    background: var(--orange-lt);
    border: 1px solid var(--orange-md);
    color: var(--orange);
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
    background: var(--orange);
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
    .db-header-right { align-items: flex-start; }
    .field-grid-2,
    .field-grid-3 { grid-template-columns: 1fr; }
    .col-span-2 { grid-column: span 1; }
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
            <span class="db-overline">// Achats — Réseau fournisseurs</span>
            <h1 class="db-title">Modifier <em>le fournisseur</em></h1>
            <span class="db-subtitle">{{ $fournisseur->name }}</span>
        </div>
        <div class="db-header-right">
            <span class="edit-badge">Édition</span>
            <a href="{{ route('fournisseurs.show', $fournisseur) }}" class="back-link">← Retour au fournisseur</a>
        </div>
    </header>

    {{-- ══ FORMULAIRE ══ --}}
    <form action="{{ route('fournisseurs.update', $fournisseur) }}" method="POST">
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
                    {{-- Nom --}}
                    <div class="field col-span-2">
                        <label for="name" class="field-label">
                            Nom du fournisseur <span class="field-required">*</span>
                        </label>
                        <input
                            type="text" name="name" id="name"
                            value="{{ old('name', $fournisseur->name) }}"
                            class="field-input @error('name') is-error @enderror"
                            required
                        >
                        @error('name') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                    {{-- Email --}}
                    <div class="field">
                        <label for="email" class="field-label">Adresse e-mail</label>
                        <input
                            type="email" name="email" id="email"
                            value="{{ old('email', $fournisseur->email) }}"
                            class="field-input @error('email') is-error @enderror"
                            placeholder="fournisseur@exemple.com"
                        >
                        @error('email') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                    {{-- Téléphone --}}
                    <div class="field">
                        <label for="phone" class="field-label">Téléphone</label>
                        <input
                            type="tel" name="phone" id="phone"
                            value="{{ old('phone', $fournisseur->phone) }}"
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
                        >{{ old('address', $fournisseur->address) }}</textarea>
                        @error('address') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                    {{-- Numéro fiscal --}}
                    <div class="field">
                        <label for="num_fiscal" class="field-label">Numéro fiscal / ICE</label>
                        <input
                            type="text" name="num_fiscal" id="num_fiscal"
                            value="{{ old('num_fiscal', $fournisseur->num_fiscal) }}"
                            class="field-input @error('num_fiscal') is-error @enderror"
                            placeholder="IF-000000"
                        >
                        @error('num_fiscal') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- ── Section 2 : Configuration achats ── --}}
            <div class="form-section">
                <div class="section-head">
                    <span class="section-num">2</span>
                    <span class="section-title">Configuration achats</span>
                </div>
                <div class="field-grid-3">
                    {{-- Catégorie --}}
                    <div class="field">
                        <label for="category" class="field-label">
                            Catégorie <span class="field-required">*</span>
                        </label>
                        <div class="field-select-wrap">
                            <select name="category" id="category" class="field-select @error('category') is-error @enderror" required>
                                <option value="">Sélectionner…</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ old('category', $fournisseur->category) === $cat ? 'selected' : '' }}>
                                        {{ ucfirst($cat) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('category') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                    {{-- Conditions de paiement --}}
                    <div class="field">
                        <label for="payment_conditions" class="field-label">Conditions de paiement</label>
                        <div class="field-select-wrap">
                            <select name="payment_conditions" id="payment_conditions" class="field-select @error('payment_conditions') is-error @enderror">
                                <option value="">Sélectionner…</option>
                                @foreach($paymentConditions as $cond)
                                    <option value="{{ $cond }}" {{ old('payment_conditions', $fournisseur->payment_conditions) === $cond ? 'selected' : '' }}>
                                        {{ $cond }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('payment_conditions') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                    {{-- Délai livraison --}}
                    <div class="field">
                        <label for="delivery_delay" class="field-label">Délai de livraison</label>
                        <input
                            type="number" name="delivery_delay" id="delivery_delay"
                            value="{{ old('delivery_delay', $fournisseur->delivery_delay) }}"
                            min="0"
                            class="field-input @error('delivery_delay') is-error @enderror"
                        >
                        <span class="field-hint">Nombre de jours</span>
                        @error('delivery_delay') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- ── Section 3 : Informations complémentaires ── --}}
            <div class="form-section" style="border-bottom:none;">
                <div class="section-head">
                    <span class="section-num">3</span>
                    <span class="section-title">Informations complémentaires</span>
                </div>
                <div style="padding-bottom:1.75rem; display:flex; flex-direction:column; gap:1.125rem;">
                    {{-- Notes --}}
                    <div class="field">
                        <label for="notes" class="field-label">Notes internes</label>
                        <textarea
                            name="notes" id="notes" rows="3"
                            class="field-textarea @error('notes') is-error @enderror"
                            placeholder="Informations utiles pour l'équipe achats…"
                        >{{ old('notes', $fournisseur->notes) }}</textarea>
                        @error('notes') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                    {{-- Statut --}}
                    <div class="field" style="max-width:14rem;">
                        <label class="field-label">Statut</label>
                        <label class="checkbox-wrap" for="is_active">
                            <input
                                type="checkbox" name="is_active" id="is_active" value="1"
                                {{ old('is_active', $fournisseur->is_active) ? 'checked' : '' }}
                            >
                            <span class="checkbox-label">Fournisseur actif</span>
                        </label>
                    </div>
                </div>
            </div>

            {{-- ── Footer ── --}}
            <div class="form-footer">
                <form action="{{ route('fournisseurs.destroy', $fournisseur) }}" method="POST" onsubmit="return confirm('Supprimer définitivement ce fournisseur ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="ac-btn ac-btn-danger">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Supprimer
                    </button>
                </form>
                <div class="form-footer-right">
                    <a href="{{ route('fournisseurs.show', $fournisseur) }}" class="ac-btn ac-btn-ghost">Annuler</a>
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
@endsection