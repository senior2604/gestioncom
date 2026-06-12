{{-- resources/views/accounting/reports/income-statement.blade.php --}}
@extends('layouts.app')

@section('title', 'Compte de Résultat')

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
.db { max-width: 900px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }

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

.db-title em { font-style: italic; color: var(--green); }

/* ══ SÉLECTEUR EXERCICE ══ */
.year-form {
    display: flex;
    align-items: center;
    gap: .5rem;
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r);
    padding: .3rem .5rem .3rem .875rem;
    box-shadow: var(--shadow-sm);
}

.year-input {
    font-family: 'DM Mono', monospace;
    font-size: .8rem;
    font-weight: 500;
    color: var(--ink);
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: 6px;
    padding: .25rem .5rem;
    width: 4.5rem;
    outline: none;
    transition: border-color .15s;
    text-align: center;
    -moz-appearance: textfield;
}

.year-input::-webkit-outer-spin-button,
.year-input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }

.year-input:focus { border-color: var(--green); box-shadow: 0 0 0 3px rgba(26,122,74,.1); }

.year-label {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: var(--ink-4);
}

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

/* ══ CARTE COMPTE DE RÉSULTAT ══ */
.result-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    margin-bottom: 1rem;
}

.result-header {
    padding: 1rem 1.5rem;
    border-bottom: 1px solid var(--border);
    background: var(--bg);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: .75rem;
}

.result-period {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-4);
}

.result-year {
    font-family: 'Playfair Display', serif;
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--ink);
}

/* ══ TABLEAU ══ */
.result-table { width: 100%; border-collapse: collapse; }

.result-section-header td {
    padding: .75rem 1.5rem;
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    font-weight: 600;
    letter-spacing: .16em;
    text-transform: uppercase;
    background: var(--bg-subtle);
    border-bottom: 1px solid var(--border);
}

.result-section-header.revenues td { color: var(--green); background: var(--green-lt); }
.result-section-header.expenses td { color: var(--red);  background: var(--red-lt); }

.result-row td {
    padding: .625rem 1.5rem;
    font-size: .8125rem;
    color: var(--ink-2);
    border-bottom: 1px solid var(--border);
}

.result-row:last-child td { border-bottom: none; }
.result-row:hover td { background: var(--bg); }

.result-account {
    display: flex;
    align-items: baseline;
    gap: .5rem;
}

.result-code {
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    color: var(--ink-4);
    flex-shrink: 0;
    letter-spacing: .04em;
}

.result-name { font-weight: 500; color: var(--ink); }

.result-amount {
    font-family: 'Playfair Display', serif;
    font-size: .9375rem;
    font-weight: 600;
    text-align: right;
    white-space: nowrap;
}

.result-amount.revenue { color: var(--green); }
.result-amount.expense { color: var(--red); }
.result-amount-unit {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    color: var(--ink-4);
    margin-left: .25rem;
    font-weight: 400;
}

/* Totaux */
.result-total-row td {
    padding: .75rem 1.5rem;
    border-top: 2px solid var(--border-dark);
    background: var(--bg);
    font-weight: 700;
}

.result-total-label {
    font-family: 'DM Mono', monospace;
    font-size: .625rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink);
}

.result-total-value {
    font-family: 'Playfair Display', serif;
    font-size: 1rem;
    font-weight: 800;
    text-align: right;
    white-space: nowrap;
}

.result-total-value.revenue { color: var(--green); }
.result-total-value.expense { color: var(--red); }
.result-total-value.net { color: var(--ink); }
.result-total-currency {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    font-weight: 400;
    margin-left: .3rem;
    opacity: .7;
}

/* Résultat net */
.result-net-row td {
    padding: 1rem 1.5rem;
    border-top: 3px solid var(--ink);
    background: var(--bg-subtle);
}

.result-net-label {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    font-weight: 600;
    letter-spacing: .16em;
    text-transform: uppercase;
    color: var(--ink);
}

.result-net-value {
    font-family: 'Playfair Display', serif;
    font-size: 1.25rem;
    font-weight: 800;
    text-align: right;
    white-space: nowrap;
}

.result-net-value.profit { color: var(--green); }
.result-net-value.loss { color: var(--red); }
.result-net-currency {
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    font-weight: 400;
    margin-left: .3rem;
    opacity: .7;
}

