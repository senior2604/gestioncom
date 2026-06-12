{{-- resources/views/stock/inventory/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Inventaire Physique')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Inventaire Physique</h1>
            <p class="mt-1 text-sm text-gray-500">Comptage et ajustement des stocks (Section 7)</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('stock.inventory.report') }}" 
               class="px-4 py-2 text-sm font-medium text-blue-700 bg-blue-50 rounded-md hover:bg-blue-100">
                📊 Rapport d'Inventaire
            </a>
        </div>
    </div>

    <!-- Sélection Magasin -->
    <div class="bg-white rounded-lg shadow p-4">
        <form method="GET" action="{{ route('stock.inventory.index') }}" class="flex items-end gap-4">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700">Magasin</label>
                <select name="magasin" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    @foreach($magasins as $magasin)
                        <option value="{{ $magasin->id }}" {{ $magasinId == $magasin->id ? 'selected' : '' }}>
                            {{ $magasin->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-gray-800 rounded-md hover:bg-gray-900">
                Charger les produits
            </button>
        </form>
    </div>

    <!-- Formulaire d'Ajustement -->
    <form action="{{ route('stock.inventory.adjust') }}" method="POST" class="bg-white rounded-lg shadow">
        @csrf
        <input type="hidden" name="magasin_id" value="{{ $magasinId }}">

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produit</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Référence</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Stock Théorique</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Stock Compté</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Écart</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Motif</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($products as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $product->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $product->reference }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-600">
                            {{ $product->stock_qty }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                            <input type="number" name="counted_{{ $product->id }}" 
                                   value="{{ $product->counted_qty ?? $product->stock_qty }}" 
                                   min="0"
                                   class="w-24 text-right rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm counted-input"
                                   data-theoretical="{{ $product->stock_qty }}"
                                   onchange="calculateVariance(this)">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium variance-cell">
                            @if($product->variance !== null)
                                <span class="{{ $product->variance > 0 ? 'text-green-600' : ($product->variance < 0 ? 'text-red-600' : 'text-gray-600') }}">
                                    {{ $product->variance > 0 ? '+' : '' }}{{ $product->variance }}
                                </span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <input type="text" name="reason_{{ $product->id }}" 
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                   placeholder="Motif si écart...">
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            Aucun produit dans ce magasin
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Footer -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex items-center justify-end gap-3">
            <a href="{{ route('stock.inventory.index') }}" 
               class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                Réinitialiser
            </a>
            <button type="submit" 
                    class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">
                Enregistrer les Ajustements
            </button>
        </div>
    </form>

    <!-- Résumé des Écarts -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Résumé des Écarts</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="text-center p-4 bg-green-50 rounded-lg">
                <p class="text-sm text-gray-500">Excédents</p>
                <p class="text-2xl font-bold text-green-600" id="total-positive">0</p>
            </div>
            <div class="text-center p-4 bg-red-50 rounded-lg">
                <p class="text-sm text-gray-500">Manquants</p>
                <p class="text-2xl font-bold text-red-600" id="total-negative">0</p>
            </div>
            <div class="text-center p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-500">Écart Net</p>
                <p class="text-2xl font-bold text-gray-900" id="total-net">0</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function calculateVariance(input) {
    const theoretical = parseInt(input.dataset.theoretical) || 0;
    const counted = parseInt(input.value) || 0;
    const variance = counted - theoretical;
    
    const row = input.closest('tr');
    const varianceCell = row.querySelector('.variance-cell');
    
    if (variance !== 0) {
        varianceCell.innerHTML = `<span class="${variance > 0 ? 'text-green-600' : 'text-red-600'}">${variance > 0 ? '+' : ''}${variance}</span>`;
    } else {
        varianceCell.innerHTML = '<span class="text-gray-400">-</span>';
    }
    
    updateSummary();
}

function updateSummary() {
    let positive = 0, negative = 0;
    
    document.querySelectorAll('.counted-input').forEach(input => {
        const theoretical = parseInt(input.dataset.theoretical) || 0;
        const counted = parseInt(input.value) || 0;
        const variance = counted - theoretical;
        
        if (variance > 0) positive += variance;
        else if (variance < 0) negative += Math.abs(variance);
    });
    
    document.getElementById('total-positive').textContent = positive;
    document.getElementById('total-negative').textContent = negative;
    document.getElementById('total-net').textContent = positive - negative;
}

updateSummary();
</script>
@endpush
@endsection