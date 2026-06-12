{{-- resources/views/stock/transfer-requests/pdf.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Bon de Demande {{ $transferRequest->reference }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #141412;
            background: #ffffff;
            padding: 30px 40px;
        }

        /* ── EN-TÊTE ── */
        .header {
            display: block;
            border-bottom: 3px solid #141412;
            padding-bottom: 16px;
            margin-bottom: 20px;
        }

        .header-top {
            width: 100%;
        }

        .header-top td {
            vertical-align: top;
        }

        .company-name {
            font-size: 20px;
            font-weight: 700;
            color: #141412;
            letter-spacing: -0.5px;
        }

        .company-sub {
            font-size: 9px;
            color: #9a9a90;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            margin-top: 3px;
        }

        .doc-type {
            text-align: right;
        }

        .doc-type-label {
            font-size: 9px;
            color: #9a9a90;
            letter-spacing: 0.15em;
            text-transform: uppercase;
        }

        .doc-ref {
            font-size: 22px;
            font-weight: 700;
            color: #3d4eac;
            margin-top: 4px;
        }

        .doc-date {
            font-size: 9px;
            color: #9a9a90;
            margin-top: 3px;
        }

        /* ── BADGE STATUT ── */
        .status-wrap {
            margin-bottom: 18px;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .status-pending   { background: #fdf4e7; color: #b05c00; border: 1px solid #f2c98a; }
        .status-converted { background: #eaf5ef; color: #1a7a4a; border: 1px solid #a8d9bc; }
        .status-rejected  { background: #fdf0ee; color: #c0392b; border: 1px solid #f0b8b2; }
        .status-cancelled { background: #f0f2f4; color: #5b6672; border: 1px solid #d4dae0; }

        /* ── INFOS BOX ── */
        .info-grid {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .info-box {
            width: 50%;
            vertical-align: top;
            padding: 0 8px 0 0;
        }

        .info-box:last-child {
            padding: 0 0 0 8px;
            border-left: 1px solid #e4e4de;
        }

        .info-box-title {
            font-size: 8px;
            font-weight: 700;
            color: #9a9a90;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            margin-bottom: 8px;
            padding-bottom: 4px;
            border-bottom: 1px solid #f0f0ec;
        }

        .info-row {
            width: 100%;
            margin-bottom: 5px;
        }

        .info-label {
            font-size: 8px;
            color: #9a9a90;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            width: 45%;
        }

        .info-value {
            font-size: 10px;
            font-weight: 600;
            color: #4a4a44;
        }

        .info-value-warning {
            font-size: 10px;
            font-weight: 600;
            color: #b05c00;
            font-style: italic;
        }

        /* ── MOTIF ── */
        .motif-box {
            background: #f7f7f5;
            border: 1px solid #e4e4de;
            border-left: 3px solid #3d4eac;
            border-radius: 4px;
            padding: 10px 14px;
            margin-bottom: 20px;
        }

        .motif-label {
            font-size: 8px;
            font-weight: 700;
            color: #9a9a90;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 5px;
        }

        .motif-text {
            font-size: 10px;
            color: #4a4a44;
            line-height: 1.5;
            font-style: italic;
        }

        /* ── TABLEAU ARTICLES ── */
        .section-title {
            font-size: 9px;
            font-weight: 700;
            color: #9a9a90;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            margin-bottom: 8px;
        }

        .articles-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .articles-table thead tr {
            background: #141412;
            color: #ffffff;
        }

        .articles-table thead th {
            padding: 8px 10px;
            text-align: left;
            font-size: 8px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .articles-table thead th.text-right {
            text-align: right;
        }

        .articles-table tbody tr {
            border-bottom: 1px solid #f0f0ec;
        }

        .articles-table tbody tr:nth-child(even) {
            background: #f7f7f5;
        }

        .articles-table tbody td {
            padding: 9px 10px;
            font-size: 10px;
            color: #4a4a44;
            vertical-align: middle;
        }

        .product-name {
            font-weight: 600;
            color: #141412;
        }

        .product-ref {
            font-size: 8px;
            color: #c8c8c0;
            margin-top: 2px;
        }

        .qty-badge {
            display: inline-block;
            background: #eef0fb;
            color: #3d4eac;
            font-weight: 700;
            font-size: 10px;
            padding: 2px 8px;
            border-radius: 10px;
            text-align: center;
        }

        .stock-ok   { color: #1a7a4a; font-weight: 600; font-size: 9px; }
        .stock-warn { color: #c0392b; font-weight: 600; font-size: 9px; }

        /* ── TOTAUX ── */
        .totals-row {
            background: #f0f0ec;
            border-top: 2px solid #141412;
        }

        .totals-row td {
            padding: 10px;
            font-weight: 700;
            font-size: 11px;
            color: #141412;
        }

        /* ── SIGNATURES ── */
        .signatures {
            width: 100%;
            margin-top: 40px;
            border-collapse: collapse;
        }

        .sig-cell {
            width: 33.33%;
            text-align: center;
            vertical-align: top;
            padding: 0 10px;
        }

        .sig-label {
            font-size: 8px;
            color: #9a9a90;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 40px;
        }

        .sig-name {
            font-size: 9px;
            font-weight: 700;
            color: #4a4a44;
            border-top: 1px solid #ccccc4;
            padding-top: 5px;
            margin-top: 2px;
        }

        /* ── PIED DE PAGE ── */
        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #e4e4de;
            text-align: center;
            font-size: 8px;
            color: #c8c8c0;
        }
    </style>
</head>
<body>

    {{-- EN-TÊTE --}}
    <div class="header">
        <table class="header-top" style="width:100%;">
            <tr>
                <td style="width:60%;">
                    <div class="company-name">{{ auth()->user()->entity->name ?? config('app.name') }}</div>
                    <div class="company-sub">Gestion Commerciale · Stock</div>
                </td>
                <td style="width:40%;" class="doc-type">
                    <div class="doc-type-label">Bon de Demande</div>
                    <div class="doc-ref">{{ $transferRequest->reference }}</div>
                    <div class="doc-date">Émis le {{ $transferRequest->created_at->format('d/m/Y à H:i') }}</div>
                </td>
            </tr>
        </table>
    </div>

    {{-- STATUT --}}
    <div class="status-wrap">
        @php
            $statusLabel = match($transferRequest->status) {
                'pending_request' => 'En attente',
                'converted'       => 'Convertie en transfert',
                'rejected'        => 'Refusée',
                'cancelled'       => 'Annulée',
                default           => ucfirst($transferRequest->status),
            };
            $statusClass = match($transferRequest->status) {
                'pending_request' => 'status-pending',
                'converted'       => 'status-converted',
                'rejected'        => 'status-rejected',
                'cancelled'       => 'status-cancelled',
                default           => 'status-pending',
            };
        @endphp
        <span class="status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
    </div>

    {{-- INFOS GÉNÉRALES --}}
    <table class="info-grid">
        <tr>
            <td class="info-box">
                <div class="info-box-title">Informations de la demande</div>
                <table style="width:100%;">
                    <tr class="info-row">
                        <td class="info-label">Référence</td>
                        <td class="info-value">{{ $transferRequest->reference }}</td>
                    </tr>
                    <tr class="info-row">
                        <td class="info-label">Date</td>
                        <td class="info-value">{{ $transferRequest->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr class="info-row">
                        <td class="info-label">Demandeur</td>
                        <td class="info-value">{{ $transferRequest->createdBy?->name ?? '—' }}</td>
                    </tr>
                    <tr class="info-row">
                        <td class="info-label">Rôle</td>
                        <td class="info-value">{{ ucfirst($transferRequest->createdBy?->role ?? '—') }}</td>
                    </tr>
                </table>
            </td>
            <td class="info-box" style="padding-left:16px; border-left:1px solid #e4e4de;">
                <div class="info-box-title">Magasins concernés</div>
                <table style="width:100%;">
                    <tr class="info-row">
                        <td class="info-label">Source</td>
                        <td class="{{ $transferRequest->fromMagasin ? 'info-value' : 'info-value-warning' }}">
                            {{ $transferRequest->fromMagasin?->name ?? 'À définir par l\'admin' }}
                        </td>
                    </tr>
                    <tr class="info-row">
                        <td class="info-label">Destination</td>
                        <td class="info-value">{{ $transferRequest->toMagasin?->name ?? '—' }}</td>
                    </tr>
                    @if($transferRequest->approvedBy)
                    <tr class="info-row">
                        <td class="info-label">Approuvé par</td>
                        <td class="info-value">{{ $transferRequest->approvedBy->name }}</td>
                    </tr>
                    @endif
                    @if($transferRequest->convertedTransfer)
                    <tr class="info-row">
                        <td class="info-label">Transfert lié</td>
                        <td class="info-value" style="color:#3d4eac;">{{ $transferRequest->convertedTransfer->reference }}</td>
                    </tr>
                    @endif
                </table>
            </td>
        </tr>
    </table>

    {{-- MOTIF --}}
    @if($transferRequest->justification)
    <div class="motif-box">
        <div class="motif-label">Motif de la demande</div>
        <div class="motif-text">{{ $transferRequest->justification }}</div>
    </div>
    @endif

    {{-- TABLEAU DES ARTICLES --}}
    <div class="section-title">Articles demandés ({{ $transferRequest->lines->count() }})</div>
    <table class="articles-table">
        <thead>
            <tr>
                <th style="width:5%;">#</th>
                <th style="width:45%;">Produit</th>
                <th style="width:15%; text-align:center;">Qté Demandée</th>
                <th style="width:20%; text-align:center;">Stock Actuel</th>
                <th style="width:15%; text-align:center;">Disponibilité</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transferRequest->lines as $index => $line)
            <tr>
                <td style="color:#c8c8c0; font-size:9px;">{{ $index + 1 }}</td>
                <td>
                    <div class="product-name">{{ $line->product->name }}</div>
                    <div class="product-ref">Réf : {{ $line->product->reference }}</div>
                </td>
                <td style="text-align:center;">
                    <span class="qty-badge">{{ $line->quantity_requested }}</span>
                </td>
                <td style="text-align:center; font-weight:600;">
                    {{ $line->product->stock_qty ?? 0 }}
                </td>
                <td style="text-align:center;">
                    @if(($line->product->stock_qty ?? 0) >= $line->quantity_requested)
                        <span class="stock-ok">✓ OK</span>
                    @else
                        <span class="stock-warn">⚠ Insuffisant</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="totals-row">
                <td colspan="2" style="padding:10px; font-size:10px; font-weight:700;">
                    TOTAL
                </td>
                <td style="text-align:center; padding:10px; font-size:12px; font-weight:800; color:#3d4eac;">
                    {{ $transferRequest->lines->sum('quantity_requested') }}
                </td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
    </table>

    {{-- MOTIF REFUS --}}
    @if($transferRequest->status === 'rejected' && $transferRequest->rejection_reason)
    <div class="motif-box" style="border-left-color: #c0392b; background:#fdf0ee;">
        <div class="motif-label" style="color:#c0392b;">Motif du refus</div>
        <div class="motif-text">{{ $transferRequest->rejection_reason }}</div>
    </div>
    @endif

    {{-- SIGNATURES --}}
    <table class="signatures">
        <tr>
            <td class="sig-cell">
                <div class="sig-label">Demandeur</div>
                <div class="sig-name">{{ $transferRequest->createdBy?->name ?? '—' }}</div>
            </td>
            <td class="sig-cell">
                <div class="sig-label">Responsable Stock / Admin</div>
                <div class="sig-name">{{ $transferRequest->approvedBy?->name ?? '________________' }}</div>
            </td>
            <td class="sig-cell">
                <div class="sig-label">Cachet & Signature</div>
                <div class="sig-name">________________</div>
            </td>
        </tr>
    </table>

    {{-- PIED DE PAGE --}}
    <div class="footer">
        Document généré le {{ now()->format('d/m/Y à H:i') }} · {{ config('app.name') }} · Bon de Demande {{ $transferRequest->reference }}
    </div>

</body>
</html>