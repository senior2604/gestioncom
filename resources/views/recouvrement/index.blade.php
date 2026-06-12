{{-- resources/views/recouvrement/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Recouvrement — Créances clients')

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

.db-title em { font-style: italic; color: var(--red); }

.db-header-right { display: flex; align-items: center; gap: .625rem; flex-wrap: wrap; justify-content: flex-end; }

/* ── Boutons ── */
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
    white-space: nowrap;
}

.ac-btn svg { width: .875rem; height: .875rem; }
.ac-btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-md); }
.ac-btn:active { transform: translateY(0); }

.ac-btn-primary { background: var(--ink); color: var(--white); }
.ac-btn-green   { background: var(--green-lt); color: var(--green); border: 1px solid var(--green-md); }
.ac-btn-red     { background: var(--red-lt);   color: var(--red);   border: 1px solid var(--red-md); }

/* ══ STATS PANEL ══ */
.stats-panel {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.stat-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 1rem 1.25rem;
    box-shadow: var(--shadow-sm);
}

.stat-label {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--ink-3);
    margin-bottom: .25rem;
}

.stat-value {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--ink);
}

.stat-value.danger { color: var(--red); }
.stat-value.warning { color: var(--amber); }
.stat-value.success { color: var(--green); }

/* ══ FILTRE PANEL ══ */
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
    grid-template-columns: 1fr 1fr 1fr 1fr auto;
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

/* ══ TABLE PANEL ══ */
.table-panel {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}

/* ── Tableau Recouvrement ── */
.rec-table { width: 100%; border-collapse: collapse; }

.rec-thead th {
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

.rec-thead th:last-child { text-align: right; }

.rec-tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .12s;
    cursor: pointer;
}

.rec-tbody tr:last-child { border-bottom: none; }
.rec-tbody tr:hover { background: var(--bg); }

.rec-tbody td {
    padding: .75rem 1.25rem;
    font-size: .8125rem;
    color: var(--ink-2);
    vertical-align: middle;
}

/* Colonnes spécifiques */
.td-client {
    font-weight: 600;
    color: var(--ink);
}

.td-client-meta {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    color: var(--ink-4);
    margin-top: .1rem;
    letter-spacing: .04em;
}

.td-amount {
    font-family: 'Playfair Display', serif;
    font-size: .875rem;
    font-weight: 700;
    color: var(--ink);
}

.td-amount.danger { color: var(--red); }
.td-amount.success { color: var(--green); }

.td-date {
    font-family: 'DM Mono', monospace;
    font-size: .7rem;
    color: var(--ink-3);
    letter-spacing: .04em;
}

.td-date.overdue {
    color: var(--red);
    font-weight: 600;
}

/* Aging badges */
.aging-badge {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    padding: .15rem .4rem;
    border-radius: 4px;
    font-weight: 500;
}

.aging-0-30 { background: var(--green-lt); color: var(--green); }
.aging-31-60 { background: var(--amber-lt); color: var(--amber); }
.aging-61-90 { background: #fef3c7; color: #b45309; }
.aging-90-plus { background: var(--red-lt); color: var(--red); }

/* Statut tags */
.status-tag {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    padding: .2rem .55rem;
    border-radius: 100px;
    border: 1px solid;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: .35rem;
}

.st-pending   { color: var(--amber);  background: var(--amber-lt);  border-color: var(--amber-md); }
.st-promised  { color: var(--indigo); background: var(--indigo-lt); border-color: var(--indigo-md); }
.st-partial   { color: var(--purple); background: var(--purple-lt); border-color: var(--purple-md); }
.st-paid      { color: var(--green);  background: var(--green-lt);  border-color: var(--green-md); }
.st-cancelled { color: var(--red);    background: var(--red-lt);    border-color: var(--red-md); }

/* ── Actions ── */
.td-actions { text-align: right; white-space: nowrap; }

.action-link {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .08em;
    text-transform: uppercase;
    font-weight: 500;
    text-decoration: none;
    padding: .25rem .5rem;
    border-radius: 5px;
    transition: background .12s, color .12s;
    margin-left: .25rem;
    display: inline-block;
}

.action-link:first-child { margin-left: 0; }

.al-view    { color: var(--indigo); }
.al-view:hover { background: var(--indigo-lt); }

.al-pay    { color: var(--green); }
.al-pay:hover { background: var(--green-lt); }

/* ── Pagination ── */
.pagination-wrap {
    padding: .875rem 1.25rem;
    border-top: 1px solid var(--border);
    background: var(--bg);
}

/* ── Empty state ── */
.empty-state {
    padding: 3.5rem 1.25rem;
    text-align: center;
}

.empty-state-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--ink-3);
    margin-bottom: .5rem;
}

