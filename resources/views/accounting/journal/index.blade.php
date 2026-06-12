{{-- resources/views/accounting/journal/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Journal Comptable')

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
    white-space: nowrap;
}

.ac-btn svg { width: .875rem; height: .875rem; }
.ac-btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-md); }
.ac-btn:active { transform: translateY(0); }
.ac-btn-primary { background: var(--ink); color: var(--white); }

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
    grid-template-columns: 1.2fr 1fr 1fr 1fr auto;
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

.jl-table { width: 100%; border-collapse: collapse; }

.jl-thead th {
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

.jl-thead th:last-child { text-align: right; }

.jl-tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .12s;
}

.jl-tbody tr:last-child { border-bottom: none; }
.jl-tbody tr:hover { background: var(--bg); }

.jl-tbody td {
    padding: .75rem 1.25rem;
    font-size: .8125rem;
    color: var(--ink-2);
    vertical-align: middle;
}

/* Référence */
.jl-ref { font-family: 'DM Mono', monospace; font-size: .7rem; color: var(--ink); font-weight: 500; }

/* Libellé */
.jl-lib { white-space: normal; max-width: 18rem; }

/* Magasin */
.jl-mag { font-size: .8rem; color: var(--ink-3); }

/* Lignes */
.jl-lines { font-family: 'DM Mono', monospace; font-size: .7rem; color: var(--ink-3); }

/* Total */
.jl-total { font-family: 'Playfair Display', serif; font-size: .9375rem; font-weight: 700; color: var(--ink); }
.jl-total-unit { font-family: 'DM Mono', monospace; font-size: .575rem; color: var(--ink-4); display: block; letter-spacing: .05em; }

/* Statut */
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

.tag-validated { color: var(--green); background: var(--green-lt); border-color: var(--green-md); }
.tag-pending  { color: var(--amber); background: var(--amber-lt); border-color: var(--amber-md); }

/* Actions */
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
    display: inline-flex;
    align-items: center;
    gap: .25rem;
}

.action-link:first-child { margin-left: 0; }
.al-view:hover   { background: var(--indigo-lt); color: var(--indigo); }
.al-view         { color: var(--indigo); }
.al-edit:hover   { background: var(--amber-lt); color: var(--amber); }
.al-edit         { color: var(--amber); }
.al-validate:hover { background: var(--green-lt); color: var(--green); }
.al-validate     { color: var(--green); }
.al-delete { color: var(--red); background: transparent; border: none; cursor: pointer; font-family: 'DM Mono', monospace; font-size: .6rem; letter-spacing: .08em; text-transform: uppercase; font-weight: 500; padding: .25rem .5rem; border-radius: 5px; transition: background .12s; }
.al-delete:hover { background: var(--red-lt); }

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
@media (max-width: 1100px) {
    .filter-grid { grid-template-columns: 1fr 1fr; }
    .jl-tbody td:nth-child(4),  /* Magasin */
    .jl-thead th:nth-child(4) { display: none; }
}

@media (max-width: 900px) {
    .filter-grid { grid-template-columns: 1fr; }
    .db-header { grid-template-columns: 1fr; }
    .jl-tbody td:nth-child(5),  /* Lignes */
    .jl-thead th:nth-child(5) { display: none; }
}

