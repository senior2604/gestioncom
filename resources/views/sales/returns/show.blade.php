{{-- resources/views/sales/returns/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Avoir #' . $saleReturn->reference)

@push('styles')
<style>
:root {
    --white: #ffffff; --bg: #f7f7f5; --border: #e4e4de;
    --ink: #141412; --ink-3: #9a9a90;
    --green: #1a7a4a; --green-lt: #eaf5ef;
    --indigo: #3d4eac; --indigo-lt: #eef0fb;
    --r: 10px; --r-lg: 16px;
}
body { background: var(--bg); color: var(--ink); font-family: 'DM Sans', sans-serif; }
.db { max-width: 800px; margin: 2rem auto; padding: 2rem; }
.card { background: var(--white); border: 1px solid var(--border); border-radius: var(--r-lg); padding: 2rem; margin-bottom: 1.5rem; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
.header-box { text-align: center; border-bottom: 2px solid var(--ink); padding-bottom: 1.5rem; margin-bottom: 1.5rem; }
.badge { display: inline-block; padding: 0.25rem 0.75rem; border-radius: 100px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; font-family: 'DM Mono', monospace; }
.badge-success { background: var(--green-lt); color: var(--green); }
.info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem; }
.info-item label { display: block; font-size: 0.7rem; color: var(--ink-3); text-transform: uppercase; font-family: 'DM Mono', monospace; margin-bottom: 0.25rem; }
.info-item span { font-weight: 600; font-size: 0.95rem; }
table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
th { text-align: left; font-size: 0.7rem; text-transform: uppercase; color: var(--ink-3); padding: 0.75rem 0.5rem; border-bottom: 2px solid var(--border); font-family: 'DM Mono', monospace; }
td { padding: 0.75rem 0.5rem; border-bottom: 1px solid var(--bg); font-size: 0.9rem; }
.total-box { background: var(--bg); padding: 1.5rem; border-radius: var(--r); text-align: right; margin-top: 1.5rem; }
.total-amount { font-size: 2rem; font-weight: 800; color: var(--green); font-family: 'Playfair Display', serif; }
.btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.6rem 1.2rem; border-radius: var(--r); border: none; cursor: pointer; font-weight: 600; text-decoration: none; transition: all 0.15s; }
.btn-primary { background: var(--ink); color: white; }
.btn-ghost { background: transparent; color: var(--ink-3); border: 1px solid var(--border); }
.actions { margin-top: 2rem; display: flex; gap: 1rem; justify-content: center; }
@media print {
    .actions, .btn { display: none; }
    body { background: white; }
    .card { box-shadow: none; border: none; }
}
</style>
@endpush

@section('content')
<div class="db">
    <div class="card">
        {{-- En-tête --}}
        <div class="header-box">
            <span style="font-size:0.8rem; color:var(--ink-3); text-transform:uppercase; letter-spacing:1px;">Bon d'Avoir</span>
            <h1 style="margin:0.5rem 0; font-family:'Playfair Display',serif; font-size:2.5rem;">#{{ $saleReturn->reference }}</h1>
            <span class="badge badge-success">
                {{ ucfirst($saleReturn->status) }}
            </span>
            <p style="margin-top:0.5rem; color:var(--ink-3); font-size:0.9rem;">
                Émis le {{ $saleReturn->created_at->format('d/m/Y à H:i') }}
            </p>
        </div>

        {{-- Infos Générales --}}
        <div class="info-grid">
            <div class="info-item">
                <label>Vente Originale</label>
                <span>
                    <a href="{{ route('sales.receipt', $saleReturn->originalSale) }}" style="color:var(--indigo); text-decoration:none;">
                        #{{ $saleReturn->originalSale->reference }}
                    </a>
                </span>
            </div>
            <div class="info-item">
                <label>Client</label>
                <span>{{ $saleReturn->client->name ?? 'Client Comptoir' }}</span>
            </div>
            <div class="info-item">
                <label>Magasin</label>
                <span>{{ $saleReturn->magasin->name }}</span>
            </div>
            <div class="info-item">
                <label>Émis par</label>
                <span>{{ $saleReturn->user->name }}</span>
            </div>
            @if($saleReturn->reason)
            <div class="info-item" style="grid-column: span 2;">
                <label>Motif du retour</label>
                <span style="font-style:italic; color:var(--ink-3);">{{ $saleReturn->reason }}</span>
            </div>
            @endif
        </div>

        {{-- Liste des articles retournés --}}
        <h3 style="border-bottom:1px solid var(--border); padding-bottom:0.5rem; margin-top:2rem;">Articles Retournés</h3>
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th style="text-align:center;">Qté</th>
                    <th style="text-align:center;">État</th>
                    <th style="text-align:right;">Prix Unit.</th>
                    <th style="text-align:right;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($saleReturn->lines as $line)
                <tr>
                    <td>
                        <strong>{{ $line->product->name }}</strong><br>
                        <small style="color:var(--ink-3);">Ref: {{ $line->product->reference }}</small>
                    </td>
                    <td style="text-align:center;">{{ $line->quantity }}</td>
                    <td style="text-align:center;">
                        @if($line->condition === 'good')
                            <span style="color:var(--green);">✅ Bon</span>
                        @elseif($line->condition === 'damaged')
                            <span style="color:orange;">⚠️ Abîmé</span>
                        @else
                            <span style="color:var(--red);">❌ Périmé</span>
                        @endif
                    </td>
                    <td style="text-align:right;">{{ number_format($line->unit_price, 0,',',' ') }}</td>
                    <td style="text-align:right; font-weight:600;">{{ number_format($line->subtotal, 0,',',' ') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Total --}}
        <div class="total-box">
            <div style="font-size:0.9rem; color:var(--ink-3); margin-bottom:0.5rem;">MONTANT TOTAL DE L'AVOIR</div>
            <div class="total-amount">{{ number_format($saleReturn->total_amount, 0,',',' ') }} FCFA</div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="actions">
        <a href="{{ route('sales.returns.print', $saleReturn) }}" target="_blank" class="btn btn-primary">
            🖨️ Imprimer l'Avoir
        </a>
        <a href="{{ route('sales.receipt', $saleReturn->originalSale) }}" class="btn btn-ghost">
            ← Retour à la vente
        </a>
    </div>
</div>
@endsection