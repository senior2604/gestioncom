{{-- resources/views/stock/transfer-requests/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Demande #' . $transferRequest->reference)

@push('styles')
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@300;400;500&display=swap');

:root {
    --white: #ffffff; --bg: #f7f7f5; --bg-subtle: #f0f0ec;
    --border: #e4e4de; --border-dark: #ccccc4;
    --ink: #141412; --ink-2: #4a4a44; --ink-3: #9a9a90; --ink-4: #c8c8c0;
    --indigo: #3d4eac; --indigo-lt: #eef0fb; --indigo-md: #c5caee;
    --green: #1a7a4a; --green-lt: #eaf5ef; --green-md: #a8d9bc;
    --red: #c0392b; --red-lt: #fdf0ee; --red-md: #f0b8b2;
    --amber: #b05c00; --amber-lt: #fdf4e7; --amber-md: #f2c98a;
    --r: 10px; --r-lg: 16px;
    --shadow-sm: 0 1px 3px rgba(0,0,0,.06);
    --shadow-md: 0 4px 16px rgba(0,0,0,.07);
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { background: var(--bg); color: var(--ink); font-family: 'DM Sans', sans-serif; font-size: 14px; line-height: 1.5; }

.db { max-width: 1200px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }

.db-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem; padding-bottom: 1.5rem; border-bottom: 2px solid var(--ink); }
.db-overline { font-family: 'DM Mono'; font-size: .6875rem; letter-spacing: .18em; text-transform: uppercase; color: var(--ink-3); display: block; margin-bottom: .25rem; }
.db-title { font-family: 'Playfair Display'; font-size: 2.5rem; font-weight: 800; color: var(--ink); }
.db-title em { color: var(--indigo); font-style: italic; }

.ac-btn { font-family: 'DM Sans'; font-size: .8rem; font-weight: 600; padding: .5rem 1.125rem; border-radius: var(--r); border: none; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: .375rem; transition: all .15s; }
.ac-btn svg { width: .875rem; height: .875rem; }
.ac-btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-md); }
.ac-btn-primary { background: var(--ink); color: var(--white); }
.ac-btn-ghost { background: transparent; color: var(--ink-3); border: 1px solid var(--border); }
.ac-btn-green { background: var(--green); color: white; }
.ac-btn-red { background: var(--red); color: white; }
.ac-btn-pdf { background: var(--indigo-lt); color: var(--indigo); border: 1px solid var(--indigo-md); }

.grid-layout { display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; }
@media (max-width: 900px) { .grid-layout { grid-template-columns: 1fr; } }

.card { background: var(--white); border: 1px solid var(--border); border-radius: var(--r-lg); padding: 1.5rem; box-shadow: var(--shadow-sm); margin-bottom: 1.5rem; }
.card-title { font-size: 1.1rem; font-weight: 700; margin-bottom: 1rem; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed var(--border); padding-bottom: 0.75rem; }

.info-row { display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid var(--bg-subtle); }
.info-row:last-child { border-bottom: none; }
.info-label { font-family: 'DM Mono'; font-size: 0.75rem; color: var(--ink-3); text-transform: uppercase; letter-spacing: 0.05em; }
.info-value { font-weight: 600; color: var(--ink-2); text-align: right; }

