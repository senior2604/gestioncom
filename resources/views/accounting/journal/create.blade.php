{{-- resources/views/accounting/journal/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Nouvelle Écriture Comptable')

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
    --shadow-lg:   0 12px 40px rgba(0,0,0,.1), 0 2px 8px rgba(0,0,0,.05);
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
    background: var(--indigo);
    width: 1.375rem; height: 1.375rem;
    border-radius: 4px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}

.section-title { font-size: .875rem; font-weight: 700; color: var(--ink); letter-spacing: -.01em; }

/* ══ GRIDS ══ */
.field-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.125rem; padding-bottom: 1.75rem; }
.field-grid-4 { display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 1.125rem; padding-bottom: 1.75rem; }
.col-span-2 { grid-column: span 2; }
.col-span-3 { grid-column: span 3; }
.col-span-4 { grid-column: span 4; }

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

/* ══ LIGNE COMPTABLE ══ */
.line-row {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr auto;
    gap: 1rem;
    align-items: end;
    padding: 1rem;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--r);
    margin-bottom: .75rem;
}

.line-row .field-input,
.line-row .field-select {
    padding: .4rem .75rem;
    font-size: .8rem;
}

.line-delete-btn {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    font-weight: 500;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: var(--red);
    background: transparent;
    border: 1px solid var(--red-md);
    padding: .4rem .75rem;
    border-radius: var(--r);
    cursor: pointer;
    transition: background .15s, color .15s;
    height: fit-content;
    align-self: center;
}

.line-delete-btn:hover {
    background: var(--red-lt);
    color: var(--red);
}

.add-line-btn {
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--indigo);
    background: var(--indigo-lt);
    border: 1px solid var(--indigo-md);
    padding: .5rem 1rem;
    border-radius: var(--r);
    cursor: pointer;
    transition: background .15s, transform .15s;
    display: inline-flex;
    align-items: center;
    gap: .375rem;
}

.add-line-btn:hover {
    background: var(--indigo);
    color: var(--white);
    transform: translateY(-1px);
}

.add-line-btn svg { width: .875rem; height: .875rem; }

/* ══ TOTAUX ══ */
.totals-card {
    background: var(--bg-subtle);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 1.25rem 1.5rem;
    margin: 1.5rem 0;
}

.totals-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 1rem;
}

.total-item {
    display: flex;
    flex-direction: column;
    gap: .25rem;
}

.total-label {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-3);
}

.total-value {
    font-family: 'Playfair Display', serif;
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--ink);
}

.total-value.balance-ok { color: var(--green); }
.total-value.balance-error { color: var(--red); }

.total-unit {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    color: var(--ink-4);
    letter-spacing: .05em;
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
.ac-btn-primary { background: var(--ink); color: var(--white); }
.ac-btn-primary:disabled {
    opacity: .5;
    cursor: not-allowed;
    transform: none !important;
    box-shadow: none !important;
}

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}

.db-header    { animation: fadeUp .4s ease both; }
.form-card    { animation: fadeUp .4s .08s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 900px) {
    .field-grid-3,
    .field-grid-4 { grid-template-columns: 1fr 1fr; }
    .line-row { grid-template-columns: 1fr 1fr; }
    .line-row .field:nth-child(4) { grid-column: span 2; }
    .totals-grid { grid-template-columns: 1fr; }
}

