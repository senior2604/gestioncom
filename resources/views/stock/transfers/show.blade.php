{{-- resources/views/stock/transfers/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Transfert #' . $transfer->reference)

@push('styles')
<style>
:root {
    --white: #ffffff; --bg: #f7f7f5; --bg-subtle: #f0f0ec;
    --border: #e4e4de; --ink: #141412; --ink-2: #4a4a44; --ink-3: #9a9a90; --ink-4: #c8c8c0;
    --indigo: #3d4eac; --indigo-lt: #eef0fb; --indigo-md: #c5caee;
    --green: #1a7a4a; --green-lt: #eaf5ef; --green-md: #a8d9bc;
    --red: #c0392b; --red-lt: #fdf0ee; --red-md: #f0b8b2;
    --amber: #b05c00; --amber-lt: #fdf4e7; --amber-md: #f2c98a;
    --slate: #5b6672; --slate-lt: #f0f2f4;
    --r: 10px; --r-lg: 16px;
}
body { background: var(--bg); color: var(--ink); font-family: 'DM Sans', sans-serif; }

.ac-btn { font-family: 'DM Sans'; font-size: .8rem; font-weight: 600; padding: .5rem 1.125rem; border-radius: var(--r); border: none; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: .375rem; transition: all .15s; }
.ac-btn svg { width: .875rem; height: .875rem; }
.ac-btn:hover { transform: translateY(-1px); box-shadow: 0 4px 16px rgba(0,0,0,.1); }
.ac-btn-ghost { background: transparent; color: #4a4a44; border: 1px solid var(--border); }
.ac-btn-pdf { background: var(--indigo-lt); color: var(--indigo); border: 1px solid var(--indigo-md); }

.wf-card { background: var(--white); border: 1px solid var(--border); border-radius: var(--r-lg); box-shadow: 0 1px 3px rgba(0,0,0,.06); overflow: hidden; margin-bottom: 1.5rem; position: relative; }
.wf-card::before { content: ''; position: absolute; left: 0; top: 0; width: 4px; height: 100%; }
.wf-pending::before   { background: var(--amber); }
.wf-approved::before  { background: var(--indigo); }
.wf-shipped::before   { background: var(--slate); }
.wf-completed::before { background: var(--green); }

.wf-card-inner { display: flex; align-items: center; gap: 1rem; padding: 1.25rem 1.5rem; }
.wf-card-inner--stacked { flex-direction: column; align-items: stretch; }
.wf-header-row { display: flex; align-items: center; gap: 1rem; }

.wf-icon-wrap { width: 2.5rem; height: 2.5rem; border-radius: var(--r); display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid; }
.wf-icon-wrap svg { width: 1.25rem; height: 1.25rem; }
.wf-icon-amber  { background: var(--amber-lt);  color: var(--amber);  border-color: var(--amber-md); }
.wf-icon-indigo { background: var(--indigo-lt); color: var(--indigo); border-color: var(--indigo-md); }
.wf-icon-slate  { background: var(--slate-lt);  color: var(--slate);  border-color: #d4dae0; }
.wf-icon-green  { background: var(--green-lt);  color: var(--green);  border-color: var(--green-md); }

.wf-content { flex: 1; min-width: 0; }
.wf-label { font-size: 0.9rem; font-weight: 700; color: var(--ink); margin-bottom: 0.25rem; }
.wf-hint  { font-family: 'DM Mono', monospace; font-size: 0.65rem; color: var(--ink-4); line-height: 1.4; }

.wf-blocked { font-family: 'DM Mono', monospace; font-size: 0.65rem; color: var(--red); background: var(--red-lt); border: 1px solid var(--red-md); border-radius: var(--r); padding: 0.4rem 0.8rem; display: flex; align-items: center; gap: 0.4rem; }
.wf-actions { flex-shrink: 0; }

.wf-btn { font-family: 'DM Sans', sans-serif; font-size: 0.85rem; font-weight: 600; padding: 0.6rem 1.25rem; border-radius: var(--r); border: none; cursor: pointer; transition: all 0.15s; text-decoration: none; display: inline-flex; align-items: center; gap: 0.4rem; }
.wf-btn svg { width: 1rem; height: 1rem; }
.wf-btn:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,.12); }
.wf-btn-approve { background: var(--ink);    color: #fff; }
.wf-btn-ship    { background: var(--indigo); color: #fff; }
.wf-btn-receive { background: var(--green);  color: #fff; }

.wf-lines { display: flex; flex-direction: column; gap: 0.6rem; margin: 1.5rem 0; }
.wf-line { display: grid; grid-template-columns: 1fr auto auto; gap: 1rem; align-items: center; background: var(--bg); border: 1px solid var(--border); border-radius: var(--r); padding: 0.75rem 1rem; }
.wf-line-info { display: flex; flex-direction: column; gap: 0.15rem; min-width: 0; }
.wf-line-name { font-size: 0.9rem; font-weight: 600; color: var(--ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.wf-line-ref  { font-family: 'DM Mono', monospace; font-size: 0.65rem; color: var(--ink-4); }
.wf-line-qty  { display: flex; flex-direction: column; align-items: center; gap: 0.2rem; flex-shrink: 0; }
.wf-line-qty-label { font-family: 'DM Mono', monospace; font-size: 0.6rem; color: var(--ink-4); text-transform: uppercase; }
.wf-line-qty-val   { font-family: 'DM Mono', monospace; font-size: 0.85rem; font-weight: 600; color: var(--ink-3); }
.wf-line-input { display: flex; flex-direction: column; align-items: center; gap: 0.3rem; flex-shrink: 0; }
.wf-line-input-label { font-family: 'DM Mono', monospace; font-size: 0.6rem; color: var(--ink-4); text-transform: uppercase; }
.wf-qty-input { font-family: 'DM Mono', monospace; font-size: 0.9rem; font-weight: 600; color: var(--ink); background: var(--white); border: 1.5px solid var(--border); border-radius: 6px; padding: 0.35rem 0.5rem; outline: none; text-align: center; width: 5rem; }
.wf-qty-input:focus { border-color: var(--green); box-shadow: 0 0 0 3px rgba(26,122,74,.1); }
.wf-receive-footer { display: flex; justify-content: flex-end; padding-top: 0.5rem; border-top: 1px solid var(--border); }
</style>
@endpush

@section('content')
<div class="db" style="max-width:1200px; margin:0 auto; padding:2rem;">

    {{-- HEADER --}}
    <header style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem; padding-bottom:1.5rem; border-bottom:2px solid var(--ink); flex-wrap:wrap; gap:1rem;">
        <div>
            <span style="font-family:'DM Mono',monospace; font-size:.7rem; color:var(--ink-3); text-transform:uppercase;">// Stock — Transfert</span>
            <h1 style="font-family:'Playfair Display',serif; font-size:2rem; font-weight:800; color:var(--ink); margin:0.25rem 0 0.5rem 0;">
                Détail du <em style="color:var(--indigo);">{{ $transfer->reference }}</em>
            </h1>
            <div style="display:flex; gap:1rem; font-size:0.85rem; color:var(--ink-3);">
                <span>📅 {{ $transfer->created_at->format('d/m/Y H:i') }}</span>
                <span>👤 {{ $transfer->createdBy?->name ?? 'Inconnu' }}</span>
            </div>
        </div>

        {{-- ✅ BOUTONS HEADER --}}
        <div style="display:flex; gap:0.75rem; flex-wrap:wrap; align-items:center;">
            {{-- Bouton PDF Bon de Transfert --}}
            <a href="{{ route('stock.transfers.pdf', $transfer) }}"
               target="_blank"
               class="ac-btn ac-btn-pdf">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Imprimer le bon
            </a>

            <a href="{{ route('stock.transfers.index') }}" class="ac-btn ac-btn-ghost">← Retour</a>
        </div>
    </header>

    @php $user = auth()->user(); @endphp

    {{-- WORKFLOW : PENDING --}}
    @if($transfer->status === 'pending' && ($user->isAdmin() || $user->isStockManager()))
    <div class="wf-card wf-pending">
        <div class="wf-card-inner">
            <div class="wf-icon-wrap wf-icon-amber">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="wf-content">
                <div class="wf-label">En attente d'approbation</div>
                <div class="wf-hint">Vérifiez les articles avant d'approuver.</div>
            </div>
            <div class="wf-actions">
                @if(isset($transfer->is_exception) && $transfer->is_exception && !$user->isAdmin())
                    <span class="wf-blocked">⚠️ Exception — Admin requis</span>
                @else
                    <form action="{{ route('stock.transfers.approve', $transfer) }}" method="POST" onsubmit="return confirm('Approuver ce transfert ?')">
                        @csrf @method('PUT')
                        <button type="submit" class="wf-btn wf-btn-approve">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Approuver
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
    @endif

    {{-- WORKFLOW : APPROVED --}}
    @if($transfer->status === 'approved' && ($user->isAdmin() || $user->isStockManager()))
    <div class="wf-card wf-approved">
        <div class="wf-card-inner">
            <div class="wf-icon-wrap wf-icon-indigo">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
            </div>
            <div class="wf-content">
                <div class="wf-label">Approuvé — Prêt à expédier</div>
                <div class="wf-hint">Le stock source sera décrémenté à l'expédition.</div>
            </div>
            <div class="wf-actions">
                <form action="{{ route('stock.transfers.ship', $transfer) }}" method="POST" onsubmit="return confirm('Confirmer l\'expédition ?')">
                    @csrf @method('PUT')
                    <button type="submit" class="wf-btn wf-btn-ship">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                        Expédier
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endif

    {{-- WORKFLOW : SHIPPED --}}
    @if($transfer->status === 'shipped' && ($user->canReceiveTransfer() || $user->isAdmin()))
    <div class="wf-card wf-shipped" id="reception">
        <div class="wf-card-inner wf-card-inner--stacked">
            <div class="wf-header-row">
                <div class="wf-icon-wrap wf-icon-slate">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <div class="wf-content">
                    <div class="wf-label">Expédié — Confirmer la réception</div>
                    <div class="wf-hint">Saisissez les quantités reçues.</div>
                </div>
            </div>
            <form action="{{ route('stock.transfers.receive', $transfer) }}" method="POST" id="receiveForm">
                @csrf @method('PUT')
                <div class="wf-lines">
                    @foreach($transfer->lines as $line)
                    <div class="wf-line">
                        <input type="hidden" name="lines[{{ $loop->index }}][id]" value="{{ $line->id }}">
                        <div class="wf-line-info">
                            <span class="wf-line-name">{{ $line->product->name }}</span>
                            <span class="wf-line-ref">{{ $line->product->reference }}</span>
                        </div>
                        <div class="wf-line-qty">
                            <span class="wf-line-qty-label">Expédié</span>
                            <span class="wf-line-qty-val">{{ $line->quantity }}</span>
                        </div>
                        <div class="wf-line-input">
                            <label class="wf-line-input-label">Reçu</label>
                            <input type="number" name="lines[{{ $loop->index }}][received_quantity]" class="wf-qty-input" value="{{ $line->quantity }}" min="0" max="{{ $line->quantity }}" required>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="wf-receive-footer">
                    <button type="submit" class="wf-btn wf-btn-receive" onclick="return confirm('Valider la réception ?')">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Confirmer la réception
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    {{-- WORKFLOW : COMPLETED --}}
    @if(in_array($transfer->status, ['received', 'completed']))
    <div class="wf-card wf-completed">
        <div class="wf-card-inner">
            <div class="wf-icon-wrap wf-icon-green">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div class="wf-content">
                <div class="wf-label" style="color:var(--green);">Transfert reçu avec succès</div>
                <div class="wf-hint">Le stock destination a été mis à jour.</div>
            </div>
            <div class="wf-actions">
                <span class="wf-blocked" style="background:var(--green-lt); color:var(--green); border-color:var(--green-md);">✅ Terminé</span>
            </div>
        </div>
    </div>
    @endif

    {{-- TABLEAU DES PRODUITS --}}
    <div style="margin-top:2rem; background:white; border:1px solid var(--border); border-radius:16px; overflow:hidden; box-shadow:0 1px 3px rgba(0,0,0,0.05);">
        <div style="padding:1rem 1.5rem; border-bottom:1px solid var(--border); background:var(--bg); display:flex; justify-content:space-between; align-items:center;">
            <h3 style="font-size:1rem; font-weight:700; color:var(--ink); margin:0;">Articles concernés</h3>
            <span style="font-family:'DM Mono',monospace; font-size:0.75rem; color:var(--ink-4);">{{ $transfer->lines->count() }} produits</span>
        </div>
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; text-align:left;">
                <thead>
                    <tr style="background:var(--bg-subtle); border-bottom:1px solid var(--border);">
                        <th style="padding:0.75rem 1.5rem; font-family:'DM Mono',monospace; font-size:0.65rem; text-transform:uppercase; color:var(--ink-3); letter-spacing:0.05em;">Produit</th>
                        <th style="padding:0.75rem 1.5rem; font-family:'DM Mono',monospace; font-size:0.65rem; text-transform:uppercase; color:var(--ink-3); text-align:center;">Quantité</th>
                        <th style="padding:0.75rem 1.5rem; font-family:'DM Mono',monospace; font-size:0.65rem; text-transform:uppercase; color:var(--ink-3); text-align:right;">Valeur Est.</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transfer->lines as $line)
                    <tr style="border-bottom:1px solid var(--border);">
                        <td style="padding:1rem 1.5rem;">
                            <div style="font-weight:600; color:var(--ink);">{{ $line->product->name }}</div>
                            <div style="font-family:'DM Mono',monospace; font-size:0.75rem; color:var(--ink-4); margin-top:0.25rem;">{{ $line->product->reference }}</div>
                        </td>
                        <td style="padding:1rem 1.5rem; text-align:center;">
                            <span style="background:var(--indigo-lt); color:var(--indigo); padding:0.25rem 0.75rem; border-radius:20px; font-weight:700; font-size:0.9rem;">{{ $line->quantity }}</span>
                        </td>
                        <td style="padding:1rem 1.5rem; text-align:right; font-family:'Playfair Display',serif; font-weight:700; color:var(--ink);">
                            {{ number_format($line->quantity * ($line->unit_cost ?? $line->product->purchase_price ?? 0), 0, ',', ' ') }}
                            <span style="font-family:'DM Mono',monospace; font-size:0.7rem; color:var(--ink-4); font-weight:400;">FCFA</span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" style="padding:2rem; text-align:center; color:var(--ink-4);">Aucun produit.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="padding:1rem 1.5rem; background:var(--bg); border-top:1px solid var(--border); display:flex; justify-content:flex-end; gap:2rem;">
            <div style="text-align:right;">
                <div style="font-family:'DM Mono',monospace; font-size:0.7rem; color:var(--ink-4); text-transform:uppercase;">Total Articles</div>
                <div style="font-size:1.25rem; font-weight:800; color:var(--ink);">{{ $transfer->lines->sum('quantity') }}</div>
            </div>
            <div style="text-align:right; border-left:1px solid var(--border); padding-left:2rem;">
                <div style="font-family:'DM Mono',monospace; font-size:0.7rem; color:var(--ink-4); text-transform:uppercase;">Valeur Totale</div>
                <div style="font-size:1.5rem; font-weight:800; color:var(--indigo);">
                    {{ number_format($transfer->total_value ?? $transfer->lines->sum(fn($l) => $l->quantity * ($l->unit_cost ?? $l->product->purchase_price ?? 0)), 0, ',', ' ') }}
                    <span style="font-size:0.9rem; color:var(--ink-4); font-weight:400;">FCFA</span>
                </div>
            </div>
        </div>
    </div>

    {{-- INFOS LOGISTIQUE --}}
    <div style="margin-top:2rem; display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">
        <div style="background:white; padding:1.5rem; border:1px solid var(--border); border-radius:16px;">
            <h4 style="font-size:0.9rem; font-weight:700; color:var(--ink-3); text-transform:uppercase; margin-bottom:1rem;">Expéditeur</h4>
            <div style="font-size:1.1rem; font-weight:600; color:var(--ink);">{{ $transfer->fromMagasin->name }}</div>
            <div style="font-family:'DM Mono',monospace; font-size:0.8rem; color:var(--ink-4); margin-top:0.25rem;">{{ ucfirst($transfer->fromMagasin->type) }}</div>
        </div>
        <div style="background:white; padding:1.5rem; border:1px solid var(--border); border-radius:16px;">
            <h4 style="font-size:0.9rem; font-weight:700; color:var(--ink-3); text-transform:uppercase; margin-bottom:1rem;">Destinataire</h4>
            <div style="font-size:1.1rem; font-weight:600; color:var(--ink);">{{ $transfer->toMagasin->name }}</div>
            <div style="font-family:'DM Mono',monospace; font-size:0.8rem; color:var(--ink-4); margin-top:0.25rem;">{{ ucfirst($transfer->toMagasin->type) }}</div>
        </div>
    </div>

</div>
@endsection