.status-badge { display: inline-block; padding: 0.25rem 0.75rem; border-radius: 100px; font-family: 'DM Mono'; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; }
.status-pending   { background: var(--amber-lt);  color: var(--amber);  border: 1px solid var(--amber-md); }
.status-approved  { background: var(--indigo-lt); color: var(--indigo); border: 1px solid var(--indigo-md); }
.status-converted { background: var(--green-lt);  color: var(--green);  border: 1px solid var(--green-md); }
.status-rejected  { background: var(--red-lt);    color: var(--red);    border: 1px solid var(--red-md); }
.status-cancelled { background: #f0f2f4;           color: #5b6672;       border: 1px solid #d4dae0; }

.table-simple { width: 100%; border-collapse: collapse; margin-top: 1rem; }
.table-simple th { text-align: left; font-family: 'DM Mono'; font-size: 0.65rem; text-transform: uppercase; color: var(--ink-3); padding: 0.75rem 0.5rem; border-bottom: 2px solid var(--border); }
.table-simple td { padding: 0.75rem 0.5rem; border-bottom: 1px solid var(--bg-subtle); vertical-align: middle; font-size: 0.9rem; }
.input-qty-approve { width: 70px; padding: 0.4rem; text-align: center; border: 1px solid var(--border); border-radius: 4px; font-weight: 600; }

.form-group { margin-bottom: 1rem; }
.form-group label { display: block; font-family: 'DM Mono'; font-size: 0.7rem; color: var(--ink-3); margin-bottom: 0.4rem; text-transform: uppercase; }
.form-control { width: 100%; padding: 0.6rem; border: 1px solid var(--border); border-radius: var(--r); font-family: 'DM Sans'; font-size: 0.9rem; }
.alert-box { padding: 1rem; border-radius: var(--r); margin-bottom: 1rem; font-size: 0.9rem; }
.alert-info    { background: var(--indigo-lt); color: var(--indigo); border: 1px solid var(--indigo-md); }
.alert-danger  { background: var(--red-lt);    color: var(--red);    border: 1px solid var(--red-md); }
.alert-warning { background: var(--amber-lt);  color: var(--amber);  border: 1px solid var(--amber-md); }

.modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; }
.modal.active { display: flex; }
.modal-content { background: white; padding: 2rem; border-radius: var(--r-lg); width: 90%; max-width: 600px; max-height: 90vh; overflow-y: auto; }

@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
.card { animation: fadeIn .4s ease both; }
</style>
@endpush

