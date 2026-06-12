{{-- resources/views/transfers/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Transferts Inter-Magasins')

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

/* ══ ALERTE STOCK ══ */
.stock-alert {
    display: flex;
    align-items: center;
    gap: .875rem;
    background: var(--amber-lt);
    border: 1px solid var(--amber-md);
    border-radius: var(--r);
    padding: .875rem 1.25rem;
    margin-bottom: 1rem;
    position: relative;
    overflow: hidden;
}

.stock-alert::before {
    content: '';
    position: absolute;
    left: 0; top: 0;
    width: 3px; height: 100%;
    background: var(--amber);
}

.stock-alert-icon {
    width: 2rem; height: 2rem;
    background: var(--amber-lt);
    border: 1px solid var(--amber-md);
    border-radius: 7px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    color: var(--amber);
}

.stock-alert-icon svg { width: 1rem; height: 1rem; }

.stock-alert-text { font-size: .8125rem; color: var(--ink-2); }
.stock-alert-text strong { color: var(--amber); font-weight: 700; }

.stock-alert-link {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--amber);
    text-decoration: none;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: .2rem;
    margin-left: auto;
    flex-shrink: 0;
    transition: gap .15s;
}

.stock-alert-link:hover { gap: .45rem; }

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

/* ── Tableau ── */
.prod-table { width: 100%; border-collapse: collapse; }

.prod-thead th {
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

.prod-thead th:last-child { text-align: right; }

.prod-tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .12s;
}

.prod-tbody tr:last-child { border-bottom: none; }
.prod-tbody tr:hover { background: var(--bg); }

.prod-tbody td {
    padding: .75rem 1.25rem;
    font-size: .8125rem;
    color: var(--ink-2);
    vertical-align: middle;
}

/* Colonnes spécifiques */
.td-ref {
    font-family: 'DM Mono', monospace;
    font-size: .7rem;
    color: var(--ink-3);
    letter-spacing: .04em;
    white-space: nowrap;
}

.td-name { font-weight: 600; color: var(--ink); }
.td-sub  { font-family: 'DM Mono', monospace; font-size: .6rem; color: var(--ink-4); letter-spacing: .04em; margin-top: .1rem; }

.td-price {
    font-family: 'Playfair Display', serif;
    font-size: .9375rem;
    font-weight: 700;
    color: var(--ink);
    white-space: nowrap;
}

.td-price-unit {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    color: var(--ink-4);
    letter-spacing: .05em;
    display: block;
    margin-top: .1rem;
}

.td-price-buy { color: var(--ink-3); }

/* Stock badge */
.stock-ok {
    font-family: 'DM Mono', monospace;
    font-size: .75rem;
    font-weight: 500;
    color: var(--ink-2);
}

.stock-low {
    font-family: 'DM Mono', monospace;
    font-size: .7rem;
    font-weight: 700;
    color: var(--red);
    background: var(--red-lt);
    border: 1px solid var(--red-md);
    padding: .2rem .55rem;
    border-radius: 100px;
}

/* Status tag */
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
}

