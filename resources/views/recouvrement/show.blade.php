@extends('layouts.app')

@section('title', 'Détail créance — ' . ($receivable->client?->name ?? '#'.$receivable->id))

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

.db-title em { font-style: italic; color: var(--red); }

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

/* ══ DETAIL LAYOUT ══ */
.rec-detail {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 1rem;
}

/* ══ CARD ══ */
.rec-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 1.25rem 1.5rem;
    box-shadow: var(--shadow-sm);
}

.rec-card-hd {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1rem;
    padding-bottom: .75rem;
    border-bottom: 1px solid var(--border);
}

.rec-card-ttl {
    font-size: 1rem;
    font-weight: 600;
    color: var(--ink);
}

/* ══ INFO GRID ══ */
.rec-info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-bottom: 1rem;
}

.rec-info-item label {
    display: block;
    font-family: 'DM Mono', monospace;
    font-size: .6rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--ink-3);
    margin-bottom: .25rem;
}

.rec-info-item .value {
    font-size: 1rem;
    color: var(--ink);
    font-weight: 500;
}

.rec-info-item .value.highlight {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--red);
}

/* ══ FORMS ══ */
.rec-actions-grid { display: grid; gap: .75rem; }

.rec-action-form {
    display: flex;
    flex-direction: column;
    gap: .5rem;
}

.rec-action-form input,
.rec-action-form select,
.rec-action-form textarea {
    font-family: 'DM Sans', sans-serif;
    font-size: .875rem;
    padding: .5rem .75rem;
    border: 1px solid var(--border);
    border-radius: var(--r);
    background: var(--white);
    color: var(--ink-2);
    outline: none;
    transition: border-color .15s, box-shadow .15s;
}

.rec-action-form input:focus,
.rec-action-form select:focus,
.rec-action-form textarea:focus {
    border-color: var(--indigo);
    box-shadow: 0 0 0 3px rgba(61,78,172,.08);
    background: var(--white);
}

.rec-action-form textarea {
    min-height: 80px;
    resize: vertical;
}

/* ══ TIMELINE ══ */
.rec-timeline {
    display: flex;
    flex-direction: column;
    gap: .75rem;
    max-height: 400px;
    overflow-y: auto;
    padding-right: .5rem;
}

.rec-timeline-item {
    display: flex;
    gap: .75rem;
    padding: .5rem 0;
    border-bottom: 1px dashed var(--border);
}

.rec-timeline-item:last-child { border-bottom: none; }

.rec-timeline-icon {
    width: 2rem;
    height: 2rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1rem;
}

.rec-timeline-icon.payment { background: var(--green-lt); color: var(--green); }
.rec-timeline-icon.call { background: var(--indigo-lt); color: var(--indigo); }
.rec-timeline-icon.note { background: var(--amber-lt); color: var(--amber); }
.rec-timeline-icon.promise { background: var(--purple-lt); color: var(--purple); }

.rec-timeline-content { flex: 1; }

.rec-timeline-meta {
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    color: var(--ink-4);
    margin-bottom: .25rem;
}

.rec-timeline-desc {
    font-size: .875rem;
    color: var(--ink-2);
    line-height: 1.4;
}

.rec-timeline-amount {
    font-family: 'Playfair Display', serif;
    font-weight: 700;
    color: var(--green);
    margin-left: .5rem;
}

/* ══ STATUS TAG ══ */
.status-tag {
    font-family: 'DM Mono', monospace;
    font-size: .575rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    padding: .2rem .55rem;
    border-radius: 100px;
    border: 1px solid;
    display: inline-flex;
    align-items: center;
    gap: .35rem;
}

.st-pending   { color: var(--amber);  background: var(--amber-lt);  border-color: var(--amber-md); }
.st-promised  { color: var(--indigo); background: var(--indigo-lt); border-color: var(--indigo-md); }
.st-partial   { color: var(--purple); background: var(--purple-lt); border-color: var(--purple-md); }
.st-paid      { color: var(--green);  background: var(--green-lt);  border-color: var(--green-md); }
.st-cancelled { color: var(--red);    background: var(--red-lt);    border-color: var(--red-md); }

/* ══ ACTION LINKS ══ */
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

