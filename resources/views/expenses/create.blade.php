{{-- resources/views/expenses/create.blade.php — DESIGN SYSTEM COMPATIBLE --}}
@extends('layouts.app')

@section('title', 'Nouvelle Dépense')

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

/* ══ ALERT URGENT ══ */
.urgent-notice {
    background: var(--red-lt);
    border: 1px solid var(--red-md);
    border-left: 4px solid var(--red);
    border-radius: var(--r);
    padding: .875rem 1rem;
    margin-bottom: 1.125rem;
    display: none;
}
.urgent-notice.active { display: block; }
.urgent-notice-title {
    font-weight: 600;
    color: var(--red);
    font-size: .85rem;
    margin-bottom: .25rem;
}
.urgent-notice-text {
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    color: var(--ink-3);
    line-height: 1.5;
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
    .field-grid-3 { grid-template-columns: 1fr; }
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
            <span class="db-overline">// Dépenses</span>
            <h1 class="db-title">Nouvelle <em>Dépense</em></h1>
        </div>
        <a href="{{ route('expenses.index') }}" class="back-link">← Retour à la liste</a>
    </header>

    {{-- ══ FORMULAIRE ══ --}}
    <form action="{{ route('expenses.store') }}" method="POST">
        @csrf
        <div class="form-card">

            {{-- ── Section 1 : Informations de base ── --}}
            <div class="form-section">
                <div class="section-head">
                    <span class="section-num">1</span>
                    <span class="section-title">Informations de base</span>
                </div>
                <div class="field-grid-2">
                    {{-- Catégorie --}}
                    <div class="field col-span-2">
                        <label for="expense_category_id" class="field-label">
                            Catégorie <span class="field-required">*</span>
                        </label>
                        <div class="field-select-wrap">
                            <select name="expense_category_id" id="expense_category_id" class="field-select @error('expense_category_id') is-error @enderror" required>
                                <option value="">Sélectionner une catégorie</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('expense_category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('expense_category_id')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Montant --}}
                    <div class="field">
                        <label for="amount" class="field-label">
                            Montant (FCFA) <span class="field-required">*</span>
                        </label>
                        <input
                            type="number" name="amount" id="amount"
                            value="{{ old('amount') }}" step="1" min="1"
                            class="field-input @error('amount') is-error @enderror"
                            placeholder="Ex: 15000"
                            required
                        >
                        @error('amount')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Date --}}
                    <div class="field">
                        <label for="expense_date" class="field-label">
                            Date <span class="field-required">*</span>
                        </label>
                        <input
                            type="date" name="expense_date" id="expense_date"
                            value="{{ old('expense_date', date('Y-m-d')) }}"
                            class="field-input @error('expense_date') is-error @enderror"
                            required
                        >
                        @error('expense_date')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="field col-span-2">
                        <label for="description" class="field-label">
                            Description <span class="field-required">*</span>
                        </label>
                        <input
                            type="text" name="description" id="description"
                            value="{{ old('description') }}" maxlength="255"
                            class="field-input @error('description') is-error @enderror"
                            placeholder="Ex: Achat fournitures bureau"
                            required
                        >
                        @error('description')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ── Section 2 : Priorité & Paiement ── --}}
            <div class="form-section">
                <div class="section-head">
                    <span class="section-num">2</span>
                    <span class="section-title">Priorité &amp; Paiement</span>
                </div>
                <div class="field-grid-2">
                    {{-- Priorité (toggle) --}}
                    <div class="field">
                        <label class="field-label">Priorité</label>
                        <label class="checkbox-wrap" for="priority-toggle">
                            <input type="checkbox" name="priority_toggle" id="priority-toggle" value="urgent" {{ old('priority') === 'urgent' ? 'checked' : '' }}>
                            <span class="checkbox-label">🔴 Dépense urgente (déduction immédiate de la caisse)</span>
                        </label>
                        <span class="field-hint" style="margin-top:.25rem;">Les dépenses urgentes sont déduites immédiatement de votre solde et nécessitent une validation a posteriori.</span>
                    </div>

                    {{-- Champ caché pour priority --}}
                    <input type="hidden" name="priority" id="priority" value="{{ old('priority', 'normal') }}">

                    {{-- Motif urgence (affiché si urgent) --}}
                    <div class="field col-span-2" id="urgency-reason-field" style="display: {{ old('priority') === 'urgent' ? 'block' : 'none' }};">
                        <label for="urgency_reason" class="field-label">
                            Motif de l'urgence <span class="field-required">*</span>
                        </label>
                        <div class="field-select-wrap">
                            <select name="urgency_reason" id="urgency_reason" class="field-select @error('urgency_reason') is-error @enderror">
                                <option value="">Sélectionner un motif</option>
                                <option value="Panne équipement" {{ old('urgency_reason') === 'Panne équipement' ? 'selected' : '' }}>Panne équipement critique</option>
                                <option value="Urgence sécurité" {{ old('urgency_reason') === 'Urgence sécurité' ? 'selected' : '' }}>Urgence sécurité/santé</option>
                                <option value="Transport imprévu" {{ old('urgency_reason') === 'Transport imprévu' ? 'selected' : '' }}>Transport imprévu</option>
                                <option value="Autre" {{ old('urgency_reason') === 'Autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                        </div>
                        @error('urgency_reason')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Méthode de paiement --}}
                    <div class="field">
                        <label for="payment_method" class="field-label">
                            Mode de paiement <span class="field-required">*</span>
                        </label>
                        <div class="field-select-wrap">
                            <select name="payment_method" id="payment_method" class="field-select @error('payment_method') is-error @enderror" required>
                                <option value="cash" {{ old('payment_method', 'cash') === 'cash' ? 'selected' : '' }}>Espèces (Caisse)</option>
                                <option value="mobile_money" {{ old('payment_method') === 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                                <option value="card" {{ old('payment_method') === 'card' ? 'selected' : '' }}>Carte bancaire</option>
                                <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>Virement</option>
                            </select>
                        </div>
                        @error('payment_method')
                            <span class="field-error">⚠ {{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Notice plafonds urgents --}}
                <div class="urgent-notice" id="urgent-notice">
                    <div class="urgent-notice-title">⚠️ Plafonds dépenses urgentes</div>
                    <div class="urgent-notice-text">
                        • Max par dépense : {{ number_format($settings->urgent_max_amount ?? 25000, 0, ',', ' ') }} FCFA<br>
                        • Max par jour : {{ $settings->urgent_max_per_day ?? 2 }} dépenses / {{ number_format($settings->urgent_total_max_per_day ?? 50000, 0, ',', ' ') }} FCFA
                    </div>
                </div>
            </div>

            {{-- ── Footer ── --}}
            <div class="form-footer">
                <a href="{{ route('expenses.index') }}" class="ac-btn ac-btn-ghost">Annuler</a>
                <button type="submit" class="ac-btn ac-btn-primary">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Enregistrer la dépense
                </button>
            </div>

        </div>
    </form>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('priority-toggle');
    const hidden = document.getElementById('priority');
    const reasonField = document.getElementById('urgency-reason-field');
    const reasonSelect = document.getElementById('urgency_reason');
    const notice = document.getElementById('urgent-notice');

    function updateUrgentState() {
        const isUrgent = toggle.checked;
        hidden.value = isUrgent ? 'urgent' : 'normal';
        reasonField.style.display = isUrgent ? 'block' : 'none';
        notice.classList.toggle('active', isUrgent);
        reasonSelect.required = isUrgent;
    }

    toggle.addEventListener('change', updateUrgentState);
    updateUrgentState(); // Init
});
</script>
@endpush

@endsection