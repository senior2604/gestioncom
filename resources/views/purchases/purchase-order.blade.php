{{-- resources/views/pdf/purchases/purchase-order.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bon de Commande - {{ $order->reference }}</title>
    <style>
        @page { margin: 2cm 1.5cm; }
        body { font-family: 'Arial', sans-serif; font-size: 11px; }
        .header { 
            border-bottom: 2px solid #2563eb; 
            padding-bottom: 15px; 
            margin-bottom: 20px;
            display: table;
            width: 100%;
        }
        .header-left { display: table-cell; width: 50%; }
        .header-right { display: table-cell; width: 50%; text-align: right; }
        .logo { max-width: 150px; max-height: 60px; }
        .company-name { font-size: 16px; font-weight: bold; color: #1e40af; }
        .document-title { 
            font-size: 18px; 
            font-weight: bold; 
            text-align: center; 
            margin: 20px 0;
            text-transform: uppercase;
            color: #2563eb;
        }
        .info-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin: 15px 0;
        }
        .info-table td { 
            padding: 5px; 
            border: 1px solid #ddd;
        }
        .info-label { 
            font-weight: bold; 
            background-color: #f5f5f5;
            width: 30%;
        }
        table.items { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px;
        }
        table.items th, table.items td { 
            border: 1px solid #ddd; 
            padding: 8px; 
            text-align: left;
        }
        table.items th { 
            background-color: #f5f5f5; 
            font-weight: bold;
        }
        .amount { text-align: right; }
        .total-section { 
            margin-top: 20px; 
            text-align: right;
        }
        .total-row { 
            font-weight: bold; 
            padding: 5px 10px;
        }
        .footer { 
            margin-top: 30px; 
            padding-top: 15px; 
            border-top: 1px solid #ddd; 
            text-align: center; 
            font-size: 9px; 
            color: #666;
        }
        .signature-section {
            margin-top: 40px;
            display: table;
            width: 100%;
        }
        .signature-box {
            display: table-cell;
            width: 50%;
            text-align: center;
            padding: 20px;
        }
        .signature-line {
            border-top: 1px solid #333;
            margin-top: 40px;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <!-- En-tête (Section 8) -->
    <div class="header">
        <div class="header-left">
            @if($company['logo'])
                <img src="{{ $company['logo'] }}" class="logo" alt="Logo">
            @endif
            <div class="company-name">{{ $company['name'] }}</div>
            @if($company['address'])
                <div>{{ $company['address'] }}</div>
            @endif
            @if($company['phone'])
                <div>Tél: {{ $company['phone'] }}</div>
            @endif
        </div>
        <div class="header-right">
            <div style="font-size: 14px; font-weight: bold;">BON DE COMMANDE</div>
            <div>Référence: {{ $order->reference }}</div>
            <div>Date: {{ $order->order_date->format('d/m/Y') }}</div>
        </div>
    </div>

    <!-- Informations Fournisseur & Magasin -->
    <table class="info-table">
        <tr>
            <td class="info-label">Fournisseur</td>
            <td>
                <strong>{{ $fournisseur->name }}</strong><br>
                @if($fournisseur->address){{ $fournisseur->address }}<br>@endif
                @if($fournisseur->phone)Tél: {{ $fournisseur->phone }}<br>@endif
                @if($fournisseur->email)Email: {{ $fournisseur->email }}@endif
            </td>
            <td class="info-label">Magasin de Destination</td>
            <td>{{ $magasin->name }}<br>@if($magasin->address){{ $magasin->address }}@endif</td>
        </tr>
        <tr>
            <td class="info-label">Date de Livraison Attendue</td>
            <td>{{ $order->expected_delivery_date ? $order->expected_delivery_date->format('d/m/Y') : '-' }}</td>
            <td class="info-label">Conditions de Paiement</td>
            <td>{{ $fournisseur->payment_conditions ?? '-' }}</td>
        </tr>
    </table>

    <!-- Lignes de Commande -->
    <table class="items">
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 40%;">Produit</th>
                <th style="width: 15%;">Quantité</th>
                <th style="width: 20%;">Prix Unitaire</th>
                <th style="width: 20%;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lines as $index => $line)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    {{ $line->product->name }}<br>
                    <small style="color: #666;">{{ $line->product->reference }}</small>
                </td>
                <td class="amount">{{ $line->quantity_ordered }} {{ $line->product->unit }}</td>
                <td class="amount">{{ number_format($line->unit_price, 2) }} MAD</td>
                <td class="amount">{{ number_format($line->total_price, 2) }} MAD</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Totaux -->
    <div class="total-section">
        <div class="total-row">Total HT: {{ number_format($order->total_amount, 2) }} MAD</div>
        <div class="total-row">TVA (20%): {{ number_format($order->total_amount * 0.2, 2) }} MAD</div>
        <div class="total-row" style="font-size: 14px; color: #2563eb;">
            Total TTC: {{ number_format($order->total_amount * 1.2, 2) }} MAD
        </div>
    </div>

    <!-- Notes -->
    @if($order->notes)
    <div style="margin-top: 20px;">
        <strong>Notes:</strong><br>
        {{ $order->notes }}
    </div>
    @endif

    <!-- Signatures -->
    <div class="signature-section">
        <div class="signature-box">
            <div class="signature-line">Le Commanditaire</div>
        </div>
        <div class="signature-box">
            <div class="signature-line">Le Fournisseur (Accusé de Réception)</div>
        </div>
    </div>

    <!-- Pied de page (Section 8) -->
    <div class="footer">
        <p>Document généré automatiquement par <strong>Gestion Com ERP</strong></p>
        <p>{{ $company['name'] }} | Généré le {{ $generatedAt->format('d/m/Y à H:i') }} par {{ $generatedBy }}</p>
    </div>
</body>
</html>