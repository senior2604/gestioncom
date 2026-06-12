{{-- resources/views/pdf/accounting/financial-report.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $reportType }} - {{ $company['name'] }}</title>
    <style>
        @page {
            margin: 2cm 1.5cm;
            @bottom-center {
                content: "Page " counter(page) " sur " counter(pages);
            }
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
        .company-info {
            font-size: 10px;
            color: #666;
            margin: 3px 0;
        }
        .report-title {
            font-size: 16px;
            font-weight: bold;
            color: #333;
            margin: 15px 0 10px 0;
            text-transform: uppercase;
        }
        .report-meta {
            font-size: 10px;
            color: #666;
            margin-bottom: 20px;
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
            text-transform: uppercase;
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
            color: rgba(0,0,0,0.03);
            z-index: -1;
            font-weight: bold;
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
    <div class="watermark">{{ $company['name'] }}</div>
    
    <!-- En-tête (Section 8 - Mise en page officielle) -->
    <div class="header">
        @if($company['logo'])
            <img src="{{ $company['logo'] }}" class="logo" alt="Logo">
        @endif
        <div class="company-name">{{ $company['name'] }}</div>
        @if($company['address'])
            <div class="company-info">{{ $company['address'] }}</div>
        @endif
        @if($company['phone'])
            <div class="company-info">Tél: {{ $company['phone'] }}</div>
        @endif
        @if($company['email'])
            <div class="company-info">Email: {{ $company['email'] }}</div>
        @endif
        <div class="report-title">{{ $reportType }}</div>
        <div class="report-meta">
            @if(isset($reportData['period']))
                Période: {{ $reportData['period'] }} | 
            @endif
            Généré le {{ $generatedAt->format('d/m/Y à H:i') }} par {{ $generatedBy }}
        </div>
    </div>

    <!-- Contenu du Rapport -->
    <div class="report-content">
        @if(isset($reportData['html']))
            {!! $reportData['html'] !!}
        @elseif(isset($reportData['rows']))
            <table>
                @if(isset($reportData['headings']))
                <thead>
                    <tr>
                        @foreach($reportData['headings'] as $heading)
                            <th>{{ $heading }}</th>
                        @endforeach
                    </tr>
                </thead>
                @endif
                <tbody>
                    @foreach($reportData['rows'] as $row)
                    <tr>
                        @foreach($row as $cell)
                            <td>{{ $cell }}</td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
                @if(isset($reportData['totals']))
                <tfoot>
                    @foreach($reportData['totals'] as $total)
                    <tr class="total-row">
                        <td>{{ $total['label'] }}</td>
                        <td class="amount">{{ $total['value'] }}</td>
                    </tr>
                    @endforeach
                </tfoot>
                @endif
            </table>
        @endif
    </div>

    <!-- Section Signature (Documents officiels) -->
    @if(in_array($reportType, ['Bilan Comptable', 'Compte de Résultat']))
    <div class="signature-section">
        <div class="signature-box">
            <div class="signature-line">Le Responsable Financier</div>
        </div>
        <div class="signature-box">
            <div class="signature-line">La Direction Générale</div>
        </div>
    </div>
    @endif

    <!-- Pied de page (Section 8) -->
    <div class="footer">
        <p>Document généré automatiquement par <strong>Gestion Com ERP</strong></p>
        <p>Ce document est une copie électronique. Toute reproduction doit mentionner la source.</p>
        <p>{{ $company['name'] }} | Exercice {{ $reportData['fiscalYear'] ?? date('Y') }}</p>
    </div>
</body>
</html>