.action-link:first-child { margin-left: 0; }
.al-view    { color: var(--indigo); }
.al-view:hover { background: var(--indigo-lt); }
.al-pay    { color: var(--green); }
.al-pay:hover { background: var(--green-lt); }
.al-cancel { color: var(--red); }
.al-cancel:hover { background: var(--red-lt); }

/* ══ ANIMATIONS ══ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
}

.db-header     { animation: fadeUp .4s ease both; }
.rec-card      { animation: fadeUp .4s .05s ease both; }
.rec-timeline  { animation: fadeUp .4s .1s ease both; }

/* ══ RESPONSIVE ══ */
@media (max-width: 900px) {
    .rec-detail { grid-template-columns: 1fr; }
    .rec-info-grid { grid-template-columns: 1fr; }
}

@media (max-width: 600px) {
    .db { padding: 1.25rem 1rem 3rem; }
    .db-title { font-size: 2rem; }
    .db-header { grid-template-columns: 1fr; }
    .db-header-right { justify-content: flex-start; }
}
</style>
@endpush

@section('content')
<div class="db">

    {{-- HEADER --}}
    <header class="db-header">
        <div class="db-header-left">
            <span class="db-overline">// Comptabilité — Fiche créance</span>
            <h1 class="db-title">Créance <em>#{{ $receivable->id }}</em></h1>
            <p style="color:var(--ink-3); margin:.25rem 0 0; font-size:.875rem;">
                Client : <strong>{{ $receivable->client?->name ?? '—' }}</strong>
                @if($receivable->magasin?->name) • Magasin : {{ $receivable->magasin->name }}@endif
            </p>
        </div>
        <div class="db-header-right">
            <a href="{{ route('recouvrement.index') }}" class="ac-btn" style="background:var(--bg); border:1px solid var(--border);">
                ← Retour
            </a>
            @if(($receivable->remaining_amount ?? 0) > 0 && $receivable->status !== 'cancelled')
            <button class="ac-btn ac-btn-primary" onclick="document.getElementById('pay-form')?.scrollIntoView({behavior:'smooth'})">
                💰 Payer
            </button>
            @endif
        </div>
    </header>

    <div class="rec-detail">

        {{-- COLONNE GAUCHE : Infos + Paiement --}}
        <div style="display:flex; flex-direction:column; gap:1rem;">

            {{-- INFO PRINCIPALES --}}
            <div class="rec-card">
                <div class="rec-card-hd">
                    <span class="rec-card-ttl">📋 Détails</span>
                    <span class="status-tag st-{{ $receivable->status }}">
                        @switch($receivable->status)
                            @case('pending') ⏳ En attente @break
                            @case('promised') 🤝 Promesse @break
                            @case('partial') 💰 Partiel @break
                            @case('paid') ✅ Payé @break
                            @case('cancelled') ❌ Annulé @break
                            @default {{ ucfirst($receivable->status) }}
                        @endswitch
                    </span>
                </div>
                <div class="rec-info-grid">
                    <div class="rec-info-item">
                        <label>Montant original</label>
                        <div class="value">{{ number_format($receivable->original_amount ?? 0, 0, ',', ' ') }} FCFA</div>
                    </div>
                    <div class="rec-info-item">
                        <label>Déjà payé</label>
                        <div class="value" style="color:var(--green);">{{ number_format($receivable->paid_amount ?? 0, 0, ',', ' ') }} FCFA</div>
                    </div>
                    <div class="rec-info-item">
                        <label style="color:var(--red);">💸 Reste à payer</label>
                        <div class="value highlight">{{ number_format($receivable->remaining_amount ?? 0, 0, ',', ' ') }}</div>
                    </div>
                    <div class="rec-info-item">
                        <label>Date d'échéance</label>
                        <div class="value" style="{{ $receivable->due_date && $receivable->due_date->isPast() && $receivable->status !== 'paid' ? 'color:var(--red); font-weight:600;' : '' }}">
                            {{ $receivable->due_date?->format('d/m/Y') ?? '—' }}
                        </div>
                    </div>
                </div>
                @if($receivable->notes)
                <div style="margin-top:1rem; padding-top:1rem; border-top:1px solid var(--border);">
                    <label style="font-family:'DM Mono',monospace; font-size:.6rem; letter-spacing:.1em; text-transform:uppercase; color:var(--ink-3);">📝 Notes</label>
                    <p style="margin:.25rem 0 0; color:var(--ink-2); white-space:pre-wrap;">{{ $receivable->notes }}</p>
                </div>
                @endif
            </div>

            {{-- FORMULAIRE PAIEMENT --}}
            @if(($receivable->remaining_amount ?? 0) > 0 && $receivable->status !== 'cancelled')
            <div class="rec-card" id="pay-form">
                <div class="rec-card-hd">
                    <span class="rec-card-ttl">💰 Enregistrer un paiement</span>
                </div>
                <form method="POST" action="{{ route('recouvrement.pay', $receivable) }}" class="rec-action-form">
                    @csrf
                    <div>
                        <label style="font-family:'DM Mono',monospace; font-size:.7rem; color:var(--ink-3);">Montant</label>
                        <input type="number" name="amount" step="0.01" min="1" max="{{ $receivable->remaining_amount }}" 
                               value="{{ old('amount') }}" required 
                               style="width:100%; font-weight:600;"
                               placeholder="Ex: {{ min(5000, $receivable->remaining_amount ?? 0) }}">
                        <div style="font-size:.7rem; color:var(--ink-4); margin-top:.25rem;">
                            Max : {{ number_format($receivable->remaining_amount ?? 0, 0, ',', ' ') }} FCFA
                        </div>
                    </div>
                    <div>
                        <label style="font-family:'DM Mono',monospace; font-size:.7rem; color:var(--ink-3);">Description</label>
                        <input type="text" name="description" value="{{ old('description') }}" 
                               placeholder="Espèces, Mobile Money..." 
                               style="width:100%;">
                    </div>
                    <button type="submit" class="ac-btn ac-btn-primary" style="align-self:flex-start;">
                        ✅ Valider
                    </button>
                </form>
            </div>
            @endif

            {{-- FORMULAIRE ASSIGNATION (Admin/Comptable) --}}
            @if((auth()->user()->isAdmin() || auth()->user()->isAccountant()) && isset($users) && $users->count() > 0)
            <div class="rec-card" id="assign-form">
                <div class="rec-card-hd">
                    <span class="rec-card-ttl">👥 Assigner</span>
                </div>
                <form method="POST" action="{{ route('recouvrement.assign', $receivable) }}" class="rec-action-form">
                    @csrf
                    <div>
                        <label style="font-family:'DM Mono',monospace; font-size:.7rem; color:var(--ink-3);">Responsable</label>
                        <select name="assigned_to" required style="width:100%;">
                            <option value="">— Choisir —</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}" {{ $receivable->assigned_to == $u->id ? 'selected' : '' }}>
                                    {{ $u->name }} ({{ $u->role }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="ac-btn" style="background:var(--indigo-lt); color:var(--indigo); align-self:flex-start;">
                        🔄 Assigner
                    </button>
                </form>
            </div>
            @endif

        </div>

        {{-- COLONNE DROITE : Historique + Actions --}}
        <div style="display:flex; flex-direction:column; gap:1rem;">

            {{-- HISTORIQUE DES ACTIONS --}}
            <div class="rec-card">
                <div class="rec-card-hd">
                    <span class="rec-card-ttl">📜 Historique</span>
                </div>
                <div class="rec-timeline">
                    @forelse($receivable->actions ?? [] as $action)
                    <div class="rec-timeline-item">
                        <div class="rec-timeline-icon {{ $action->type ?? 'note' }}">
                            @switch($action->type ?? 'note')
                                @case('payment') 💰 @break
                                @case('call') 📞 @break
                                @case('sms') 💬 @break
                                @case('email') 📧 @break
                                @case('visit') 🚶 @break
                                @case('promise') 🤝 @break
                                @default 📝
                            @endswitch
                        </div>
                        <div class="rec-timeline-content">
                            <div class="rec-timeline-meta">
                                {{ $action->created_at?->format('d/m/Y H:i') ?? '—' }} • {{ $action->user?->name ?? 'Système' }}
                                @if(($action->amount ?? 0) > 0)
                                <span class="rec-timeline-amount">+{{ number_format($action->amount, 0, ',', ' ') }} FCFA</span>
                                @endif
                            </div>
                            <div class="rec-timeline-desc">
                                <strong>
                                    @switch($action->type ?? 'note')
                                        @case('payment') Paiement @break
                                        @case('call') Appel @break
                                        @case('sms') SMS @break
                                        @case('email') Email @break
                                        @case('visit') Visite @break
                                        @case('promise') Promesse @break
                                        @default Note
                                    @endswitch
                                </strong> : {{ $action->description ?? 'Aucune description' }}
                            </div>
                        </div>
                    </div>
                    @empty
                    <div style="text-align:center; color:var(--ink-4); padding:1rem; font-family:'DM Mono',monospace; font-size:.65rem;">
                        Aucune action enregistrée
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- ACTIONS RAPIDES --}}
            <div class="rec-card">
                <div class="rec-card-hd">
                    <span class="rec-card-ttl">⚡ Actions</span>
                </div>
                <div class="rec-actions-grid">
                    <form method="POST" action="{{ route('recouvrement.action', $receivable) }}" class="rec-action-form">
                        @csrf
                        <input type="hidden" name="type" value="call">
                        <textarea name="description" placeholder="📞 Noter un appel..." style="width:100%;"></textarea>
                        <button type="submit" class="ac-btn" style="background:var(--indigo-lt); color:var(--indigo); align-self:flex-start;">
                            Enregistrer
                        </button>
                    </form>
                    
                    <form method="POST" action="{{ route('recouvrement.action', $receivable) }}" class="rec-action-form">
                        @csrf
                        <input type="hidden" name="type" value="promise">
                        <textarea name="description" placeholder="🤝 Noter une promesse..." style="width:100%;"></textarea>
                        <button type="submit" class="ac-btn" style="background:var(--amber-lt); color:var(--amber); align-self:flex-start;">
                            Promesse
                        </button>
                    </form>

                    @if(auth()->user()->isAdmin() && $receivable->status !== 'paid' && $receivable->status !== 'cancelled')
                    <form method="POST" action="{{ route('recouvrement.cancel', $receivable) }}" class="rec-action-form" 
                          onsubmit="return confirm('⚠️ Annuler cette créance ?')">
                        @csrf
                        <textarea name="reason" required placeholder="❌ Motif..." style="width:100%;"></textarea>
                        <button type="submit" class="ac-btn" style="background:var(--red-lt); color:var(--red); align-self:flex-start;">
                            Annuler
                        </button>
                    </form>
                    @endif
                </div>
            </div>

            {{-- INFO CLIENT RAPIDE --}}
            <div class="rec-card">
                <div class="rec-card-hd">
                    <span class="rec-card-ttl">👤 Client</span>
                </div>
                <div style="display:flex; flex-direction:column; gap:.5rem;">
                    <div><strong>{{ $receivable->client?->name ?? '—' }}</strong></div>
                    @if($receivable->client?->phone)
                    <div style="color:var(--ink-3);">📱 {{ $receivable->client->phone }}</div>
                    @endif
                    @if($receivable->client?->email)
                    <div style="color:var(--ink-3);">📧 {{ $receivable->client->email }}</div>
                    @endif
                    @if($receivable->client?->address)
                    <div style="color:var(--ink-3); margin-top:.5rem;">📍 {{ $receivable->client->address }}</div>
                    @endif
                    @if($receivable->client?->id)
                    <a href="{{ route('clients.show', $receivable->client) }}" class="ac-btn" 
                       style="background:var(--bg); border:1px solid var(--border); align-self:flex-start; margin-top:.5rem; font-size:.75rem;">
                        👁️ Voir le profil
                    </a>
                    @endif
                </div>
            </div>

        </div>
    </div>

</div>

{{-- Toast de confirmation --}}
@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toast = document.createElement('div');
    toast.style.cssText = 'position:fixed;bottom:2rem;right:2rem;background:var(--green);color:#fff;padding:1rem 1.5rem;border-radius:16px;box-shadow:var(--shadow-lg);z-index:9999;font-family:var(--font-sans);animation:fadeUp .3s ease;';
    toast.innerHTML = '✅ {{ session('success') }}';
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 4000);
});
</script>
@endif
@endsection