@media (max-width: 600px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-title { font-size: 2rem; }
    .jl-tbody td:nth-child(2),  /* Référence */
    .jl-thead th:nth-child(2) { display: none; }
    .action-link span { display: none; }
    .action-link svg { margin: 0; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Comptabilité — Journal</span>
            <h1 class="db-title">Journal <em>Comptable</em></h1>
        </div>
        
        {{-- ✅ BOUTON CRÉATION : Réservé Admin/StockManager --}}
        @if(in_array(auth()->user()->role, ['admin', 'stock_manager']))
        <a href="{{ route('accounting.journal.create') }}" class="ac-btn ac-btn-primary">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Nouvelle Écriture
        </a>
        @endif
    </header>

    {{-- ══ FILTRES ══ --}}
    <div class="filter-panel">
        <form method="GET" action="{{ route('accounting.journal.index') }}" class="filter-grid">
            <div class="filter-field">
                <label class="filter-label">Recherche</label>
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" 
                       class="filter-input" placeholder="Référence, libellé...">
            </div>
            <div class="filter-field">
                <label class="filter-label">Date début</label>
                <input type="date" name="start_date" value="{{ $filters['start_date'] ?? '' }}" 
                       class="filter-input">
            </div>
            <div class="filter-field">
                <label class="filter-label">Date fin</label>
                <input type="date" name="end_date" value="{{ $filters['end_date'] ?? '' }}" 
                       class="filter-input">
            </div>
            <div class="filter-field">
                <label class="filter-label">Magasin</label>
                <div class="filter-select-wrap">
                    <select name="magasin" class="filter-select">
                        <option value="">Tous</option>
                        @foreach($magasins as $mag)
                            <option value="{{ $mag->id }}" {{ ($filters['magasin'] ?? '') == $mag->id ? 'selected' : '' }}>
                                {{ $mag->name }}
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
            <table class="jl-table">
                <thead class="jl-thead">
                    <tr>
                        <th>Date</th>
                        <th>Référence</th>
                        <th>Libellé</th>
                        <th>Magasin</th>
                        <th>Lignes</th>
                        <th>Total</th>
                        <th>Statut</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody class="jl-tbody">
                    @forelse($entries as $entry)
                    <tr>
                        {{-- Date --}}
                        <td style="font-family:'DM Mono',monospace; font-size:.7rem; color:var(--ink-3);">
                            {{ $entry->date->format('d/m/Y') }}
                        </td>

                        {{-- Référence --}}
                        <td><span class="jl-ref">{{ $entry->reference }}</span></td>

                        {{-- Libellé --}}
                        <td class="jl-lib">{{ $entry->libelle }}</td>

                        {{-- Magasin --}}
                        <td class="jl-mag">{{ $entry->magasin?->name ?? '—' }}</td>

                        {{-- Nombre de lignes --}}
                        <td class="jl-lines">{{ $entry->lines->count() }}</td>

                        {{-- Total --}}
                        <td>
                            <span class="jl-total">{{ number_format($entry->total_debit, 2, ',', ' ') }}</span>
                            <span class="jl-total-unit">FCFA</span>
                        </td>

                        {{-- Statut --}}
                        <td>
                            @if($entry->is_validated)
                                <span class="status-tag tag-validated">Validé</span>
                            @else
                                <span class="status-tag tag-pending">En attente</span>
                            @endif
                        </td>

                        {{-- Actions --}}
                        <td class="td-actions">
                            <a href="{{ route('accounting.journal.show', $entry) }}" class="action-link al-view">
                                <svg style="width:.75rem;height:.75rem" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <span>Voir</span>
                            </a>
                            
                            @if(!$entry->is_validated)
                                <a href="{{ route('accounting.journal.edit', $entry) }}" class="action-link al-edit">
                                    <svg style="width:.75rem;height:.75rem" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    <span>Éditer</span>
                                </a>
                                <form action="{{ route('accounting.journal.validate', $entry) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="action-link al-validate" onclick="return confirm('Valider cette écriture ?')">
                                        <svg style="width:.75rem;height:.75rem" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <span>Valider</span>
                                    </button>
                                </form>
                            @endif
                            
                            @can('delete', $entry)
                                <form action="{{ route('accounting.journal.destroy', $entry) }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer cette écriture ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="al-delete">
                                        <svg style="width:.75rem;height:.75rem" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="empty-state-title">Aucune écriture trouvée</div>
                                <div class="empty-state-sub">// ajustez les filtres ou créez la première écriture</div>
                                
                                {{-- ✅ BOUTON CRÉATION (empty state) : Réservé Admin/StockManager --}}
                                @if(in_array(auth()->user()->role, ['admin', 'stock_manager']))
                                <a href="{{ route('accounting.journal.create') }}" class="ac-btn ac-btn-primary" style="display:inline-flex;">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="width:.875rem;height:.875rem">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Créer une écriture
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
        @if($entries->hasPages())
        <div class="pagination-wrap">
            {{ $entries->links() }}
        </div>
        @endif
    </div>

</div>
@endsection