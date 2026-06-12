{{-- resources/views/sales/ticket.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ticket {{ $sale->reference }}</title>
    <style>
/* ── Fonts ── */
@import url('https://fonts.googleapis.com/css2?family=DM+Mono:wght@300;400;500&family=Playfair+Display:wght@700;800&display=swap');

/* ── Reset ── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

/* ── Layout ── */
html, body {
    background: #f0f0ec;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 2rem 1rem 4rem;
}

/* ── Ticket ── */
.ticket {
    background: #fff;
    width: 100%;
    max-width: 380px;
    font-family: 'DM Mono', 'Courier New', monospace;
    font-size: 11.5px;
    line-height: 1.55;
    color: #141412;
    border-top: none;
    border-bottom: none;
    position: relative;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

/* Dentelure thermique haut */
.ticket::before {
    content: '';
    display: block;
    height: 12px;
    background:
        radial-gradient(circle at 6px 100%, #f0f0ec 6px, transparent 6px),
        linear-gradient(#f0f0ec 0%, #f0f0ec 100%);
    background-size: 12px 12px, 100% 100%;
    background-position: 0 100%, 0 0;
    background-repeat: repeat-x, no-repeat;
}

/* Dentelure thermique bas */
.ticket::after {
    content: '';
    display: block;
    height: 12px;
    background:
        radial-gradient(circle at 6px 0, #f0f0ec 6px, transparent 6px),
        linear-gradient(#f0f0ec 0%, #f0f0ec 100%);
    background-size: 12px 12px, 100% 100%;
    background-position: 0 0, 0 0;
    background-repeat: repeat-x, no-repeat;
}

.ticket-inner {
    padding: .75rem 1.375rem 1rem;
}

/* ── Header ── */
.tk-header {
    text-align: center;
    padding-bottom: .875rem;
    margin-bottom: .875rem;
    border-bottom: 1px dashed #ccccc4;
}

.tk-shop-name {
    font-family: 'Playfair Display', serif;
    font-size: 1.25rem;
    font-weight: 800;
    letter-spacing: -.02em;
    color: #141412;
    line-height: 1;
    margin-bottom: .25rem;
}

.tk-shop-address,
.tk-shop-phone {
    font-size: 10px;
    color: #9a9a90;
    letter-spacing: .04em;
}

/* ── Meta ── */
.tk-meta {
    margin-bottom: .875rem;
    padding-bottom: .875rem;
    border-bottom: 1px dashed #ccccc4;
}

.tk-meta-row {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    font-size: 10.5px;
    line-height: 1.6;
}

.tk-meta-lbl { color: #9a9a90; letter-spacing: .08em; }
.tk-meta-val { font-weight: 500; color: #141412; text-align: right; }

.tk-ref {
    font-size: 11px;
    font-weight: 500;
    letter-spacing: .1em;
    color: #0f766e;
}

/* ── Lignes articles ── */
.tk-items {
    margin-bottom: .875rem;
    padding-bottom: .875rem;
    border-bottom: 1px dashed #ccccc4;
}

.tk-item {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    gap: .5rem;
    margin-bottom: .3rem;
}

.tk-item:last-child { margin-bottom: 0; }

.tk-item-name {
    flex: 1;
    color: #141412;
    font-weight: 500;
    font-size: 11px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 55%;
}

.tk-item-detail {
    color: #9a9a90;
    font-size: 10px;
    white-space: nowrap;
    flex-shrink: 0;
}

.tk-item-sub {
    font-weight: 500;
    color: #141412;
    white-space: nowrap;
    flex-shrink: 0;
    font-size: 11px;
}

/* ── Totaux ── */
.tk-totals {
    margin-bottom: .875rem;
}

.tk-total-row {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    font-size: 10.5px;
    line-height: 1.7;
}

.tk-total-lbl { color: #9a9a90; letter-spacing: .08em; }
.tk-total-val { font-weight: 500; color: #4a4a44; }

.tk-total-row.is-discount .tk-total-val { 
    color: #b05c00; /* Couleur Ambre pour la remise */
    font-weight: 600;
}

.tk-grand-sep {
    border: none;
    border-top: 2px solid #141412;
    margin: .4rem 0;
}

.tk-grand-row {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    margin-top: .25rem;
}

.tk-grand-lbl {
    font-size: 11px;
    font-weight: 500;
    letter-spacing: .1em;
    color: #141412;
}

.tk-grand-val {
    font-family: 'Playfair Display', serif;
    font-size: 1.25rem;
    font-weight: 800;
    color: #141412;
    letter-spacing: -.02em;
    line-height: 1;
}

.tk-grand-curr {
    font-family: 'DM Mono', monospace;
    font-size: 9px;
    color: #9a9a90;
    margin-left: .2rem;
    font-weight: 400;
}

/* ✅ NOUVEAU : Bloc Détails Paiement */
.tk-payment-details {
    margin-top: 0.75rem;
    padding-top: 0.75rem;
    border-top: 1px dashed #ccccc4;
    background: #f9fafb;
    padding: 0.5rem;
    border-radius: 4px;
}
.tk-pay-row {
    display: flex;
    justify-content: space-between;
    font-size: 10px;
    line-height: 1.6;
    color: #4a4a44;
}
.tk-pay-row.highlight {
    font-weight: 700;
    color: #1a7a4a; /* Vert */
    font-size: 10.5px;
    margin-top: 0.25rem;
}

.tk-payment-simple {
    font-size: 10px;
    color: #9a9a90;
    margin-top: .5rem;
    letter-spacing: .06em;
    text-align: right;
}

/* ── Footer ── */
.tk-footer {
    border-top: 1px dashed #ccccc4;
    padding-top: .875rem;
    text-align: center;
}

.tk-thanks {
    font-size: 11.5px;
    font-weight: 500;
    color: #141412;
    letter-spacing: .04em;
    margin-bottom: .2rem;
}

.tk-see-you {
    font-size: 10px;
    color: #9a9a90;
    letter-spacing: .06em;
}

.tk-barcode {
    margin-top: .875rem;
    font-size: 9px;
    color: #c8c8c0;
    letter-spacing: .14em;
    word-break: break-all;
}

/* ── Boutons no-print ── */
.no-print-bar {
    display: flex;
    gap: .625rem;
    flex-wrap: wrap;
    justify-content: center;
    margin-top: 1.5rem;
    width: 100%;
    max-width: 380px;
}

.np-btn {
    font-family: 'DM Mono', monospace;
    font-size: .65rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    padding: .5rem 1rem;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex; align-items: center; gap: .375rem;
    transition: transform .12s, opacity .12s;
    white-space: nowrap;
}

.np-btn svg { width: .75rem; height: .75rem; }
.np-btn:hover { transform: translateY(-1px); opacity: .85; }

.np-print   { background: #141412; color: #fff; }
.np-new     { background: #1a7a4a; color: #fff; }
.np-history { background: #f0f0ec; color: #4a4a44; border: 1px solid #e4e4de; }

/* ── Print ── */
@media print {
    html, body { background: #fff; padding: 0; display: block; }
    .ticket { max-width: 100%; box-shadow: none; }
    .ticket::before, .ticket::after { display: none; }
    .no-print-bar { display: none !important; }
    .tk-payment-details { background: none; }
}
    </style>
</head>
<body>

    <div class="ticket">
        <div class="ticket-inner">

            {{-- ── En-tête magasin ── --}}
            <div class="tk-header">
                <div class="tk-shop-name">{{ $sale->magasin->name ?? 'Magasin' }}</div>
                @if($sale->magasin?->address)
                    <div class="tk-shop-address">{{ $sale->magasin->address }}</div>
                @endif
                @if($sale->magasin?->phone)
                    <div class="tk-shop-phone">Tél : {{ $sale->magasin->phone }}</div>
                @endif
            </div>

            {{-- ── Méta vente ── --}}
            <div class="tk-meta">
                <div class="tk-meta-row">
                    <span class="tk-meta-lbl">Ticket N°</span>
                    <span class="tk-meta-val tk-ref">{{ $sale->reference }}</span>
                </div>
                <div class="tk-meta-row">
                    <span class="tk-meta-lbl">Date</span>
                    <span class="tk-meta-val">{{ $sale->sale_date->format('d/m/Y H:i') }}</span>
                </div>
                <div class="tk-meta-row">
                    <span class="tk-meta-lbl">Vendeur</span>
                    <span class="tk-meta-val">{{ $sale->user->name }}</span>
                </div>
                @if($sale->client)
                <div class="tk-meta-row">
                    <span class="tk-meta-lbl">Client</span>
                    <span class="tk-meta-val">{{ $sale->client->name }}</span>
                </div>
                @endif
            </div>

            {{-- ── Articles ── --}}
            <div class="tk-items">
                @foreach($sale->lines as $line)
                <div class="tk-item">
                    <span class="tk-item-name">{{ $line->product->name }}</span>
                    {{-- ✅ CORRECTION : Utilisation de unit_price au lieu de price --}}
                    <span class="tk-item-detail">{{ $line->quantity }}×{{ number_format($line->unit_price, 0, ',', ' ') }}</span>
                    <span class="tk-item-sub">{{ number_format($line->subtotal, 0, ',', ' ') }}</span>
                </div>
                @endforeach
            </div>

            {{-- ── Totaux ── --}}
            <div class="tk-totals">
                <div class="tk-total-row">
                    <span class="tk-total-lbl">Sous-total</span>
                    <span class="tk-total-val">{{ number_format($sale->subtotal, 0, ',', ' ') }} FCFA</span>
                </div>
                
                {{-- AFFICHAGE DE LA REMISE SI EXISTANTE --}}
                @if($sale->discount > 0)
                <div class="tk-total-row is-discount">
                    <span class="tk-total-lbl">Remise 
                        @if($sale->discount_type === 'percent') ({{ number_format(($sale->discount / $sale->subtotal) * 100, 1) }}%) @endif
                    </span>
                    <span class="tk-total-val">− {{ number_format($sale->discount, 0, ',', ' ') }} FCFA</span>
                </div>
                @endif

                <hr class="tk-grand-sep">

                <div class="tk-grand-row">
                    <span class="tk-grand-lbl">TOTAL</span>
                    <span>
                        <span class="tk-grand-val">{{ number_format($sale->total, 0, ',', ' ') }}</span>
                        <span class="tk-grand-curr">FCFA</span>
                    </span>
                </div>

                {{-- ✅ NOUVEAU : BLOC DÉTAILS PAIEMENT COMPLET --}}
                @if($sale->status == 'completed')
                    <div class="tk-payment-details">
                        <div class="tk-pay-row">
                            <span>Paiement</span>
                            <span style="text-transform: capitalize;">{{ str_replace('_', ' ', $sale->payment_method ?? 'Espèces') }}</span>
                        </div>
                        
                        @if(isset($sale->paid_amount) && $sale->paid_amount > 0)
                        <div class="tk-pay-row">
                            <span>Reçu</span>
                            <span>{{ number_format($sale->paid_amount, 0, ',', ' ') }} FCFA</span>
                        </div>
                        
                        @if($sale->paid_amount > $sale->total)
                            <div class="tk-pay-row highlight">
                                <span>Rendu</span>
                                <span>{{ number_format($sale->paid_amount - $sale->total, 0, ',', ' ') }} FCFA</span>
                            </div>
                        @elseif($sale->paid_amount == $sale->total)
                            <div class="tk-pay-row" style="color: #1a7a4a; font-weight:600;">
                                <span>Compte exact</span>
                                <span>✅</span>
                            </div>
                        @endif
                        @endif
                    </div>
                @else
                    <div class="tk-payment-simple">
                        ⏳ En attente de paiement
                    </div>
                @endif

            </div>

            {{-- ── Footer ── --}}
            <div class="tk-footer">
                <div class="tk-thanks">Merci de votre achat !</div>
                <div class="tk-see-you">À bientôt chez {{ $sale->magasin->name ?? 'nous' }}</div>
                <div class="tk-barcode">{{ $sale->reference }}</div>
            </div>

        </div>{{-- /ticket-inner --}}
    </div>{{-- /ticket --}}

    {{-- ── Boutons no-print ── --}}
    <div class="no-print-bar">
        <button onclick="window.print()" class="np-btn np-print">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            Imprimer
        </button>
        <a href="{{ route('sales.create') }}" class="np-btn np-new">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Nouvelle vente
        </a>
        <a href="{{ route('sales.index') }}" class="np-btn np-history">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            Historique
        </a>
    </div>

</body>
</html>