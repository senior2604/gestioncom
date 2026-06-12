{{-- resources/views/accounting/reports/account-balance.blade.php --}}
@extends('layouts.app')

@section('title', 'Balance des Comptes')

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

/* ══ TABLEAU ══ */
.table-panel {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    margin-bottom: 1rem;
}

.ab-table { width: 100%; border-collapse: collapse; }

.ab-thead th {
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

.ab-thead th:last-child { text-align: right; }

.ab-tbody tr { border-bottom: 1px solid var(--border); transition: background .12s; }
.ab-tbody tr:last-child { border-bottom: none; }
.ab-tbody tr:hover { background: var(--bg); }

.ab-tbody td {
    padding: .75rem 1.25rem;
    font-size: .8125rem;
    color: var(--ink-2);
    vertical-align: middle;
}

/* Code compte */
.ab-code { font-family: 'DM Mono', monospace; font-size: .7rem; color: var(--ink-3); }

/* Nom compte */
.ab-name { font-weight: 500; color: var(--ink); }

/* Badge type */
.type-tag {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    padding: .2rem .55rem;
    border-radius: 100px;
    border: 1px solid;
    white-space: nowrap;
}

.type-asset    { color: var(--indigo); background: var(--indigo-lt); border-color: var(--indigo-md); }
.type-liability{ color: var(--red);    background: var(--red-lt);    border-color: var(--red-md); }
.type-equity   { color: var(--purple); background: var(--purple-lt); border-color: var(--purple-md); }
.type-revenue  { color: var(--green);  background: var(--green-lt);  border-color: var(--green-md); }
.type-expense  { color: var(--amber);  background: var(--amber-lt);  border-color: var(--amber-md); }

/* Montants */
.ab-amount { font-family: 'Playfair Display', serif; font-size: .9375rem; font-weight: 600; text-align: right; }
.ab-amount.debit  { color: var(--green); }
.ab-amount.credit { color: var(--red); }
.ab-amount.neutral{ color: var(--ink); }
.ab-amount-unit { font-family: 'DM Mono', monospace; font-size: .575rem; color: var(--ink-4); display: block; letter-spacing: .05em; }

/* Totaux footer */
.ab-tfoot { background: var(--bg-subtle); border-top: 2px solid var(--border-dark); }
.ab-tfoot td {
    padding: 1rem 1.25rem;
    font-family: 'Playfair Display', serif;
    font-size: 1rem;
    font-weight: 700;
    color: var(--ink);
}
.ab-tfoot .label { font-family: 'DM Mono', monospace; font-size: .6rem; letter-spacing: .14em; text-transform: uppercase; color: var(--ink-3); }

/* ══ BOX ÉQUILIBRE ══ */
.balance-check {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 1.5rem 2rem;
    box-shadow: var(--shadow-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 2rem;
    flex-wrap: wrap;
}

.balance-item { display: flex; flex-direction: column; align-items: center; gap: .375rem; }

.balance-label {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-3);
}

.balance-value {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    font-weight: 800;
    line-height: 1;
}

.balance-value.debit  { color: var(--green); }
.balance-value.credit { color: var(--red); }
.balance-value.ok     { color: var(--green); }
.balance-value.error  { color: var(--red); }

.balance-separator {
    width: 1px;
    height: 3rem;
    background: var(--border);
    flex-shrink: 0;
}

/* Message d'état */
.balance-message {
    margin-top: 1rem;
    padding: .875rem 1.25rem;
    border-radius: var(--r);
    font-size: .8125rem;
    display: flex;
    align-items: center;
    gap: .625rem;
}

.balance-message.ok {
    background: var(--green-lt);
    color: var(--green);
    border: 1px solid var(--green-md);
}

.balance-message.error {
    background: var(--red-lt);
    color: var(--red);
    border: 1px solid var(--red-md);
}

.balance-message svg { width: 1.125rem; height: 1.125rem; flex-shrink: 0; }
.balance-message strong { color: var(--ink); font-weight: 600; }

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}

.db-header    { animation: fadeUp .4s ease both; }
.table-panel  { animation: fadeUp .4s .07s ease both; }
.balance-check{ animation: fadeUp .4s .12s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 1100px) {
    .ab-tbody td:nth-child(3),  /* Type */
    .ab-thead th:nth-child(3) { display: none; }
}

@media (max-width: 900px) {
    .db-header { grid-template-columns: 1fr; }
    .balance-check { gap: 1rem; }
}

