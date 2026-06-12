{{-- resources/views/dashboard/index.blade.php — VERSION FINALE (section Stock Critique supprimée) --}}
@extends('layouts.app')

@section('title', 'Tableau de Bord')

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
    font-size: clamp(1.75rem, 3.5vw, 2.75rem);
    font-weight: 800;
    letter-spacing: -.02em;
    line-height: 1;
    color: var(--ink);
}

.db-title em { font-style: italic; color: var(--indigo); }

.db-subtitle {
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    letter-spacing: .08em;
    color: var(--ink-3);
    margin-top: .375rem;
}

/* ══ STATS GRID ══ */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    margin-bottom: 2rem;
}

@media (max-width: 1024px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 640px) { .stats-grid { grid-template-columns: 1fr; } }

.stat-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 1.25rem;
    box-shadow: var(--shadow-sm);
    text-align: center;
    transition: transform .15s, box-shadow .15s;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.stat-value {
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    font-weight: 800;
    color: var(--indigo);
    margin-bottom: .25rem;
}

.stat-value.warning { color: var(--amber); }
.stat-value.danger { color: var(--red); }
.stat-value.success { color: var(--green); }

.stat-label {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-3);
}

/* ══ ALERTS ══ */
.alerts-list {
    display: flex;
    flex-direction: column;
    gap: .75rem;
    margin-bottom: 2rem;
}

.alert-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-left: 4px solid var(--amber);
    border-radius: var(--r);
    padding: 1rem 1.25rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
}

.alert-card.warning { border-left-color: var(--amber); }
.alert-card.info { border-left-color: var(--indigo); }
.alert-card.success { border-left-color: var(--green); }
.alert-card.error { border-left-color: var(--red); background: var(--red-lt); }

.alert-message {
    font-size: .875rem;
    color: var(--ink-2);
    flex: 1;
}

.alert-action {
    font-family: 'DM Mono', monospace;
    font-size: .7rem;
    color: var(--indigo);
    text-decoration: none;
    font-weight: 600;
    white-space: nowrap;
}

.alert-action:hover { text-decoration: underline; }

/* ══ SECTIONS ══ */
.section-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
    margin-bottom: 1.5rem;
    overflow: hidden;
}

.section-header {
    padding: 1rem 1.25rem;
    border-bottom: 1px solid var(--border);
    background: var(--bg);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.section-title {
    font-size: .875rem;
    font-weight: 700;
    color: var(--ink);
    letter-spacing: -.01em;
}

.section-body { padding: 1rem 1.25rem; }

/* ══ TABLE ══ */
.mini-table {
    width: 100%;
    border-collapse: collapse;
    font-size: .8125rem;
}

.mini-table th {
    padding: .5rem .75rem;
    text-align: left;
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-3);
    background: var(--bg-subtle);
    border-bottom: 1px solid var(--border);
}

.mini-table td {
    padding: .625rem .75rem;
    border-bottom: 1px solid var(--border);
    color: var(--ink-2);
}

.mini-table tr:last-child td { border-bottom: none; }

.mini-table a {
    color: var(--indigo);
    text-decoration: none;
    font-weight: 500;
}

.mini-table a:hover { text-decoration: underline; }

/* ══ BADGES ══ */
.badge {
    display: inline-flex;
    align-items: center;
    padding: .2rem .5rem;
    border-radius: 100px;
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    font-weight: 600;
    letter-spacing: .05em;
}

.badge.pending  { background: var(--amber-lt); color: var(--amber); }
.badge.approved { background: var(--indigo-lt); color: var(--indigo); }
.badge.shipped  { background: var(--slate-lt); color: var(--slate); }
.badge.received { background: var(--green-lt); color: var(--green); }
.badge.cancelled{ background: var(--red-lt); color: var(--red); }

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}

.db-header { animation: fadeUp .4s ease both; }
.stats-grid { animation: fadeUp .4s .08s ease both; }
.alerts-list { animation: fadeUp .4s .12s ease both; }
.section-card { animation: fadeUp .4s .16s ease both; }
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ — CORRECTION: affichage du magasin actuel --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Bienvenue</span>
            <h1 class="db-title">Tableau de <em>Bord</em></h1>
            <span class="db-subtitle">
                {{ auth()->user()->entity->name }} • 
                {{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}
                @if(auth()->user()->magasin && !(auth()->user()->isAdmin() || auth()->user()->isStockManager()))
                    • {{ auth()->user()->magasin->name }}
                @endif
            </span>
        </div>
    </header>

    {{-- ══ ALERTES — CORRECTION: UNE SEULE SOURCE via $stats['alerts'] --}}
    @php
        // ✅ Déterminer l'ID du magasin pour les liens (cohérent avec le contrôleur)
        $currentMagasinId = $stats['current_magasin_id'] ?? auth()->user()->magasin_id ?? null;
    @endphp

    {{-- ✅ AFFICHER LES ALERTES UNIQUEMENT VIA LA BOUCLE --}}
    @if(!empty($stats['alerts']))
    <div class="alerts-list">
        @foreach($stats['alerts'] as $alert)
        <div class="alert-card {{ $alert['type'] }}">
            <span class="alert-message">{{ $alert['message'] }}</span>
            <a href="{{ $alert['action'] }}" class="alert-action">Voir →</a>
        </div>
        @endforeach
    </div>
    @endif

    {{-- ══ STATS CARDS — CORRECTION: ajout de la stat "Rupture" --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value">{{ $stats['total_products'] ?? 0 }}</div>
            <div class="stat-label">Produits Actifs</div>
        </div>
        
        {{-- ✅ NOUVEAU: Stat "Rupture" --}}
        <div class="stat-card">
            <div class="stat-value {{ ($stats['out_of_stock'] ?? 0) > 0 ? 'danger' : 'success' }}">
                {{ $stats['out_of_stock'] ?? 0 }}
            </div>
            <div class="stat-label">Rupture</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-value {{ ($stats['low_stock_products'] ?? 0) > 0 ? 'warning' : 'success' }}">
                {{ $stats['low_stock_products'] ?? 0 }}
            </div>
            <div class="stat-label">Stock Faible</div>
        </div>
        
        @if(auth()->user()->isAdmin() || auth()->user()->isStockManager())
        <div class="stat-card">
            <div class="stat-value warning">{{ $stats['pending_transfers'] ?? 0 }}</div>
            <div class="stat-label">Transferts en Attente</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $stats['pending_requests'] ?? 0 }}</div>
            <div class="stat-label">Demandes à Approuver</div>
        </div>
        @endif
        
        {{-- ✅ Valeur du stock si disponible --}}
        @if(isset($stats['my_stock_value']) || isset($stats['total_stock_value']))
        <div class="stat-card">
            <div class="stat-value success">
                {{ number_format($stats['my_stock_value'] ?? $stats['total_stock_value'] ?? 0, 0, ',', ' ') }}
            </div>
            <div class="stat-label">Valeur du Stock</div>
        </div>
        @endif
    </div>

    {{-- ══ TRANSFERTS RÉCENTS — CORRECTION: affichage cohérent multi-magasins --}}
    @if(auth()->user()->isAdmin() || auth()->user()->isStockManager() || auth()->user()->isSeller())
    <div class="section-card">
        <div class="section-header">
            <span class="section-title">🔄 Transferts Récents</span>
            <a href="{{ route('stock.transfers.index') }}" class="alert-action">Voir tout →</a>
        </div>
        <div class="section-body">
            <table class="mini-table">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>De → Vers</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stats['recent_transfers'] ?? [] as $t)
                    <tr>
                        <td><strong>{{ $t->reference }}</strong></td>
                        <td>{{ $t->fromMagasin?->name ?? '—' }} → {{ $t->toMagasin?->name ?? '—' }}</td>
                        <td><span class="badge {{ $t->status }}">{{ $t->status_label ?? ucfirst($t->status) }}</span></td>
                        <td>{{ $t->created_at?->format('d/m/Y') ?? '—' }}</td>
                        <td><a href="{{ route('stock.transfers.show', $t) }}">Voir</a></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align:center; color:var(--ink-4); padding:1.5rem;">
                            Aucun transfert récent
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- ══ DEMANDES EN ATTENTE (Admin/Stock Manager) — CORRECTION: requête optimisée --}}
    @if(auth()->user()->isAdmin() || auth()->user()->isStockManager())
    <div class="section-card">
        <div class="section-header">
            <span class="section-title">📝 Demandes en Attente</span>
            <a href="{{ route('stock.transfer-requests.index', ['status' => 'pending_request']) }}" class="alert-action">Voir tout →</a>
        </div>
        <div class="section-body">
            <table class="mini-table">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>De → Vers</th>
                        <th>Créé par</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $pendingRequests = \App\Models\TransferRequest::where('entity_id', auth()->user()->entity_id)
                            ->where('status', 'pending_request')
                            ->with(['fromMagasin', 'toMagasin', 'createdBy'])
                            ->latest()
                            ->take(5)
                            ->get();
                    @endphp
                    @forelse($pendingRequests as $req)
                    <tr>
                        <td><strong>{{ $req->reference }}</strong></td>
                        <td>{{ $req->fromMagasin?->name ?? '—' }} → {{ $req->toMagasin?->name ?? '—' }}</td>
                        <td>{{ $req->createdBy?->name ?? '—' }}</td>
                        <td>{{ $req->created_at?->format('d/m/Y H:i') ?? '—' }}</td>
                        <td>
                            <a href="{{ route('stock.transfer-requests.show', $req) }}" style="color:var(--indigo);">Voir</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align:center; color:var(--ink-4); padding:1.5rem;">
                            Aucune demande en attente 🎉
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- ══ WIDGET AJAX: Alertes stock (chargement dynamique) — CORRECTION: passe le magasin_id --}}
    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const alertsContainer = document.querySelector('.alerts-list');
        if (alertsContainer) {
            const magasinId = @json($currentMagasinId);
            fetch("{{ route('dashboard.widgets.stock-alerts') }}" + (magasinId ? '?magasin_id=' + magasinId : ''))
                .then(res => res.json())
                .then(data => {
                    console.log('Alertes stock chargées:', data.alerts);
                })
                .catch(err => console.error('Erreur chargement alertes:', err));
        }
    });
    </script>
    @endpush

</div>
@endsection