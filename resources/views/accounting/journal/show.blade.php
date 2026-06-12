{{-- resources/views/accounting/journal/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Écriture #' . $entry->reference)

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

/* ══ CARD ══ */
.entry-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    margin-bottom: 1rem;
}

.entry-header {
    padding: 1.5rem 1.75rem;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 1rem;
}

.entry-meta-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 1rem 1.5rem;
}

.meta-item { display: flex; flex-direction: column; gap: .25rem; }

.meta-label {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-3);
}

.meta-value {
    font-size: .875rem;
    font-weight: 500;
    color: var(--ink);
}

.meta-value.mono { font-family: 'DM Mono', monospace; font-size: .75rem; }

/* Statut badge */
.status-badge {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    padding: .3rem .75rem;
    border-radius: 100px;
    border: 1px solid;
    display: inline-flex;
    align-items: center;
    gap: .375rem;
}

.status-badge.validated {
    color: var(--green);
    background: var(--green-lt);
    border-color: var(--green-md);
}

.status-badge.pending {
    color: var(--amber);
    background: var(--amber-lt);
    border-color: var(--amber-md);
}

/* ══ LIGNES COMPTABLES ══ */
.lines-section { padding: 1.5rem 1.75rem; }

.lines-table { width: 100%; border-collapse: collapse; }

.lines-thead th {
    padding: .625rem 1rem;
    text-align: left;
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-3);
    background: var(--bg);
    border-bottom: 1px solid var(--border);
    font-weight: 500;
}

.lines-thead th:last-child { text-align: right; }

.lines-tbody tr { border-bottom: 1px solid var(--border); }
.lines-tbody tr:last-child { border-bottom: none; }
.lines-tbody tr:hover { background: var(--bg); }

.lines-tbody td {
    padding: .875rem 1rem;
    font-size: .8125rem;
    color: var(--ink-2);
}

/* Compte */
.td-account { font-weight: 500; color: var(--ink); }
.td-code { font-family: 'DM Mono', monospace; font-size: .7rem; color: var(--ink-3); }

/* Montants */
.td-amount { font-family: 'Playfair Display', serif; font-size: .9375rem; font-weight: 600; color: var(--ink); text-align: right; }
.td-amount.debit { color: var(--green); }
.td-amount.credit { color: var(--red); }
.td-amount-unit { font-family: 'DM Mono', monospace; font-size: .575rem; color: var(--ink-4); display: block; letter-spacing: .05em; }

/* Totaux */
.lines-footer {
    padding: 1rem 1.75rem;
    background: var(--bg-subtle);
    border-top: 1px solid var(--border);
}

.totals-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 1rem;
}

.total-box {
    display: flex;
    flex-direction: column;
    gap: .25rem;
    padding: .75rem 1rem;
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r);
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
    font-size: 1.125rem;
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

/* ══ ACTIONS ══ */
.entry-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: .75rem;
    padding: 1.25rem 1.75rem;
    background: var(--bg);
    border-top: 1px solid var(--border);
    flex-wrap: wrap;
}

.ac-btn {
    font-family: 'DM Sans', sans-serif;
    font-size: .8rem;
    font-weight: 600;
    padding: .5625rem 1.125rem;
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
.ac-btn-success { background: var(--green); color: var(--white); }
.ac-btn-warning { background: var(--amber); color: var(--white); }
.ac-btn-danger  { background: var(--red); color: var(--white); }

.ac-btn:disabled {
    opacity: .5;
    cursor: not-allowed;
    transform: none !important;
    box-shadow: none !important;
}

/* ══ INFO BOX ══ */
.info-box {
    background: var(--indigo-lt);
    border: 1px solid var(--indigo-md);
    border-radius: var(--r);
    padding: 1rem 1.25rem;
    margin: 1rem 0;
    display: flex;
    align-items: center;
    gap: .75rem;
}

.info-box svg { width: 1.25rem; height: 1.25rem; color: var(--indigo); flex-shrink: 0; }
.info-box-text { font-size: .8125rem; color: var(--ink-2); line-height: 1.5; }
.info-box-text strong { color: var(--ink); font-weight: 600; }

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}