.empty-state-sub {
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    color: var(--ink-4);
    letter-spacing: .1em;
    margin-bottom: 1.25rem;
}

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}

.db-header     { animation: fadeUp .4s ease both; }
.stats-panel   { animation: fadeUp .4s .05s ease both; }
.filter-panel  { animation: fadeUp .4s .08s ease both; }
.table-panel   { animation: fadeUp .4s .13s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 900px) {
    .filter-grid { grid-template-columns: 1fr 1fr; }
    .db-header   { grid-template-columns: 1fr; }
    .db-header-right { justify-content: flex-start; }
}

@media (max-width: 600px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-title { font-size: 2rem; }
    .filter-grid { grid-template-columns: 1fr; }
    .stats-panel { grid-template-columns: 1fr 1fr; }
    .rec-table { font-size: .75rem; }
    .rec-table th, .rec-table td { padding: .5rem; }
    .rec-table td:nth-child(3),
    .rec-table td:nth-child(4),
    .rec-table th:nth-child(3),
    .rec-table th:nth-child(4) { display: none; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ — Permissions par rôle (plus fiable que @can sans gate définie) --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Comptabilité — Suivi des créances</span>
            <h1 class="db-title">Recouvrement <em>Clients</em></h1>
        </div>
        <div class="db-header-right">
            {{-- ✅ BOUTONS CONDITIONNELS — Visibles pour Admin/Comptable --}}
            @if(auth()->user()->isAdmin() || auth()->user()->isAccountant())
            <div style="display:flex; gap:.5rem; flex-wrap:wrap;">
                {{-- Bouton Nouvelle créance --}}
                <a href="{{ route('recouvrement.create') }}" class="ac-btn ac-btn-primary">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="width:.875rem;height:.875rem">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Nouvelle créance
                </a>
                {{-- Bouton Voir les clients --}}
                <a href="{{ route('clients.index') }}" class="ac-btn" style="background:var(--bg); border:1px solid var(--border);">
                    👥 Clients
                </a>
            </div>
            @endif
        </div>
    </header>

    {{-- ══ STATS RAPIDES ══ — CORRECTION: valeurs sécurisées avec ?? --}}
    <div class="stats-panel">
        <div class="stat-card">
            <div class="stat-label">Total à récupérer</div>
            <div class="stat-value danger">{{ number_format($stats['total_due'] ?? 0, 0, ',', ' ') }}</div>
            <div style="font-size:.7rem; color:var(--ink-4); margin-top:.25rem; font-family:'DM Mono',monospace;">FCFA</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">⚠️ En retard >90j</div>
            <div class="stat-value warning">{{ number_format($stats['critical'] ?? 0, 0) }}</div>
            <div style="font-size:.7rem; color:var(--ink-4); margin-top:.25rem; font-family:'DM Mono',monospace;">créances</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">🤝 Promesses</div>
            <div class="stat-value" style="color:var(--indigo);">{{ number_format($stats['promised'] ?? 0, 0) }}</div>
            <div style="font-size:.7rem; color:var(--ink-4); margin-top:.25rem; font-family:'DM Mono',monospace;">en attente</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">📋 En cours</div>
            <div class="stat-value">{{ number_format($stats['pending'] ?? 0, 0) }}</div>
            <div style="font-size:.7rem; color:var(--ink-4); margin-top:.25rem; font-family:'DM Mono',monospace;">créances</div>
        </div>
    </div>

    {{-- ══ FILTRES ══ — CORRECTION: noms de champs cohérents avec controller --}}
    <div class="filter-panel">
        <form method="GET" action="{{ route('recouvrement.index') }}" class="filter-grid">
            <div class="filter-field">
                <label class="filter-label">Statut</label>
                <div class="filter-select-wrap">
                    <select name="status" class="filter-select" onchange="this.form.submit()">
                        <option value="">Tous</option>
                        <option value="pending"   {{ ($filters['status'] ?? '') === 'pending'   ? 'selected' : '' }}>⏳ En attente</option>
                        <option value="promised"  {{ ($filters['status'] ?? '') === 'promised'  ? 'selected' : '' }}>🤝 Promesse</option>
                        <option value="partial"   {{ ($filters['status'] ?? '') === 'partial'   ? 'selected' : '' }}>💰 Partiel</option>
                        <option value="paid"      {{ ($filters['status'] ?? '') === 'paid'      ? 'selected' : '' }}>✅ Payé</option>
                        <option value="cancelled" {{ ($filters['status'] ?? '') === 'cancelled' ? 'selected' : '' }}>❌ Annulé</option>
                    </select>
                </div>
            </div>

            <div class="filter-field">
                <label class="filter-label">Échéance</label>
                <div class="filter-select-wrap">
                    <select name="aging" class="filter-select" onchange="this.form.submit()">
                        <option value="">Toutes</option>
                        <option value="0-30"  {{ ($filters['aging'] ?? '') === '0-30'  ? 'selected' : '' }}>0-30 jours</option>
                        <option value="31-60" {{ ($filters['aging'] ?? '') === '31-60' ? 'selected' : '' }}>31-60 jours</option>
                        <option value="61-90" {{ ($filters['aging'] ?? '') === '61-90' ? 'selected' : '' }}>61-90 jours</option>
                        <option value="90+"   {{ ($filters['aging'] ?? '') === '90+'   ? 'selected' : '' }}>90+ jours 🔴</option>
                    </select>
                </div>
            </div>

            <div class="filter-field">
                <label class="filter-label">Client</label>
                <div class="filter-select-wrap">
                    <select name="client_id" class="filter-select" onchange="this.form.submit()">
                        <option value="">Tous</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ ($filters['client_id'] ?? '') == $client->id ? 'selected' : '' }}>
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="filter-field">
                <label class="filter-label">Recherche</label>
                <input type="search" name="search"
                       placeholder="Nom du client..."
                       value="{{ $filters['search'] ?? '' }}"
                       class="filter-input"
                       onchange="this.form.submit()">
            </div>

            <div class="filter-field">
                <label class="filter-label">&nbsp;</label>
                <button type="button" class="ac-btn" style="width:100%; justify-content:center; background:var(--bg); border:1px solid var(--border);"
                        onclick="window.location='{{ route('recouvrement.index') }}'">
                    ↺ Reset
                </button>
            </div>
        </form>
    </div>

    {{-- ══ TABLEAU ══ — CORRECTION: $receivables est bien défini ici --}}
    <div class="table-panel">
        <div style="overflow-x:auto;">
            <table class="rec-table">
                <thead class="rec-thead">
                    <tr>
                        <th>Client</th>
                        <th>Magasin</th>
                        <th>Original</th>
                        <th>Reste</th>
                        <th>Échéance</th>
                        <th>Âge</th>
                        <th>Statut</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody class="rec-tbody">
                    @forelse($receivables as $r)
                    @php
                        $statusClass = match($r->status) {
                            'pending'   => 'st-pending',
                            'promised'  => 'st-promised',
                            'partial'   => 'st-partial',
                            'paid'      => 'st-paid',
                            'cancelled' => 'st-cancelled',
                            default     => '',
                        };
                        $agingClass = match($r->aging) {
                            '0-30'  => 'aging-0-30',
                            '31-60' => 'aging-31-60',
                            '61-90' => 'aging-61-90',
                            '90+'   => 'aging-90-plus',
                            default => '',
                        };
                    @endphp
                    <tr onclick="window.location='{{ route('recouvrement.show', $r) }}'">
                        {{-- Client — CORRECTION: accès sécurisé aux relations --}}
                        <td>
                            <div class="td-client">{{ $r->client?->name ?? '—' }}</div>
                            @if($r->assignedUser)
                            <div class="td-client-meta">👤 {{ $r->assignedUser?->name ?? '—' }}</div>
                            @endif
                        </td>

                        {{-- Magasin — CORRECTION: fallback sécurisé --}}
                        <td>{{ $r->magasin?->name ?? '—' }}</td>

                        {{-- Montant original --}}
                        <td class="td-amount">{{ number_format($r->original_amount ?? 0, 0, ',', ' ') }}</td>

                        {{-- Reste à payer — CORRECTION: couleur dynamique --}}
                        <td class="td-amount {{ $r->remaining_amount > 0 ? 'danger' : 'success' }}">
                            {{ number_format($r->remaining_amount ?? 0, 0, ',', ' ') }}
                        </td>

                        {{-- Date d'échéance — CORRECTION: formatage sécurisé + overdue --}}
                        <td class="td-date {{ $r->due_date && $r->due_date->isPast() && $r->status !== 'paid' ? 'overdue' : '' }}">
                            {{ $r->due_date ? $r->due_date->format('d/m/Y') : '—' }}
                        </td>

                        {{-- Badge Âge — CORRECTION: classe dynamique --}}
                        <td>
                            <span class="aging-badge {{ $agingClass }}">{{ $r->aging }}j</span>
                        </td>

                        {{-- Statut — CORRECTION: fallback si status_label n'existe pas --}}
                        <td>
                            <span class="status-tag {{ $statusClass }}">
                                @switch($r->status)
                                    @case('pending') ⏳ En attente @break
                                    @case('promised') 🤝 Promesse @break
                                    @case('partial') 💰 Partiel @break
                                    @case('paid') ✅ Payé @break
                                    @case('cancelled') ❌ Annulé @break
                                    @default {{ ucfirst($r->status) }}
                                @endswitch
                            </span>
                        </td>

                        {{-- Actions — CORRECTION: permissions granulaires --}}
                        <td class="td-actions" onclick="event.stopPropagation();">
                            <a href="{{ route('recouvrement.show', $r) }}" class="action-link al-view" title="Voir le détail">👁️</a>
                            
                            {{-- Enregistrer un paiement (si reste > 0 et non annulé) --}}
                            @if(($r->remaining_amount ?? 0) > 0 && $r->status !== 'cancelled')
                            <form action="{{ route('recouvrement.pay', $r) }}" method="POST" style="display:inline;" onsubmit="return confirm('Enregistrer un paiement pour cette créance ?')">
                                @csrf
                                <button type="submit" class="action-link al-pay" title="Enregistrer un paiement">💰</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="empty-state-title">Aucune créance trouvée</div>
                                <div class="empty-state-sub">// modifiez les filtres</div>
                                
                                {{-- ✅ LIENS CONDITIONNELS — Visibles pour Admin/Comptable --}}
                                @if(auth()->user()->isAdmin() || auth()->user()->isAccountant())
                                <p class="empty-state-sub" style="margin-top:0">ou créez une nouvelle créance</p>
                                <div style="display:flex; gap:.5rem; justify-content:center; flex-wrap:wrap;">
                                    <a href="{{ route('recouvrement.create') }}" class="ac-btn ac-btn-primary" style="display:inline-flex;">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="width:.875rem;height:.875rem">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        Nouvelle créance
                                    </a>
                                    <a href="{{ route('clients.index') }}" class="ac-btn" style="background:var(--bg); border:1px solid var(--border);">
                                        👥 Voir les clients
                                    </a>
                                </div>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination — CORRECTION: avec query params --}}
        @if($receivables->hasPages())
        <div class="pagination-wrap">
            {{ $receivables->appends(request()->query())->links() }}
        </div>
        @endif
    </div>

</div>

{{-- Toast de confirmation — CORRECTION: style inline cohérent --}}
@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toast = document.createElement('div');
    toast.style.cssText = 'position:fixed;bottom:2rem;right:2rem;background:var(--green);color:#fff;padding:1rem 1.5rem;border-radius:16px;box-shadow:var(--shadow-lg);z-index:9999;font-family:var(--font-sans);animation:fadeUp .3s ease;';
    toast.innerHTML = '✅ {{ session('success') }}';
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 4000);
});
</script>
@endif
@endsection