{{-- resources/views/accounting/reports/general-ledger.blade.php --}}
@extends('layouts.app')

@section('title', 'Grand Livre Général')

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
.db { max-width: 1480px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }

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
    font-size: clamp(2rem, 4vw, 3.25rem);
    font-weight: 800;
    letter-spacing: -.02em;
    line-height: 1;
    color: var(--ink);
}

.db-title em { font-style: italic; color: var(--indigo); }

/* ══ BOUTONS ══ */
.ac-btn {
    font-family: 'DM Sans', sans-serif;
    font-size: .8rem;
    font-weight: 600;
    padding: .5rem 1.125rem;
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
.ac-btn-export-pdf  { background: var(--red-lt); color: var(--red); border: 1px solid var(--red-md); }
.ac-btn-export-xls  { background: var(--green-lt); color: var(--green); border: 1px solid var(--green-md); }

/* ══ FILTRES ══ */
.filter-panel {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 1.25rem 1.375rem;
    box-shadow: var(--shadow-sm);
    margin-bottom: 1rem;
}

.filter-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1.5fr auto;
    gap: 1rem;
    align-items: end;
}

.filter-field { display: flex; flex-direction: column; gap: .375rem; }

.filter-label {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-3);
}

.filter-input,
.filter-select {
    font-family: 'DM Sans', sans-serif;
    font-size: .8125rem;
    color: var(--ink-2);
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--r);
    padding: .5rem .875rem;
    outline: none;
    transition: border-color .15s, box-shadow .15s;
    width: 100%;
    appearance: none;
    -webkit-appearance: none;
}

.filter-input:focus,
.filter-select:focus {
    border-color: var(--indigo);
    box-shadow: 0 0 0 3px rgba(61,78,172,.08);
    background: var(--white);
}

.filter-input::placeholder { color: var(--ink-4); }

.filter-select-wrap { position: relative; }
.filter-select-wrap::after {
    content: '';
    position: absolute;
    right: .75rem; top: 50%; transform: translateY(-50%);
    width: 0; height: 0;
    border-left: 4px solid transparent;
    border-right: 4px solid transparent;
    border-top: 5px solid var(--ink-3);
    pointer-events: none;
}

/* ══ TABLEAU ══ */
.table-panel {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}

.gl-table { width: 100%; border-collapse: collapse; }

.gl-thead th {
    padding: .625rem 1.25rem;
    text-align: left;
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-3);
    background: var(--bg);
    border-bottom: 1px solid var(--border);
    font-weight: 500;
    white-space: nowrap;
}

.gl-thead th:last-child { text-align: right; }

.gl-tbody tr { border-bottom: 1px solid var(--border); transition: background .12s; }
.gl-tbody tr:last-child { border-bottom: none; }
.gl-tbody tr:hover { background: var(--bg); }

.gl-tbody td {
    padding: .75rem 1.25rem;
    font-size: .8125rem;
    color: var(--ink-2);
    vertical-align: middle;
}

/* Date */
.gl-date { font-family: 'DM Mono', monospace; font-size: .7rem; color: var(--ink-3); }

/* Référence */
.gl-ref { font-family: 'DM Mono', monospace; font-size: .7rem; color: var(--ink); font-weight: 500; }

/* Compte */
.gl-account { font-weight: 500; color: var(--ink); }
.gl-account-code { font-family: 'DM Mono', monospace; font-size: .65rem; color: var(--ink-4); margin-right: .375rem; }

/* Libellé */
.gl-lib { white-space: normal; max-width: 20rem; }

/* Magasin */
.gl-mag { font-size: .8rem; color: var(--ink-3); }

/* Montants */
.gl-amount { font-family: 'Playfair Display', serif; font-size: .9375rem; font-weight: 600; text-align: right; }
.gl-amount.debit  { color: var(--green); }
.gl-amount.credit { color: var(--red); }
.gl-amount.balance { color: var(--ink); font-weight: 700; }
.gl-amount-unit { font-family: 'DM Mono', monospace; font-size: .575rem; color: var(--ink-4); display: block; letter-spacing: .05em; }

/* Pagination */
.pagination-wrap { padding: .875rem 1.25rem; border-top: 1px solid var(--border); background: var(--bg); }
.pagination-wrap .pagination { display: flex; gap: .25rem; justify-content: flex-end; flex-wrap: wrap; }
.pagination-wrap .page-item { display: inline; }
.pagination-wrap .page-link {
    font-family: 'DM Mono', monospace;
    font-size: .7rem;
    padding: .375rem .625rem;
    border: 1px solid var(--border);
    border-radius: var(--r);
    color: var(--ink-2);
    text-decoration: none;
    transition: background .12s, border-color .12s;
}
.pagination-wrap .page-link:hover { background: var(--indigo-lt); border-color: var(--indigo); color: var(--indigo); }
.pagination-wrap .page-item.active .page-link { background: var(--indigo); border-color: var(--indigo); color: var(--white); }
.pagination-wrap .page-item.disabled .page-link { opacity: .5; cursor: not-allowed; }

/* Empty state */
.empty-state { padding: 3rem 1.25rem; text-align: center; }
.empty-state-title { font-family: 'Playfair Display', serif; font-size: 1.125rem; font-weight: 700; color: var(--ink-3); margin-bottom: .4rem; }
.empty-state-sub { font-family: 'DM Mono', monospace; font-size: .65rem; color: var(--ink-4); letter-spacing: .1em; margin-bottom: 1.25rem; }

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}