/* ══ INDICATEURS ══ */
.kpi-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 1rem;
    padding: 1.25rem 1.5rem;
    background: var(--bg);
    border-top: 1px solid var(--border);
}

.kpi-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: .375rem;
    padding: .75rem;
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r);
}

.kpi-label {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-4);
    text-align: center;
}

.kpi-value {
    font-family: 'Playfair Display', serif;
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--ink);
}

.kpi-value.profit { color: var(--green); }
.kpi-value.loss { color: var(--red); }
.kpi-unit {
    font-family: 'DM Mono', monospace;
    font-size: .55rem;
    color: var(--ink-4);
    margin-left: .25rem;
}

/* ══ INTERPRÉTATION ══ */
.interpretation-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 1.25rem 1.5rem;
    box-shadow: var(--shadow-sm);
}

.interpretation-title {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    font-weight: 600;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-3);
    margin-bottom: .75rem;
    display: flex;
    align-items: center;
    gap: .5rem;
}

.interpretation-message {
    padding: .875rem 1.25rem;
    border-radius: var(--r);
    font-size: .8125rem;
    line-height: 1.5;
    display: flex;
    align-items: flex-start;
    gap: .625rem;
}

.interpretation-message.profit {
    background: var(--green-lt);
    color: var(--green);
    border: 1px solid var(--green-md);
}

.interpretation-message.loss {
    background: var(--red-lt);
    color: var(--red);
    border: 1px solid var(--red-md);
}

.interpretation-message.neutral {
    background: var(--bg-subtle);
    color: var(--ink-2);
    border: 1px solid var(--border);
}

.interpretation-message svg { width: 1.125rem; height: 1.125rem; flex-shrink: 0; margin-top: .1rem; }
.interpretation-message strong { color: var(--ink); font-weight: 600; }

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}

.db-header     { animation: fadeUp .4s ease both; }
.result-card   { animation: fadeUp .4s .07s ease both; }
.kpi-grid      { animation: fadeUp .4s .12s ease both; }
.interpretation-card { animation: fadeUp .4s .16s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 700px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-header { grid-template-columns: 1fr; }
    .kpi-grid { grid-template-columns: 1fr; }
    .result-amount { font-size: .875rem; }
    .result-net-value { font-size: 1.125rem; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Comptabilité — Performance</span>
            <h1 class="db-title">Compte de <em>Résultat</em></h1>
        </div>
        <div style="display:flex; gap:.75rem; flex-wrap:wrap; align-items:center;">
            {{-- Sélecteur exercice --}}
            <form method="GET" class="year-form">
                <input type="number" name="fiscal_year" value="{{ $fiscalYear }}" min="2020" max="2099"
                       class="year-input" aria-label="Année de l'exercice">
                <span class="year-label">Exercice</span>
            </form>
            
            {{-- Export PDF --}}
            <a href="{{ route('accounting.reports.export.pdf', ['type' => 'income', 'fiscal_year' => $fiscalYear]) }}" 
               class="ac-btn ac-btn-export-pdf">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                </svg>
                Export PDF
            </a>
            
            {{-- Export Excel --}}
            <a href="{{ route('accounting.reports.export.excel', ['type' => 'income', 'fiscal_year' => $fiscalYear]) }}" 
               class="ac-btn ac-btn-export-xls">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export Excel
            </a>
        </div>
    </header>

    {{-- ══ CARTE COMPTE DE RÉSULTAT ══ --}}
    <div class="result-card">
        
        {{-- En-tête période --}}
        <div class="result-header">
            <span class="result-year">Exercice {{ $fiscalYear }}</span>
            <span class="result-period">
                {{ $startDate->format('01/01/Y') }} — {{ $endDate->format('31/12/Y') }}
            </span>
        </div>

        {{-- Tableau --}}
        <table class="result-table">
            <tbody>
                {{-- ══ PRODUITS ══ --}}
                <tr class="result-section-header revenues">
                    <td colspan="2">📈 Produits d'exploitation</td>
                </tr>
                
                @foreach($revenues as $account)
                <tr class="result-row">
                    <td>
                        <div class="result-account">
                            <span class="result-code">{{ $account->code }}</span>
                            <span class="result-name">{{ $account->name }}</span>
                        </div>
                    </td>
                    <td class="result-amount revenue">
                        + {{ number_format($account->balance, 2, ',', ' ') }}
                        <span class="result-amount-unit">FCFA</span>
                    </td>
                </tr>
                @endforeach
                
                <tr class="result-total-row">
                    <td><span class="result-total-label">Total Produits</span></td>
                    <td class="result-total-value revenue">
                        {{ number_format($totalRevenue, 2, ',', ' ') }}
                        <span class="result-total-currency">FCFA</span>
                    </td>
                </tr>

                {{-- ══ CHARGES ══ --}}
                <tr class="result-section-header expenses">
                    <td colspan="2">📉 Charges d'exploitation</td>
                </tr>
                
                @foreach($expenses as $account)
                <tr class="result-row">
                    <td>
                        <div class="result-account">
                            <span class="result-code">{{ $account->code }}</span>
                            <span class="result-name">{{ $account->name }}</span>
                        </div>
                    </td>
                    <td class="result-amount expense">
                        - {{ number_format($account->balance, 2, ',', ' ') }}
                        <span class="result-amount-unit">FCFA</span>
                    </td>
                </tr>
                @endforeach
                
                <tr class="result-total-row">
                    <td><span class="result-total-label">Total Charges</span></td>
                    <td class="result-total-value expense">
                        - {{ number_format($totalExpenses, 2, ',', ' ') }}
                        <span class="result-total-currency">FCFA</span>
                    </td>
                </tr>

                {{-- ══ RÉSULTAT NET ══ --}}
                <tr class="result-net-row">
                    <td><span class="result-net-label">Résultat Net</span></td>
                    <td class="result-net-value {{ $netIncome >= 0 ? 'profit' : 'loss' }}">
                        {{ $netIncome >= 0 ? '+' : '' }}{{ number_format($netIncome, 2, ',', ' ') }}
                        <span class="result-net-currency">FCFA</span>
                    </td>
                </tr>
            </tbody>
        </table>

        {{-- ══ INDICATEURS DE PERFORMANCE ══ --}}
        <div class="kpi-grid">
            <div class="kpi-item">
                <span class="kpi-label">Marge Nette</span>
                <span class="kpi-value {{ $netIncome >= 0 ? 'profit' : 'loss' }}">
                    {{ number_format(($netIncome / max($totalRevenue, 1)) * 100, 1) }}
                    <span class="kpi-unit">%</span>
                </span>
            </div>
            <div class="kpi-item">
                <span class="kpi-label">Taux de Charges</span>
                <span class="kpi-value">
                    {{ number_format(($totalExpenses / max($totalRevenue, 1)) * 100, 1) }}
                    <span class="kpi-unit">%</span>
                </span>
            </div>
            <div class="kpi-item">
                <span class="kpi-label">Résultat / Mois</span>
                <span class="kpi-value">
                    {{ number_format($netIncome / 12, 2, ',', ' ') }}
                    <span class="kpi-unit">FCFA</span>
                </span>
            </div>
        </div>
    </div>

    {{-- ══ INTERPRÉTATION ══ --}}
    <div class="interpretation-card">
        <div class="interpretation-title">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            Interprétation
        </div>
        
        @if($netIncome > 0)
        <div class="interpretation-message profit">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
            <span>
                <strong>Bénéfice :</strong> L'entreprise a dégagé un bénéfice de 
                <strong>{{ number_format($netIncome, 2, ',', ' ') }} FCFA</strong> sur l'exercice {{ $fiscalYear }}.
            </span>
        </div>
        @elseif($netIncome < 0)
        <div class="interpretation-message loss">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <span>
                <strong>Perte :</strong> L'entreprise a enregistré une perte de 
                <strong>{{ number_format(abs($netIncome), 2, ',', ' ') }} FCFA</strong> sur l'exercice {{ $fiscalYear }}.
            </span>
        </div>
        @else
        <div class="interpretation-message neutral">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4"/>
            </svg>
            <span>
                <strong>Équilibre :</strong> L'entreprise est à l'équilibre (produits = charges).
            </span>
        </div>
        @endif
    </div>

</div>
@endsection