{{-- resources/views/sales/receipt.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket #{{ $sale->reference }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Playfair+Display:wght@700&display=swap');

        :root {
            --ink: #141412;
            --ink-light: #6b7280;
            --bg: #ffffff;
            --green: #1a7a4a;
            --red: #c0392b;
            --amber: #b05c00;
        }

        body {
            background: #f3f4f6;
            font-family: 'DM Mono', monospace;
            margin: 0;
            padding: 2rem;
            display: flex;
            justify-content: center;
            color: var(--ink);
        }

        .ticket-container {
            background: var(--bg);
            width: 100%;
            max-width: 380px;
            padding: 1.5rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            position: relative;
        }

        .ticket-container::after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 10px;
            background: radial-gradient(circle, transparent 5px, #f3f4f6 6px) repeat-x;
            background-size: 20px 20px;
        }

        .header {
            text-align: center;
            border-bottom: 2px dashed #e5e7eb;
            padding-bottom: 1rem;
            margin-bottom: 1rem;
        }

        .shop-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .shop-info {
            font-size: 0.75rem;
            color: var(--ink-light);
            margin-top: 0.25rem;
            line-height: 1.4;
        }

        .meta-info {
            font-size: 0.7rem;
            color: var(--ink-light);
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.8rem;
            margin-bottom: 1rem;
        }

        .items-table th {
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            padding: 0.5rem 0;
            font-weight: 500;
            color: var(--ink-light);
            text-transform: uppercase;
            font-size: 0.65rem;
        }

        .items-table td {
            padding: 0.5rem 0;
            border-bottom: 1px dashed #f3f4f6;
        }

        .item-name { font-weight: 500; display: block; }
        .item-meta { font-size: 0.65rem; color: var(--ink-light); }
        .text-right { text-align: right; }
        .text-center { text-align: center; }

        .totals-section {
            border-top: 2px dashed #e5e7eb;
            padding-top: 1rem;
            margin-top: 1rem;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            font-size: 0.8rem;
            color: var(--ink-light);
        }

        .total-row.final {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--ink);
            font-family: 'Playfair Display', serif;
            margin-top: 0.5rem;
            border-top: 1px solid #e5e7eb;
            padding-top: 0.5rem;
        }

        /* BLOC PAIEMENT DÉTAILLÉ */
        .payment-details {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px dashed #e5e7eb;
            background: #f9fafb;
            padding: 0.75rem;
            border-radius: 6px;
        }
        .payment-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.75rem;
            margin-bottom: 0.25rem;
            color: var(--ink);
        }
        .payment-row.highlight {
            font-weight: 700;
            color: var(--green);
            font-size: 0.85rem;
            margin-top: 0.5rem;
            border-top: 1px dashed #d1d5db;
            padding-top: 0.25rem;
        }

        .footer {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 1px dashed #e5e7eb;
            font-size: 0.75rem;
            color: var(--ink-light);
        }

        .barcode {
            margin-top: 1rem;
            font-size: 1.5rem;
            letter-spacing: 5px;
            text-align: center;
            opacity: 0.8;
        }

        /* ✅ NOUVEAU : Styles pour les actions et retours */
        .actions-wrapper {
            margin-top: 2rem;
            text-align: center;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            align-items: center;
        }

        .return-history {
            width: 100%;
            text-align: left;
            background: #fffbeb;
            border: 1px dashed var(--amber);
            border-radius: 6px;
            padding: 0.75rem;
            font-size: 0.75rem;
            color: var(--amber);
        }
        .return-history strong { display: block; margin-bottom: 0.25rem; text-transform: uppercase; font-size: 0.65rem; }
        .return-history ul { list-style: none; padding: 0; margin: 0; }
        .return-history li { margin-bottom: 0.25rem; display: flex; justify-content: space-between; }
        .return-history a { color: var(--amber); text-decoration: underline; font-weight: 600; }

        .actions {
            display: flex;
            gap: 0.75rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 0.75rem 1.25rem;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            border: none;
            transition: opacity 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .btn-print { background: #141412; color: white; }
        .btn-back { background: #e5e7eb; color: #141412; }
        .btn-return { background: var(--amber); color: white; }
        .btn:hover { opacity: 0.9; transform: translateY(-1px); }

        @media print {
            body { background: white; padding: 0; }
            .ticket-container { box-shadow: none; max-width: 100%; width: 100%; }
            .actions-wrapper { display: none; }
            .ticket-container::after { display: none; }
            .payment-details { background: none; }
        }
    </style>
</head>
<body>

    <div class="ticket-container">
        {{-- En-tête --}}
        <div class="header">
            <h1 class="shop-name">{{ $sale->magasin->name ?? 'Magasin' }}</h1>
            <div class="shop-info">
                {{ $sale->magasin->address ?? 'Adresse non définie' }}<br>
                Tél: {{ $sale->magasin->phone ?? '---' }}
            </div>
        </div>

        {{-- Méta données --}}
        <div class="meta-info">
            <span>Ticket: <strong>#{{ $sale->reference }}</strong></span>
            <span>{{ $sale->created_at->format('d/m/Y H:i') }}</span>
        </div>
        <div class="meta-info" style="margin-top:-0.5rem;">
            <span>Vendeur: {{ $sale->user->name ?? 'Inconnu' }}</span>
            @if($sale->client)
                <span>Client: {{ $sale->client->name }}</span>
            @endif
        </div>

        {{-- Liste des articles --}}
        <table class="items-table">
            <thead>
                <tr>
                    <th width="50%">Article</th>
                    <th width="20%" class="text-center">Qté</th>
                    <th width="30%" class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->lines as $line)
                <tr>
                    <td>
                        <span class="item-name">{{ $line->product->name }}</span>
                        <span class="item-meta">{{ number_format($line->unit_price, 0, ',', ' ') }} F/unit</span>
                    </td>
                    <td class="text-center">{{ $line->quantity }}</td>
                    <td class="text-right" style="font-weight:600;">
                        {{ number_format($line->subtotal, 0, ',', ' ') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Totaux --}}
        <div class="totals-section">
            @if($sale->discount > 0)
            <div class="total-row">
                <span>Sous-total</span>
                <span>{{ number_format($sale->subtotal, 0, ',', ' ') }} FCFA</span>
            </div>
            <div class="total-row" style="color: #b91c1c;">
                <span>Remise</span>
                <span>- {{ number_format($sale->discount, 0, ',', ' ') }} FCFA</span>
            </div>
            @endif
            
            <div class="total-row final">
                <span>NET À PAYER</span>
                <span>{{ number_format($sale->total, 0, ',', ' ') }} FCFA</span>
            </div>

            {{-- SECTION PAIEMENT DÉTAILLÉE --}}
            @if($sale->status == 'completed')
                <div class="payment-details">
                    <div class="payment-row">
                        <span>Mode de paiement</span>
                        <span style="text-transform: capitalize; font-weight:600;">
                            {{ str_replace('_', ' ', $sale->payment_method ?? 'Espèces') }}
                        </span>
                    </div>
                    
                    @if(isset($sale->paid_amount) && $sale->paid_amount > 0)
                    <div class="payment-row">
                        <span>Montant reçu</span>
                        <span>{{ number_format($sale->paid_amount, 0, ',', ' ') }} FCFA</span>
                    </div>
                    
                    @if($sale->paid_amount > $sale->total)
                        <div class="payment-row highlight">
                            <span>Monnaie à rendre</span>
                            <span>{{ number_format($sale->paid_amount - $sale->total, 0, ',', ' ') }} FCFA</span>
                        </div>
                    @elseif($sale->paid_amount == $sale->total)
                        <div class="payment-row" style="color: var(--green); font-weight:600;">
                            <span>Compte exact</span>
                            <span>✅</span>
                        </div>
                    @endif
                    @else
                        <div class="payment-row" style="color: orange; font-style: italic;">
                            <span>Info paiement manquante</span>
                        </div>
                    @endif
                </div>
            @else
                <div style="text-align:center; margin-top:1rem; padding:0.75rem; background:#fef3c7; color:#92400e; font-size:0.75rem; border-radius:6px; border:1px dashed #fcd34d;">
                    ⏳ EN ATTENTE DE PAIEMENT
                </div>
            @endif
        </div>

        {{-- Pied de page --}}
        <div class="footer">
            <p>Merci de votre achat !</p>
            <p>Aucun échange après 48h sans ticket.</p>
            <div class="barcode">{{ $sale->reference }}</div>
        </div>

        {{-- ✅ ZONE D'ACTIONS ET RETOURS (Visible seulement à l'écran) --}}
        <div class="actions-wrapper">
            
            {{-- Historique des retours existants --}}
            @if($sale->returns && $sale->returns->count() > 0)
            <div class="return-history">
                <strong>📋 Historique des Avoirs :</strong>
                <ul>
                    @foreach($sale->returns as $ret)
                    <li>
                        <span>{{ $ret->reference }} ({{ $ret->created_at->format('d/m') }})</span>
                        <a href="{{ route('sales.returns.show', $ret) }}" target="_blank">Voir</a>
                    </li>
                    @endforeach
                </ul>
                @if($sale->isFullyReturned())
                    <div style="margin-top:0.5rem; font-weight:700; color:var(--red); text-align:center;">
                        ⚠️ Vente entièrement retournée
                    </div>
                @endif
            </div>
            @endif

            {{-- Boutons --}}
            <div class="actions">
                {{-- Bouton Nouveau Retour (Seulement si vente complétée et pas totalement retournée) --}}
                @if($sale->canBeReturned())
                <a href="{{ route('sales.returns.create', $sale) }}" class="btn btn-return">
                    🔄 Nouveau Retour
                </a>
                @endif

                <button onclick="window.print()" class="btn btn-print">🖨️ Imprimer</button>
                <a href="{{ route('sales.index') }}" class="btn btn-back">← Retour</a>
            </div>
        </div>
    </div>

</body>
</html>