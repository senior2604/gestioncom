{{-- resources/views/users/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Gestion des Utilisateurs')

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

.db-title em { font-style: italic; color: var(--slate); }

/* ══ BOUTON ══ */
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

.usr-table { width: 100%; border-collapse: collapse; }

.usr-thead th {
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

.usr-thead th:last-child { text-align: right; }

.usr-tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .12s;
}

.usr-tbody tr:last-child { border-bottom: none; }
.usr-tbody tr:hover { background: var(--bg); }

.usr-tbody td {
    padding: .75rem 1.25rem;
    font-size: .8125rem;
    color: var(--ink-2);
    vertical-align: middle;
}

/* Avatar couleur selon rôle */
.usr-avatar {
    width: 2.25rem; height: 2.25rem;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-family: 'Playfair Display', serif;
    font-size: .875rem;
    font-weight: 800;
    flex-shrink: 0;
    border: 1px solid;
}

.av-admin      { background: var(--red-lt);    color: var(--red);    border-color: var(--red-md); }
.av-accountant { background: var(--indigo-lt); color: var(--indigo); border-color: var(--indigo-md); }
.av-stock      { background: var(--green-lt);  color: var(--green);  border-color: var(--green-md); }
.av-commercial { background: var(--purple-lt); color: var(--purple); border-color: var(--purple-md); }
.av-cashier    { background: var(--amber-lt);  color: var(--amber);  border-color: var(--amber-md); }
.av-default    { background: var(--slate-lt);  color: var(--slate);  border-color: #d4dae0; }

.usr-name   { font-weight: 600; color: var(--ink); }
.usr-since  { font-family: 'DM Mono', monospace; font-size: .6rem; color: var(--ink-4); margin-top: .1rem; letter-spacing: .04em; }
.usr-email  { font-size: .8rem; color: var(--ink-3); }

/* Rôle tag */
.role-tag {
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

.rt-admin      { color: var(--red);    background: var(--red-lt);    border-color: var(--red-md); }
.rt-accountant { color: var(--indigo); background: var(--indigo-lt); border-color: var(--indigo-md); }
.rt-stock      { color: var(--green);  background: var(--green-lt);  border-color: var(--green-md); }
.rt-commercial { color: var(--purple); background: var(--purple-lt); border-color: var(--purple-md); }
.rt-cashier    { color: var(--amber);  background: var(--amber-lt);  border-color: var(--amber-md); }
.rt-default    { color: var(--slate);  background: var(--slate-lt);  border-color: #d4dae0; }

/* Dernière connexion */
.td-login { font-family: 'DM Mono', monospace; font-size: .7rem; color: var(--ink-3); }
.td-login-never { font-family: 'DM Mono', monospace; font-size: .65rem; color: var(--ink-4); font-style: italic; }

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
.al-view { color: var(--indigo); }
.al-view:hover { background: var(--indigo-lt); }
.al-edit { color: var(--slate); }
.al-edit:hover { background: var(--slate-lt); }
.al-deactivate {
    color: var(--red);
    background: transparent;
    border: none;
    cursor: pointer;
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .08em;
    text-transform: uppercase;
    font-weight: 500;
    padding: .25rem .5rem;
    border-radius: 5px;
    transition: background .12s;
    margin-left: .25rem;
}

.al-deactivate:hover { background: var(--red-lt); }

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
            <span class="db-overline">// Administration — Accès & permissions</span>
            <h1 class="db-title">Gestion des <em>Utilisateurs</em></h1>
        </div>
        <a href="{{ route('users.create') }}" class="ac-btn ac-btn-primary">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Nouvel utilisateur
        </a>
    </header>

    {{-- ══ FILTRES ══ --}}
    <div class="filter-panel">
        <form method="GET" action="{{ route('users.index') }}" class="filter-grid">
            <div class="filter-field">
                <label class="filter-label">Recherche</label>
                <input
                    type="text" name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    class="filter-input"
                    placeholder="Nom ou e-mail…"
                >
            </div>
            <div class="filter-field">
                <label class="filter-label">Rôle</label>
                <div class="filter-select-wrap">
                    <select name="role" class="filter-select">
                        <option value="">Tous</option>
                        @foreach($roles as $role)
                            <option value="{{ $role }}" {{ ($filters['role'] ?? '') == $role ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $role)) }}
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
            <table class="usr-table">
                <thead class="usr-thead">
                    <tr>
                        <th>Utilisateur</th>
                        <th>E-mail</th>
                        <th>Rôle</th>
                        <th>Magasin</th>
                        <th>Dernière connexion</th>
                        <th>Statut</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody class="usr-tbody">
                    @forelse($users as $user)
                    @php
                        $avatarClass = match($user->role) {
                            'admin'         => 'av-admin',
                            'accountant'    => 'av-accountant',
                            'stock_manager' => 'av-stock',
                            'commercial'    => 'av-commercial',
                            'cashier'       => 'av-cashier',
                            default         => 'av-default',
                        };
                        $roleClass = match($user->role) {
                            'admin'         => 'rt-admin',
                            'accountant'    => 'rt-accountant',
                            'stock_manager' => 'rt-stock',
                            'commercial'    => 'rt-commercial',
                            'cashier'       => 'rt-cashier',
                            default         => 'rt-default',
                        };
                    @endphp
                    <tr>
                        {{-- Utilisateur --}}
                        <td>
                            <div style="display:flex; align-items:center; gap:.75rem;">
                                <div class="usr-avatar {{ $avatarClass }}">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="usr-name">{{ $user->name }}</div>
                                    <div class="usr-since">depuis {{ $user->created_at->format('d/m/Y') }}</div>
                                </div>
                            </div>
                        </td>

                        {{-- Email --}}
                        <td class="usr-email">{{ $user->email }}</td>

                        {{-- Rôle --}}
                        <td>
                            <span class="role-tag {{ $roleClass }}">
                                {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                            </span>
                        </td>

                        {{-- Magasin --}}
                        <td style="font-size:.8rem;">
                            {{ $user->magasin?->name ?? '—' }}
                        </td>

                        {{-- Dernière connexion --}}
                        <td>
                            @if($user->last_login_at)
                                <span class="td-login">{{ $user->last_login_at->diffForHumans() }}</span>
                            @else
                                <span class="td-login-never">Jamais</span>
                            @endif
                        </td>

                        {{-- Statut --}}
                        <td>
                            <span class="status-tag {{ $user->is_active ? 'tag-active' : 'tag-inactive' }}">
                                {{ $user->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </td>

                        {{-- Actions --}}
                        <td class="td-actions">
                            <a href="{{ route('users.show', $user) }}" class="action-link al-view">Voir</a>
                            <a href="{{ route('users.edit', $user) }}" class="action-link al-edit">Éditer</a>
                            @if($user->is_active && auth()->id() !== $user->id)
                                <button
                                    class="al-deactivate"
                                    onclick="if(confirm('Désactiver cet utilisateur ?')) document.getElementById('deactivate-{{ $user->id }}').submit()"
                                >Désactiver</button>
                                <form id="deactivate-{{ $user->id }}" action="{{ route('users.destroy', $user) }}" method="POST" class="hidden">
                                    @csrf @method('DELETE')
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-state-title">Aucun utilisateur trouvé</div>
                                <div class="empty-state-sub">// modifiez les filtres ou créez le premier compte</div>
                                <a href="{{ route('users.create') }}" class="ac-btn ac-btn-primary" style="display:inline-flex;">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="width:.875rem;height:.875rem">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Créer un utilisateur
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
        <div class="pagination-wrap">
            {{ $users->links() }}
        </div>
        @endif
    </div>

</div>
@endsection