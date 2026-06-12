{{-- resources/views/stock/inventory/report.blade.php --}}
@extends('layouts.app')

@section('title', 'Rapport d\'Inventaire')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Rapport d'Inventaire</h1>
            <p class="mt-1 text-sm text-gray-500">Historique des ajustements (Section 7.5)</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('stock.inventory.report', ['format' => 'pdf']) }}" 
               class="px-4 py-2 text-sm font-medium text-red-700 bg-red-50 rounded-md hover:bg-red-100">
                Export PDF
            </a>
            <a href="{{ route('stock.inventory.report', ['format' => 'excel']) }}" 
               class="px-4 py-2 text-sm font-medium text-green-700 bg-green-50 rounded-md hover:bg-green-100">
                Export Excel
            </a>
        </div>
    </div>

    <!-- Filtres -->
    <div class="bg-white rounded-lg shadow p-4">
        <form method="GET" action="{{ route('stock.inventory.report') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Magasin</label>
                <select name="magasin" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    <option value="">Tous</option>
                    @foreach($magasins as $magasin)
                        <option value="{{ $magasin->id }}" {{ $magasinId == $magasin->id ? 'selected' : '' }}>
                            {{ $magasin->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Date début</label>
                <input type="date" name="start_date" value="{{ $startDate ?? '' }}" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Date fin</label>
                <input type="date" name="end_date" value="{{ $endDate ?? '' }}" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full inline-flex justify-center items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-gray-800 rounded-md hover:bg-gray-900">
                    Filtrer
                </button>
            </div>
        </form>
    </div>

    <!-- Tableau des Ajustements -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produit</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Magasin</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Stock Avant</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Stock Après</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Écart</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Motif</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Utilisateur</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($adjustments as $adjustment)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                        {{ $adjustment->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        {{ $adjustment->product->name }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                        {{ $adjustment->magasin->name }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-600">
                        {{ $adjustment->stock_before }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-600">
                        {{ $adjustment->stock_after }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium {{ $adjustment->stock_after - $adjustment->stock_before > 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $adjustment->stock_after - $adjustment->stock_before > 0 ? '+' : '' }}{{ $adjustment->stock_after - $adjustment->stock_before }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        {{ $adjustment->reason ?? '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                        {{ $adjustment->user->name }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                        Aucun ajustement d'inventaire trouvé
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection