{{-- resources/views/expenses/show.blade.php — DESIGN SYSTEM COMPATIBLE --}}
@extends('layouts.app')

@section('title', 'Dépense #' . $expense->reference)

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
.db { max-width: 720px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }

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

/* ══ DETAIL CARD ══ */
.detail-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}

.detail-header {
    padding: 1.5rem 1.75rem;
    border-bottom: 2px solid var(--ink);
    display: flex;
    justify-content: space-between;
    align-items: start;
    gap: 1rem;
}
.detail-title {
    font-weight: 600;
    font-size: 1.1rem;
    color: var(--ink);
    margin-bottom: .25rem;
}
.detail-subtitle {
    font-family: 'DM Mono', monospace;
    font-size: .7rem;
    color: var(--ink-4);
}
.detail-amount {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--indigo);
    text-align: right;
}
.detail-amount-currency {
    font-family: 'DM Mono', monospace;
    font-size: .7rem;
    color: var(--ink-4);
    font-weight: 400;
}

/* ══ DETAIL ROWS ══ */
.detail-section {
    padding: 1.25rem 1.75rem;
    border-bottom: 1px solid var(--border);
}
.detail-section:last-of-type { border-bottom: none; }
.detail-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: .625rem 0;
    border-bottom: 1px dashed var(--border);
}
.detail-row:last-child { border-bottom: none; }
.detail-label {
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--ink-3);
}
.detail-value {
    font-weight: 500;
    color: var(--ink-2);
    text-align: right;
    font-size: .875rem;
}
.detail-value.muted { color: var(--ink-4); }
.detail-value.error { color: var(--red); }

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
.badge-recorded { background: var(--slate-lt); color: var(--slate); }

/* ══ ACTIONS ══ */
.detail-actions {
    padding: 1.25rem 1.75rem;
    background: var(--bg);
    border-top: 1px solid var(--border);
    display: flex;
    gap: .75rem;
    flex-wrap: wrap;
}

