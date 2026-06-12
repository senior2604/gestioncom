{{-- resources/views/accounting/reports/balance.blade.php --}}
@extends('layouts.app')

@section('title', 'Bilan Comptable')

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
.db { max-width: 1300px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }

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

.header-actions { display: flex; align-items: center; gap: .75rem; flex-wrap: wrap; justify-content: flex-end; }

/* Sélecteur exercice */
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

.year-label {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: var(--ink-4);
    white-space: nowrap;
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

.year-btn {
    font-family: 'DM Sans', sans-serif;
    font-size: .75rem;
    font-weight: 600;
    background: var(--ink);
    color: var(--white);
    border: none;
    border-radius: 6px;
    padding: .3rem .625rem;
    cursor: pointer;
    transition: opacity .15s, transform .15s;
}

.year-btn:hover { opacity: .85; transform: translateY(-1px); }
.year-btn:active { transform: translateY(0); }

/* ══ BOUTONS ══ */
.ac-btn {
    font-family: 'DM Sans', sans-serif;
    font-size: .75rem;
    font-weight: 600;
    padding: .45rem .875rem;
    border-radius: var(--r);
    border: 1px solid;
    cursor: pointer;
    transition: transform .15s, box-shadow .15s, background .15s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: .375rem;
}

.ac-btn svg { width: .8rem; height: .8rem; }
.ac-btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-md); }
.ac-btn:active { transform: translateY(0); }
.ac-btn-pdf   { color: var(--red);   background: var(--red-lt);   border-color: var(--red-md); }
.ac-btn-excel { color: var(--green); background: var(--green-lt); border-color: var(--green-md); }
.ac-btn:disabled { opacity: .6; cursor: not-allowed; transform: none !important; }

/* ══ BANDE PÉRIODE ══ */
.period-band {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 1.125rem 1.5rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: var(--shadow-sm);
    flex-wrap: wrap;
}

.period-item { display: flex; flex-direction: column; gap: .2rem; }

.period-item-label {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-4);
}

.period-item-value {
    font-family: 'Playfair Display', serif;
    font-size: 1rem;
    font-weight: 700;
    color: var(--ink);
    letter-spacing: -.01em;
}

.period-sep { width: 1px; height: 2rem; background: var(--border); flex-shrink: 0; }

/* ══ GRILLE BILAN ══ */
.balance-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-bottom: 1rem;
}

/* ══ PANEL ══ */
.balance-panel {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}

.panel-header {
    padding: 1rem 1.375rem;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: .75rem;
}

.panel-header-actif  { background: var(--indigo-lt); }
.panel-header-passif { background: var(--green-lt); }

.panel-badge {
    font-family: 'DM Mono', monospace;
    font-size: .525rem;
    font-weight: 500;
    letter-spacing: .18em;
    text-transform: uppercase;
    padding: .225rem .6rem;
    border-radius: 100px;
    border: 1px solid;
}

.badge-actif  { color: var(--indigo); background: var(--white); border-color: var(--indigo-md); }
.badge-passif { color: var(--green);  background: var(--white); border-color: var(--green-md); }

.panel-title {
    font-family: 'Playfair Display', serif;
    font-size: 1rem;
    font-weight: 800;
    letter-spacing: -.01em;
}

.panel-title-actif  { color: var(--indigo); }
.panel-title-passif { color: var(--green); }

/* ══ TABLE ══ */
.bl-table { width: 100%; border-collapse: collapse; }

.bl-thead th {
    padding: .5rem 1.25rem;
    font-family: 'DM Mono', monospace;
    font-size: .55rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-4);
    background: var(--bg);
    border-bottom: 1px solid var(--border);
    font-weight: 500;
}

.bl-thead th:first-child { text-align: left; }
.bl-thead th:last-child  { text-align: right; }

.bl-tbody tr { border-bottom: 1px solid var(--border); transition: background .1s; }
.bl-tbody tr:last-child { border-bottom: none; }
.bl-tbody tr:hover { background: var(--bg); }

