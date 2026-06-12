{{-- resources/views/pdf/products/list.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Catalogue Produits - {{ $entity->name }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .logo { max-width: 150px; margin-bottom: 10px; }
        .company-name { font-size: 18px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f5f5f5; font-weight: bold; }
        .footer { margin-top: 20px; text-align: center; font-size: 10px; color: #666; }
        .low-stock { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        @if($entity->logo_path)
            <img src="{{ public_path('storage/' . $entity->logo_path) }}" class="logo">
        @endif
        <div class="company-name">{{ $entity->name }}</div>
        <div>Catalogue Produits</div>
        <div>Généré le : {{ $generatedAt->format('d/m/Y à H:i') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Référence</th>
                <th>Produit</th>
                <th>Catégorie</th>
                <th>Magasin</th>
                <th>Prix Achat</th>
                <th>Prix Vente</th>
                <th>Stock</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->reference }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category?->name ?? '-' }}</td>
                <td>{{ $product->magasin->name }}</td>
                <td>{{ number_format($product->purchase_price, 2) }} MAD</td>
                <td>{{ number_format($product->sale_price, 2) }} MAD</td>
                <td class="{{ $product->isLowStock() ? 'low-stock' : '' }}">
                    {{ $product->stock_qty }}
                </td>
                <td>{{ $product->is_active ? 'Actif' : 'Inactif' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Document généré automatiquement par Gestion Com ERP</p>
        <p>Page 1 sur 1</p>
    </div>
</body>
</html>