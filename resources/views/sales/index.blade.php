{{-- resources/views/sales/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Historique des Ventes')

@push('styles')
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@300;400;500&display=swap');

:root {
    --white: #ffffff; --bg: #f7f7f5; --bg-subtle: #f0f0ec;
    --border: #e4e4de; --border-dark: #ccccc4;
    --ink: #141412; --ink-2: #4a4a44; --ink-3: #9a9a90; --ink-4: #c8c8c0;
    --indigo: #3d4eac; --indigo-lt: #eef0fb; --indigo-md: #c5caee;
    --green: #1a7a4a; --green-lt: #eaf5ef; --green-md: #a8d9bc;
    --red: #c0392b; --red-lt: #fdf0ee; --red-md: #f0b8b2;
    --amber: #b05c00; --amber-lt: #fdf4e7; --amber-md: #f2c98a;
    --slate: #5b6672; --slate-lt: #f0f2f4;
    --r: 10px; --r-lg: 16px;
    --shadow-sm: 0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
    --shadow-md: 0 4px 16px rgba(0,0,0,.07), 0 1px 4px rgba(0,0,0,.04);
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
    background: var(--bg); color: var(--ink);
    font-family: 'DM Sans', sans-serif; font-size: 14px; line-height: 1.5;
    -webkit-font-smoothing: antialiased;
}

.db { max-width: 1480px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }

/* ══ HEADER ══ */
.db-header {
    display: grid; grid-template-columns: 1fr auto; align-items: end;
    gap: 1rem; margin-bottom: 2.5rem; padding-bottom: 2rem;
    border-bottom: 2px solid var(--ink);
}
.db-header-left { display: flex; flex-direction: column; gap: .25rem; }
.db-overline {
    font-family: 'DM Mono', monospace; font-size: .6875rem;
    letter-spacing: .18em; text-transform: uppercase; color: var(--ink-3);
}
.db-title {
    font-family: 'Playfair Display', serif; font-size: clamp(2rem, 4vw, 3.25rem);
    font-weight: 800; letter-spacing: -.02em; line-height: 1; color: var(--ink);
}
.db-title em { font-style: italic; color: var(--indigo); }
.db-header-right { display: flex; align-items: center; gap: .625rem; flex-wrap: wrap; justify-content: flex-end; }

/* ── Boutons ── */
.ac-btn {
    font-family: 'DM Sans', sans-serif; font-size: .8rem; font-weight: 600;
    padding: .5rem 1.125rem; border-radius: var(--r); border: none;
    cursor: pointer; transition: transform .15s, box-shadow .15s;
    text-decoration: none; display: inline-flex; align-items: center;
    gap: .375rem; letter-spacing: .01em; white-space: nowrap;
}
.ac-btn svg { width: .875rem; height: .875rem; }
.ac-btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-md); }
.ac-btn:active { transform: translateY(0); }
.ac-btn-primary { background: var(--ink); color: var(--white); }
.ac-btn-green { background: var(--green-lt); color: var(--green); border: 1px solid var(--green-md); }
.ac-btn-red { background: var(--red-lt); color: var(--red); border: 1px solid var(--red-md); }

/* ══ FILTRE PANEL ══ */
.filter-panel {
    background: var(--white); border: 1px solid var(--border);
    border-radius: var(--r-lg); padding: 1.25rem 1.375rem;
    box-shadow: var(--shadow-sm); margin-bottom: 1rem;
}
.filter-grid { display: grid; grid-template-columns: 1fr 1fr 1fr 1fr auto; gap: 1rem; align-items: end; }
.filter-field { display: flex; flex-direction: column; gap: .375rem; }
.filter-label {
    font-family: 'DM Mono', monospace; font-size: .6rem;
    letter-spacing: .14em; text-transform: uppercase; color: var(--ink-3);
}
.filter-input, .filter-select {
    font-family: 'DM Sans', sans-serif; font-size: .8125rem; color: var(--ink-2);
    background: var(--bg); border: 1px solid var(--border); border-radius: var(--r);
    padding: .5rem .875rem; outline: none; transition: border-color .15s, box-shadow .15s; width: 100%;
    appearance: none; -webkit-appearance: none;
}
.filter-input:focus, .filter-select:focus {
    border-color: var(--indigo); box-shadow: 0 0 0 3px rgba(61,78,172,.08); background: var(--white);
}
.filter-select-wrap { position: relative; }
.filter-select-wrap::after {
    content: ''; position: absolute; right: .75rem; top: 50%; transform: translateY(-50%);
    width: 0; height: 0; border-left: 4px solid transparent; border-right: 4px solid transparent;
    border-top: 5px solid var(--ink-3); pointer-events: none;
}

/* ══ TABLE PANEL ══ */
.table-panel {
    background: var(--white); border: 1px solid var(--border);
    border-radius: var(--r-lg); box-shadow: var(--shadow-sm); overflow: hidden;
}
.prod-table { width: 100%; border-collapse: collapse; }
.prod-thead th {
    padding: .625rem 1.25rem; text-align: left;
    font-family: 'DM Mono', monospace; font-size: .575rem;
    letter-spacing: .14em; text-transform: uppercase; color: var(--ink-3);
    background: var(--bg); border-bottom: 1px solid var(--border); font-weight: 500; white-space: nowrap;
}
.prod-thead th:last-child { text-align: right; }
.prod-tbody tr { border-bottom: 1px solid var(--border); transition: background .12s; }
.prod-tbody tr:last-child { border-bottom: none; }
.prod-tbody tr:hover { background: var(--bg); }
.prod-tbody td { padding: .75rem 1.25rem; font-size: .8125rem; color: var(--ink-2); vertical-align: middle; }

/* Colonnes spécifiques */
.td-ref { font-family: 'DM Mono', monospace; font-size: .7rem; color: var(--ink-3); letter-spacing: .04em; white-space: nowrap; }
.td-date { font-family: 'DM Mono', monospace; font-size: .7rem; color: var(--ink-3); }
.td-client { font-weight: 600; color: var(--ink); }
.td-client-sub { font-family: 'DM Mono', monospace; font-size: .6rem; color: var(--ink-4); }
.td-magasin { font-size: .8rem; color: var(--ink-2); }

/* Totaux & Remises */
.td-total-group { display: flex; flex-direction: column; gap: 0.15rem; }
.td-total { font-family: 'Playfair Display', serif; font-size: .9375rem; font-weight: 700; color: var(--ink); white-space: nowrap; }
.td-total-unit { font-family: 'DM Mono', monospace; font-size: .575rem; color: var(--ink-4); letter-spacing: .05em; }
.td-discount { font-family: 'DM Mono', monospace; font-size: .65rem; color: var(--red); font-weight: 600; }
.td-subtotal { font-family: 'DM Mono', monospace; font-size: .65rem; color: var(--ink-4); text-decoration: line-through; }

/* Status tag */
.status-tag {
    font-family: 'DM Mono', monospace; font-size: .575rem; font-weight: 500;
    letter-spacing: .1em; text-transform: uppercase; padding: .2rem .55rem;
    border-radius: 100px; border: 1px solid; white-space: nowrap;
}
.tag-completed { color: var(--green); background: var(--green-lt); border-color: var(--green-md); }
.tag-cancelled { color: var(--red); background: var(--red-lt); border-color: var(--red-md); }
.tag-pending { color: var(--amber); background: var(--amber-lt); border-color: var(--amber-md); }

/* Payment badge */
.payment-badge {
    font-family: 'DM Mono', monospace; font-size: .65rem; font-weight: 500;
    padding: .2rem .5rem; border-radius: 5px; background: var(--bg-subtle);
    color: var(--ink-2); border: 1px solid var(--border);
}