@media (max-width: 600px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-title { font-size: 1.75rem; }
    .db-header { grid-template-columns: 1fr; }
    .field-grid-3,
    .field-grid-4 { grid-template-columns: 1fr; }
    .line-row { grid-template-columns: 1fr; }
    .line-row .field { grid-column: span 1; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Comptabilité — Saisie manuelle</span>
            <h1 class="db-title">Nouvelle <em>Écriture</em></h1>
        </div>
        <a href="{{ route('accounting.journal.index') }}" class="back-link">← Retour au journal</a>
    </header>

    {{-- ══ FORMULAIRE ══ --}}
    <form action="{{ route('accounting.journal.store') }}" method="POST" enctype="multipart/form-data" 
          class="form-card" id="journalForm">
        @csrf
        
        <div class="p-6 space-y-6">
            
            {{-- ── Section 1 : Informations Générales ── --}}
            <div class="form-section">
                <div class="section-head">
                    <span class="section-num">1</span>
                    <span class="section-title">Informations Générales</span>
                </div>
                
                <div class="field-grid-3">
                    {{-- Date --}}
                    <div class="field">
                        <label for="date" class="field-label">
                            Date <span class="field-required">*</span>
                        </label>
                        <input type="date" name="date" id="date" value="{{ old('date', today()->format('Y-m-d')) }}" 
                               class="field-input @error('date') is-error @enderror"
                               required>
                        @error('date') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                    {{-- Magasin --}}
                    <div class="field">
                        <label for="magasin_id" class="field-label">Magasin</label>
                        <div class="field-select-wrap">
                            <select name="magasin_id" id="magasin_id" 
                                    class="field-select @error('magasin_id') is-error @enderror">
                                <option value="">Siège / Global</option>
                                @foreach($magasins as $magasin)
                                    <option value="{{ $magasin->id }}" {{ old('magasin_id') == $magasin->id ? 'selected' : '' }}>
                                        {{ $magasin->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('magasin_id') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>

                    {{-- Pièce jointe --}}
                    <div class="field">
                        <label for="piece_jointe" class="field-label">Pièce Jointe</label>
                        <input type="file" name="piece_jointe" id="piece_jointe" accept=".pdf,.jpg,.png"
                               class="field-input @error('piece_jointe') is-error @enderror">
                        <span class="field-hint">PDF, JPG, PNG (max 5Mo)</span>
                        @error('piece_jointe') <span class="field-error">⚠ {{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Libellé --}}
                <div class="field" style="padding-bottom: 1.75rem;">
                    <label for="libelle" class="field-label">
                        Libellé <span class="field-required">*</span>
                    </label>
                    <input type="text" name="libelle" id="libelle" value="{{ old('libelle') }}" 
                           class="field-input @error('libelle') is-error @enderror"
                           placeholder="Ex: Facture F001, Paiement client, Régularisation stock..."
                           required>
                    @error('libelle') <span class="field-error">⚠ {{ $message }}</span> @enderror
                </div>
            </div>

            {{-- ── Section 2 : Lignes Comptables ── --}}
            <div class="form-section">
                <div class="section-head">
                    <span class="section-num">2</span>
                    <span class="section-title">Lignes Comptables</span>
                </div>
                
                <div id="lines-container" class="space-y-3">
                    @if(old('lines'))
                        @foreach(old('lines') as $index => $line)
                            @include('accounting.journal._line', ['index' => $index, 'line' => $line])
                        @endforeach
                    @else
                        @include('accounting.journal._line', ['index' => 0, 'line' => null])
                        @include('accounting.journal._line', ['index' => 1, 'line' => null])
                    @endif
                </div>

                <button type="button" onclick="addLine()" class="add-line-btn">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Ajouter une ligne
                </button>

                @error('lines')
                    <p class="field-error" style="margin-top: .75rem;">⚠ {{ $message }}</p>
                @enderror
            </div>

            {{-- ── Section 3 : Totaux ── --}}
            <div class="totals-card">
                <div class="totals-grid">
                    <div class="total-item">
                        <span class="total-label">Total Débit</span>
                        <span class="total-value" id="total-debit">0,00 <span class="total-unit">FCFA</span></span>
                    </div>
                    <div class="total-item">
                        <span class="total-label">Total Crédit</span>
                        <span class="total-value" id="total-credit">0,00 <span class="total-unit">FCFA</span></span>
                    </div>
                    <div class="total-item">
                        <span class="total-label">Écart</span>
                        <span class="total-value balance-error" id="total-balance">0,00 <span class="total-unit">FCFA</span></span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Footer ── --}}
        <div class="form-footer">
            <a href="{{ route('accounting.journal.index') }}" class="ac-btn ac-btn-ghost">Annuler</a>
            <button type="submit" id="submit-btn" disabled class="ac-btn ac-btn-primary">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                Enregistrer l'écriture
            </button>
        </div>
    </form>

</div>
@endsection

@push('scripts')
<script>
let lineIndex = {{ old('lines') ? count(old('lines')) : 2 }};

function addLine() {
    const container = document.getElementById('lines-container');
    
    // Comptes disponibles (injectés depuis Blade)
    const accountOptions = `{!! 
        collect($accounts)->flatMap(function($typeAccounts, $type) {
            return $typeAccounts->map(function($account) use ($type) {
                return '<option value="'.$account->id.'">'.$account->code.' - '.addslashes($account->name).'</option>';
            });
        })->implode('') 
    !!}`;
    
    const template = `
        <div class="line-row">
            <div class="field">
                <label class="field-label">Compte *</label>
                <div class="field-select-wrap">
                    <select name="lines[${lineIndex}][account_id]" class="field-select" required>
                        <option value="">Sélectionner un compte</option>
                        ${accountOptions}
                    </select>
                </div>
            </div>
            <div class="field">
                <label class="field-label">Débit</label>
                <input type="number" name="lines[${lineIndex}][debit]" step="0.01" min="0" value="0" 
                       class="debit-input field-input"
                       oninput="calculateTotals()">
            </div>
            <div class="field">
                <label class="field-label">Crédit</label>
                <input type="number" name="lines[${lineIndex}][credit]" step="0.01" min="0" value="0" 
                       class="credit-input field-input"
                       oninput="calculateTotals()">
            </div>
            <button type="button" onclick="removeLine(this)" class="line-delete-btn">
                Supprimer
            </button>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', template);
    lineIndex++;
    calculateTotals();
}

function removeLine(button) {
    // Ne pas supprimer si c'est la dernière ligne (minimum 2 lignes requises)
    const rows = document.querySelectorAll('.line-row');
    if (rows.length > 2) {
        button.closest('.line-row').remove();
        calculateTotals();
    } else {
        alert('Une écriture comptable doit avoir au moins 2 lignes (partie double).');
    }
}

function calculateTotals() {
    let totalDebit = 0, totalCredit = 0;
    
    document.querySelectorAll('.debit-input').forEach(input => {
        totalDebit += parseFloat(input.value) || 0;
    });
    
    document.querySelectorAll('.credit-input').forEach(input => {
        totalCredit += parseFloat(input.value) || 0;
    });
    
    const balance = Math.abs(totalDebit - totalCredit);
    
    // Formatage avec séparateur de milliers et virgule décimale
    const format = (num) => num.toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
    
    document.getElementById('total-debit').innerHTML = format(totalDebit) + ' <span class="total-unit">FCFA</span>';
    document.getElementById('total-credit').innerHTML = format(totalCredit) + ' <span class="total-unit">FCFA</span>';
    
    const balanceEl = document.getElementById('total-balance');
    balanceEl.innerHTML = format(balance) + ' <span class="total-unit">FCFA</span>';
    
    // Couleur selon l'équilibre
    if (balance < 0.01 && totalDebit > 0) {
        balanceEl.className = 'total-value balance-ok';
        document.getElementById('submit-btn').disabled = false;
    } else {
        balanceEl.className = 'total-value balance-error';
        document.getElementById('submit-btn').disabled = true;
    }
}

// Calcul initial au chargement
document.addEventListener('DOMContentLoaded', function() {
    calculateTotals();
});
</script>
@endpush