{{-- resources/views/expenses/index.blade.php — DESIGN SYSTEM COMPATIBLE --}}
@extends('layouts.app')

@section('title', 'Dépenses')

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
.db { max-width: 1200px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }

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
.ac-btn-green { background: var(--green); color: var(--white); }

/* ══ FILTRES ══ */
.filters-bar {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 1rem;
    margin-bottom: 1.5rem;
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    align-items: end;
    box-shadow: var(--shadow-sm);
}
.filter-group { display: flex; flex-direction: column; gap: .25rem; }
.filter-group label {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    color: var(--ink-4);
    text-transform: uppercase;
    letter-spacing: .08em;
}
.filter-group select,
.filter-group input {
    padding: .4rem .75rem;
    border: 1px solid var(--border);
    border-radius: var(--r);
    font-size: .8rem;
    min-width: 150px;
    background: var(--white);
    color: var(--ink);
}
.filter-group button {
    background: var(--indigo);
    color: white;
    border: none;
    padding: .4rem 1rem;
    border-radius: var(--r);
    cursor: pointer;
    font-size: .8rem;
    font-weight: 500;
    transition: background .15s;
}
.filter-group button:hover { background: var(--indigo-lt); color: var(--indigo); }

/* ══ SECTION CARD ══ */
.section-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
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

/* ══ CARTE DÉPENSE ══ */
.expense-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-left: 4px solid var(--slate);
    border-radius: var(--r-lg);
    padding: 1rem 1.25rem;
    margin-bottom: .75rem;
    transition: transform .15s, box-shadow .15s;
    box-shadow: var(--shadow-sm);
}
.expense-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}
.expense-card.urgent { border-left-color: var(--red); background: var(--red-lt); }
.expense-card.pending { border-left-color: var(--amber); }
.expense-card.approved { border-left-color: var(--green); }
.expense-card.rejected { border-left-color: var(--red); opacity: .85; }

.expense-header {
    display: flex;
    justify-content: space-between;
    align-items: start;
    gap: 1rem;
    margin-bottom: .5rem;
}
.expense-title {
    font-weight: 600;
    color: var(--ink);
    font-size: .9rem;
}
.expense-meta {
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    color: var(--ink-4);
}
.expense-amount {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--ink);
}
.expense-actions {
    display: flex;
    gap: .5rem;
    margin-top: .75rem;
    flex-wrap: wrap;
}

/* ══ BADGES ══ */
.badge {
    display: inline-flex;
    align-items: center;
    padding: .15rem .5rem;
    border-radius: 100px;
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    font-weight: 600;
    letter-spacing: .05em;
}
.badge-urgent { background: var(--red); color: white; }
.badge-pending { background: var(--amber-lt); color: var(--amber); }
.badge-approved { background: var(--green-lt); color: var(--green); }
.badge-rejected { background: var(--red-lt); color: var(--red); }