/* ✅ NOUVEAU : Styles pour la colonne Retours */
.return-badge {
    display: inline-flex; align-items: center; gap: 0.25rem;
    font-family: 'DM Mono', monospace; font-size: 0.7rem;
    padding: 0.2rem 0.5rem; border-radius: 100px;
    white-space: nowrap; cursor: help;
}
.return-badge.full {
    background: var(--red-lt); color: var(--red); border-color: var(--red-md);
}
.return-badge.partial {
    background: var(--amber-lt); color: var(--amber); border-color: var(--amber-md);
}
.return-badge.none {
    color: var(--ink-4);
}

.return-tooltip {
    display: none; position: absolute; bottom: 100%; left: 50%;
    transform: translateX(-50%); background: white;
    border: 1px solid var(--border); border-radius: 6px;
    padding: 0.75rem; font-size: 0.7rem; width: 220px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.12); z-index: 50;
    text-align: left;
}
.return-tooltip strong {
    display: block; margin-bottom: 0.5rem; color: var(--ink);
    font-size: 0.75rem; border-bottom: 1px solid var(--bg-subtle);
    padding-bottom: 0.375rem;
}
.return-tooltip-item {
    display: flex; justify-content: space-between;
    margin-bottom: 0.375rem; color: var(--ink-2);
}
.return-tooltip-item span:last-child {
    color: var(--red); font-weight: 600;
}
.return-tooltip-link {
    display: block; margin-top: 0.5rem; padding-top: 0.5rem;
    border-top: 1px solid var(--bg-subtle);
    color: var(--indigo); text-decoration: none; font-weight: 600;
}
.return-tooltip-link:hover { text-decoration: underline; }
.return-wrapper { position: relative; display: inline-block; }

/* ── Actions & Groupes ── */
.td-actions { text-align: right; white-space: nowrap; }
.action-group { display: flex; gap: 0.375rem; justify-content: flex-end; align-items: center; }

.action-link {
    font-family: 'DM Mono', monospace; font-size: .6rem; letter-spacing: .08em;
    text-transform: uppercase; font-weight: 600; text-decoration: none;
    padding: .35rem .65rem; border-radius: 6px; transition: all .12s;
    display: inline-flex; align-items: center; gap: 0.25rem;
}
.action-link:first-child { margin-left: 0; }
.al-ticket { color: var(--indigo); background: var(--indigo-lt); }
.al-ticket:hover { background: var(--indigo); color: white; }
.al-pay { color: var(--green); background: var(--green-lt); border: 1px solid var(--green-md); }
.al-pay:hover { background: var(--green); color: white; }
.al-view { color: var(--slate); background: var(--slate-lt); }
.al-view:hover { background: var(--slate); color: white; }

/* ── Empty state ── */
.empty-state { padding: 3.5rem 1.25rem; text-align: center; }
.empty-state-title {
    font-family: 'Playfair Display', serif; font-size: 1.125rem;
    font-weight: 700; color: var(--ink-3); margin-bottom: .5rem;
}
.empty-state-sub {
    font-family: 'DM Mono', monospace; font-size: .65rem;
    color: var(--ink-4); letter-spacing: .1em; margin-bottom: 1.25rem;
}

/* ═─ Pagination ═─ */
.pagination-wrap { padding: .875rem 1.25rem; border-top: 1px solid var(--border); background: var(--bg); }

/* ══ MODALE DE PAIEMENT ══ */
.modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(2px); }
.modal.active { display: flex; animation: fadeIn 0.2s ease; }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

.modal-content {
    background: white; padding: 2rem; border-radius: var(--r-lg);
    width: 90%; max-width: 500px; box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    position: relative; max-height: 90vh; overflow-y: auto;
}

/* ══ RESPONSIVE ══ */
@media (max-width: 1100px) { .filter-grid { grid-template-columns: 1fr 1fr; } }
@media (max-width: 700px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-title { font-size: 2rem; }
    .filter-grid { grid-template-columns: 1fr; }
    .db-header { grid-template-columns: 1fr; }
    .db-header-right { justify-content: flex-start; }
    .action-group { flex-direction: column; }
    .return-tooltip { left: auto; right: 0; transform: none; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Ventes — Historique</span>
            <h1 class="db-title">Mes <em>Ventes</em></h1>
        </div>
        <div class="db-header-right">
            @if(auth()->user()->isSeller() || auth()->user()->isAdmin())
            <a href="{{ route('sales.create') }}" class="ac-btn ac-btn-primary">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Nouvelle Vente
            </a>
            @endif
            
            @if(auth()->user()->isCashier() || auth()->user()->isAdmin())
            <a href="{{ route('sales.caisse') }}" class="ac-btn ac-btn-green" style="margin-left: 0.5rem;">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="width: .875rem; height: .875rem;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                Caisse
            </a>
            @endif
        </div>
    </header>

    {{-- ══ FILTRES ══ --}}
    <div class="filter-panel">
        <form method="GET" action="{{ route('sales.index') }}" class="filter-grid">
            <div class="filter-field">
                <label class="filter-label">Du</label>
                <input type="date" name="start_date" value="{{ $filters['start_date'] ?? '' }}" class="filter-input">
            </div>
            <div class="filter-field">
                <label class="filter-label">Au</label>
                <input type="date" name="end_date" value="{{ $filters['end_date'] ?? '' }}" class="filter-input">
            </div>
            <div class="filter-field">
                <label class="filter-label">Client</label>
                <div class="filter-select-wrap">
                    <select name="client_id" class="filter-select">
                        <option value="">Tous les clients</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ ($filters['client_id'] ?? '') == $client->id ? 'selected' : '' }}>
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="filter-field">
                <label class="filter-label">Statut</label>
                <div class="filter-select-wrap">
                    <select name="status" class="filter-select">
                        <option value="">Tous</option>
                        <option value="pending_payment" {{ ($filters['status'] ?? '') == 'pending_payment' ? 'selected' : '' }}>En attente</option>
                        <option value="completed" {{ ($filters['status'] ?? '') == 'completed' ? 'selected' : '' }}>Complétée</option>
                        <option value="cancelled" {{ ($filters['status'] ?? '') == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                    </select>
                </div>
            </div>
            <div class="filter-field">
                <label class="filter-label">&nbsp;</label>
                <button type="submit" class="ac-btn ac-btn-primary" style="width:100%; justify-content:center;">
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
            <table class="prod-table">
                <thead class="prod-thead">
                    <tr>
                        <th>Référence</th>
                        <th>Date</th>
                        <th>Client</th>
                        @if(!auth()->user()->isCashier())
                        <th>Vendeur</th>
                        <th>Magasin</th>
                        @endif
                        <th>Total</th>
                        {{-- ✅ NOUVEAU : En-tête Colonne Retours --}}
                        <th style="text-align:center;">Retours</th>
                        <th>Paiement</th>
                        <th>Statut</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody class="prod-tbody">
                    @forelse($sales as $sale)
                    <tr>
                        <td class="td-ref">{{ $sale->reference }}</td>
                        <td class="td-date">{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="td-client">{{ $sale->client?->name ?? 'Client libre' }}</div>
                            @if($sale->client?->phone)
                            <div class="td-client-sub">{{ $sale->client->phone }}</div>
                            @endif
                        </td>
                        @if(!auth()->user()->isCashier())
                        <td style="font-size:.8rem; color:var(--ink-2);">{{ $sale->user?->name ?? '—' }}</td>
                        <td class="td-magasin">{{ $sale->magasin?->name ?? '—' }}</td>
                        @endif
                        <td>
                            <div class="td-total-group">
                                @if($sale->discount > 0)
                                    <span class="td-subtotal">{{ number_format($sale->subtotal, 0, ',', ' ') }}</span>
                                    <span class="td-discount">- {{ number_format($sale->discount, 0, ',', ' ') }} 
                                        @if($sale->discount_type === 'percent') (%) @endif
                                    </span>
                                @endif
                                <span class="td-total">{{ number_format($sale->total, 0, ',', ' ') }}</span>
                                <span class="td-total-unit">FCFA</span>
                            </div>
                        </td>
                        
                        {{-- ✅ NOUVEAU : Colonne Retours avec Badge et Tooltip --}}
                        <td style="text-align:center;">
                            @if($sale->returns && $sale->returns->count() > 0)
                                @php
                                    $returned = $sale->returned_amount ?? 0;
                                    $total = $sale->total;
                                    $percent = $total > 0 ? round(($returned / $total) * 100) : 0;
                                    $badgeClass = $percent >= 100 ? 'full' : 'partial';
                                @endphp
                                
                                <div class="return-wrapper">
                                    <span class="return-badge {{ $badgeClass }}" title="{{ number_format($returned, 0, ',', ' ') }} FCFA retournés">
                                        🔄 {{ $percent }}%
                                    </span>
                                    
                                    {{-- Tooltip au survol --}}
                                    <div class="return-tooltip">
                                        <strong>Avoirs liés à #{{ $sale->reference }}</strong>
                                        @foreach($sale->returns as $ret)
                                        <div class="return-tooltip-item">
                                            <span>{{ $ret->reference }} <small style="color:var(--ink-4)">({{ $ret->created_at->format('d/m') }})</small></span>
                                            <span>-{{ number_format($ret->total_amount, 0, ',', ' ') }}</span>
                                        </div>
                                        @endforeach
                                        <a href="{{ route('sales.returns.show', $sale->returns->first()) }}" class="return-tooltip-link" target="_blank">
                                            Voir le détail des retours →
                                        </a>
                                    </div>
                                </div>
                                
                            @else
                                <span class="return-badge none">—</span>
                            @endif
                        </td>
                        
                        <td>
                            @if($sale->status === 'completed')
                                <span class="payment-badge">
                                    {{ ucfirst($sale->payment_method ?? 'Espèces') }}
                                </span>
                            @else
                                <span class="payment-badge" style="color:var(--amber); border-color:var(--amber-md); background:var(--amber-lt);">
                                    En attente
                                </span>
                            @endif
                        </td>
                        <td>
                            @php
                                $statusClass = match($sale->status) {
                                    'completed' => 'tag-completed',
                                    'cancelled' => 'tag-cancelled',
                                    'pending_payment' => 'tag-pending',
                                    default => '',
                                };
                                $statusLabel = match($sale->status) {
                                    'completed' => 'Complétée',
                                    'cancelled' => 'Annulée',
                                    'pending_payment' => 'En attente',
                                    default => ucfirst($sale->status),
                                };
                            @endphp
                            <span class="status-tag {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>
                        </td>
                        
                        {{-- ✅ COLONNE ACTIONS INTELLIGENTE --}}
                        <td class="td-actions">
                            <div class="action-group">
                                @if($sale->status === 'pending_payment')
                                    @if(auth()->user()->isCashier() || auth()->user()->isAdmin())
                                        <button onclick="openPaymentModal({{ $sale->id }}, {{ $sale->total }}, '{{ $sale->user?->name ?? 'Inconnu' }}')" 
                                                class="action-link al-pay">
                                            💰 Encaisser
                                        </button>
                                        <a href="{{ route('sales.cashier.show', $sale) }}" class="action-link al-view">
                                            👁️ Voir
                                        </a>
                                    @else
                                        <span style="font-size:0.7rem; color:var(--ink-4); font-family:'DM Mono';">En attente...</span>
                                    @endif
                                @else
                                    <a href="{{ route('sales.ticket', $sale) }}" class="action-link al-ticket" target="_blank">
                                        🖨️ Ticket
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isCashier() ? 9 : 11 }}">
                            <div class="empty-state">
                                <div class="empty-state-title">Aucune vente trouvée</div>
                                <div class="empty-state-sub">// modifiez les filtres ou enregistrez une nouvelle vente</div>
                                @if(auth()->user()->isSeller() || auth()->user()->isAdmin())
                                <a href="{{ route('sales.create') }}" class="ac-btn ac-btn-primary" style="display:inline-flex; margin-top:1rem;">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="width:.875rem;height:.875rem">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Nouvelle Vente
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sales->hasPages())
        <div class="pagination-wrap">
            {{ $sales->links() }}
        </div>
        @endif
    </div>