.db-header    { animation: fadeUp .4s ease both; }
.entry-card   { animation: fadeUp .4s .08s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 700px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-header { grid-template-columns: 1fr; }
    .entry-header { flex-direction: column; align-items: flex-start; }
    .totals-grid { grid-template-columns: 1fr; }
    .lines-table { display: block; overflow-x: auto; }
    .entry-actions { justify-content: center; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Comptabilité — Détail</span>
            <h1 class="db-title">Écriture <em>#{{ $entry->reference }}</em></h1>
        </div>
        <a href="{{ route('accounting.journal.index') }}" class="back-link">← Retour au journal</a>
    </header>

    {{-- ══ CARTE PRINCIPALE ══ --}}
    <div class="entry-card">

        {{-- ── En-tête de l'écriture ── --}}
        <div class="entry-header">
            <div class="entry-meta-grid">
                <div class="meta-item">
                    <span class="meta-label">Date</span>
                    <span class="meta-value mono">{{ $entry->date->format('d/m/Y') }}</span>
                </div>
                <div class="meta-item">
                    <span class="meta-label">Magasin</span>
                    <span class="meta-value">{{ $entry->magasin?->name ?? 'Siège / Global' }}</span>
                </div>
                <div class="meta-item">
                    <span class="meta-label">Créé par</span>
                    <span class="meta-value">{{ $entry->user?->name ?? '—' }}</span>
                </div>
                <div class="meta-item">
                    <span class="meta-label">Type</span>
                    <span class="meta-value mono">{{ $entry->type ?? 'Manuelle' }}</span>
                </div>
            </div>
            
            <span class="status-badge {{ $entry->is_validated ? 'validated' : 'pending' }}">
                @if($entry->is_validated)
                    <svg style="width:.75rem;height:.75rem" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Validé
                @else
                    <svg style="width:.75rem;height:.75rem" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    En attente
                @endif
            </span>
        </div>

        {{-- ── Libellé ── --}}
        <div style="padding: 1rem 1.75rem; border-bottom: 1px solid var(--border);">
            <div class="meta-label">Libellé</div>
            <div style="font-size: 1rem; font-weight: 500; color: var(--ink); margin-top: .25rem;">
                {{ $entry->libelle }}
            </div>
        </div>

        {{-- ── Message d'info si en attente ── --}}
        @if(!$entry->is_validated)
        <div class="info-box">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="info-box-text">
                Cette écriture est <strong>en attente de validation</strong>. 
                Elle n'affectera pas les soldes des comptes tant qu'elle n'est pas validée.
            </span>
        </div>
        @endif

        {{-- ── Tableau des lignes ── --}}
        <div class="lines-section">
            <table class="lines-table">
                <thead class="lines-thead">
                    <tr>
                        <th>Compte</th>
                        <th>Code</th>
                        <th style="text-align:right">Débit</th>
                        <th style="text-align:right">Crédit</th>
                    </tr>
                </thead>
                <tbody class="lines-tbody">
                    @foreach($entry->lines as $line)
                    <tr>
                        <td>
                            <div class="td-account">{{ $line->account?->name ?? '—' }}</div>
                            @if($line->description)
                                <div style="font-size:.75rem; color:var(--ink-4); margin-top:.25rem;">
                                    {{ $line->description }}
                                </div>
                            @endif
                        </td>
                        <td><span class="td-code">{{ $line->account?->code ?? '—' }}</span></td>
                        <td class="td-amount debit">
                            @if($line->debit > 0)
                                {{ number_format($line->debit, 2, ',', ' ') }}
                                <span class="td-amount-unit">FCFA</span>
                            @else
                                —
                            @endif
                        </td>
                        <td class="td-amount credit">
                            @if($line->credit > 0)
                                {{ number_format($line->credit, 2, ',', ' ') }}
                                <span class="td-amount-unit">FCFA</span>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- ── Totaux ── --}}
        <div class="lines-footer">
            <div class="totals-grid">
                <div class="total-box">
                    <span class="total-label">Total Débit</span>
                    <span class="total-value">
                        {{ number_format($entry->total_debit, 2, ',', ' ') }}
                        <span class="total-unit">FCFA</span>
                    </span>
                </div>
                <div class="total-box">
                    <span class="total-label">Total Crédit</span>
                    <span class="total-value">
                        {{ number_format($entry->total_credit, 2, ',', ' ') }}
                        <span class="total-unit">FCFA</span>
                    </span>
                </div>
                <div class="total-box">
                    <span class="total-label">Écart</span>
                    @php $balance = abs($entry->total_debit - $entry->total_credit); @endphp
                    <span class="total-value {{ $balance < 0.01 ? 'balance-ok' : 'balance-error' }}">
                        {{ number_format($balance, 2, ',', ' ') }}
                        <span class="total-unit">FCFA</span>
                    </span>
                </div>
            </div>
        </div>

        {{-- ── Actions ── --}}
        <div class="entry-actions">
            <a href="{{ route('accounting.journal.index') }}" class="ac-btn ac-btn-ghost">
                Retour
            </a>
            
            @if($entry->piece_jointe_path)
            <a href="{{ asset('storage/' . $entry->piece_jointe_path) }}" target="_blank" class="ac-btn ac-btn-ghost">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                </svg>
                Pièce jointe
            </a>
            @endif
            
            @if($entry->is_validated)
                {{-- Écriture validée : actions en lecture --}}
                <a href="{{ route('accounting.reports.export.pdf', ['type' => 'journal', 'entry' => $entry->id]) }}" class="ac-btn ac-btn-ghost">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                    </svg>
                    Export PDF
                </a>
            @else
                {{-- Écriture en attente : actions d'édition/validation --}}
                @if(auth()->user()->can('update', $entry))
                <a href="{{ route('accounting.journal.edit', $entry) }}" class="ac-btn ac-btn-ghost">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Éditer
                </a>
                @endif
                
                @if(auth()->user()->can('validate', $entry))
                <form action="{{ route('accounting.journal.validate', $entry) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="ac-btn ac-btn-success" onclick="return confirm('Valider cette écriture comptable ? Cette action est irréversible.')">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        Valider l'écriture
                    </button>
                </form>
                @endif
                
                @can('delete', $entry)
                <form action="{{ route('accounting.journal.destroy', $entry) }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer définitivement cette écriture ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="ac-btn ac-btn-danger">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Supprimer
                    </button>
                </form>
                @endcan
            @endif
        </div>

    </div>

    {{-- ══ INFO SUPPLÉMENTAIRES (optionnel) ══ --}}
    @if($entry->related_sale_id || $entry->related_purchase_id)
    <div class="entry-card" style="margin-top:1rem;">
        <div style="padding:1.25rem 1.75rem;">
            <div class="meta-label" style="margin-bottom:.75rem;">Lien vers</div>
            @if($entry->related_sale_id)
                <div style="margin-bottom:.5rem;">
                    <a href="{{ route('sales.show', $entry->related_sale_id) }}" class="back-link" style="font-size:.8125rem;">
                        <svg style="width:.75rem;height:.75rem" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                        Vente #{{ $entry->relatedSale?->reference ?? $entry->related_sale_id }}
                    </a>
                </div>
            @endif
            @if($entry->related_purchase_id)
                <div>
                    <a href="{{ route('purchases.orders.show', $entry->related_purchase_id) }}" class="back-link" style="font-size:.8125rem;">
                        <svg style="width:.75rem;height:.75rem" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                        Bon de commande #{{ $entry->relatedPurchase?->reference ?? $entry->related_purchase_id }}
                    </a>
                </div>
            @endif
        </div>
    </div>
    @endif

</div>
@endsection