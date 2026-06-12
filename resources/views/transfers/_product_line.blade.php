{{-- resources/views/transfers/_product_line.blade.php --}}
@props(['index', 'product' => null, 'products'])

@php
    $selectedId    = old("products.$index.product_id", $product['product_id'] ?? null);
    $selectedProd  = $selectedId ? $products->firstWhere('id', $selectedId) : null;
    $stockQty      = $selectedProd?->stock_qty ?? null;
    $purchasePrice = $selectedProd?->purchase_price ?? null;
    $unit          = $selectedProd?->unit ?? 'unité';

    $stockClass = '';
    $stockLabel = '—';
    if ($selectedProd) {
        $stockLabel = number_format($stockQty, 0, ',', ' ') . ' ' . $unit;
        if ($stockQty === 0)       $stockClass = 'is-empty';
        elseif ($stockQty <= 10)   $stockClass = 'is-low';
    }

    $priceLabel = $selectedProd && $purchasePrice
        ? number_format($purchasePrice, 0, ',', ' ') . ' FCFA'
        : '—';
@endphp

<div class="product-line" data-index="{{ $index }}">

    {{-- ── Produit ── --}}
    <div class="field">
        <label class="field-label">
            Produit <span class="field-required">*</span>
        </label>
        <div class="field-select-wrap">
            <select
                name="products[{{ $index }}][product_id]"
                class="field-select"
                required
                onchange="updateLineInfo(this)"
            >
                <option value="">Sélectionner un produit…</option>
                @foreach($products as $p)
                    <option
                        value="{{ $p->id }}"
                        data-stock="{{ $p->stock_qty }}"
                        data-price="{{ $p->purchase_price ?? 0 }}"
                        data-unit="{{ $p->unit ?? 'unité' }}"
                        {{ $selectedId == $p->id ? 'selected' : '' }}
                    >
                        [{{ $p->reference }}] {{ $p->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="product-line-info">
            <span class="info-pill pill-stock {{ $stockClass }}">Stock : {{ $stockLabel }}</span>
            <span class="info-pill pill-price">Prix : {{ $priceLabel }}</span>
        </div>
    </div>

    {{-- ── Quantité ── --}}
    <div class="field">
        <label class="field-label">
            Quantité <span class="field-required">*</span>
        </label>
        <input
            type="number"
            name="products[{{ $index }}][quantity]"
            class="field-input quantity-input"
            value="{{ old("products.$index.quantity", $product['quantity'] ?? 1) }}"
            min="1"
            @if($selectedProd) max="{{ $stockQty }}" @endif
            required
            oninput="updateTotals()"
        >
    </div>

    {{-- ── Supprimer ── --}}
    <button type="button" class="remove-line-btn" onclick="removeProductLine(this)" title="Retirer cette ligne">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>

</div>