</div>

{{-- ✅ MODALE DE PAIEMENT (Visible seulement pour Caissier/Admin) --}}
@if(auth()->user()->isCashier() || auth()->user()->isAdmin())
<div id="paymentModal" class="modal">
    <div class="modal-content">
        <button onclick="closeModal()" style="position: absolute; top: 1rem; right: 1rem; background: none; border: none; font-size: 1.5rem; color: var(--ink-4); cursor: pointer;">&times;</button>
        
        <div style="text-align: center; margin-bottom: 1.5rem;">
            <h2 style="font-family: 'Playfair Display'; font-size: 1.5rem; font-weight: 800; margin: 0;">Encaissement</h2>
            <p style="font-family: 'DM Mono'; font-size: 0.8rem; color: var(--ink-4); margin-top: 0.25rem;">
                Vente #<span id="mId"></span> • Vendeur: <span id="mSeller"></span>
            </p>
        </div>

        <div style="background: var(--bg); padding: 1.5rem; border-radius: var(--r); text-align: center; margin-bottom: 1.5rem; border: 1px solid var(--border);">
            <div style="font-family: 'DM Mono'; font-size: 0.75rem; color: var(--ink-3); text-transform: uppercase; letter-spacing: 0.05em;">Net à Payer</div>
            <div style="font-family: 'Playfair Display'; font-size: 2.5rem; font-weight: 800; color: var(--ink); line-height: 1; margin-top: 0.5rem;">
                <span id="mTotal">0</span> <span style="font-size: 1rem; font-family: 'DM Mono'; color: var(--ink-4);">FCFA</span>
            </div>
        </div>

        <form action="{{ route('sales.process.payment', '__ID__') }}" method="POST" id="payForm">
            @csrf
            @method('PUT')
            
            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; font-family: 'DM Mono'; font-size: 0.75rem; font-weight: 600; color: var(--ink-3); margin-bottom: 0.5rem; text-transform: uppercase;">Mode de paiement</label>
                <select name="payment_method" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--r); font-size: 1rem; font-family: 'DM Sans'; background: var(--white);" required>
                    <option value="cash">🪙 Espèces</option>
                    <option value="mobile_money">📱 Mobile Money (OM/MTN)</option>
                    <option value="card">💳 Carte Bancaire</option>
                </select>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-family: 'DM Mono'; font-size: 0.75rem; font-weight: 600; color: var(--ink-3); margin-bottom: 0.5rem; text-transform: uppercase;">Montant reçu</label>
                <input type="number" name="paid_amount" id="paidAmount" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--r); font-size: 1rem; font-family: 'DM Sans'; background: var(--white);" placeholder="0" step="1" required autofocus>
                
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.5rem; margin-top: 0.5rem;">
                    <button type="button" onclick="setAmountExact()" style="padding: 0.5rem; border: 1px solid var(--border); background: var(--white); border-radius: 6px; font-family: 'DM Mono'; font-size: 0.8rem; cursor: pointer; transition: all 0.1s;" onmouseover="this.style.background='var(--bg)'" onmouseout="this.style.background='white'">Exact</button>
                    <button type="button" onclick="setAmountRound(1000)" style="padding: 0.5rem; border: 1px solid var(--border); background: var(--white); border-radius: 6px; font-family: 'DM Mono'; font-size: 0.8rem; cursor: pointer; transition: all 0.1s;" onmouseover="this.style.background='var(--bg)'" onmouseout="this.style.background='white'">+1k</button>
                    <button type="button" onclick="setAmountRound(5000)" style="padding: 0.5rem; border: 1px solid var(--border); background: var(--white); border-radius: 6px; font-family: 'DM Mono'; font-size: 0.8rem; cursor: pointer; transition: all 0.1s;" onmouseover="this.style.background='var(--bg)'" onmouseout="this.style.background='white'">+5k</button>
                </div>

                <div id="changeDisplay" style="margin-top: 1rem; padding: 1rem; border-radius: var(--r); text-align: center; font-weight: 700; display: none;"></div>
            </div>
            
            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <button type="button" onclick="closeModal()" style="padding: 0.75rem 1.5rem; border: 1px solid var(--border); background: transparent; border-radius: var(--r); font-weight: 600; cursor: pointer; color: var(--ink-2);">Annuler</button>
                <button type="submit" style="padding: 0.75rem 1.5rem; background: var(--ink); color: white; border: none; border-radius: var(--r); font-weight: 600; cursor: pointer; transition: transform 0.1s;" onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='translateY(0)'">
                    Valider & Imprimer
                </button>
            </div>
        </form>
    </div>