/* ══ PAGINATION ══ */
.pagination {
    display: flex;
    gap: .25rem;
    justify-content: center;
    padding: 1rem;
    border-top: 1px solid var(--border);
}
.pagination a,
.pagination span {
    padding: .4rem .75rem;
    border: 1px solid var(--border);
    border-radius: var(--r);
    font-size: .8rem;
    text-decoration: none;
    color: var(--ink-2);
    transition: background .15s;
}
.pagination a:hover { background: var(--bg); }
.pagination .active {
    background: var(--indigo);
    color: white;
    border-color: var(--indigo);
}

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}
.db-header   { animation: fadeUp .4s ease both; }
.filters-bar { animation: fadeUp .4s .08s ease both; }
.section-card{ animation: fadeUp .4s .12s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 768px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-title { font-size: 1.75rem; }
    .filters-bar { flex-direction: column; align-items: stretch; }
    .filter-group { width: 100%; }
    .filter-group select,
    .filter-group input { width: 100%; }
    .expense-header { flex-direction: column; gap: .5rem; }
    .expense-actions { justify-content: flex-start; }
    .db-header { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Dépenses</span>
            <h1 class="db-title">Gestion des <em>Dépenses</em></h1>
            <span class="db-subtitle">
                {{ auth()->user()->magasin?->name ?? 'Votre magasin' }} • 
                {{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}
            </span>
        </div>
        @can('create', App\Models\Expense::class)
        <a href="{{ route('expenses.create') }}" class="ac-btn ac-btn-primary">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Nouvelle dépense
        </a>
        @endcan
    </header>

    {{-- ══ FILTRES ══ --}}
    <form method="GET" action="{{ route('expenses.index') }}" class="filters-bar">
        <div class="filter-group">
            <label>Statut</label>
            <select name="status" onchange="this.form.submit()">
                <option value="">Tous</option>
                <option value="pending" {{ request('status')=='pending'?'selected':'' }}>En attente</option>
                <option value="approved" {{ request('status')=='approved'?'selected':'' }}>Validées</option>
                <option value="rejected" {{ request('status')=='rejected'?'selected':'' }}>Refusées</option>
                <option value="recorded" {{ request('status')=='recorded'?'selected':'' }}>Enregistrées</option>
            </select>
        </div>
        <div class="filter-group">
            <label>Priorité</label>
            <select name="priority" onchange="this.form.submit()">
                <option value="">Toutes</option>
                <option value="urgent" {{ request('priority')=='urgent'?'selected':'' }}>🔴 Urgentes</option>
                <option value="normal" {{ request('priority')=='normal'?'selected':'' }}>⚪ Normales</option>
            </select>
        </div>
        <div class="filter-group">
            <label>Catégorie</label>
            <select name="category_id" onchange="this.form.submit()">
                <option value="">Toutes</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id')==$cat->id?'selected':'' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-group">
            <label>Du</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}">
        </div>
        <div class="filter-group">
            <label>Au</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}">
        </div>
        <div class="filter-group">
            <button type="submit">Filtrer</button>
            @if(request()->anyFilled(['status','priority','category_id','start_date','end_date']))
            <a href="{{ route('expenses.index') }}" style="font-size: .8rem; color: var(--ink-3); text-decoration: none; margin-top: .5rem;">↺ Réinitialiser</a>
            @endif
        </div>
    </form>

    {{-- ══ LISTE DES DÉPENSES ══ --}}
    <div class="section-card">
        <div class="section-header">
            <span class="section-title">
                {{ $expenses->total() }} dépense(s)
                @if(request('priority')==='urgent') <span class="badge badge-urgent">Urgentes</span>@endif
                @if(request('status')) <span class="badge badge-{{ request('status') }}">{{ request('status') }}</span>@endif
            </span>
            <span style="font-family: 'DM Mono', monospace; font-size: .6rem; color: var(--ink-4);">
                Page {{ $expenses->currentPage() }} / {{ $expenses->lastPage() }}
            </span>
        </div>
        <div class="section-body">
            @forelse($expenses as $expense)
            <div class="expense-card {{ $expense->priority }} {{ $expense->status }}">
                <div class="expense-header">
                    <div>
                        <div class="expense-title">
                            {{ $expense->description }}
                            @if($expense->isUrgent()) <span class="badge badge-urgent">URGENT</span>@endif
                        </div>
                        <div class="expense-meta">
                            {{ $expense->reference }} • {{ $expense->category?->name }} • {{ $expense->expense_date?->format('d/m/Y') ?? '—' }}
                            @if($expense->isUrgent() && $expense->urgency_reason) • {{ $expense->urgency_reason }}@endif
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <div class="expense-amount">{{ number_format($expense->amount, 0, ',', ' ') }} <span style="font-family:'DM Mono',monospace;font-size:.7rem;color:var(--ink-4)">FCFA</span></div>
                        <div class="expense-meta">
                            <span class="badge badge-{{ $expense->status }}">{{ $expense->status_label ?? ucfirst($expense->status) }}</span>
                        </div>
                    </div>
                </div>
                <div class="expense-meta" style="margin-bottom: .5rem;">
                    Créé par {{ $expense->createdBy?->name ?? '—' }} • {{ $expense->created_at?->format('d/m H:i') ?? '—' }}
                    @if($expense->approved_by) • Validé par {{ $expense->approvedBy?->name }}@endif
                </div>
                <div class="expense-actions">
                    <a href="{{ route('expenses.show', $expense) }}" style="font-size: .75rem; color: var(--indigo); text-decoration: none;">👁️ Voir</a>
                    {{-- ✏️ Modification : route non définie pour l'instant --}}
                    {{-- @can('update', $expense)
                    <a href="{{ route('expenses.edit', $expense) }}" style="font-size: .75rem; color: var(--amber); text-decoration: none;">✏️ Modifier</a>
                    @endcan --}}
                    @can('approve', $expense)
                    <form method="POST" action="{{ route('expenses.approve', $expense) }}" style="display: inline;" onsubmit="return confirm('Valider cette dépense ?')">
                        @csrf @method('POST')
                        <button type="submit" style="font-size: .75rem; color: var(--green); background: none; border: none; cursor: pointer; text-decoration: underline;">✅ Valider</button>
                    </form>
                    @endcan
                    @can('reject', $expense)
                    <form method="POST" action="{{ route('expenses.reject', $expense) }}" style="display: inline;" onsubmit="return confirm('Rejeter cette dépense ?')">
                        @csrf @method('POST')
                        <button type="submit" style="font-size: .75rem; color: var(--red); background: none; border: none; cursor: pointer; text-decoration: underline;">❌ Refuser</button>
                    </form>
                    @endcan
                    @can('delete', $expense)
                    <form method="POST" action="{{ route('expenses.destroy', $expense) }}" style="display: inline;" onsubmit="return confirm('Supprimer définitivement ?')">
                        @csrf @method('DELETE')
                        <button type="submit" style="font-size: .75rem; color: var(--ink-3); background: none; border: none; cursor: pointer; text-decoration: underline;">🗑️ Supprimer</button>
                    </form>
                    @endcan
                </div>
            </div>
            @empty
            <div style="text-align: center; padding: 3rem; color: var(--ink-4);">
                <p style="font-size: 1.1rem; margin-bottom: .5rem; font-family: 'Playfair Display', serif;">Aucune dépense trouvée</p>
                <p style="font-family: 'DM Mono', monospace; font-size: .7rem;">{{ auth()->user()->isCashier() ? 'Créez votre première dépense pour commencer.' : 'Ajustez les filtres pour voir plus de résultats.' }}</p>
                @can('create', App\Models\Expense::class)
                <a href="{{ route('expenses.create') }}" class="ac-btn ac-btn-primary" style="margin-top: 1rem;">+ Nouvelle dépense</a>
                @endcan
            </div>
            @endforelse
        </div>
        {{-- ══ PAGINATION ══ --}}
        <div class="pagination">
            {{ $expenses->withQueryString()->links() }}
        </div>
    </div>

</div>
@endsection