.bl-tbody td { padding: .625rem 1.25rem; font-size: .8125rem; }

.td-account {
    display: flex;
    align-items: baseline;
    gap: .5rem;
}

.account-code {
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    color: var(--ink-4);
    flex-shrink: 0;
    letter-spacing: .04em;
}

.account-name { color: var(--ink-2); font-weight: 500; }

.td-balance {
    text-align: right;
    font-family: 'Playfair Display', serif;
    font-size: .9rem;
    font-weight: 700;
    color: var(--ink-2);
    white-space: nowrap;
}

.td-balance-currency {
    font-family: 'DM Mono', monospace;
    font-size: .55rem;
    color: var(--ink-4);
    margin-left: .25rem;
    font-weight: 400;
}

/* Sous-titre section */
.bl-section-row td {
    padding: .5rem 1.25rem .3rem;
    font-family: 'DM Mono', monospace;
    font-size: .55rem;
    letter-spacing: .16em;
    text-transform: uppercase;
    color: var(--ink-4);
    background: var(--bg-subtle);
    border-top: 1px solid var(--border);
    font-weight: 500;
}

/* Ligne total */
.bl-total-row td {
    padding: .875rem 1.25rem;
    border-top: 2px solid var(--ink);
    background: var(--bg);
}

.total-label {
    font-family: 'DM Mono', monospace;
    font-size: .625rem;
    font-weight: 500;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink);
}

.total-value-actif {
    font-family: 'Playfair Display', serif;
    font-size: 1.125rem;
    font-weight: 800;
    color: var(--indigo);
    text-align: right;
    white-space: nowrap;
}

.total-value-passif {
    font-family: 'Playfair Display', serif;
    font-size: 1.125rem;
    font-weight: 800;
    color: var(--green);
    text-align: right;
    white-space: nowrap;
}

.total-currency {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    font-weight: 400;
    margin-left: .3rem;
    opacity: .7;
}

/* ══ ÉQUILIBRE ══ */
.equilibre-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    margin-bottom: 0;
}

.equilibre-top {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 3rem;
    padding: 1.75rem 2rem;
}

.eq-item { display: flex; flex-direction: column; align-items: center; gap: .3rem; }

.eq-label {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-4);
}

.eq-value {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    font-weight: 800;
    letter-spacing: -.02em;
    white-space: nowrap;
}

.eq-value-actif  { color: var(--indigo); }
.eq-value-passif { color: var(--green); }
.eq-value-ok     { color: var(--green); }
.eq-value-err    { color: var(--red); }

.eq-currency {
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    font-weight: 400;
    opacity: .6;
    margin-left: .25rem;
}

.eq-sep { width: 1px; height: 3rem; background: var(--border); flex-shrink: 0; }

.eq-operator {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    color: var(--ink-4);
    font-weight: 300;
}

.equilibre-footer {
    padding: .875rem 1.5rem;
    border-top: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: .625rem;
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    font-weight: 500;
    letter-spacing: .08em;
}

.eq-footer-ok  { background: var(--green-lt); color: var(--green); }
.eq-footer-err { background: var(--red-lt);   color: var(--red); }

.eq-footer-icon { font-size: .75rem; flex-shrink: 0; }

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}

.db-header      { animation: fadeUp .4s ease both; }
.period-band    { animation: fadeUp .4s .06s ease both; }
.balance-grid   { animation: fadeUp .4s .1s ease both; }
.equilibre-card { animation: fadeUp .4s .16s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 900px) {
    .balance-grid { grid-template-columns: 1fr; }
    .equilibre-top { flex-direction: column; gap: 1.25rem; }
    .eq-sep { width: 3rem; height: 1px; }
}

@media (max-width: 640px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-header { grid-template-columns: 1fr; }
    .header-actions { justify-content: flex-start; }
    .period-band { flex-direction: column; align-items: flex-start; }
    .period-sep { display: none; }
}

