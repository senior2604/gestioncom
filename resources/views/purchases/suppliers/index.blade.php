{{-- resources/views/purchases/suppliers/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Fournisseurs')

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
    --orange:      #c2410c;
    --orange-lt:   #fff7ed;
    --orange-md:   #fed7aa;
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

.db-title em { font-style: italic; color: var(--orange); }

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
    grid-template-columns: 1.5fr 1fr 1fr auto;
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

.fo-table { width: 100%; border-collapse: collapse; }

.fo-thead th {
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

.fo-thead th:last-child { text-align: right; }

.fo-tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .12s;
}

.fo-tbody tr:last-child { border-bottom: none; }
.fo-tbody tr:hover { background: var(--bg); }

.fo-tbody td {
    padding: .75rem 1.25rem;
    font-size: .8125rem;
    color: var(--ink-2);
    vertical-align: middle;
}

/* Avatar fournisseur — orange */
.fo-avatar {
    width: 2.25rem; height: 2.25rem;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-family: 'Playfair Display', serif;
    font-size: .875rem;
    font-weight: 800;
    flex-shrink: 0;
    border: 1px solid;
    background: var(--orange-lt);
    color: var(--orange);
    border-color: var(--orange-md);
}

.fo-name   { font-weight: 600; color: var(--ink); }
.fo-fiscal { font-family: 'DM Mono', monospace; font-size: .6rem; color: var(--ink-4); letter-spacing: .04em; margin-top: .1rem; }

.fo-email { font-size: .8rem; color: var(--ink-2); }
.fo-phone { font-family: 'DM Mono', monospace; font-size: .7rem; color: var(--ink-3); margin-top: .1rem; }

/* Délai livraison */
.delay-tag {
    font-family: 'DM Mono', monospace;
    font-size: .7rem;
    font-weight: 500;
    color: var(--ink-2);
    background: var(--bg);
    border: 1px solid var(--border);
    padding: .2rem .55rem;
    border-radius: 100px;
    white-space: nowrap;
}

/* Solde */
.td-bal-pos { font-family: 'Playfair Display', serif; font-size: .9375rem; font-weight: 700; color: var(--green); }
.td-bal-neu { font-family: 'Playfair Display', serif; font-size: .9375rem; font-weight: 700; color: var(--ink-3); }
.td-bal-unit { font-family: 'DM Mono', monospace; font-size: .575rem; color: var(--ink-4); display: block; letter-spacing: .05em; }

/* Category tag */
.cat-tag {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    padding: .2rem .55rem;
    border-radius: 100px;
    border: 1px solid;
}

.cat-vip       { color: var(--purple); background: var(--purple-lt); border-color: var(--purple-md); }
.cat-regular   { color: var(--indigo); background: var(--indigo-lt); border-color: var(--indigo-md); }
.cat-occasional{ color: var(--slate);  background: var(--slate-lt);  border-color: #d4dae0; }

.status-tag {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    padding: .2rem .55rem;
    border-radius: 100px;
    border: 1px solid;
}

.tag-active   { color: var(--green); background: var(--green-lt); border-color: var(--green-md); }
.tag-inactive { color: var(--slate); background: var(--slate-lt); border-color: #d4dae0; }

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
}

.action-link:first-child { margin-left: 0; }
.al-view:hover   { background: var(--indigo-lt); }
.al-view         { color: var(--indigo); }
.al-edit         { color: var(--slate); }
.al-edit:hover   { background: var(--slate-lt); }
.al-delete       { color: var(--red); background: transparent; border: none; cursor: pointer; font-family: 'DM Mono', monospace; font-size: .6rem; letter-spacing: .08em; text-transform: uppercase; font-weight: 500; padding: .25rem .5rem; border-radius: 5px; transition: background .12s; }
.al-delete:hover { background: var(--red-lt); }

.pagination-wrap { padding: .875rem 1.25rem; border-top: 1px solid var(--border); background: var(--bg); }

.empty-state { padding: 3rem 1.25rem; text-align: center; }
.empty-state-title { font-family: 'Playfair Display', serif; font-size: 1.125rem; font-weight: 700; color: var(--ink-3); margin-bottom: .4rem; }
.empty-state-sub   { font-family: 'DM Mono', monospace; font-size: .65rem; color: var(--ink-4); letter-spacing: .1em; margin-bottom: 1.25rem; }

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}

.db-header    { animation: fadeUp .4s ease both; }
.filter-panel { animation: fadeUp .4s .07s ease both; }
.table-panel  { animation: fadeUp .4s .12s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 900px) {
    .filter-grid { grid-template-columns: 1fr 1fr; }
    .db-header   { grid-template-columns: 1fr; }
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
            <span class="db-overline">// Achats — Réseau fournisseurs</span>
            <h1 class="db-title">Mes <em>Fournisseurs</em></h1>
        </div>
        
        {{-- ✅ BOUTON CRÉATION : Réservé Admin/StockManager (vérification directe du rôle) --}}
        @if(in_array(auth()->user()->role, ['admin', 'stock_manager']))
        <a href="{{ route('fournisseurs.create') }}" class="ac-btn ac-btn-primary">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Nouveau fournisseur
        </a>
        @endif
    </header>

    {{-- ══ FILTRES ══ --}}
    <div class="filter-panel">
        <form method="GET" action="{{ route('fournisseurs.index') }}" class="filter-grid">
            <div class="filter-field">
                <label class="filter-label">Recherche</label>
                <input
                    type="text" name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    class="filter-input"
                    placeholder="Nom, email, téléphone…"
                >
            </div>
            <div class="filter-field">
                <label class="filter-label">Catégorie</label>
                <div class="filter-select-wrap">
                    <select name="category" class="filter-select">
                        <option value="">Toutes</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ ($filters['category'] ?? '') == $cat ? 'selected' : '' }}>
                                {{ ucfirst($cat) }}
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
                        <option value="active"   {{ ($filters['status'] ?? '') === 'active'   ? 'selected' : '' }}>Actif</option>
                        <option value="inactive" {{ ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' }}>Inactif</option>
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

    {{-- ══ TABLE ══ --}}
    <div class="table-panel">
        <div style="overflow-x:auto;">
            <table class="fo-table">
                <thead class="fo-thead">
                    <tr>
                        <th>Fournisseur</th>
                        <th>Contact</th>
                        <th>Catégorie</th>
                        <th>Délai livraison</th>
                        <th>Solde</th>
                        <th>Statut</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody class="fo-tbody">
                    @forelse($fournisseurs as $fournisseur)
                    @php
                        $catClass = match($fournisseur->category) {
                            'vip'     => 'cat-vip',
                            'regular' => 'cat-regular',
                            default   => 'cat-occasional',
                        };
                    @endphp
                    <tr>
                        {{-- Fournisseur --}}
                        <td>
                            <div style="display:flex; align-items:center; gap:.75rem;">
                                <div class="fo-avatar">
                                    {{ strtoupper(substr($fournisseur->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fo-name">{{ $fournisseur->name }}</div>
                                    @if($fournisseur->num_fiscal)
                                        <div class="fo-fiscal">{{ $fournisseur->num_fiscal }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>

                        {{-- Contact --}}
                        <td>
                            <div class="fo-email">{{ $fournisseur->email ?? '—' }}</div>
                            <div class="fo-phone">{{ $fournisseur->phone ?? '—' }}</div>
                        </td>

                        {{-- Catégorie --}}
                        <td>
                            <span class="cat-tag {{ $catClass }}">{{ ucfirst($fournisseur->category) }}</span>
                        </td>

                        {{-- Délai livraison --}}
                        <td>
                            @if($fournisseur->delivery_delay)
                                <span class="delay-tag">{{ $fournisseur->delivery_delay }} j</span>
                            @else
                                <span style="color:var(--ink-4); font-family:'DM Mono',monospace; font-size:.65rem;">—</span>
                            @endif
                        </td>

                        {{-- Solde --}}
                        <td>
                            <div class="{{ $fournisseur->current_balance > 0 ? 'td-bal-pos' : 'td-bal-neu' }}">
                                {{ number_format(abs($fournisseur->current_balance), 0, ',', ' ') }}
                            </div>
                            <span class="td-bal-unit">FCFA</span>
                        </td>

                        {{-- Statut --}}
                        <td>
                            <span class="status-tag {{ $fournisseur->is_active ? 'tag-active' : 'tag-inactive' }}">
                                {{ $fournisseur->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </td>

                        {{-- Actions --}}
                        <td class="td-actions">
                            <a href="{{ route('fournisseurs.show', $fournisseur) }}" class="action-link al-view">Voir</a>
                            <a href="{{ route('fournisseurs.edit', $fournisseur) }}" class="action-link al-edit">Éditer</a>
                            @can('delete', $fournisseur)
                            <form action="{{ route('fournisseurs.destroy', $fournisseur) }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer ce fournisseur ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="al-delete">Supprimer</button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-state-title">Aucun fournisseur trouvé</div>
                                <div class="empty-state-sub">// modifiez les filtres ou créez le premier fournisseur</div>
                                
                                {{-- ✅ BOUTON CRÉATION (empty state) : Réservé Admin/StockManager --}}
                                @if(in_array(auth()->user()->role, ['admin', 'stock_manager']))
                                <a href="{{ route('fournisseurs.create') }}" class="ac-btn ac-btn-primary" style="display:inline-flex;">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="width:.875rem;height:.875rem">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Créer un fournisseur
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($fournisseurs->hasPages())
        <div class="pagination-wrap">
            {{ $fournisseurs->links() }}
        </div>
        @endif
    </div>

</div>
@endsection