@media (max-width: 600px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-title { font-size: 2rem; }
    .ab-tbody td:nth-child(1),  /* Code */
    .ab-thead th:nth-child(1) { display: none; }
    .ab-amount { font-size: .875rem; }
    .balance-value { font-size: 1.25rem; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Comptabilité — Rapports</span>
            <h1 class="db-title">Balance des <em>Comptes</em></h1>
        </div>
        <div style="display:flex; gap:.75rem; flex-wrap:wrap;">
            <a href="{{ route('accounting.reports.export.pdf', ['type' => 'balance-accounts']) }}" class="ac-btn ac-btn-export-pdf">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                </svg>
                Export PDF
            </a>
            <a href="{{ route('accounting.reports.export.excel', ['type' => 'balance-accounts']) }}" class="ac-btn ac-btn-export-xls">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export Excel
            </a>
        </div>
    </header>

    {{-- ══ TABLEAU DE BALANCE ══ --}}
    <div class="table-panel">
        <div style="overflow-x:auto;">
            <table class="ab-table">
                <thead class="ab-thead">
                    <tr>
                        <th>Code</th>
                        <th>Compte</th>
                        <th>Type</th>
                        <th style="text-align:right">Débit</th>
                        <th style="text-align:right">Crédit</th>
                        <th style="text-align:right">Solde</th>
                    </tr>
                </thead>
                <tbody class="ab-tbody">
                    @php $totalDebit = 0; $totalCredit = 0; @endphp
                    
                    @forelse($accounts as $account)
                    @php
                        $balance = $account->balance ?? 0;
                        $debit = $balance > 0 ? $balance : 0;
                        $credit = $balance < 0 ? abs($balance) : 0;
                        $totalDebit += $debit;
                        $totalCredit += $credit;
                        
                        $typeClass = match($account->type) {
                            'asset'     => 'type-asset',
                            'liability' => 'type-liability',
                            'equity'    => 'type-equity',
                            'revenue'   => 'type-revenue',
                            'expense'   => 'type-expense',
                            default     => 'type-asset',
                        };
                    @endphp
                    <tr>
                        {{-- Code --}}
                        <td><span class="ab-code">{{ $account->code }}</span></td>
                        
                        {{-- Nom --}}
                        <td><span class="ab-name">{{ $account->name }}</span></td>
                        
                        {{-- Type --}}
                        <td><span class="type-tag {{ $typeClass }}">{{ ucfirst($account->type) }}</span></td>
                        
                        {{-- Débit --}}
                        <td style="text-align:right;">
                            @if($debit > 0)
                                <span class="ab-amount debit">{{ number_format($debit, 2, ',', ' ') }}</span>
                                <span class="ab-amount-unit">FCFA</span>
                            @else
                                <span style="color:var(--ink-4); font-family:'DM Mono',monospace; font-size:.7rem;">—</span>
                            @endif
                        </td>
                        
                        {{-- Crédit --}}
                        <td style="text-align:right;">
                            @if($credit > 0)
                                <span class="ab-amount credit">{{ number_format($credit, 2, ',', ' ') }}</span>
                                <span class="ab-amount-unit">FCFA</span>
                            @else
                                <span style="color:var(--ink-4); font-family:'DM Mono',monospace; font-size:.7rem;">—</span>
                            @endif
                        </td>
                        
                        {{-- Solde --}}
                        <td style="text-align:right;">
                            <span class="ab-amount {{ $balance == 0 ? 'neutral' : ($balance > 0 ? 'debit' : 'credit') }}">
                                {{ number_format($balance, 2, ',', ' ') }}
                            </span>
                            <span class="ab-amount-unit">FCFA</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="padding:3rem; text-align:center; font-family:'DM Mono',monospace; font-size:.65rem; color:var(--ink-4); letter-spacing:.1em;">
                            // Aucun compte trouvé
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                
                {{-- Totaux --}}
                <tfoot class="ab-tfoot">
                    <tr>
                        <td colspan="3"><span class="label">TOTAL</span></td>
                        <td style="text-align:right;">
                            <span class="ab-amount debit">{{ number_format($totalDebit, 2, ',', ' ') }}</span>
                            <span class="ab-amount-unit">FCFA</span>
                        </td>
                        <td style="text-align:right;">
                            <span class="ab-amount credit">{{ number_format($totalCredit, 2, ',', ' ') }}</span>
                            <span class="ab-amount-unit">FCFA</span>
                        </td>
                        <td style="text-align:right;">
                            @php $netBalance = $totalDebit - $totalCredit; @endphp
                            <span class="ab-amount {{ $netBalance == 0 ? 'neutral' : ($netBalance > 0 ? 'debit' : 'credit') }}">
                                {{ number_format($netBalance, 2, ',', ' ') }}
                            </span>
                            <span class="ab-amount-unit">FCFA</span>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- ══ VÉRIFICATION D'ÉQUILIBRE ══ --}}
    <div class="balance-check">
        <div class="balance-item">
            <span class="balance-label">Total Débit</span>
            <span class="balance-value debit">{{ number_format($totalDebit, 2, ',', ' ') }}</span>
            <span style="font-family:'DM Mono',monospace; font-size:.575rem; color:var(--ink-4); letter-spacing:.05em;">FCFA</span>
        </div>
        
        <div class="balance-separator"></div>
        
        <div class="balance-item">
            <span class="balance-label">Total Crédit</span>
            <span class="balance-value credit">{{ number_format($totalCredit, 2, ',', ' ') }}</span>
            <span style="font-family:'DM Mono',monospace; font-size:.575rem; color:var(--ink-4); letter-spacing:.05em;">FCFA</span>
        </div>
        
        <div class="balance-separator"></div>
        
        <div class="balance-item">
            <span class="balance-label">Écart</span>
            @php $balance = abs($totalDebit - $totalCredit); @endphp
            <span class="balance-value {{ $balance < 0.01 ? 'ok' : 'error' }}">
                {{ number_format($balance, 2, ',', ' ') }}
            </span>
            <span style="font-family:'DM Mono',monospace; font-size:.575rem; color:var(--ink-4); letter-spacing:.05em;">FCFA</span>
        </div>
    </div>
    
    {{-- Message d'état --}}
    @if(abs($totalDebit - $totalCredit) < 0.01)
    <div class="balance-message ok">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
        <span><strong>Balance équilibrée :</strong> Débit = Crédit ✅</span>
    </div>
    @else
    <div class="balance-message error">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
        <span><strong>Attention :</strong> La balance n'est pas équilibrée. Vérifiez les écritures en attente.</span>
    </div>
    @endif

</div>
@endsection