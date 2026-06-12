{{-- resources/views/pdf/reports/balance.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $reportTitle }} - {{ $entity->name }}</title>
    <style>
        @page {
            margin: 2cm 1.5cm;
        }
        body {
            font-family: 'Arial', sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .logo {
            max-width: 150px;
            max-height: 60px;
            margin-bottom: 10px;
        }
        .company-name {
            font-size: 18px;
            font-weight: bold;
            color: #1e40af;
            margin: 5px 0;
        }
        .report-title {
            font-size: 16px;
            font-weight: bold;
            color: #333;
            margin: 10px 0;
        }
        .report-info {
            font-size: 10px;
            color: #666;
            margin: 5px 0;
        }
        .balance-container {
            display: table;
            width: 100%;
            margin-top: 20px;
        }
        .balance-section {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding: 0 10px;
        }
        .section-title {
            background-color: #2563eb;
            color: white;
            padding: 8px;
            font-weight: bold;
            text-align: center;
            font-size: 12px;
        }
        .section-title.passif {
            background-color: #059669;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background-color: #f5f5f5;
            font-weight: bold;
            font-size: 10px;
        }
        .account-code {
            font-family: 'Courier New', monospace;
            color: #666;
            font-size: 10px;
        }
        .amount {
            text-align: right;
            font-weight: bold;
        }
        .total-row {
            border-top: 2px solid #333;
            font-weight: bold;
            background-color: #f9fafb;
        }
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 9px;
            color: #666;
        }
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 80px;
            color: rgba(0,0,0,0.05);
            z-index: -1;
        }
    </style>
</head>
<body>
    <div class="watermark">{{ $entity->name }}</div>
    
    <!-- En-tête (Section 8 - Mise en page officielle) -->
    <div class="header">
        @if($entity->logo_path)
            <img src="{{ public_path('storage/' . $entity->logo_path) }}" class="logo" alt="Logo">
        @endif
        <div class="company-name">{{ $entity->name }}</div>
        @if($entity->address)
            <div class="report-info">{{ $entity->address }}</div>
        @endif
        @if($entity->phone)
            <div class="report-info">Tél: {{ $entity->phone }}</div>
        @endif
        <div class="report-title">{{ $reportTitle }}</div>
        <div class="report-info">
            Exercice {{ $fiscalYear }} | 
            Du {{ $startDate->format('01/01/Y') }} au {{ $endDate->format('31/12/Y') }}
        </div>
        <div class="report-info">
            Généré le {{ $generatedAt->format('d/m/Y à H:i') }} par {{ $generatedBy }}
        </div>
    </div>

    <!-- Bilan Actif / Passif -->
    <div class="balance-container">
        <!-- ACTIF -->
        <div class="balance-section">
            <div class="section-title">ACTIF</div>
            <table>
                <thead>
                    <tr>
                        <th style="width: 20%;">Code</th>
                        <th style="width: 55%;">Compte</th>
                        <th style="width: 25%;">Solde (MAD)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($assets as $account)
                    <tr>
                        <td class="account-code">{{ $account->code }}</td>
                        <td>{{ $account->name }}</td>
                        <td class="amount">{{ number_format($account->balance, 2) }}</td>
                    </tr>
                    @endforeach
                    <tr class="total-row">
                        <td colspan="2">TOTAL ACTIF</td>
                        <td class="amount">{{ number_format($totalAssets, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- PASSIF -->
        <div class="balance-section">
            <div class="section-title passif">PASSIF</div>
            <table>
                <thead>
                    <tr>
                        <th style="width: 20%;">Code</th>
                        <th style="width: 55%;">Compte</th>
                        <th style="width: 25%;">Solde (MAD)</th>
                    </tr>
                </thead>
                <tbody>
                    @if($equity->count() > 0)
                    <tr style="background-color: #f0f0f0;">
                        <td colspan="3" style="font-weight: bold; font-size: 10px;">CAPITAUX PROPRES</td>
                    </tr>
                    @foreach($equity as $account)
                    <tr>
                        <td class="account-code">{{ $account->code }}</td>
                        <td>{{ $account->name }}</td>
                        <td class="amount">{{ number_format($account->balance, 2) }}</td>
                    </tr>
                    @endforeach
                    @endif

                    @if($liabilities->count() > 0)
                    <tr style="background-color: #f0f0f0;">
                        <td colspan="3" style="font-weight: bold; font-size: 10px;">DETTES</td>
                    </tr>
                    @foreach($liabilities as $account)
                    <tr>
                        <td class="account-code">{{ $account->code }}</td>
                        <td>{{ $account->name }}</td>
                        <td class="amount">{{ number_format($account->balance, 2) }}</td>
                    </tr>
                    @endforeach
                    @endif

                    <tr class="total-row">
                        <td colspan="2">TOTAL PASSIF</td>
                        <td class="amount">{{ number_format($totalLiabilities + $totalEquity, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Équilibre -->
    <div style="margin-top: 20px; padding: 10px; background-color: #f9fafb; border: 1px solid #ddd;">
        <table style="width: 100%;">
            <tr>
                <td style="width: 33%; text-align: center;">
                    <strong>Total Actif</strong><br>
                    {{ number_format($totalAssets, 2) }} MAD
                </td>
                <td style="width: 33%; text-align: center;">
                    <strong>Total Passif</strong><br>
                    {{ number_format($totalLiabilities + $totalEquity, 2) }} MAD
                </td>
                <td style="width: 33%; text-align: center;">
                    <strong>Écart</strong><br>
                    <span style="color: {{ abs($totalAssets - ($totalLiabilities + $totalEquity)) < 0.01 ? 'green' : 'red' }};">
                        {{ number_format($totalAssets - ($totalLiabilities + $totalEquity), 2) }} MAD
                    </span>
                </td>
            </tr>
        </table>
    </div>

    <!-- Pied de page (Section 8) -->
    <div class="footer">
        <p>Document généré automatiquement par <strong>Gestion Com ERP</strong></p>
        <p>Ce document est une copie électronique. Toute reproduction doit mentionner la source.</p>
        <p>Page 1 sur 1 | {{ $entity->name }} | Exercice {{ $fiscalYear }}</p>
    </div>
</body>
</html>