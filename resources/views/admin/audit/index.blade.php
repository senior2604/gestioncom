{{-- resources/views/admin/audit/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Journal d\'Audit')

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
    white-space: nowrap;
}

.ac-btn svg { width: .875rem; height: .875rem; }
.ac-btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-md); }
.ac-btn:active { transform: translateY(0); }
.ac-btn-primary { background: var(--ink); color: var(--white); }
.ac-btn-ghost { background: var(--white); color: var(--ink-2); border: 1px solid var(--border); }
.ac-btn-amber { background: var(--amber-lt); color: var(--amber); border: 1px solid var(--amber-md); }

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
    grid-template-columns: 1fr 1fr 1fr 1fr auto auto;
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

.audit-table { width: 100%; border-collapse: collapse; }

.audit-thead th {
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

.audit-tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .12s;
}

.audit-tbody tr:last-child { border-bottom: none; }
.audit-tbody tr:hover { background: var(--bg); }

.audit-tbody td {
    padding: .75rem 1.25rem;
    font-size: .8125rem;
    color: var(--ink-2);
    vertical-align: middle;
}

/* Badges d'action */
.action-badge {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    padding: .2rem .55rem;
    border-radius: 100px;
    border: 1px solid;
    display: inline-block;
}

.ab-created { color: var(--green); background: var(--green-lt); border-color: var(--green-md); }
.ab-updated { color: var(--indigo); background: var(--indigo-lt); border-color: var(--indigo-md); }
.ab-deleted { color: var(--red); background: var(--red-lt); border-color: var(--red-md); }
.ab-approved { color: var(--slate); background: var(--slate-lt); border-color: #d4dae0; }
.ab-rejected { color: var(--amber); background: var(--amber-lt); border-color: var(--amber-md); }

/* Colonnes spécifiques */
.td-date { font-family: 'DM Mono', monospace; font-size: .7rem; color: var(--ink-3); white-space: nowrap; }
.td-user { font-weight: 600; color: var(--ink); }
.td-table { font-family: 'DM Mono', monospace; font-size: .65rem; color: var(--ink-4); letter-spacing: .06em; }
.td-ip { font-family: 'DM Mono', monospace; font-size: .65rem; color: var(--ink-4); }

.pagination-wrap { padding: .875rem 1.25rem; border-top: 1px solid var(--border); background: var(--bg); }

.empty-state { padding: 3.5rem 1.25rem; text-align: center; }
.empty-state-title { font-family: 'Playfair Display', serif; font-size: 1.125rem; font-weight: 700; color: var(--ink-3); margin-bottom: .5rem; }
.empty-state-sub { font-family: 'DM Mono', monospace; font-size: .65rem; color: var(--ink-4); letter-spacing: .1em; }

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
    .filter-grid { grid-template-columns: 1fr 1fr 1fr auto; }
}

@media (max-width: 900px) {
    .filter-grid { grid-template-columns: 1fr 1fr; }
    .db-header { grid-template-columns: 1fr; }
}

@media (max-width: 600px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-title { font-size: 2rem; }
    .filter-grid { grid-template-columns: 1fr; }
    .audit-table { display: block; overflow-x: auto; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ — CORRECTION: titre et bouton export --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Administration — Traçabilité</span>
            <h1 class="db-title">Journal d'<em>Audit</em></h1>
        </div>
        @can('exportAudit')
        <a href="{{ route('admin.audit.export', request()->query()) }}" class="ac-btn ac-btn-amber">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
            </svg>
            Export CSV
        </a>
        @endcan
    </header>

    {{-- ══ FILTRES ══ — CORRECTION: grille responsive + bouton reset --}}
    <div class="filter-panel">
        <form method="GET" action="{{ route('admin.audit.index') }}" class="filter-grid">
            <div class="filter-field">
                <label class="filter-label">Utilisateur</label>
                <div class="filter-select-wrap">
                    <select name="user_id" class="filter-select">
                        <option value="">Tous les utilisateurs</option>
                        @foreach($users as $id => $name)
                        <option value="{{ $id }}" {{ request('user_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="filter-field">
                <label class="filter-label">Table</label>
                <div class="filter-select-wrap">
                    <select name="table_name" class="filter-select">
                        <option value="">Toutes les tables</option>
                        @foreach($tables as $table)
                        <option value="{{ $table }}" {{ request('table_name') == $table ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $table)) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="filter-field">
                <label class="filter-label">Action</label>
                <div class="filter-select-wrap">
                    <select name="action" class="filter-select">
                        <option value="">Toutes les actions</option>
                        @foreach($actions as $action)
                        <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>{{ ucfirst($action) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="filter-field">
                <label class="filter-label">Date début</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="filter-input">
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

            <div class="filter-field">
                <label class="filter-label">&nbsp;</label>
                <a href="{{ route('admin.audit.index') }}" class="ac-btn ac-btn-ghost" style="width:100%; justify-content:center;">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- ══ TABLEAU ══ — CORRECTION: badges colorés selon l'action --}}
    <div class="table-panel">
        <div style="overflow-x:auto;">
            <table class="audit-table">
                <thead class="audit-thead">
                    <tr>
                        <th>Date</th>
                        <th>Utilisateur</th>
                        <th>Action</th>
                        <th>Table</th>
                        <th>ID Enreg.</th>
                        <th>IP</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody class="audit-tbody">
                    @forelse($logs as $log)
                    @php
                        $badgeClass = match($log->action) {
                            'created' => 'ab-created',
                            'updated' => 'ab-updated',
                            'deleted' => 'ab-deleted',
                            'approved' => 'ab-approved',
                            'rejected' => 'ab-rejected',
                            default => '',
                        };
                    @endphp
                    <tr>
                        <td class="td-date">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                        <td class="td-user">{{ $log->user?->name ?? 'Système' }}</td>
                        <td>
                            <span class="action-badge {{ $badgeClass }}">
                                {{ match($log->action) {
                                    'created' => 'Création',
                                    'updated' => 'Modification',
                                    'deleted' => 'Suppression',
                                    'approved' => 'Approbation',
                                    'rejected' => 'Rejet',
                                    default => ucfirst($log->action),
                                } }}
                            </span>
                        </td>
                        <td class="td-table">{{ ucfirst(str_replace('_', ' ', $log->table_name)) }}</td>
                        <td class="td-table">{{ $log->record_id ?? '—' }}</td>
                        <td class="td-ip">{{ $log->ip_address ?? '—' }}</td>
                        <td style="text-align:right;">
                            <a href="{{ route('admin.audit.show', $log) }}" class="ac-btn ac-btn-ghost" style="padding:.25rem .5rem; font-size:.65rem;">
                                Voir
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-state-title">Aucun log trouvé</div>
                                <div class="empty-state-sub">// modifiez les filtres ou réinitialisez la recherche</div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination — CORRECTION: avec query params --}}
        @if($logs->hasPages())
        <div class="pagination-wrap">
            {{ $logs->appends(request()->query())->links() }}
        </div>
        @endif
    </div>

</div>
@endsection