@media (max-width: 400px) {
    .year-form { width: 100%; justify-content: space-between; }
    .ac-btn { width: 48%; justify-content: center; }
    .td-balance { font-size: .85rem; }
    .eq-value { font-size: 1.25rem; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Administration — Rapports comptables</span>
            <h1 class="db-title">Bilan <em>Comptable</em></h1>
        </div>
        <div class="header-actions">
            {{-- Sélecteur exercice --}}
            <form method="GET" class="year-form" aria-label="Sélectionner l'exercice comptable">
                <span class="year-label">Exercice</span>
                <input
                    type="number" name="fiscal_year"
                    value="{{ $fiscalYear }}"
                    min="2020" max="2099"
                    class="year-input"
                    aria-label="Année de l'exercice"
                >
                <button type="submit" class="year-btn" aria-label="Appliquer le filtre">→</button>
            </form>

            {{-- Export PDF --}}
            <a href="{{ route('accounting.reports.export.pdf', ['type' => 'balance', 'fiscal_year' => $fiscalYear]) }}"
               class="ac-btn ac-btn-pdf"
               aria-label="Exporter le bilan en PDF">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                PDF
            </a>

            {{-- Export Excel --}}
            <a href="{{ route('accounting.reports.export.excel', ['type' => 'balance', 'fiscal_year' => $fiscalYear]) }}"
               class="ac-btn ac-btn-excel"
               aria-label="Exporter le bilan en Excel">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Excel
            </a>
        </div>
    </header>

    {{-- ══ BANDE PÉRIODE ══ --}}
    <div class="period-band">
        <div class="period-item">
            <span class="period-item-label">Exercice comptable</span>
            <span class="period-item-value">{{ $fiscalYear }}</span>
        </div>
        <div class="period-sep" aria-hidden="true"></div>
        <div class="period-item">
            <span class="period-item-label">Début de période</span>
            <span class="period-item-value">01 / 01 / {{ $fiscalYear }}</span>
        </div>
        <div class="period-sep" aria-hidden="true"></div>
        <div class="period-item">
            <span class="period-item-label">Fin de période</span>
            <span class="period-item-value">31 / 12 / {{ $fiscalYear }}</span>
        </div>
        <div class="period-sep" aria-hidden="true"></div>
        <div class="period-item" style="align-items:flex-end;">
            <span class="period-item-label">Généré le</span>
            <span class="period-item-value" style="font-family:'DM Sans',sans-serif; font-size:.8rem;">
                {{ now()->format('d/m/Y') }}
                <span style="font-family:'DM Mono',monospace; font-size:.7rem; color:var(--ink-4); margin-left:.25rem;">
                    {{ now()->format('H:i') }}
                </span>
            </span>
        </div>
    </div>

    {{-- ══ GRILLE ACTIF / PASSIF ══ --}}
    <div class="balance-grid">

        {{-- ── ACTIF ── --}}
        <div class="balance-panel">
            <div class="panel-header panel-header-actif">
                <span class="panel-badge badge-actif">Actif</span>
                <span class="panel-title panel-title-actif">Emplois</span>
            </div>
            <div style="overflow-x:auto;">
                <table class="bl-table" role="table" aria-label="Tableau des comptes d'actif">
                    <thead class="bl-thead">
                        <tr>
                            <th scope="col">Compte</th>
                            <th scope="col" style="text-align:right">Solde FCFA</th>
                        </tr>
                    </thead>
                    <tbody class="bl-tbody">
                        @foreach($assets as $account)
                        <tr>
                            <td>
                                <div class="td-account">
                                    <span class="account-code">{{ $account->code }}</span>
                                    <span class="account-name">{{ $account->name }}</span>
                                </div>
                            </td>
                            <td class="td-balance">
                                {{ number_format($account->balance, 0, ',', ' ') }}
                                <span class="td-balance-currency">FCFA</span>
                            </td>
                        </tr>
                        @endforeach

                        {{-- Total actif --}}
                        <tr class="bl-total-row">
                            <td><span class="total-label">Total Actif</span></td>
                            <td class="total-value-actif">
                                {{ number_format($totalAssets, 0, ',', ' ') }}
                                <span class="total-currency">FCFA</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ── PASSIF ── --}}
        <div class="balance-panel">
            <div class="panel-header panel-header-passif">
                <span class="panel-badge badge-passif">Passif</span>
                <span class="panel-title panel-title-passif">Ressources</span>
            </div>
            <div style="overflow-x:auto;">
                <table class="bl-table" role="table" aria-label="Tableau des comptes de passif">
                    <thead class="bl-thead">
                        <tr>
                            <th scope="col">Compte</th>
                            <th scope="col" style="text-align:right">Solde FCFA</th>
                        </tr>
                    </thead>
                    <tbody class="bl-tbody">

                        {{-- Capitaux propres --}}
                        <tr class="bl-section-row">
                            <td colspan="2">Capitaux propres</td>
                        </tr>
                        @foreach($equity as $account)
                        <tr>
                            <td>
                                <div class="td-account">
                                    <span class="account-code">{{ $account->code }}</span>
                                    <span class="account-name">{{ $account->name }}</span>
                                </div>
                            </td>
                            <td class="td-balance">
                                {{ number_format($account->balance, 0, ',', ' ') }}
                                <span class="td-balance-currency">FCFA</span>
                            </td>
                        </tr>
                        @endforeach

                        {{-- Dettes --}}
                        <tr class="bl-section-row">
                            <td colspan="2">Dettes</td>
                        </tr>
                        @foreach($liabilities as $account)
                        <tr>
                            <td>
                                <div class="td-account">
                                    <span class="account-code">{{ $account->code }}</span>
                                    <span class="account-name">{{ $account->name }}</span>
                                </div>
                            </td>
                            <td class="td-balance">
                                {{ number_format($account->balance, 0, ',', ' ') }}
                                <span class="td-balance-currency">FCFA</span>
                            </td>
                        </tr>
                        @endforeach

                        {{-- Total passif --}}
                        <tr class="bl-total-row">
                            <td><span class="total-label">Total Passif</span></td>
                            <td class="total-value-passif">
                                {{ number_format($totalLiabilities + $totalEquity, 0, ',', ' ') }}
                                <span class="total-currency">FCFA</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- ══ ÉQUILIBRE ══ --}}
    @php
        $ecart = $totalAssets - ($totalLiabilities + $totalEquity);
        $isBalanced = abs($ecart) < 0.01;
    @endphp

    <div class="equilibre-card">
        <div class="equilibre-top">
            <div class="eq-item">
                <span class="eq-label">Total Actif</span>
                <span class="eq-value eq-value-actif">
                    {{ number_format($totalAssets, 0, ',', ' ') }}
                    <span class="eq-currency">FCFA</span>
                </span>
            </div>

            <span class="eq-operator" aria-hidden="true">=</span>

            <div class="eq-item">
                <span class="eq-label">Total Passif</span>
                <span class="eq-value eq-value-passif">
                    {{ number_format($totalLiabilities + $totalEquity, 0, ',', ' ') }}
                    <span class="eq-currency">FCFA</span>
                </span>
            </div>

            <div class="eq-sep" aria-hidden="true"></div>

            <div class="eq-item">
                <span class="eq-label">Écart</span>
                <span class="eq-value {{ $isBalanced ? 'eq-value-ok' : 'eq-value-err' }}">
                    {{ number_format(abs($ecart), 0, ',', ' ') }}
                    <span class="eq-currency">FCFA</span>
                </span>
            </div>
        </div>

        <div class="equilibre-footer {{ $isBalanced ? 'eq-footer-ok' : 'eq-footer-err' }}" role="status">
            @if($isBalanced)
                <span class="eq-footer-icon" aria-hidden="true">✓</span>
                Bilan équilibré — Actif = Passif
            @else
                <span class="eq-footer-icon" aria-hidden="true">⚠</span>
                Bilan non équilibré — vérifiez vos écritures comptables
            @endif
        </div>
    </div>

</div>
@endsection