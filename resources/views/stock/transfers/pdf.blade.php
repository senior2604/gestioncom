{{-- resources/views/stock/transfers/pdf.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Bon de Transfert {{ $transfer->reference }}</title>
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
            border-bottom: 3px solid #141412;
            padding-bottom: 16px;
            margin-bottom: 20px;
        }

        .company-name {
            font-size: 20px;
            font-weight: 700;
            color: #141412;
        }

        .company-sub {
            font-size: 9px;
            color: #9a9a90;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            margin-top: 3px;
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
            color: #1a7a4a;
            margin-top: 4px;
        }

        .doc-date {
            font-size: 9px;
            color: #9a9a90;
            margin-top: 3px;
        }

        /* ── STATUT ── */
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .st-pending  { background: #fdf4e7; color: #b05c00; border: 1px solid #f2c98a; }
        .st-approved { background: #eef0fb; color: #3d4eac; border: 1px solid #c5caee; }
        .st-shipped  { background: #f0f2f4; color: #5b6672; border: 1px solid #d4dae0; }
        .st-received { background: #eaf5ef; color: #1a7a4a; border: 1px solid #a8d9bc; }
        .st-cancelled{ background: #fdf0ee; color: #c0392b; border: 1px solid #f0b8b2; }

        /* ── TRAJET BANNER ── */
        .route-banner {
            background: #141412;
            color: #ffffff;
            border-radius: 6px;
            padding: 12px 16px;
            margin-bottom: 18px;
        }

        .route-label {
            font-size: 8px;
            color: #9a9a90;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 5px;
        }

        .route-body {
            font-size: 13px;
            font-weight: 700;
        }

        .route-arrow {
            color: #3d4eac;
            margin: 0 10px;
        }

        .route-type {
            font-size: 8px;
            color: #9a9a90;
            font-weight: 400;
            margin-left: 4px;
        }

        /* ── INFOS ── */
        .info-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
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

        .info-label {
            font-size: 8px;
            color: #9a9a90;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            width: 40%;
        }

        .info-value {
            font-size: 10px;
            font-weight: 600;
            color: #4a4a44;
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

        .product-name { font-weight: 600; color: #141412; }
        .product-ref  { font-size: 8px; color: #c8c8c0; margin-top: 2px; }

        .qty-badge-green {
            display: inline-block;
            background: #eaf5ef;
            color: #1a7a4a;
            font-weight: 700;
            font-size: 10px;
            padding: 2px 8px;
            border-radius: 10px;
        }

        .totals-row td {
            padding: 10px;
            background: #f0f0ec;
            border-top: 2px solid #141412;
            font-weight: 700;
            font-size: 11px;
        }

        .total-value {
            font-size: 13px;
            font-weight: 800;
            color: #1a7a4a;
        }

        /* ── NOTES ── */
        .notes-box {
            background: #f7f7f5;
            border: 1px solid #e4e4de;
            border-left: 3px solid #9a9a90;
            border-radius: 4px;
            padding: 10px 14px;
            margin-bottom: 20px;
        }

        .notes-label {
            font-size: 8px;
            font-weight: 700;
            color: #9a9a90;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 4px;
        }

        .notes-text {
            font-size: 10px;
            color: #4a4a44;
            line-height: 1.5;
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
        }

        /* ── FOOTER ── */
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
        <table style="width:100%;">
            <tr>
                <td style="width:60%; vertical-align:top;">
                    <div class="company-name">{{ auth()->user()->entity->name ?? config('app.name') }}</div>
                    <div class="company-sub">Gestion Commerciale · Stock</div>
                </td>
                <td style="width:40%; vertical-align:top; text-align:right;">
                    <div class="doc-type-label">Bon de Transfert</div>
                    <div class="doc-ref">{{ $transfer->reference }}</div>
                    <div class="doc-date">Émis le {{ $transfer->created_at->format('d/m/Y à H:i') }}</div>
                </td>
            </tr>
        </table>
    </div>

    {{-- STATUT --}}
    <div style="margin-bottom:16px;">
        @php
            $statusLabel = match($transfer->status) {
                'pending'   => 'En attente',
                'approved'  => 'Approuvé',
                'shipped'   => 'Expédié',
                'received'  => 'Reçu',
                'cancelled' => 'Annulé',
                default     => ucfirst($transfer->status),
            };
            $statusClass = 'st-' . $transfer->status;
        @endphp
        <span class="status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
    </div>

    {{-- TRAJET --}}
    <div class="route-banner">
        <div class="route-label">Trajet du transfert</div>
        <div class="route-body">
            {{ $transfer->fromMagasin->name }}
            <span class="route-type">({{ ucfirst($transfer->fromMagasin->type) }})</span>
            <span class="route-arrow">→</span>
            {{ $transfer->toMagasin->name }}
            <span class="route-type">({{ ucfirst($transfer->toMagasin->type) }})</span>
        </div>
    </div>

    {{-- INFOS GÉNÉRALES --}}
    <table class="info-grid">
        <tr>
            <td style="width:50%; vertical-align:top; padding-right:12px;">
                <div class="info-box-title">Informations du transfert</div>
                <table style="width:100%;">
                    <tr>
                        <td class="info-label">Référence</td>
                        <td class="info-value">{{ $transfer->reference }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Date transfert</td>
                        <td class="info-value">{{ $transfer->transfer_date ? \Carbon\Carbon::parse($transfer->transfer_date)->format('d/m/Y') : '—' }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Créé par</td>
                        <td class="info-value">{{ $transfer->createdBy?->name ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Approuvé par</td>
                        <td class="info-value">{{ $transfer->approvedBy?->name ?? '—' }}</td>
                    </tr>
                </table>
            </td>
            <td style="width:50%; vertical-align:top; padding-left:12px; border-left:1px solid #e4e4de;">
                <div class="info-box-title">Suivi logistique</div>
                <table style="width:100%;">
                    <tr>
                        <td class="info-label">Expédié par</td>
                        <td class="info-value">{{ $transfer->shippedBy?->name ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Date expédition</td>
                        <td class="info-value">{{ $transfer->shipped_at ? \Carbon\Carbon::parse($transfer->shipped_at)->format('d/m/Y H:i') : '—' }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Reçu par</td>
                        <td class="info-value">{{ $transfer->receivedBy?->name ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Date réception</td>
                        <td class="info-value">{{ $transfer->received_at ? \Carbon\Carbon::parse($transfer->received_at)->format('d/m/Y H:i') : '—' }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- TABLEAU ARTICLES --}}
    <div class="section-title">Articles transférés ({{ $transfer->lines->count() }})</div>
    <table class="articles-table">
        <thead>
            <tr>
                <th style="width:5%;">#</th>
                <th style="width:45%;">Produit</th>
                <th style="width:15%; text-align:center;">Qté</th>
                <th style="width:20%; text-align:right;">Prix Unit.</th>
                <th style="width:15%; text-align:right;">Valeur</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transfer->lines as $index => $line)
            @php
                $unitCost = $line->unit_cost ?? $line->product->purchase_price ?? 0;
                $total    = $line->quantity * $unitCost;
            @endphp
            <tr>
                <td style="color:#c8c8c0; font-size:9px;">{{ $index + 1 }}</td>
                <td>
                    <div class="product-name">{{ $line->product->name }}</div>
                    <div class="product-ref">Réf : {{ $line->product->reference }}</div>
                </td>
                <td style="text-align:center;">
                    <span class="qty-badge-green">{{ $line->quantity }}</span>
                </td>
                <td style="text-align:right; font-size:9px; color:#9a9a90;">
                    {{ number_format($unitCost, 0, ',', ' ') }} FCFA
                </td>
                <td style="text-align:right; font-weight:700; color:#141412;">
                    {{ number_format($total, 0, ',', ' ') }} FCFA
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="totals-row">
                <td colspan="2">TOTAL</td>
                <td style="text-align:center; color:#1a7a4a;">
                    {{ $transfer->lines->sum('quantity') }} articles
                </td>
                <td colspan="2" style="text-align:right;">
                    <span class="total-value">
                        {{ number_format($transfer->total_value ?? $transfer->lines->sum(fn($l) => $l->quantity * ($l->unit_cost ?? $l->product->purchase_price ?? 0)), 0, ',', ' ') }}
                        FCFA
                    </span>
                </td>
            </tr>
        </tfoot>
    </table>

    {{-- NOTES --}}
    @if($transfer->notes)
    <div class="notes-box">
        <div class="notes-label">Notes</div>
        <div class="notes-text">{{ $transfer->notes }}</div>
    </div>
    @endif

    {{-- SIGNATURES --}}
    <table class="signatures">
        <tr>
            <td class="sig-cell">
                <div class="sig-label">Expéditeur</div>
                <div class="sig-name">{{ $transfer->shippedBy?->name ?? '________________' }}</div>
            </td>
            <td class="sig-cell">
                <div class="sig-label">Approbateur</div>
                <div class="sig-name">{{ $transfer->approvedBy?->name ?? '________________' }}</div>
            </td>
            <td class="sig-cell">
                <div class="sig-label">Réceptionnaire</div>
                <div class="sig-name">{{ $transfer->receivedBy?->name ?? '________________' }}</div>
            </td>
        </tr>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        Document généré le {{ now()->format('d/m/Y à H:i') }} · {{ config('app.name') }} · Bon de Transfert {{ $transfer->reference }}
    </div>

</body>
</html>