.tag-active   { color: var(--green); background: var(--green-lt); border-color: var(--green-md); }
.tag-inactive { color: var(--slate); background: var(--slate-lt); border-color: #d4dae0; }
.tag-pending  { color: var(--amber); background: var(--amber-lt); border-color: var(--amber-md); }
.tag-approved { color: var(--indigo); background: var(--indigo-lt); border-color: var(--indigo-md); }
.tag-shipped  { color: var(--slate); background: var(--slate-lt); border-color: #d4dae0; }
.tag-received { color: var(--green); background: var(--green-lt); border-color: var(--green-md); }
.tag-cancelled{ color: var(--red); background: var(--red-lt); border-color: var(--red-md); }

/* Trajet De → Vers */
.td-route {
    display: flex;
    align-items: center;
    gap: .5rem;
}

.td-location { display: flex; flex-direction: column; gap: .1rem; }
.td-loc-name { font-size: .8rem; font-weight: 500; color: var(--ink-2); }
.td-loc-type {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    color: var(--ink-4);
    letter-spacing: .08em;
    text-transform: uppercase;
}

.td-arrow { color: var(--indigo); font-size: .75rem; flex-shrink: 0; }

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
}

.action-link:first-child { margin-left: 0; }

.al-view { color: var(--indigo); }
.al-view:hover { background: var(--indigo-lt); }

.al-approve { color: var(--indigo); }
.al-approve:hover { background: var(--indigo-lt); }

.al-ship { color: var(--slate); }
.al-ship:hover { background: var(--slate-lt); }

.al-receive { color: var(--green); }
.al-receive:hover { background: var(--green-lt); }

.al-cancel { color: var(--red); background: transparent; border: none; cursor: pointer; }
.al-cancel:hover { background: var(--red-lt); }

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

.db-header    { animation: fadeUp .4s ease both; }
.stock-alert  { animation: fadeUp .4s .05s ease both; }
.filter-panel { animation: fadeUp .4s .08s ease both; }
.table-panel  { animation: fadeUp .4s .13s ease both; }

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
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Stock — Mouvements inter-magasins</span>
            <h1 class="db-title">Mes <em>Transferts</em></h1>
        </div>
        <div class="db-header-right">
            {{-- ✅ BOUTON "NOUVEAU TRANSFERT" — Comme "Nouveau produit" --}}
            @if(auth()->user()->isAdmin() || auth()->user()->isStockManager())
            <a href="{{ route('stock.transfers.create') }}" class="ac-btn ac-btn-primary">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Nouveau transfert
            </a>
            @endif
        </div>
    </header>

    {{-- ══ ALERTE TRANSFERTS EN ATTENTE ══ --}}
    @if($pendingCount ?? 0 > 0)
    <div class="stock-alert">
        <div class="stock-alert-icon">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <span class="stock-alert-text">
            <strong>{{ $pendingCount }} transfert{{ $pendingCount > 1 ? 's' : '' }}</strong>
            {{ $pendingCount > 1 ? 'sont' : 'est' }} en attente d'approbation.
        </span>
        <a href="{{ route('stock.transfers.index', ['status' => 'pending']) }}" class="stock-alert-link">
            Voir les en attente →
        </a>
    </div>
    @endif

    {{-- ══ FILTRES ══ --}}
    <div class="filter-panel">
        <form method="GET" action="{{ route('stock.transfers.index') }}" class="filter-grid">
            <div class="filter-field">
                <label class="filter-label">Statut</label>
                <div class="filter-select-wrap">
                    <select name="status" class="filter-select">
                        <option value="">Tous</option>
                        <option value="pending"   {{ ($filters['status'] ?? '') === 'pending'   ? 'selected' : '' }}>En attente</option>
                        <option value="approved"  {{ ($filters['status'] ?? '') === 'approved'  ? 'selected' : '' }}>Approuvé</option>
                        <option value="shipped"   {{ ($filters['status'] ?? '') === 'shipped'   ? 'selected' : '' }}>Expédié</option>
                        <option value="received"  {{ ($filters['status'] ?? '') === 'received'  ? 'selected' : '' }}>Reçu</option>
                        <option value="cancelled" {{ ($filters['status'] ?? '') === 'cancelled' ? 'selected' : '' }}>Annulé</option>
                    </select>
                </div>
            </div>

            <div class="filter-field">
                <label class="filter-label">Depuis</label>
                <div class="filter-select-wrap">
                    <select name="from_magasin" class="filter-select">
                        <option value="">Tous</option>
                        @foreach($magasins as $mag)
                            <option value="{{ $mag->id }}" {{ ($filters['from_magasin'] ?? '') == $mag->id ? 'selected' : '' }}>
                                {{ $mag->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="filter-field">
                <label class="filter-label">Vers</label>
                <div class="filter-select-wrap">
                    <select name="to_magasin" class="filter-select">
                        <option value="">Tous</option>
                        @foreach($magasins as $mag)
                            <option value="{{ $mag->id }}" {{ ($filters['to_magasin'] ?? '') == $mag->id ? 'selected' : '' }}>
                                {{ $mag->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="filter-field">
                <label class="filter-label">Date début</label>
                <input type="date" name="start_date"
                       value="{{ $filters['start_date'] ?? '' }}"
                       class="filter-input">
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
                        <th>Trajet</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Articles</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody class="prod-tbody">
                    @forelse($transfers as $transfer)
                    @php
                        $statusClass = match($transfer->status) {
                            'pending'   => 'tag-pending',
                            'approved'  => 'tag-approved',
                            'shipped'   => 'tag-shipped',
                            'received'  => 'tag-received',
                            'cancelled' => 'tag-cancelled',
                            default     => 'tag-inactive',
                        };
                    @endphp
                    <tr>
                        {{-- Référence --}}
                        <td class="td-ref">{{ $transfer->reference }}</td>

                        {{-- Trajet De → Vers --}}
                        <td>
                            <div class="td-route">
                                <div class="td-location">
                                    <span class="td-loc-name">{{ $transfer->fromMagasin->name }}</span>
                                    <span class="td-loc-type">{{ $transfer->fromMagasin->type }}</span>
                                </div>
                                <span class="td-arrow">→</span>
                                <div class="td-location">
                                    <span class="td-loc-name">{{ $transfer->toMagasin->name }}</span>
                                    <span class="td-loc-type">{{ $transfer->toMagasin->type }}</span>
                                </div>
                            </div>
                        </td>

                        {{-- Date --}}
                        <td class="td-date">{{ $transfer->transfer_date?->format('d/m/Y') ?? '—' }}</td>

                        {{-- Statut --}}
                        <td>
                            <span class="status-tag {{ $statusClass }}">
                                {{ $transfer->status_label }}
                            </span>
                        </td>

                        {{-- Articles --}}
                        <td>
                            <div class="td-items">{{ $transfer->total_items }} art.</div>
                            <div class="td-price-buy">
                                {{ number_format($transfer->total_value ?? 0, 0, ',', ' ') }} FCFA
                            </div>
                        </td>

                        {{-- Actions --}}
                        <td class="td-actions">
                            <a href="{{ route('stock.transfers.show', $transfer) }}" class="action-link al-view">Voir</a>
                            
                            {{-- Approuver (si pending) --}}
                            @if($transfer->status === 'pending' && (auth()->user()->isAdmin() || auth()->user()->isStockManager()))
                            <form action="{{ route('stock.transfers.approve', $transfer) }}" method="POST" style="display:inline;" onsubmit="return confirm('Approuver ce transfert ?')">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="action-link al-approve">✓</button>
                            </form>
                            @endif
                            
                            {{-- Expédier (si approved) --}}
                            @if($transfer->status === 'approved' && (auth()->user()->isAdmin() || auth()->user()->isStockManager()))
                            <form action="{{ route('stock.transfers.ship', $transfer) }}" method="POST" style="display:inline;" onsubmit="return confirm('Marquer comme expédié ?')">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="action-link al-ship">🚚</button>
                            </form>
                            @endif
                            
                            {{-- Recevoir (si shipped) --}}
                            @if($transfer->status === 'shipped' && (auth()->user()->canReceiveTransfer() || auth()->user()->isAdmin()))
                            <form action="{{ route('stock.transfers.receive', $transfer) }}" method="POST" style="display:inline;" onsubmit="return confirm('Confirmer la réception ?')">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="action-link al-receive">📦</button>
                            </form>
                            @endif
                            
                            {{-- Annuler (si pending/approved + admin) --}}
                            @if(in_array($transfer->status, ['pending', 'approved']) && auth()->user()->isAdmin())
                            <form action="{{ route('stock.transfers.cancel', $transfer) }}" method="POST" style="display:inline;" onsubmit="return confirm('⚠️ Annuler ce transfert ?')">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="action-link al-cancel">✕</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-state-title">Aucun transfert trouvé</div>
                                <div class="empty-state-sub">// modifiez les filtres</div>
                                
                                {{-- ✅ LIEN "CRÉER" — Comme dans products/index --}}
                                @if(auth()->user()->isAdmin() || auth()->user()->isStockManager())
                                <p class="empty-state-sub" style="margin-top:0">ou créez un premier transfert</p>
                                <a href="{{ route('stock.transfers.create') }}" class="ac-btn ac-btn-primary" style="display:inline-flex;">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="width:.875rem;height:.875rem">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Nouveau transfert
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($transfers->hasPages())
        <div class="pagination-wrap">
            {{ $transfers->links() }}
        </div>
        @endif
    </div>

</div>
@endsection