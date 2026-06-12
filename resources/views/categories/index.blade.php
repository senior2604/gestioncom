{{-- resources/views/categories/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Catégories')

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
    --teal:        #0f766e;
    --teal-lt:     #f0fdfa;
    --teal-md:     #99f6e4;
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

.db-title em { font-style: italic; color: var(--teal); }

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
    display: inline-flex; align-items: center; gap: .375rem;
    letter-spacing: .01em;
    white-space: nowrap;
}

.ac-btn svg { width: .875rem; height: .875rem; }
.ac-btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-md); }
.ac-btn:active { transform: translateY(0); }
.ac-btn-primary { background: var(--ink); color: var(--white); }
.ac-btn-ghost   { background: var(--white); color: var(--ink-2); border: 1px solid var(--border); }
.ac-btn-danger  { background: var(--red-lt); color: var(--red); border: 1px solid var(--red-md); }

/* ══ FILTRES ══ */
.filter-panel {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 1.125rem 1.375rem;
    box-shadow: var(--shadow-sm);
    margin-bottom: 1rem;
}

.filter-row {
    display: flex;
    gap: 1rem;
    align-items: flex-end;
    flex-wrap: wrap;
}

.filter-field { display: flex; flex-direction: column; gap: .375rem; }
.filter-search { flex: 1; min-width: 14rem; }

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
    border-color: var(--teal);
    box-shadow: 0 0 0 3px rgba(15,118,110,.08);
    background: var(--white);
}

.filter-select-wrap { position: relative; min-width: 9rem; }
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

.reset-link {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--ink-4);
    text-decoration: none;
    transition: color .12s;
    white-space: nowrap;
    padding-bottom: .1rem;
}

.reset-link:hover { color: var(--ink-2); }

/* ══ TABLE PANEL ══ */
.table-panel {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}

.ct-table { width: 100%; border-collapse: collapse; }

.ct-thead th {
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

.ct-thead th:last-child { text-align: right; }

.ct-tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .12s;
}

.ct-tbody tr:last-child { border-bottom: none; }
.ct-tbody tr:hover { background: var(--bg); }

.ct-tbody td {
    padding: .875rem 1.25rem;
    font-size: .8125rem;
    color: var(--ink-2);
    vertical-align: middle;
}

/* Dot couleur + nom */
.cat-name-cell { display: flex; align-items: center; gap: .625rem; }

.cat-dot {
    width: .75rem; height: .75rem;
    border-radius: 50%;
    border: 2px solid rgba(0,0,0,.1);
    flex-shrink: 0;
}

.cat-name {
    font-size: .8125rem;
    font-weight: 600;
    color: var(--ink);
    letter-spacing: -.01em;
}

.cat-desc {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    color: var(--ink-4);
    letter-spacing: .04em;
    margin-top: .1rem;
    max-width: 18rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Code */
.cat-code {
    font-family: 'DM Mono', monospace;
    font-size: .7rem;
    font-weight: 500;
    color: var(--teal);
    letter-spacing: .06em;
    background: var(--teal-lt);
    border: 1px solid var(--teal-md);
    border-radius: 5px;
    padding: .15rem .5rem;
    white-space: nowrap;
    display: inline-block;
}

.cat-code-empty { color: var(--ink-4); font-family: 'DM Mono', monospace; font-size: .7rem; }

/* Produits */
.td-count { font-weight: 600; color: var(--ink-2); }
.td-rupture {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    color: var(--amber);
    letter-spacing: .06em;
    margin-top: .1rem;
}

/* Valeur stock */
.td-value {
    font-family: 'Playfair Display', serif;
    font-size: .9rem;
    font-weight: 700;
    color: var(--ink);
    letter-spacing: -.01em;
}

.td-currency {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    font-weight: 400;
    color: var(--ink-4);
    margin-left: .2rem;
}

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
    display: inline-block;
}

.st-active   { color: var(--green); background: var(--green-lt); border-color: var(--green-md); }
.st-inactive { color: var(--slate); background: var(--slate-lt); border-color: #d4dae0; }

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
    display: inline-block;
}

.al-view { color: var(--teal); }
.al-view:hover { background: var(--teal-lt); }
.al-edit { color: var(--ink-3); }
.al-edit:hover { background: var(--bg-subtle); color: var(--ink-2); }
.al-delete { color: var(--red); }
.al-delete:hover { background: var(--red-lt); }

/* Pagination */
.pagination-wrap {
    padding: .875rem 1.25rem;
    border-top: 1px solid var(--border);
    background: var(--bg);
}

/* Empty state */
.empty-state { padding: 3rem 1.25rem; text-align: center; }
.empty-icon { width: 2.5rem; height: 2.5rem; color: var(--ink-4); margin: 0 auto .75rem; }
.empty-title { font-family: 'Playfair Display', serif; font-size: 1.125rem; font-weight: 700; color: var(--ink-3); margin-bottom: .3rem; }
.empty-sub   { font-family: 'DM Mono', monospace; font-size: .65rem; color: var(--ink-4); letter-spacing: .1em; margin-bottom: 1.25rem; }

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}

.db-header    { animation: fadeUp .4s ease both; }
.filter-panel { animation: fadeUp .4s .07s ease both; }
.table-panel  { animation: fadeUp .4s .12s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 700px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-header { grid-template-columns: 1fr; }
    .filter-row { flex-direction: column; align-items: stretch; }
    .filter-search { min-width: unset; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Stock — Taxonomie produits</span>
            <h1 class="db-title"><em>Catégories</em></h1>
        </div>
        {{-- ✅ Bouton "Nouvelle catégorie" visible seulement pour admin/stock_manager --}}
        @if(auth()->user()->isAdmin() || auth()->user()->isStockManager())
        <a href="{{ route('categories.create') }}" class="ac-btn ac-btn-primary">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Nouvelle catégorie
        </a>
        @endif
    </header>

    {{-- ══ FILTRES ══ --}}
    <div class="filter-panel">
        <form method="GET" action="{{ route('categories.index') }}">
            <div class="filter-row">

                <div class="filter-field filter-search">
                    <label class="filter-label">Recherche</label>
                    <input type="text" name="search"
                           value="{{ $filters['search'] ?? '' }}"
                           placeholder="Nom, code, description…"
                           class="filter-input">
                </div>

                <div class="filter-field">
                    <label class="filter-label">Statut</label>
                    <div class="filter-select-wrap">
                        <select name="status" class="filter-select">
                            <option value="">Tous</option>
                            <option value="active"   {{ ($filters['status'] ?? '') === 'active'   ? 'selected' : '' }}>Actives</option>
                            <option value="inactive" {{ ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' }}>Inactives</option>
                        </select>
                    </div>
                </div>

                <div class="filter-field" style="flex-direction:row; gap:.5rem; align-items:flex-end;">
                    <button type="submit" class="ac-btn ac-btn-primary" style="height:2.375rem;">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Filtrer
                    </button>
                    @if(array_filter($filters ?? []))
                        <a href="{{ route('categories.index') }}" class="reset-link">Réinit.</a>
                    @endif
                </div>

            </div>
        </form>
    </div>

    {{-- ══ TABLE ══ --}}
    <div class="table-panel">
        <div style="overflow-x:auto;">
            <table class="ct-table">
                <thead class="ct-thead">
                    <tr>
                        <th>Catégorie</th>
                        <th>Code</th>
                        <th>Produits</th>
                        <th>Valeur stock</th>
                        <th>Statut</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody class="ct-tbody">
                    @forelse($categories as $cat)
                    <tr>
                        {{-- Nom + dot couleur --}}
                        <td>
                            <div class="cat-name-cell">
                                <span class="cat-dot" style="background-color:{{ $cat->color ?? '#c8c8c0' }}"></span>
                                <div>
                                    <div class="cat-name">{{ $cat->name }}</div>
                                    @if($cat->description)
                                        <div class="cat-desc">{{ Str::limit($cat->description, 50) }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>

                        {{-- Code --}}
                        <td>
                            @if($cat->code)
                                <span class="cat-code">{{ $cat->code }}</span>
                            @else
                                <span class="cat-code-empty">—</span>
                            @endif
                        </td>

                        {{-- Produits --}}
                        <td>
                            <div class="td-count">{{ $cat->products_count ?? 0 }} produit(s)</div>
                            @if(($cat->products_count ?? 0) > 0 && ($cat->low_stock_count ?? 0) > 0)
                                <div class="td-rupture">⚠ {{ $cat->low_stock_count }} en rupture</div>
                            @endif
                        </td>

                        {{-- Valeur stock --}}
                        <td>
                            <span class="td-value">{{ number_format($cat->stock_value ?? 0, 0, ',', ' ') }}</span>
                            <span class="td-currency">FCFA</span>
                        </td>

                        {{-- Statut --}}
                        <td>
                            <span class="status-tag {{ $cat->is_active ? 'st-active' : 'st-inactive' }}">
                                {{ $cat->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>

                        {{-- ✅ Actions — Conditionnelles par rôle --}}
                        <td class="td-actions">
                            <a href="{{ route('categories.show', $cat) }}" class="action-link al-view">Voir</a>
                            
                            {{-- Éditer et Supprimer — SEULEMENT pour l'admin --}}
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('categories.edit', $cat) }}" class="action-link al-edit">Éditer</a>
                                
                                {{-- Bouton supprimer avec confirmation --}}
                                <form action="{{ route('categories.destroy', $cat) }}" method="POST" style="display:inline;" 
                                      onsubmit="return confirm('⚠️ Supprimer définitivement la catégorie \'{{ $cat->name }}\' ?\n\nCette action est irréversible.\n\nAssurez-vous qu\'elle ne contient aucun produit.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-link al-delete">Supprimer</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <svg class="empty-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                                <div class="empty-title">Aucune catégorie trouvée</div>
                                <div class="empty-sub">// créez votre première catégorie pour organiser votre catalogue</div>
                                @if(auth()->user()->isAdmin() || auth()->user()->isStockManager())
                                <a href="{{ route('categories.create') }}" class="ac-btn ac-btn-primary" style="display:inline-flex;">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="width:.875rem;height:.875rem">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Nouvelle catégorie
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($categories->hasPages())
            <div class="pagination-wrap">
                {{ $categories->links() }}
            </div>
        @endif
    </div>

</div>
@endsection