@section('content')
<div class="db">
    <header class="db-header">
        <div>
            <span class="db-overline">// Stock — Détail Demande</span>
            <h1 class="db-title">Demande <em>#{{ $transferRequest->reference }}</em></h1>
        </div>
        <div style="display:flex; gap:0.75rem; flex-wrap:wrap; justify-content:flex-end;">

            {{-- ✅ Bouton Bon de Demande PDF --}}
            <a href="{{ route('stock.transfer-requests.print', $transferRequest) }}"
               target="_blank"
               class="ac-btn ac-btn-pdf">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Imprimer le bon
            </a>

            <a href="{{ route('stock.transfer-requests.index') }}" class="ac-btn ac-btn-ghost">← Retour</a>

            {{-- Bouton Annuler --}}
            @if($transferRequest->status === 'pending_request' && auth()->user()->id === $transferRequest->created_by)
                <form action="{{ route('stock.transfer-requests.cancel', $transferRequest) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment annuler cette demande ?');">
                    @csrf @method('PUT')
                    <button type="submit" class="ac-btn ac-btn-ghost" style="color:var(--red); border-color:var(--red-md);">Annuler</button>
                </form>
            @endif
        </div>
    </header>

    <div class="grid-layout">

        {{-- COLONNE GAUCHE --}}
        <div>
            <div class="card">
                <div class="card-title">Informations</div>
                <div class="info-row">
                    <span class="info-label">Statut</span>
                    <span>
                        @php
                            $badgeClass = match($transferRequest->status) {
                                'pending_request' => 'status-pending',
                                'approved'        => 'status-approved',
                                'converted'       => 'status-converted',
                                'rejected'        => 'status-rejected',
                                'cancelled'       => 'status-cancelled',
                                default           => '',
                            };
                        @endphp
                        <span class="status-badge {{ $badgeClass }}">
                            {{ $transferRequest->status_label ?? ucfirst(str_replace('_', ' ', $transferRequest->status)) }}
                        </span>
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">De (Source)</span>
                    <span class="info-value">
                        @if($transferRequest->fromMagasin)
                            {{ $transferRequest->fromMagasin->name }}
                        @else
                            <span style="color:var(--amber); font-style:italic;">⚠️ Non défini — à choisir par l'admin</span>
                        @endif
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Vers (Destination)</span>
                    <span class="info-value">{{ $transferRequest->toMagasin->name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Créée par</span>
                    <span class="info-value">{{ $transferRequest->createdBy->name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Date</span>
                    <span class="info-value">{{ $transferRequest->created_at->format('d/m/Y H:i') }}</span>
                </div>

                @if($transferRequest->status === 'converted' && $transferRequest->convertedTransfer)
                <div class="info-row" style="background:var(--green-lt); padding:0.5rem; border-radius:var(--r); margin-top:0.5rem;">
                    <span class="info-label" style="color:var(--green);">Transfert lié</span>
                    <a href="{{ route('stock.transfers.show', $transferRequest->convertedTransfer) }}"
                       class="info-value" style="color:var(--green); text-decoration:underline;">
                        Voir le transfert #{{ $transferRequest->convertedTransfer->reference }} →
                    </a>
                </div>
                @endif

                @if($transferRequest->status === 'rejected')
                <div class="alert-box alert-danger" style="margin-top:1rem;">
                    <strong>Motif du refus :</strong><br>
                    {{ $transferRequest->rejection_reason ?? 'Aucun motif fourni.' }}
                </div>
                @endif
            </div>

            <div class="card">
                <div class="card-title">Articles Demandés ({{ $transferRequest->lines->count() }})</div>
                <table class="table-simple">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th style="text-align:center;">Qté Demandée</th>
                            @if(auth()->user()->canApproveTransfer() && $transferRequest->status === 'pending_request')
                                <th style="text-align:center;">Qté à Approuver</th>
                            @endif
                            <th style="text-align:right;">Disponibilité</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transferRequest->lines as $line)
                        <tr>
                            <td>
                                <div style="font-weight:600;">{{ $line->product->name }}</div>
                                <div style="font-size:0.75rem; color:var(--ink-4);">{{ $line->product->reference }}</div>
                            </td>
                            <td style="text-align:center; font-weight:600;">{{ $line->quantity_requested }}</td>

                            @if(auth()->user()->canApproveTransfer() && $transferRequest->status === 'pending_request')
                                <td style="text-align:center;">
                                    <input type="number"
                                           name="lines[{{ $line->id }}][quantity_approved]"
                                           value="{{ $line->quantity_requested }}"
                                           min="0"
                                           max="{{ $line->product->stock_qty }}"
                                           class="input-qty-approve"
                                           data-line-id="{{ $line->id }}">
                                    <div style="font-size:0.65rem; color:var(--ink-4); margin-top:2px;">
                                        Stock dispo : {{ $line->product->stock_qty }}
                                    </div>
                                </td>
                            @endif

                            <td style="text-align:right; font-size:0.8rem;">
                                @if($line->product->stock_qty < $line->quantity_requested)
                                    <span style="color:var(--red); font-weight:600;">⚠️ Insuffisant</span>
                                @else
                                    <span style="color:var(--green);">✓ OK</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- COLONNE DROITE --}}
        <div>
            <div class="card">
                <div class="card-title">Motif de la demande</div>
                <p style="font-size:0.9rem; color:var(--ink-2); line-height:1.6; font-style:italic;">
                    "{{ $transferRequest->justification ?? 'Aucun motif précisé.' }}"
                </p>
            </div>

            @if(auth()->user()->canApproveTransfer() && $transferRequest->status === 'pending_request')
                <div class="card" style="border: 2px solid var(--indigo);">
                    <div class="card-title" style="color:var(--indigo);">Actions de Validation</div>

                    <p style="font-size:0.85rem; color:var(--ink-3); margin-bottom:1rem;">
                        Vous pouvez ajuster les quantités avant d'approuver. Un transfert sera automatiquement créé.
                    </p>

                    <form action="{{ route('stock.transfer-requests.approve', $transferRequest) }}" method="POST" id="approveForm">
                        @csrf @method('PUT')

                        @if(is_null($transferRequest->from_magasin_id))
                            <div class="form-group" style="background:var(--amber-lt); padding:1rem; border-radius:var(--r); border:1px solid var(--amber-md);">
                                <label style="color:var(--amber); font-weight:700;">⚠️ Magasin Source Requis</label>
                                <p style="font-size:0.8rem; margin-bottom:0.5rem; color:var(--ink-2);">
                                    Sélectionnez l'entrepôt ou le magasin qui expédiera les articles.
                                </p>
                                <select name="from_magasin_id" class="form-control" required style="border-color:var(--amber);">
                                    <option value="">-- Sélectionner un magasin source --</option>
                                    @foreach($allMagasins as $mag)
                                        @if($mag->id != $transferRequest->to_magasin_id)
                                            <option value="{{ $mag->id }}">{{ $mag->name }} ({{ $mag->type }})</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div id="linesContainer"></div>

                        <button type="button" onclick="submitApprove()" class="ac-btn ac-btn-green" style="width:100%; justify-content:center; margin-bottom:0.75rem;">
                            ✅ Approuver & Créer le Transfert
                        </button>
                    </form>

                    <hr style="border:0; border-top:1px dashed var(--border); margin:1rem 0;">

                    <form action="{{ route('stock.transfer-requests.reject', $transferRequest) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir refuser cette demande ?');">
                        @csrf @method('PUT')
                        <div class="form-group">
                            <label>Motif du refus (obligatoire)</label>
                            <textarea name="rejection_reason" class="form-control" rows="3" placeholder="Ex: Stock insuffisant, Erreur de saisie..." required></textarea>
                        </div>
                        <button type="submit" class="ac-btn ac-btn-red" style="width:100%; justify-content:center;">
                            ❌ Refuser la demande
                        </button>
                    </form>
                </div>

            @elseif($transferRequest->status === 'pending_request')
                <div class="alert-box alert-info">
                    <strong>En attente d'approbation</strong><br>
                    Votre demande a été envoyée. Un administrateur va l'examiner bientôt.
                </div>

            @elseif($transferRequest->status === 'converted')
                <div class="alert-box" style="background:var(--green-lt); color:var(--green); border:1px solid var(--green-md);">
                    <strong>Demande convertie</strong><br>
                    Le transfert a été créé avec succès.
                </div>
            @endif

            @if(auth()->user()->isCashier() && !auth()->user()->canApproveTransfer())
                <div class="alert-box alert-info">
                    <strong>Mode Lecture Seule</strong><br>
                    Vous pouvez consulter cette demande, mais seule l'équipe stock/admin peut la valider.
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function submitApprove() {
    const inputs = document.querySelectorAll('.input-qty-approve');
    const form = document.getElementById('approveForm');
    document.getElementById('linesContainer').innerHTML = '';

    let hasError = false;
    inputs.forEach(function(input) {
        const lineId = input.getAttribute('data-line-id');
        const val = parseInt(input.value);

        if (isNaN(val) || val < 0) {
            alert('La quantité approuvée doit être un nombre positif.');
            hasError = true;
            return;
        }

        const hiddenId = document.createElement('input');
        hiddenId.type = 'hidden';
        hiddenId.name = 'lines[' + lineId + '][id]';
        hiddenId.value = lineId;
        document.getElementById('linesContainer').appendChild(hiddenId);

        const hiddenQty = document.createElement('input');
        hiddenQty.type = 'hidden';
        hiddenQty.name = 'lines[' + lineId + '][quantity_approved]';
        hiddenQty.value = val;
        document.getElementById('linesContainer').appendChild(hiddenQty);
    });

    if (!hasError) {
        const sourceSelect = document.querySelector('select[name="from_magasin_id"]');
        if (sourceSelect && !sourceSelect.value) {
            alert('⚠️ Veuillez sélectionner un magasin source avant d\'approuver.');
            sourceSelect.focus();
            return;
        }
        if (confirm('Confirmez-vous l\'approbation avec les quantités ajustées ? Un transfert sera créé.')) {
            form.submit();
        }
    }
}
</script>
@endsection