.ac-btn {
    font-family: 'DM Sans', sans-serif;
    font-size: .8rem;
    font-weight: 600;
    padding: .5625rem 1.25rem;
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
.ac-btn-ghost { background: var(--white); color: var(--ink-2); border: 1px solid var(--border); }
.ac-btn-ghost:hover { border-color: var(--border-dark); }
.ac-btn-primary { background: var(--ink); color: var(--white); }
.ac-btn-danger { background: var(--red); color: var(--white); }

/* ══ AUDIT LOG ══ */
.audit-section {
    margin-top: 2rem;
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}
.audit-header {
    padding: 1rem 1.25rem;
    background: var(--bg);
    border-bottom: 1px solid var(--border);
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    font-weight: 600;
    color: var(--ink-3);
    text-transform: uppercase;
    letter-spacing: .08em;
}
.audit-body { padding: .75rem 1.25rem; }
.audit-entry {
    padding: .5rem 0;
    border-bottom: 1px dashed var(--border);
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    color: var(--ink-3);
    display: flex;
    gap: .5rem;
}
.audit-entry:last-child { border-bottom: none; }
.audit-entry strong { color: var(--ink-2); font-weight: 600; }
.audit-entry .time { color: var(--ink-4); margin-left: auto; }

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}
.db-header    { animation: fadeUp .4s ease both; }
.detail-card  { animation: fadeUp .4s .08s ease both; }
.audit-section{ animation: fadeUp .4s .12s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 700px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-title { font-size: 1.75rem; }
    .detail-header { flex-direction: column; align-items: stretch; }
    .detail-amount { text-align: left; margin-top: .5rem; }
    .detail-row { flex-direction: column; align-items: flex-start; gap: .25rem; }
    .detail-value { text-align: left; }
    .db-header { grid-template-columns: 1fr; }
    .detail-actions { flex-direction: column; }
    .detail-actions .ac-btn { width: 100%; justify-content: center; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- ══ HEADER ══ --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// {{ $expense->reference }}</span>
            <h1 class="db-title">Détail de la <em>Dépense</em></h1>
            <span class="db-subtitle">
                {{ $expense->magasin?->name ?? '—' }} • 
                {{ $expense->created_at?->format('d/m/Y H:i') ?? '—' }}
            </span>
        </div>
        <a href="{{ route('expenses.index') }}" class="back-link">← Retour à la liste</a>
    </header>

    {{-- ══ CARTE DÉTAIL ══ --}}
    <div class="detail-card">

        {{-- En-tête avec montant --}}
        <div class="detail-header">
            <div>
                <div class="detail-title">{{ $expense->description }}</div>
                <div class="detail-subtitle">
                    {{ $expense->category?->name ?? '—' }} • 
                    {{ ucfirst($expense->payment_method) ?? '—' }}
                </div>
                @if($expense->isUrgent())
                    <span class="badge badge-urgent" style="margin-top: .5rem;">🔴 URGENTE</span>
                    @if($expense->urgency_reason)
                    <div style="font-family:'DM Mono',monospace;font-size:.65rem;color:var(--red);margin-top:.25rem;">
                        Motif : {{ $expense->urgency_reason }}
                    </div>
                    @endif
                @endif
            </div>
            <div>
                <div class="detail-amount">
                    {{ number_format($expense->amount, 0, ',', ' ') }}
                    <span class="detail-amount-currency">FCFA</span>
                </div>
                <span class="badge badge-{{ $expense->status }}" style="margin-top: .5rem; display: inline-block;">
                    {{ $expense->status_label ?? ucfirst($expense->status) }}
                </span>
            </div>
        </div>

        {{-- Section: Informations --}}
        <div class="detail-section">
            <div class="detail-row">
                <span class="detail-label">Référence</span>
                <span class="detail-value">{{ $expense->reference }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Date de dépense</span>
                <span class="detail-value">{{ $expense->expense_date?->format('d/m/Y') ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Créé par</span>
                <span class="detail-value">{{ $expense->createdBy?->name ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Date de création</span>
                <span class="detail-value muted">{{ $expense->created_at?->format('d/m/Y H:i') ?? '—' }}</span>
            </div>
        </div>

        {{-- Section: Validation --}}
        @if($expense->approved_by || $expense->rejected_reason)
        <div class="detail-section">
            @if($expense->approved_by)
            <div class="detail-row">
                <span class="detail-label">Validé par</span>
                <span class="detail-value">
                    {{ $expense->approvedBy?->name ?? '—' }}
                    <span class="detail-value muted" style="display:block;font-size:.7rem;">
                        {{ $expense->approved_at?->format('d/m/Y H:i') ?? '—' }}
                    </span>
                </span>
            </div>
            @endif
            @if($expense->rejected_reason)
            <div class="detail-row">
                <span class="detail-label">Motif de refus</span>
                <span class="detail-value error">{{ $expense->rejected_reason }}</span>
            </div>
            @endif
        </div>
        @endif

        {{-- Actions --}}
        @if($expense->isPending())
        <div class="detail-actions">
            @can('approve', $expense)
            <form method="POST" action="{{ route('expenses.approve', $expense) }}" onsubmit="return confirm('Valider cette dépense ?')">
                @csrf @method('POST')
                <button type="submit" class="ac-btn ac-btn-primary">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Valider
                </button>
            </form>
            @endcan

            @can('reject', $expense)
            <form method="POST" action="{{ route('expenses.reject', $expense) }}" onsubmit="return confirm('Rejeter cette dépense ?')" style="display:flex;gap:.5rem;">
                @csrf @method('POST')
                <input type="text" name="rejected_reason" placeholder="Motif du refus" required 
                       style="padding:.4rem .6rem;border:1px solid var(--border);border-radius:var(--r);font-size:.8rem;min-width:180px;">
                <button type="submit" class="ac-btn ac-btn-danger">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Refuser
                </button>
            </form>
            @endcan

            @can('delete', $expense)
            <form method="POST" action="{{ route('expenses.destroy', $expense) }}" onsubmit="return confirm('Supprimer définitivement ?')">
                @csrf @method('DELETE')
                <button type="submit" class="ac-btn ac-btn-ghost">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Supprimer
                </button>
            </form>
            @endcan
        </div>
        @endif

    </div>

    {{-- ══ AUDIT LOG (Comptable/Admin uniquement) ══ --}}
    @if((auth()->user()->isAccountant() || auth()->user()->isAdmin()) && isset($auditLogs) && $auditLogs->count() > 0)
    <div class="audit-section">
        <div class="audit-header">📜 Historique des modifications</div>
        <div class="audit-body">
            @foreach($auditLogs as $log)
            <div class="audit-entry">
                <strong>{{ ucfirst($log->action) }}</strong>
                <span>par {{ $log->user?->name ?? 'Système' }}</span>
                @if($log->comment) • {{ $log->comment }}@endif
                <span class="time">{{ $log->created_at?->format('d/m H:i') }}</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection