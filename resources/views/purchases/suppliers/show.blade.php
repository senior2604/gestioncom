{{-- resources/views/purchases/suppliers/show.blade.php --}}
@extends('layouts.app')

@section('title', $fournisseur->name)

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
    --orange:      #c2410c;
    --orange-lt:   #fff7ed;
    --orange-md:   #fed7aa;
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
.db { max-width: 1100px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }

/* ══ HEADER ══ */
.db-header {
    display: grid;
    grid-template-columns: 1fr auto;
    align-items: start;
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
    font-size: clamp(1.75rem, 3.5vw, 2.75rem);
    font-weight: 800;
    letter-spacing: -.02em;
    line-height: 1;
    color: var(--ink);
}

.db-title em { font-style: italic; color: var(--orange); }

.back-link {
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--ink-3);
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: .375rem;
    transition: color .15s, gap .15s;
}

.back-link:hover { color: var(--ink); gap: .5rem; }

/* Statut badge */
.status-badge {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    padding: .3rem .75rem;
    border-radius: 100px;
    border: 1px solid;
    display: inline-flex;
    align-items: center;
    gap: .375rem;
}

.status-badge.active {
    color: var(--green);
    background: var(--green-lt);
    border-color: var(--green-md);
}

.status-badge.inactive {
    color: var(--slate);
    background: var(--slate-lt);
    border-color: var(--border);
}

/* ══ GRILLE PRINCIPALE ══ */
.content-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 1rem;
}

/* ══ CARD ══ */
.card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    margin-bottom: 1rem;
}

.card-header {
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
}

.card-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--ink);
    display: flex;
    align-items: center;
    gap: .5rem;
}

.card-title svg { width: 1.25rem; height: 1.25rem; color: var(--orange); }

.card-body { padding: 1.5rem; }

/* ══ GRID INFO ══ */
.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem 1.5rem;
}

.info-item { display: flex; flex-direction: column; gap: .375rem; }

.info-label {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-3);
}

.info-value {
    font-size: .875rem;
    font-weight: 500;
    color: var(--ink);
}

.info-value.mono { font-family: 'DM Mono', monospace; font-size: .75rem; }
.info-value.empty { color: var(--ink-4); font-style: italic; }

/* ══ BADGE CATÉGORIE ══ */
.cat-tag {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    padding: .2rem .55rem;
    border-radius: 100px;
    border: 1px solid;
    display: inline-block;
    width: fit-content;
}

.cat-vip       { color: var(--purple); background: var(--purple-lt); border-color: var(--purple-md); }
.cat-regular   { color: var(--indigo); background: var(--indigo-lt); border-color: var(--indigo-md); }
.cat-occasional{ color: var(--slate);  background: var(--slate-lt);  border-color: var(--border); }

/* ══ STATS ══ */
.stats-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: .75rem;
}

.stat-card {
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--r);
    padding: 1rem;
    text-align: center;
}

.stat-value {
    font-family: 'Playfair Display', serif;
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--ink);
    line-height: 1;
}

.stat-label {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-4);
    margin-top: .375rem;
}

.stat-unit {
    font-family: 'DM Mono', monospace;
    font-size: .55rem;
    color: var(--ink-4);
    margin-left: .25rem;
}

/* ══ NOTES ══ */
.notes-box {
    background: var(--bg-subtle);
    border: 1px solid var(--border);
    border-radius: var(--r);
    padding: 1rem 1.25rem;
    font-size: .8125rem;
    color: var(--ink-2);
    line-height: 1.6;
    white-space: pre-wrap;
}

.notes-box:empty::before {
    content: '—';
    color: var(--ink-4);
    font-style: italic;
}

/* ══ ACTIONS ══ */
.card-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: .75rem;
    padding: 1rem 1.5rem;
    background: var(--bg);
    border-top: 1px solid var(--border);
}

.ac-btn {
    font-family: 'DM Sans', sans-serif;
    font-size: .8rem;
    font-weight: 600;
    padding: .5625rem 1.125rem;
    border-radius: var(--r);
    border: none;
    cursor: pointer;
    transition: transform .15s, box-shadow .15s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: .375rem;
    letter-spacing: .01em;
}

.ac-btn svg { width: .875rem; height: .875rem; }
.ac-btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-md); }
.ac-btn:active { transform: translateY(0); }

.ac-btn-ghost   { background: var(--white); color: var(--ink-2); border: 1px solid var(--border); }
.ac-btn-primary { background: var(--ink); color: var(--white); }
.ac-btn-warning { background: var(--amber); color: var(--white); }
.ac-btn-danger  { background: var(--red); color: var(--white); }
.ac-btn:disabled {
    opacity: .5;
    cursor: not-allowed;
    transform: none !important;
    box-shadow: none !important;
}

/* ══ SIDEBAR INFO ══ */
.sidebar-card { position: sticky; top: 2rem; }

.sidebar-section {
    padding: 1rem 1.25rem;
    border-bottom: 1px solid var(--border);
}

.sidebar-section:last-child { border-bottom: none; }

.sidebar-title {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    font-weight: 600;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-3);
    margin-bottom: .75rem;
}

.sidebar-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: .5rem 0;
    font-size: .8125rem;
    color: var(--ink-2);
}

.sidebar-row strong { color: var(--ink); font-weight: 500; }

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}

.db-header    { animation: fadeUp .4s ease both; }
.content-grid { animation: fadeUp .4s .08s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 900px) {
    .content-grid { grid-template-columns: 1fr; }
    .sidebar-card { position: static; }
    .info-grid { grid-template-columns: 1fr; }
    .stats-grid { grid-template-columns: 1fr 1fr; }
}

@media (max-width: 600px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-header { grid-template-columns: 1fr; }
    .stats-grid { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Achats — Fiche fournisseur</span>
            <h1 class="db-title">{{ $fournisseur->name }} <em>Détail</em></h1>
        </div>
        <div style="display:flex; align-items:center; gap:.75rem; flex-wrap:wrap;">
            <span class="status-badge {{ $fournisseur->is_active ? 'active' : 'inactive' }}">
                {{ $fournisseur->is_active ? '✓ Actif' : '○ Inactif' }}
            </span>
            <a href="{{ route('fournisseurs.index') }}" class="back-link">← Retour à la liste</a>
        </div>
    </header>

    <div class="content-grid">

        {{-- ══ COLONNE GAUCHE : Détails ══ --}}
        <div>

            {{-- ── Informations Générales ── --}}
            <div class="card">
                <div class="card-header">
                    <span class="card-title">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        Informations Générales
                    </span>
                </div>
                <div class="card-body">
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Nom du fournisseur</span>
                            <span class="info-value">{{ $fournisseur->name }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Catégorie</span>
                            <span class="cat-tag cat-{{ $fournisseur->category }}">
                                {{ ucfirst($fournisseur->category) }}
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Email</span>
                            <span class="info-value {{ !$fournisseur->email ? 'empty' : '' }}">
                                {{ $fournisseur->email ?: '—' }}
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Téléphone</span>
                            <span class="info-value mono {{ !$fournisseur->phone ? 'empty' : '' }}">
                                {{ $fournisseur->phone ?: '—' }}
                            </span>
                        </div>
                        <div class="info-item col-span-2">
                            <span class="info-label">Adresse</span>
                            <span class="info-value {{ !$fournisseur->address ? 'empty' : '' }}">
                                {{ $fournisseur->address ?: '—' }}
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Numéro fiscal / ICE</span>
                            <span class="info-value mono {{ !$fournisseur->num_fiscal ? 'empty' : '' }}">
                                {{ $fournisseur->num_fiscal ?: '—' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Configuration Achats ── --}}
            <div class="card">
                <div class="card-header">
                    <span class="card-title">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        Configuration Achats
                    </span>
                </div>
                <div class="card-body">
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Conditions de paiement</span>
                            <span class="info-value {{ !$fournisseur->payment_conditions ? 'empty' : '' }}">
                                {{ $fournisseur->payment_conditions ?: '—' }}
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Délai de livraison</span>
                            <span class="info-value mono {{ !$fournisseur->delivery_delay ? 'empty' : '' }}">
                                {{ $fournisseur->delivery_delay ? $fournisseur->delivery_delay . ' jours' : '—' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Notes Internes ── --}}
            <div class="card">
                <div class="card-header">
                    <span class="card-title">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Notes Internes
                    </span>
                </div>
                <div class="card-body">
                    <div class="notes-box">{{ $fournisseur->notes }}</div>
                </div>
            </div>

            {{-- ── Actions ── --}}
            <div class="card" style="margin-bottom:0;">
                <div class="card-actions">
                    <a href="{{ route('fournisseurs.index') }}" class="ac-btn ac-btn-ghost">
                        Retour
                    </a>
                    @can('update', $fournisseur)
                    <a href="{{ route('fournisseurs.edit', $fournisseur) }}" class="ac-btn ac-btn-primary">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Modifier
                    </a>
                    @endcan
                    @can('delete', $fournisseur)
                    <form action="{{ route('fournisseurs.destroy', $fournisseur) }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer définitivement ce fournisseur ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="ac-btn ac-btn-danger">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Supprimer
                        </button>
                    </form>
                    @endcan
                </div>
            </div>

        </div>

        {{-- ══ COLONNE DROITE : Stats & Infos ══ --}}
        <div>

            {{-- ── Statistiques ── --}}
            <div class="card sidebar-card">
                <div class="card-header">
                    <span class="card-title">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        Statistiques
                    </span>
                </div>
                <div class="card-body">
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-value">{{ $stats['total_orders'] ?? 0 }}</div>
                            <div class="stat-label">Commandes</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value">
                                {{ number_format($stats['total_spent'] ?? 0, 0, ',', ' ') }}
                                <span class="stat-unit">FCFA</span>
                            </div>
                            <div class="stat-label">Montant total</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value mono">
                                {{ $stats['last_order'] ? \Carbon\Carbon::parse($stats['last_order'])->format('d/m/y') : '—' }}
                            </div>
                            <div class="stat-label">Dernière commande</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value">
                                {{ $stats['rating'] ?? '—' }}
                                <span class="stat-unit">/5</span>
                            </div>
                            <div class="stat-label">Note</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Métadonnées ── --}}
            <div class="card sidebar-card">
                <div class="card-header">
                    <span class="card-title">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Métadonnées
                    </span>
                </div>
                <div class="card-body">
                    <div class="sidebar-section">
                        <div class="sidebar-title">Création</div>
                        <div class="sidebar-row">
                            <span>Créé le</span>
                            <strong class="mono">{{ $fournisseur->created_at->format('d/m/Y') }}</strong>
                        </div>
                        <div class="sidebar-row">
                            <span>Par</span>
                            <strong>{{ $fournisseur->creator?->name ?? '—' }}</strong>
                        </div>
                    </div>
                    <div class="sidebar-section">
                        <div class="sidebar-title">Modification</div>
                        <div class="sidebar-row">
                            <span>Modifié le</span>
                            <strong class="mono">{{ $fournisseur->updated_at->format('d/m/Y') }}</strong>
                        </div>
                        <div class="sidebar-row">
                            <span>Par</span>
                            <strong>{{ $fournisseur->updater?->name ?? '—' }}</strong>
                        </div>
                    </div>
                    <div class="sidebar-section">
                        <div class="sidebar-title">Entité</div>
                        <div class="sidebar-row">
                            <span>ID Entité</span>
                            <strong class="mono">{{ $fournisseur->entity_id }}</strong>
                        </div>
                        <div class="sidebar-row">
                            <span>ID Fournisseur</span>
                            <strong class="mono">#{{ $fournisseur->id }}</strong>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection