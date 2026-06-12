{{-- resources/views/dashboard/cashier.blade.php — MIS À JOUR —}}
@extends('layouts.app')

@section('title', 'Tableau de bord — Caisse')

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
    --green:       #1a7a4a;
    --green-lt:    #eaf5ef;
    --green-md:    #a8d9bc;
    --amber:       #b05c00;
    --amber-lt:    #fdf4e7;
    --amber-md:    #f2c98a;
    --indigo:      #3d4eac;
    --indigo-lt:   #eef0fb;
    --indigo-md:   #c5caee;
    --purple:      #6d28d9;
    --purple-lt:   #f3f0ff;
    --purple-md:   #c4b5fd;
    --teal:        #0f766e;
    --teal-lt:     #f0fdfa;
    --teal-md:     #99f6e4;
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
    font-size: clamp(2rem, 4vw, 3.25rem);
    font-weight: 800;
    letter-spacing: -.02em;
    line-height: 1;
    color: var(--ink);
}

.db-title em { font-style: italic; color: var(--green); }

.db-subtitle {
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    color: var(--ink-4);
    letter-spacing: .08em;
    margin-top: .25rem;
}

/* ══ BOUTON PRINCIPAL ══ */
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
    display: inline-flex; align-items: center; gap: .375rem;
    letter-spacing: .01em;
    white-space: nowrap;
}

.ac-btn svg { width: .875rem; height: .875rem; }
.ac-btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-md); }
.ac-btn:active { transform: translateY(0); }
.ac-btn-primary { background: var(--ink); color: var(--white); }
.ac-btn-green   { background: var(--green); color: var(--white); }

/* ══ KPI GRID ══ */
.kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: .75rem;
    margin-bottom: 1.5rem;
}

.kpi-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 1.125rem 1.25rem;
    box-shadow: var(--shadow-sm);
    display: flex; flex-direction: column; gap: .25rem;
}

.kpi-label {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-4);
}

.kpi-value {
    font-family: 'Playfair Display', serif;
    font-size: 1.875rem;
    font-weight: 800;
    letter-spacing: -.03em;
    line-height: 1;
    color: var(--ink);
}

.kpi-value.is-green  { color: var(--green); }
.kpi-value.is-indigo { color: var(--indigo); }
.kpi-value.is-purple { color: var(--purple); }
.kpi-value.is-sm     { font-size: 1.375rem; }

.kpi-currency {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    font-weight: 400;
    color: var(--ink-4);
    margin-left: .2rem;
}

.kpi-sub {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    color: var(--ink-4);
    letter-spacing: .06em;
    margin-top: .125rem;
}

/* ══ ACCÈS RAPIDE ══ */
.quick-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: .75rem;
    margin-bottom: 1.5rem;
}

.quick-card {
    display: flex;
    align-items: center;
    gap: .875rem;
    padding: 1.125rem 1.25rem;
    border: 1.5px solid var(--border);
    border-radius: var(--r-lg);
    background: var(--white);
    text-decoration: none;
    transition: border-color .15s, transform .12s, box-shadow .15s;
    box-shadow: var(--shadow-sm);
}

.quick-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.quick-card.qc-green  { border-color: var(--green-md); }
.quick-card.qc-indigo { border-color: var(--indigo-md); }
.quick-card.qc-purple { border-color: var(--purple-md); }

.quick-card.qc-green:hover  { border-color: var(--green); }
.quick-card.qc-indigo:hover { border-color: var(--indigo); }
.quick-card.qc-purple:hover { border-color: var(--purple); }

.quick-icon {
    width: 2.5rem; height: 2.5rem;
    border-radius: var(--r);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    border: 1px solid;
}

.quick-icon svg { width: 1.125rem; height: 1.125rem; }

.qi-green  { background: var(--green-lt);  color: var(--green);  border-color: var(--green-md); }
.qi-indigo { background: var(--indigo-lt); color: var(--indigo); border-color: var(--indigo-md); }
.qi-purple { background: var(--purple-lt); color: var(--purple); border-color: var(--purple-md); }

.quick-text { display: flex; flex-direction: column; gap: .125rem; }
.quick-name { font-size: .875rem; font-weight: 700; color: var(--ink); letter-spacing: -.01em; }
.quick-desc { font-family: 'DM Mono', monospace; font-size: .6rem; color: var(--ink-4); letter-spacing: .06em; }

/* ══ TABLE PANEL ══ */
.table-panel {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}

.panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 1.375rem;
    border-bottom: 1px solid var(--border);
}

.panel-title { font-size: .875rem; font-weight: 700; color: var(--ink); letter-spacing: -.01em; }

.see-all-link {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--green);
    text-decoration: none;
    display: flex; align-items: center; gap: .25rem;
    transition: color .12s;
}

.see-all-link:hover { color: var(--ink); }
.see-all-link svg { width: .7rem; height: .7rem; }

/* Table */
.sale-table { width: 100%; border-collapse: collapse; }

.sale-thead th {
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

.sale-thead th.align-right { text-align: right; }

.sale-tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .12s;
}

.sale-tbody tr:last-child { border-bottom: none; }
.sale-tbody tr:hover { background: var(--bg); }

.sale-tbody td {
    padding: .75rem 1.25rem;
    font-size: .8125rem;
    color: var(--ink-2);
    vertical-align: middle;
}

.sale-tbody td.align-right { text-align: right; }

.td-ref {
    font-family: 'DM Mono', monospace;
    font-size: .7rem;
    font-weight: 500;
    color: var(--green);
    letter-spacing: .04em;
}

.td-time {
    font-family: 'DM Mono', monospace;
    font-size: .7rem;
    color: var(--ink-3);
    letter-spacing: .06em;
}

.td-client { font-size: .8rem; color: var(--ink-2); }
.td-client.is-libre { color: var(--ink-4); font-style: italic; }

.td-total {
    font-family: 'Playfair Display', serif;
    font-size: .9rem;
    font-weight: 700;
    color: var(--ink);
    letter-spacing: -.01em;
}

.td-currency {
    font-family: 'DM Mono', monospace;
    font-size: .55rem;
    font-weight: 400;
    color: var(--ink-4);
    margin-left: .2rem;
}

.pay-tag {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    padding: .2rem .55rem;
    border-radius: 100px;
    border: 1px solid;
    color: var(--green);
    background: var(--green-lt);
    border-color: var(--green-md);
    white-space: nowrap;
    display: inline-block;
}

/* Empty state */
.empty-state { padding: 3rem 1.25rem; text-align: center; }
.empty-icon  { width: 2.5rem; height: 2.5rem; color: var(--ink-4); margin: 0 auto .75rem; }
.empty-title { font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 700; color: var(--ink-3); margin-bottom: .3rem; }
.empty-sub   { font-family: 'DM Mono', monospace; font-size: .65rem; color: var(--ink-4); letter-spacing: .1em; margin-bottom: 1.25rem; }

/* ══ DEBUG PANEL ══ */
.debug-panel {
    margin-top: 2rem;
    padding: 1rem;
    background: #fff3cd;
    border: 1px solid #ffc107;
    border-radius: 8px;
    font-family: 'DM Mono', monospace;
    font-size: 11px;
    color: #856404;
}
.debug-panel strong { display: block; margin-bottom: 0.5rem; }
.debug-panel pre { white-space: pre-wrap; word-break: break-all; margin: 0; max-height: 200px; overflow-y: auto; }
.debug-panel button {
    margin-top: 0.5rem;
    padding: 0.25rem 0.75rem;
    background: #856404;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    font-size: 10px;
}

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}

.db-header   { animation: fadeUp .4s ease both; }
.kpi-grid    { animation: fadeUp .4s .06s ease both; }
.quick-grid  { animation: fadeUp .4s .1s ease both; }
.table-panel { animation: fadeUp .4s .14s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 900px) {
    .kpi-grid   { grid-template-columns: repeat(2, 1fr); }
    .quick-grid { grid-template-columns: 1fr; }
}

