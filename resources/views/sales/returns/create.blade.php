{{-- resources/views/sales/returns/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Nouveau Retour - ' . $sale->reference)

@push('styles')
<style>
/* On réutilise tes variables de design habituelles */
:root {
    --white: #ffffff; --bg: #f7f7f5; --bg-subtle: #f0f0ec;
    --border: #e4e4de; --border-dark: #ccccc4;
    --ink: #141412; --ink-2: #4a4a44; --ink-3: #9a9a90;
    --indigo: #3d4eac; --indigo-lt: #eef0fb;
    --green: #1a7a4a; --green-lt: #eaf5ef;
    --red: #c0392b; --red-lt: #fdf0ee; --amber: #b05c00; --amber-lt: #fdf4e7;
    --r: 10px; --r-lg: 16px;
}
body { background: var(--bg); color: var(--ink); font-family: 'DM Sans', sans-serif; }
.db { max-width: 900px; margin: 2rem auto; padding: 2rem; }
.card { background: var(--white); border: 1px solid var(--border); border-radius: var(--r-lg); padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
.card h3 { margin-top: 0; font-family: 'Playfair Display', serif; font-size: 1.25rem; color: var(--ink); border-bottom: 2px solid var(--ink); padding-bottom: 0.5rem; margin-bottom: 1rem; }
.btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.6rem 1.2rem; border-radius: var(--r); border: none; cursor: pointer; font-weight: 600; text-decoration: none; transition: all 0.15s; }
.btn-primary { background: var(--ink); color: white; }
.btn-success { background: var(--green); color: white; width: 100%; justify-content: center; font-size: 1rem; padding: 0.8rem; }
.btn-ghost { background: transparent; color: var(--ink-3); border: 1px solid var(--border); }
.btn:hover { transform: translateY(-1px); opacity: 0.9; }
.form-control { width: 100%; padding: 0.5rem; border: 1px solid var(--border); border-radius: var(--r); font-family: 'DM Sans', sans-serif; }
.form-control:focus { outline: none; border-color: var(--indigo); box-shadow: 0 0 0 2px rgba(61,78,172,0.1); }
table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
th { text-align: left; font-size: 0.7rem; text-transform: uppercase; color: var(--ink-3); padding: 0.5rem; border-bottom: 1px solid var(--border); font-family: 'DM Mono', monospace; }
td { padding: 0.75rem 0.5rem; border-bottom: 1px solid var(--bg-subtle); vertical-align: middle; }
.alert-error { background: var(--red-lt); color: var(--red); padding: 1rem; border-radius: var(--r); border: 1px solid var(--red); margin-bottom: 1.5rem; }
.alert-error ul { margin: 0.5rem 0 0 1.25rem; padding: 0; }
.info-box { background: var(--amber-lt); color: var(--amber); padding: 1rem; border-radius: var(--r); margin-bottom: 1.5rem; border-left: 4px solid var(--amber); font-size: 0.9rem; }
</style>
@endpush

@section('content')
<div class="db">
    <header style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
        <div>
            <span style="font-size:0.8rem; color:var(--ink-3); text-transform:uppercase; font-family:'DM Mono',monospace;">Retour Client / Avoir</span>
            <h1 style="margin:0.25rem 0 0; font-family:'Playfair Display',serif; font-size:2rem;">Créer un avoir pour #{{ $sale->reference }}</h1>
            <p style="color:var(--ink-3); margin:0.5rem 0 0;">Client: {{ $sale->client->name ?? 'Client Comptoir' }} | Date: {{ $sale->created_at->format('d/m/Y') }}</p>
        </div>
        <a href="{{ route('sales.receipt', $sale) }}" class="btn btn-ghost">← Annuler</a>
    </header>

    @if ($errors->any())
        <div class="alert-error">
            <strong>⚠️ Veuillez corriger les erreurs :</strong>
            <ul>
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('sales.returns.store', $sale) }}" method="POST">
        @csrf
        
        {{-- Liste des produits --}}
        <div class="card">
            <h3>1. Sélectionnez les articles à retourner</h3>
            @if($sale->lines->count() === 0)
                <p style="text-align:center; color:var(--ink-3); padding:2rem;">Aucun article dans cette vente.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th width="40%">Produit</th>
                            <th width="15%" style="text-align:center;">Prix Unit.</th>
                            <th width="15%" style="text-align:center;">Qté Achetée</th>
                            <th width="15%" style="text-align:center;">Qté à Retourner</th>
                            <th width="15%">État du produit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sale->lines as $line)
                            @php
                                // Calculer combien a déjà été retourné pour cette ligne
                                $alreadyReturned = \App\Models\SaleReturnLine::where('original_sale_line_id', $line->id)->sum('quantity');
                                $maxReturnable = $line->quantity - $alreadyReturned;
                            @endphp
                            
                            @if($maxReturnable > 0)
                            <tr>
                                <td>
                                    <strong>{{ $line->product->name }}</strong><br>
                                    <small style="color:var(--ink-3);">Ref: {{ $line->product->reference }}</small>
                                </td>
                                <td style="text-align:center;">{{ number_format($line->unit_price, 0,',',' ') }}</td>
                                <td style="text-align:center;">{{ $line->quantity }}</td>
                                <td style="text-align:center;">
                                    <input type="hidden" name="lines[{{ $loop->index }}][sale_line_id]" value="{{ $line->id }}">
                                    <input type="number" name="lines[{{ $loop->index }}][quantity]" min="1" max="{{ $maxReturnable }}" value="1" class="form-control" style="text-align:center;" required>
                                    <small style="font-size:0.65rem; color:var(--ink-3); display:block; margin-top:2px;">Max: {{ $maxReturnable }}</small>
                                </td>
                                <td>
                                    <select name="lines[{{ $loop->index }}][condition]" class="form-control" style="font-size:0.8rem;">
                                        <option value="good">✅ Bon état (Réintégré au stock)</option>
                                        <option value="damaged">⚠️ Abîmé (Perte/Déchets)</option>
                                        <option value="expired">❌ Périmé (Perte)</option>
                                    </select>
                                </td>
                            </tr>
                            @else
                            {{-- Ligne déjà totalement retournée --}}
                            <tr style="background:var(--bg-subtle); opacity:0.6;">
                                <td colspan="5" style="text-align:center; color:var(--ink-3); font-style:italic;">
                                    {{ $line->product->name }} (Déjà entièrement retourné)
                                </td>
                            </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            @endif
            <div class="info-box" style="margin-top:1rem;">
                💡 <strong>Note :</strong> Seuls les produits en "Bon état" seront automatiquement réintégrés dans votre stock vendable. Les produits abîmés seront logués comme pertes.
            </div>
        </div>

        {{-- Motif --}}
        <div class="card">
            <h3>2. Motif du retour</h3>
            <textarea name="reason" class="form-control" rows="3" placeholder="Ex: Le client s'est trompé de taille, Produit défectueux, Erreur de prix..." required></textarea>
        </div>

        <button type="submit" class="btn btn-success">
            ✅ Valider le retour et générer l'Avoir
        </button>
    </form>
</div>
@endsection