</div>
<script>
let currentTotal = 0;

function openPaymentModal(id, total, seller) {
    currentTotal = total;
    document.getElementById('mId').innerText = id.toString().padStart(5, '0');
    document.getElementById('mTotal').innerText = total.toLocaleString('fr-FR');
    document.getElementById('mSeller').innerText = seller;
    
    // Remplacement dynamique de l'ID dans l'action du formulaire
    document.getElementById('payForm').action = document.getElementById('payForm').action.replace('__ID__', id);
    
    const input = document.getElementById('paidAmount');
    
    // ✅ CORRECTION MAJEURE : On pré-remplit avec le total exact
    input.value = total; 
    input.min = total;
    input.focus();
    
    // On affiche directement "Compte exact"
    calculateChange(total);
    
    document.getElementById('changeDisplay').style.display = 'none';
    document.getElementById('paymentModal').classList.add('active');
}

function closeModal() {
    document.getElementById('paymentModal').classList.remove('active');
}

function setAmountExact() {
    document.getElementById('paidAmount').value = currentTotal;
    calculateChange(currentTotal);
}

function setAmountRound(rounding) {
    const current = parseFloat(document.getElementById('paidAmount').value) || currentTotal;
    const newVal = Math.ceil((current + rounding) / 100) * 100;
    document.getElementById('paidAmount').value = newVal;
    calculateChange(newVal);
}

document.getElementById('paidAmount').addEventListener('input', function(e) {
    calculateChange(parseFloat(e.target.value) || 0);
});

function calculateChange(paid) {
    const display = document.getElementById('changeDisplay');
    const change = paid - currentTotal;
    
    if (paid > 0) {
        if (change >= 0) {
            display.innerText = '✅ Monnaie à rendre : ' + change.toLocaleString('fr-FR') + ' FCFA';
            display.style.background = 'var(--green-lt)';
            display.style.color = 'var(--green)';
            display.style.border = '1px solid var(--green-md)';
            display.style.display = 'block';
        } else {
            display.innerText = '❌ Manque : ' + Math.abs(change).toLocaleString('fr-FR') + ' FCFA';
            display.style.background = 'var(--red-lt)';
            display.style.color = 'var(--red)';
            display.style.border = '1px solid var(--red-md)';
            display.style.display = 'block';
        }
    } else {
        display.style.display = 'none';
    }
}

window.onclick = function(e) {
    if (e.target == document.getElementById('paymentModal')) closeModal();
}
document.addEventListener('keydown', function(e) {
    if (e.key === "Escape") closeModal();
});
</script>
@endif
@endsection