.db-header    { animation: fadeUp .4s ease both; }
.filter-panel { animation: fadeUp .4s .07s ease both; }
.table-panel  { animation: fadeUp .4s .12s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 1200px) {
    .filter-grid { grid-template-columns: 1fr 1fr; }
    .gl-tbody td:nth-child(5),  /* Magasin */
    .gl-thead th:nth-child(5) { display: none; }
}

@media (max-width: 900px) {
    .filter-grid { grid-template-columns: 1fr; }
    .db-header { grid-template-columns: 1fr; }
    .gl-tbody td:nth-child(2),  /* Référence */
    .gl-thead th:nth-child(2) { display: none; }
}

@media (max-width: 600px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-title { font-size: 2rem; }
    .gl-lib { max-width: 12rem; }
    .gl-amount { font-size: .875rem; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Comptabilité — Traçabilité</span>
            <h1 class="db-title">Grand <em>Livre</em></h1>
        </div>
        <div style="display:flex; gap:.75rem; flex-wrap:wrap;">
            <a href="{{ route('accounting.reports.export.pdf', ['type' => 'ledger']) }}" class="ac-btn ac-btn-export-pdf">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                </svg>
                Export PDF
            </a>
            <a href="{{ route('accounting.reports.export.excel', ['type' => 'ledger']) }}" class="ac-btn ac-btn-export-xls">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export Excel
            </a>
        </div>
    </header>

    {{-- ══ FILTRES ══ --}}
    <div class="filter-panel">
        <form method="GET" action="{{ route('accounting.reports.ledger') }}" class="filter-grid">
            <div class="filter-field">
                <label class="filter-label">Date début</label>
                <input type="date" name="start_date" value="{{ request('start_date', now()->startOfMonth()->format('Y-m-d')) }}" 
                       class="filter-input">
            </div>
            <div class="filter-field">
                <label class="filter-label">Date fin</label>
                <input type="date" name="end_date" value="{{ request('end_date', now()->endOfMonth()->format('Y-m-d')) }}" 
                       class="filter-input">
            </div>
            <div class="filter-field">
                <label class="filter-label">Compte</label>
                <div class="filter-select-wrap">
                    <select name="account" class="filter-select">
                        <option value="">Tous les comptes</option>
                        @foreach($accounts as $account)
                            <option value="{{ $account->id }}" {{ request('account') == $account->id ? 'selected' : '' }}>
                                {{ $account->code }} - {{ $account->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="filter-field">
                <label class="filter-label">&nbsp;</label>
                <button type="submit" class="ac-btn ac-btn-primary" style="justify-content:center; height:2.375rem;">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Filtrer
                </button>
            </div>
        </form>
    </div>

    {{-- ══ TABLEAU ══ --}}
    <div class="table-panel">
        <div style="overflow-x:auto;">
            <table class="gl-table">
                <thead class="gl-thead">
                    <tr>
                        <th>Date</th>
                        <th>Référence</th>
                        <th>Compte</th>
                        <th>Libellé</th>
                        <th>Magasin</th>
                        <th style="text-align:right">Débit</th>
                        <th style="text-align:right">Crédit</th>
                        <th style="text-align:right">Solde cumulé</th>
                    </tr>
                </thead>
                <tbody class="gl-tbody">
                    @php $runningBalance = 0; @endphp
                    
                    @forelse($entries as $entry)
                        @foreach($entry->lines as $line)
                        @php
                            $runningBalance += $line->debit - $line->credit;
                        @endphp
                        <tr>
                            {{-- Date --}}
                            <td class="gl-date">{{ $entry->date->format('d/m/Y') }}</td>
                            
                            {{-- Référence --}}
                            <td><span class="gl-ref">{{ $entry->reference }}</span></td>
                            
                            {{-- Compte --}}
                            <td>
                                <span class="gl-account">
                                    <span class="gl-account-code">{{ $line->account->code }}</span>
                                    {{ $line->account->name }}
                                </span>
                            </td>
                            
                            {{-- Libellé --}}
                            <td class="gl-lib">{{ $line->libelle ?? $entry->libelle }}</td>
                            
                            {{-- Magasin --}}
                            <td class="gl-mag">{{ $entry->magasin?->name ?? '—' }}</td>
                            
                            {{-- Débit --}}
                            <td style="text-align:right;">
                                @if($line->debit > 0)
                                    <span class="gl-amount debit">{{ number_format($line->debit, 2, ',', ' ') }}</span>
                                    <span class="gl-amount-unit">FCFA</span>
                                @else
                                    <span style="color:var(--ink-4); font-family:'DM Mono',monospace; font-size:.7rem;">—</span>
                                @endif
                            </td>
                            
                            {{-- Crédit --}}
                            <td style="text-align:right;">
                                @if($line->credit > 0)
                                    <span class="gl-amount credit">{{ number_format($line->credit, 2, ',', ' ') }}</span>
                                    <span class="gl-amount-unit">FCFA</span>
                                @else
                                    <span style="color:var(--ink-4); font-family:'DM Mono',monospace; font-size:.7rem;">—</span>
                                @endif
                            </td>
                            
                            {{-- Solde cumulé --}}
                            <td style="text-align:right;">
                                <span class="gl-amount balance">{{ number_format($runningBalance, 2, ',', ' ') }}</span>
                                <span class="gl-amount-unit">FCFA</span>
                            </td>
                        </tr>
                        @endforeach
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="empty-state-title">Aucune écriture trouvée</div>
                                <div class="empty-state-sub">// ajustez les filtres de période ou de compte</div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($entries->hasPages())
        <div class="pagination-wrap">
            {{ $entries->links() }}
        </div>
        @endif
    </div>

</div>
@endsection