@media (max-width: 560px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-header { grid-template-columns: 1fr; }
    .kpi-grid { grid-template-columns: 1fr 1fr; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ — CORRECTION: affichage du magasin du caissier —}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Caisse — {{ $assignedMagasin?->name ?? auth()->user()->magasin?->name ?? 'Votre magasin' }}</span>
            <h1 class="db-title">
                Bonjour,&nbsp;<em>{{ explode(' ', auth()->user()->name)[0] }}</em>
            </h1>
            <div class="db-subtitle">{{ today()->isoFormat('dddd D MMMM Y') ?? today()->format('d/m/Y') }}</div>
        </div>
        <a href="{{ route('sales.caisse', ['magasin_id' => auth()->user()->magasin_id]) }}" class="ac-btn ac-btn-green">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
            Nouvelle vente
        </a>
    </header>

    {{-- ══ KPI — CORRECTION: fallbacks pour valeurs nulles —}}
    <div class="kpi-grid">
        <div class="kpi-card">
            <span class="kpi-label">Ventes aujourd'hui</span>
            <span class="kpi-value">{{ $stats['sales_today'] ?? 0 }}</span>
            <span class="kpi-sub">transactions</span>
        </div>
        <div class="kpi-card">
            <span class="kpi-label">Total encaissé</span>
            <span class="kpi-value is-green is-sm">
                {{ number_format($stats['total_today'] ?? 0, 0, ',', ' ') }}
                <span class="kpi-currency">FCFA</span>
            </span>
            <span class="kpi-sub">ce jour</span>
        </div>
        <div class="kpi-card">
            <span class="kpi-label">Articles vendus</span>
            <span class="kpi-value is-indigo">{{ $stats['items_sold'] ?? 0 }}</span>
            <span class="kpi-sub">unités</span>
        </div>
        <div class="kpi-card">
            <span class="kpi-label">Clients uniques</span>
            <span class="kpi-value is-purple">{{ $stats['unique_clients'] ?? 0 }}</span>
            <span class="kpi-sub">aujourd'hui</span>
        </div>
    </div>

    {{-- ══ ACCÈS RAPIDE — CORRECTION: liens avec magasin_id —}}
    <div class="quick-grid">

        <a href="{{ route('sales.caisse', ['magasin_id' => auth()->user()->magasin_id]) }}" class="quick-card qc-green">
            <div class="quick-icon qi-green">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
            </div>
            <div class="quick-text">
                <span class="quick-name">Nouvelle Vente</span>
                <span class="quick-desc">Ouvrir la caisse</span>
            </div>
        </a>

        <a href="{{ route('clients.index', ['magasin_id' => auth()->user()->magasin_id]) }}" class="quick-card qc-indigo">
            <div class="quick-icon qi-indigo">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div class="quick-text">
                <span class="quick-name">Clients</span>
                <span class="quick-desc">Rechercher un client</span>
            </div>
        </a>

        <a href="{{ route('sales.index', ['magasin_id' => auth()->user()->magasin_id]) }}" class="quick-card qc-purple">
            <div class="quick-icon qi-purple">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div class="quick-text">
                <span class="quick-name">Historique</span>
                <span class="quick-desc">Mes ventes du jour</span>
            </div>
        </a>

    </div>

    {{-- ══ DERNIÈRES VENTES —}}
    <div class="table-panel">
        <div class="panel-header">
            <span class="panel-title">Vos dernières ventes</span>
            <a href="{{ route('sales.index', ['magasin_id' => auth()->user()->magasin_id]) }}" class="see-all-link">
                Voir tout
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <div style="overflow-x:auto;">
            <table class="sale-table">
                <thead class="sale-thead">
                    <tr>
                        <th>Référence</th>
                        <th>Heure</th>
                        <th>Client</th>
                        <th class="align-right">Total</th>
                        <th>Paiement</th>
                    </tr>
                </thead>
                <tbody class="sale-tbody">
                    @forelse($recentSales ?? [] as $sale)
                    <tr>
                        <td><span class="td-ref">{{ $sale->reference ?? '—' }}</span></td>
                        <td><span class="td-time">{{ $sale->created_at?->format('H:i') ?? '—' }}</span></td>
                        <td>
                            <span class="td-client {{ $sale->client ? '' : 'is-libre' }}">
                                {{ $sale->client?->name ?? 'Client libre' }}
                            </span>
                        </td>
                        <td class="align-right">
                            <span class="td-total">{{ number_format($sale->total ?? 0, 0, ',', ' ') }}</span>
                            <span class="td-currency">FCFA</span>
                        </td>
                        <td>
                            <span class="pay-tag">
                                {{ $sale->payments->first()?->payment_method_label ?? 'Espèces' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <svg class="empty-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <div class="empty-title">Aucune vente aujourd'hui</div>
                                <div class="empty-sub">// la journée commence maintenant</div>
                                <a href="{{ route('sales.caisse', ['magasin_id' => auth()->user()->magasin_id]) }}" class="ac-btn ac-btn-green" style="display:inline-flex;">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="width:.875rem;height:.875rem">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Commencer une vente
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- 🔍 DEBUG PANEL — Seulement en local pour le débogage —}}
    @if(app()->environment('local'))
    <div class="debug-panel">
        <strong>🔍 DEBUG — Cashier Dashboard</strong>
        <pre>User magasin_id: {{ auth()->user()->magasin_id ?? 'null' }}
Assigned magasin: {{ $assignedMagasin?->name ?? 'null' }}
Stats: {{ json_encode($stats ?? [], JSON_PRETTY_PRINT) }}
Recent sales count: {{ count($recentSales ?? []) }}</pre>
        <button onclick="navigator.clipboard.writeText(this.previousElementSibling.textContent).then(() => alert('✅ Logs copiés !'))">📋 Copier</button>
    </div>
    @endif

</div>
@endsection