{{-- resources/views/pdf/reports/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport Comptable - {{ $entity->name }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.5;
            margin: 0;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            border-bottom: 2px solid #1a7a4a;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        
        .header h1 {
            margin: 0;
            color: #1a7a4a;
            font-size: 18px;
        }
        
        .header p {
            margin: 5px 0 0;
            color: #666;
            font-size: 10px;
        }
        
        .period {
            text-align: center;
            margin: 10px 0 20px;
            font-size: 10px;
            color: #666;
        }
        
        .kpi-grid {
            display: table;
            width: 100%;
            margin-bottom: 25px;
        }
        
        .kpi-row {
            display: table-row;
        }
        
        .kpi-item {
            display: table-cell;
            width: 25%;
            padding: 10px;
            text-align: center;
            border: 1px solid #e0e0e0;
            background: #f9f9f9;
        }
        
        .kpi-label {
            font-size: 9px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }
        
        .kpi-value {
            font-size: 16px;
            font-weight: bold;
            color: #1a7a4a;
        }
        
        .kpi-value.negative {
            color: #c0392b;
        }
        
        .section {
            margin-bottom: 25px;
        }
        
        .section-title {
            font-size: 13px;
            font-weight: bold;
            color: #1a7a4a;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        
        th {
            background: #f5f5f5;
            padding: 8px;
            text-align: left;
            font-size: 10px;
            font-weight: bold;
            border-bottom: 2px solid #e0e0e0;
        }
        
        td {
            padding: 8px;
            font-size: 10px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-green {
            color: #1a7a4a;
        }
        
        .text-red {
            color: #c0392b;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #e0e0e0;
            font-size: 9px;
            color: #666;
            text-align: center;
        }
        
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>

    {{-- En-tête --}}
    <div class="header">
        <h1>Rapport Comptable</h1>
        <p>{{ $entity->name }}</p>
    </div>
    
    <div class="period">
        Période : {{ $startDate->format('d/m/Y') }} - {{ $endDate->format('d/m/Y') }}<br>
        Généré le {{ $generatedAt->format('d/m/Y à H:i') }} par {{ $generatedBy }}
    </div>

    {{-- KPI Principaux --}}
    <div class="kpi-grid">
        <div class="kpi-row">
            <div class="kpi-item">
                <div class="kpi-label">Revenus</div>
                <div class="kpi-value">{{ number_format($totalRevenue ?? 0, 0, ',', ' ') }} FCFA</div>
            </div>
            <div class="kpi-item">
                <div class="kpi-label">Dépenses</div>
                <div class="kpi-value negative">{{ number_format($totalExpenses ?? 0, 0, ',', ' ') }} FCFA</div>
            </div>
            <div class="kpi-item">
                <div class="kpi-label">Résultat Net</div>
                <div class="kpi-value {{ (($totalRevenue ?? 0) - ($totalExpenses ?? 0)) >= 0 ? '' : 'negative' }}">
                    {{ number_format((($totalRevenue ?? 0) - ($totalExpenses ?? 0)), 0, ',', ' ') }} FCFA
                </div>
            </div>
            <div class="kpi-item">
                <div class="kpi-label">Trésorerie</div>
                <div class="kpi-value">{{ number_format($cashAccounts ?? 0, 0, ',', ' ') }} FCFA</div>
            </div>
        </div>
    </div>

    {{-- Transactions récentes --}}
    @if(isset($recentTransactions) && count($recentTransactions) > 0)
    <div class="section">
        <div class="section-title">Transactions récentes</div>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Référence</th>
                    <th>Libellé</th>
                    <th class="text-right">Montant</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentTransactions as $t)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($t['date'])->format('d/m/Y') }}</td>
                    <td>{{ $t['reference'] }}</td>
                    <td>{{ $t['label'] }}</td>
                    <td class="text-right {{ $t['type'] === 'income' ? 'text-green' : 'text-red' }}">
                        {{ number_format($t['amount'], 0, ',', ' ') }}
                    </td>
                    <td>{{ $t['status'] === 'validated' ? '✓ Validé' : '⏳ En attente' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    {{-- Soldes tiers --}}
    <div class="section">
        <div class="section-title">Soldes tiers</div>
        <table>
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Description</th>
                    <th class="text-right">Montant</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>👥 Créances</td>
                    <td>À recevoir des clients</td>
                    <td class="text-right text-green">{{ number_format($totalReceivables ?? 0, 0, ',', ' ') }} FCFA</td>
                </tr>
                <tr>
                    <td>🤝 Dettes</td>
                    <td>À payer aux fournisseurs</td>
                    <td class="text-right text-red">{{ number_format($totalPayables ?? 0, 0, ',', ' ') }} FCFA</td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- Pied de page --}}
    <div class="footer">
        Rapport généré automatiquement par Gestion Com<br>
        Document confidentiel - Usage interne uniquement
    </div>

</body>
</html>