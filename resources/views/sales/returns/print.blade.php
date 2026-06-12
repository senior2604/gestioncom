{{-- resources/views/sales/returns/print.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avoir {{ $saleReturn->reference }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Playfair+Display:wght@700&display=swap');

        :root {
            --ink: #141412;
            --ink-light: #6b7280;
            --bg: #ffffff;
            --green: #1a7a4a;
            --border: #e5e7eb;
        }

        body {
            background: var(--bg);
            font-family: 'DM Mono', monospace;
            margin: 0;
            padding: 0;
            color: var(--ink);
            font-size: 14px;
            line-height: 1.5;
        }

        .page-container {
            width: 210mm;
            min-height: 297mm;
            padding: 20mm;
            margin: 0 auto;
            background: white;
            box-sizing: border-box;
            position: relative;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid var(--ink);
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .shop-name {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 700;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .shop-info {
            font-size: 12px;
            color: var(--ink-light);
            margin-top: 5px;
        }

        .document-title {
            text-align: center;
            margin: 30px 0;
        }
        .document-title h1 {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            margin: 0;
            color: var(--ink);
        }
        .document-title .ref {
            font-size: 16px;
            color: var(--ink-light);
            margin-top: 5px;
        }

        .meta-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
            border: 1px solid var(--border);
            padding: 15px;
            border-radius: 4px;
        }

        .meta-item label {
            display: block;
            font-size: 10px;
            text-transform: uppercase;
            color: var(--ink-light);
            margin-bottom: 4px;
            font-weight: 500;
        }
        .meta-item span {
            font-weight: 600;
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th {
            text-align: left;
            border-bottom: 2px solid var(--ink);
            padding: 10px 5px;
            font-size: 11px;
            text-transform: uppercase;
            color: var(--ink-light);
            font-weight: 600;
        }

        td {
            padding: 10px 5px;
            border-bottom: 1px solid var(--border);
            font-size: 13px;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }

        .totals-section {
            margin-top: 20px;
            text-align: right;
        }

        .total-row {
            display: flex;
            justify-content: flex-end;
            gap: 20px;
            margin-bottom: 8px;
            font-size: 13px;
            color: var(--ink-light);
        }

        .total-row.final {
            font-size: 20px;
            font-weight: 700;
            color: var(--ink);
            font-family: 'Playfair Display', serif;
            border-top: 2px solid var(--ink);
            padding-top: 10px;
            margin-top: 10px;
        }

        .footer-note {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px dashed var(--border);
            font-size: 11px;
            color: var(--ink-light);
            text-align: center;
        }

        .signature-box {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            page-break-inside: avoid;
        }
        .signature-area {
            width: 40%;
            border-top: 1px solid var(--ink);
            padding-top: 5px;
            font-size: 12px;
            text-align: center;
        }

        /* Bouton d'impression flottant (caché à l'impression) */
        .no-print {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }
        .btn-print {
            background: var(--ink);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-family: 'DM Sans', sans-serif;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .btn-print:hover { opacity: 0.9; }

        @media print {
            .no-print { display: none; }
            body { background: white; }
            .page-container { width: 100%; margin: 0; padding: 0; box-shadow: none; }
        }
    </style>
</head>
<body>

    {{-- Bouton d'impression (Visible écran seulement) --}}
    <div class="no-print">
        <button onclick="window.print()" class="btn-print">🖨️ Imprimer l'Avoir</button>
    </div>

    <div class="page-container">
        {{-- En-tête --}}
        <div class="header">
            <h1 class="shop-name">{{ $saleReturn->magasin->entity->name ?? 'Entreprise' }}</h1>
            <div class="shop-info">
                {{ $saleReturn->magasin->address ?? 'Adresse du magasin' }}<br>
                Tél: {{ $saleReturn->magasin->phone ?? '---' }} • Email: {{ $saleReturn->magasin->email ?? '---' }}
            </div>
        </div>

        {{-- Titre Document --}}
        <div class="document-title">
            <h1>BON D'AVOIR</h1>
            <div class="ref">N° {{ $saleReturn->reference }}</div>
            <div style="font-size: 12px; color: var(--ink-light); margin-top: 5px;">
                Date: {{ $saleReturn->created_at->format('d/m/Y') }}
            </div>
        </div>

        {{-- Informations --}}
        <div class="meta-grid">
            <div>
                <div class="meta-item">
                    <label>Client</label>
                    <span>{{ $saleReturn->client->name ?? 'Client Comptoir' }}</span>
                </div>
                <div class="meta-item" style="margin-top: 10px;">
                    <label>Vente Originale</label>
                    <span>#{{ $saleReturn->originalSale->reference }}</span>
                </div>
            </div>
            <div style="text-align: right;">
                <div class="meta-item">
                    <label>Magasin</label>
                    <span>{{ $saleReturn->magasin->name }}</span>
                </div>
                <div class="meta-item" style="margin-top: 10px;">
                    <label>Émis par</label>
                    <span>{{ $saleReturn->user->name }}</span>
                </div>
            </div>
        </div>

        @if($saleReturn->reason)
        <div style="background: #f9fafb; padding: 10px; border-radius: 4px; margin-bottom: 20px; font-size: 12px;">
            <strong>Motif du retour :</strong> {{ $saleReturn->reason }}
        </div>
        @endif

        {{-- Tableau Articles --}}
        <table>
            <thead>
                <tr>
                    <th width="40%">Désignation</th>
                    <th width="10%" class="text-center">Qté</th>
                    <th width="15%" class="text-center">État</th>
                    <th width="15%" class="text-right">Prix Unit.</th>
                    <th width="20%" class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($saleReturn->lines as $line)
                <tr>
                    <td>
                        <strong>{{ $line->product->name }}</strong><br>
                        <span style="font-size: 11px; color: var(--ink-light);">Ref: {{ $line->product->reference }}</span>
                    </td>
                    <td class="text-center">{{ $line->quantity }}</td>
                    <td class="text-center">
                        @if($line->condition === 'good')
                            <span style="color: var(--green);">✅ Bon</span>
                        @elseif($line->condition === 'damaged')
                            <span style="color: orange;">⚠️ Abîmé</span>
                        @else
                            <span style="color: var(--red);">❌ Périmé</span>
                        @endif
                    </td>
                    <td class="text-right">{{ number_format($line->unit_price, 0, ',', ' ') }}</td>
                    <td class="text-right" style="font-weight: 600;">{{ number_format($line->subtotal, 0, ',', ' ') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Totaux --}}
        <div class="totals-section">
            <div class="total-row final">
                <span>TOTAL AVOIR :</span>
                <span>{{ number_format($saleReturn->total_amount, 0, ',', ' ') }} FCFA</span>
            </div>
            <div style="font-size: 12px; color: var(--ink-light); margin-top: 5px;">
    {{-- Montant en lettres : nécessite le package laravel/number-to-words --}}
    {{-- En attendant, on affiche juste le montant numérique --}}
    <em>Montant : {{ number_format($saleReturn->total_amount, 0, ',', ' ') }} FCFA</em>
</div>
        </div>

        {{-- Signatures --}}
        <div class="footer-note">
            <p>Ce document annule et remplace la facture originale pour les articles ci-dessus.</p>
            <p style="margin: 5px 0 20px;">Il ne constitue pas un bon de commande.</p>
        </div>

        <div class="signature-box">
            <div class="signature-area">
                Le Client<br>
                <em>(Pour accord)</em>
            </div>
            <div class="signature-area">
                Le Responsable Magasin<br>
                <em>{{ $saleReturn->validatedBy->name ?? '...' }}</em>
            </div>
        </div>
    </div>

    {{-- Impression auto au chargement (optionnel) --}}
    <script>
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>