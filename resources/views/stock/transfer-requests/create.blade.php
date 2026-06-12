{{-- resources/views/stock/transfer-requests/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Nouvelle Demande de Réapprovisionnement')

@push('styles')
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@300;400;500&display=swap');

:root {
    --white: #ffffff;
    --bg: #f7f7f5;
    --bg-subtle: #f0f0ec;
    --border: #e4e4de;
    --border-dark: #ccccc4;
    --ink: #141412;
    --ink-2: #4a4a44;
    --ink-3: #9a9a90;
    --ink-4: #c8c8c0;
    --indigo: #3d4eac;
    --indigo-lt: #eef0fb;
    --indigo-md: #c5caee;
    --green: #1a7a4a;
    --green-lt: #eaf5ef;
    --green-md: #a8d9bc;
    --red: #c0392b;
    --red-lt: #fdf0ee;
    --red-md: #f0b8b2;
    --amber: #b05c00;
    --amber-lt: #fdf4e7;
    --amber-md: #f2c98a;
    --r: 10px;
    --r-lg: 16px;
    --shadow-sm: 0 1px 3px rgba(0,0,0,.06);
    --shadow-md: 0 4px 16px rgba(0,0,0,.07);
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { background: var(--bg); color: var(--ink); font-family: 'DM Sans', sans-serif; font-size: 14px; line-height: 1.5; }

.db { max-width: 1000px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }

/* Header */
.db-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2.5rem;
    padding-bottom: 1.5rem;
    border-bottom: 2px solid var(--ink);
}
.db-overline {
    font-family: 'DM Mono';
    font-size: .6875rem;
    letter-spacing: .18em;
    text-transform: uppercase;
    color: var(--ink-3);
    display: block;
    margin-bottom: .25rem;
}
.db-title { font-family: 'Playfair Display'; font-size: 2.5rem; font-weight: 800; color: var(--ink); }
.db-title em { color: var(--indigo); font-style: italic; }

/* Buttons */
.ac-btn {
    font-family: 'DM Sans';
    font-size: .8rem;
    font-weight: 600;
    padding: .5rem 1.125rem;
    border-radius: var(--r);
    border: none;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: .375rem;
    transition: all .15s;
}
.ac-btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-md); }
.ac-btn-primary { background: var(--ink); color: var(--white); }
.ac-btn-ghost { background: transparent; color: var(--ink-3); border: 1px solid var(--border); }

/* Layout */
.grid-layout { display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; align-items: start; }
@media (max-width: 900px) { .grid-layout { grid-template-columns: 1fr; } }

/* Cards */
.card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 1.5rem;
    box-shadow: var(--shadow-sm);
    animation: fadeIn .4s ease both;
}
.card:nth-child(2) { animation-delay: .1s; }
.card-title {
    font-size: 1rem;
    font-weight: 700;
    color: var(--ink);
    margin-bottom: 1.25rem;
    display: flex;
    align-items: center;
    gap: .5rem;
}
.card-title .step-badge {
    width: 22px;
    height: 22px;
    background: var(--ink);
    color: var(--white);
    border-radius: 50%;
    font-size: .65rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

/* Form fields */
.field { margin-bottom: 1rem; }
label.field-label {
    display: block;
    font-family: 'DM Mono';
    font-size: .62rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--ink-3);
    margin-bottom: .4rem;
    font-weight: 500;
}
input[type="text"],
input[type="number"],
select,
textarea {
    width: 100%;
    padding: .625rem .875rem;
    border: 1px solid var(--border);
    border-radius: var(--r);
    font-family: 'DM Sans';
    font-size: .9rem;
    color: var(--ink-2);
    background: var(--bg);
    transition: border-color .15s, box-shadow .15s;
}
input:focus, select:focus, textarea:focus {
    outline: none;
    border-color: var(--indigo);
    box-shadow: 0 0 0 3px rgba(61,78,172,.08);
    background: var(--white);
}
textarea { resize: vertical; min-height: 90px; }

/* Info banner */
.info-banner {
    background: var(--indigo-lt);
    border: 1px solid var(--indigo-md);
    color: var(--indigo);
    padding: .875rem 1rem;
    border-radius: var(--r);
    margin-bottom: 1.75rem;
    font-size: .875rem;
    display: flex;
    gap: .75rem;
    align-items: flex-start;
    line-height: 1.5;
}
.info-banner svg { width: 1.1rem; height: 1.1rem; flex-shrink: 0; margin-top: .1rem; }

/* Alert errors */
.alert-error {
    background: var(--red-lt);
    border: 1px solid var(--red-md);
    color: var(--red);
    padding: 1rem;
    border-radius: var(--r);
    margin-bottom: 1.5rem;
    font-size: .875rem;
}
.alert-error ul { list-style: disc; padding-left: 1.25rem; margin-top: .5rem; }

/* Product search + list */
.product-search-wrap { position: relative; margin-bottom: .875rem; }
.search-icon {
    position: absolute;
    left: .75rem;
    top: 50%;
    transform: translateY(-50%);
    color: var(--ink-4);
    width: .9rem;
    height: .9rem;
    pointer-events: none;
}
#productSearch { padding-left: 2.25rem; }

.product-list {
    max-height: 340px;
    overflow-y: auto;
    border: 1px solid var(--border);
    border-radius: var(--r);
    background: var(--white);
}
.product-list::-webkit-scrollbar { width: 4px; }
.product-list::-webkit-scrollbar-track { background: transparent; }
.product-list::-webkit-scrollbar-thumb { background: var(--border-dark); border-radius: 2px; }

.product-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: .7rem 1rem;
    border-bottom: 1px solid var(--border);
    cursor: pointer;
    transition: background .12s;
    gap: .75rem;
}
.product-item:last-child { border-bottom: none; }
.product-item:hover { background: var(--indigo-lt); }
.product-item:hover .add-hint { opacity: 1; }

.product-info { flex: 1; min-width: 0; }
.product-info h4 {
    font-size: .875rem;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: .15rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.product-ref {
    font-family: 'DM Mono';
    font-size: .65rem;
    color: var(--ink-4);
}
.product-stock-badge {
    font-size: .7rem;
    font-weight: 700;
    padding: .2rem .5rem;
    border-radius: 5px;
    white-space: nowrap;
    flex-shrink: 0;
}
.stock-ok { color: var(--green); background: var(--green-lt); }
.stock-low { color: var(--amber); background: var(--amber-lt); }
.stock-zero { color: var(--red); background: var(--red-lt); }

.add-hint {
    font-size: .65rem;
    color: var(--indigo);
    opacity: 0;
    transition: opacity .15s;
    flex-shrink: 0;
}

.empty-state {
    padding: 2rem;
    text-align: center;
    color: var(--ink-4);
    font-size: .875rem;
}

/* Cart table */
.cart-section { margin-top: 1.5rem; border-top: 1px solid var(--border); padding-top: 1.25rem; }
.cart-section-title {
    font-family: 'DM Mono';
    font-size: .62rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--ink-3);
    margin-bottom: .75rem;
}

.cart-table { width: 100%; border-collapse: collapse; }
.cart-table th {
    text-align: left;
    font-family: 'DM Mono';
    font-size: .58rem;
    text-transform: uppercase;
    letter-spacing: .08em;
    color: var(--ink-4);
    padding: .375rem .5rem;
    border-bottom: 1px solid var(--border);
}
.cart-table td {
    padding: .6rem .5rem;
    border-bottom: 1px solid var(--bg-subtle);
    vertical-align: middle;
}
.cart-item-name { font-size: .875rem; font-weight: 600; color: var(--ink); }

.qty-control {
    display: inline-flex;
    align-items: center;
    gap: .25rem;
    background: var(--bg-subtle);
    border-radius: var(--r);
    padding: .2rem .3rem;
}
.qty-btn {
    width: 22px;
    height: 22px;
    border: none;
    background: var(--white);
    border-radius: 6px;
    cursor: pointer;
    font-size: .85rem;
    font-weight: 700;
    color: var(--ink-2);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background .12s, color .12s;
    line-height: 1;
}
.qty-btn:hover { background: var(--ink); color: var(--white); }
.qty-value {
    font-family: 'DM Mono';
    font-size: .8rem;
    font-weight: 500;
    color: var(--ink);
    min-width: 1.5rem;
    text-align: center;
}
.btn-remove {
    background: none;
    border: none;
    cursor: pointer;
    color: var(--ink-4);
    font-size: 1rem;
    line-height: 1;
    padding: .25rem;
    border-radius: 4px;
    transition: color .12s, background .12s;
    display: flex;
    align-items: center;
}
.btn-remove:hover { color: var(--red); background: var(--red-lt); }

/* Summary */
.summary-rows { margin-bottom: 1.25rem; }
.summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: .5rem 0;
    border-bottom: 1px solid var(--bg-subtle);
    font-size: .875rem;
    color: var(--ink-2);
}
.summary-row:last-child { border-bottom: none; }
.summary-row strong { font-weight: 700; color: var(--ink); }

/* Sticky sidebar */
.sidebar-sticky { position: sticky; top: 1.5rem; }

/* Submit button states */
#submitBtn { width: 100%; justify-content: center; margin-top: 1rem; position: relative; overflow: hidden; }
#submitBtn:disabled { opacity: .45; cursor: not-allowed; transform: none !important; box-shadow: none !important; }

.empty-cart-hint {
    text-align: center;
    font-size: .8rem;
    color: var(--ink-4);
    margin-top: 1rem;
    padding: .75rem;
    border: 1px dashed var(--border-dark);
    border-radius: var(--r);
}

/* Destination tag */
.dest-tag {
    display: inline-flex;
    align-items: center;
    gap: .375rem;
    background: var(--green-lt);
    color: var(--green);
    border: 1px solid var(--green-md);
    border-radius: var(--r);
    padding: .4rem .75rem;
    font-size: .8rem;
    font-weight: 600;
    margin-bottom: 1.25rem;
}
.dest-tag svg { width: .85rem; height: .85rem; }

@keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
@keyframes slideIn { from { opacity: 0; transform: translateX(-6px); } to { opacity: 1; transform: translateX(0); } }
.cart-row-enter { animation: slideIn .2s ease both; }
</style>
@endpush

@section('content')
<div class="db">

    {{-- Header --}}
    <header class="db-header">
        <div>
            <span class="db-overline">// Stock · Demandes de transfert</span>
            <h1 class="db-title">Demander un <em>Réapprovisionnement</em></h1>
        </div>
        <a href="{{ route('stock.transfer-requests.index') }}" class="ac-btn ac-btn-ghost">
            ← Retour
        </a>
    </header>

    {{-- Errors --}}
    @if ($errors->any())
        <div class="alert-error">
            <strong>⚠️ Erreurs de validation :</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Info banner --}}
    <div class="info-banner">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <div>
            Sélectionnez les articles dont vous avez besoin. Un administrateur choisira le magasin source et approuvera la demande.
        </div>
    </div>

    {{-- Form --}}
    <form action="{{ route('stock.transfer-requests.store') }}" method="POST" id="createForm">
        @csrf
        {{-- to_magasin_id est forcé côté contrôleur (magasin de l'utilisateur connecté) --}}
        {{-- from_magasin_id sera défini par l'admin à l'approbation --}}
        <div id="hiddenInputs"></div>

        <div class="grid-layout">

            {{-- ═══════════════════════════════════ COLONNE GAUCHE --}}
            <div class="card">
                <div class="card-title">
                    <span class="step-badge">1</span>
                    Sélectionner les articles
                </div>

                {{-- Destination tag --}}
                <div class="dest-tag">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Destination : {{ auth()->user()->magasin->name ?? 'Votre magasin' }}
                </div>

                {{-- Search --}}
                <div class="product-search-wrap">
                    <svg class="search-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" id="productSearch" placeholder="Rechercher un produit..." onkeyup="filterProducts()">
                </div>

                {{-- Product list --}}
                <div class="product-list" id="productList">
                    @forelse($products as $prod)
                        @php
                            $qty = $prod->stock_qty ?? 0;
                            $badgeClass = $qty === 0 ? 'stock-zero' : ($qty < 5 ? 'stock-low' : 'stock-ok');
                            $badgeLabel = $qty === 0 ? 'Rupture' : ($qty < 5 ? $qty . ' restant' : $qty . ' en stock');
                        @endphp
                        <div class="product-item"
                             onclick="addToCart({{ $prod->id }}, '{{ addslashes($prod->name) }}', {{ $qty }})"
                             data-search="{{ strtolower($prod->name . ' ' . $prod->reference) }}">
                            <div class="product-info">
                                <h4>{{ $prod->name }}</h4>
                                <div class="product-ref">{{ $prod->reference }}</div>
                            </div>
                            <span class="product-stock-badge {{ $badgeClass }}">{{ $badgeLabel }}</span>
                            <span class="add-hint">+ Ajouter</span>
                        </div>
                    @empty
                        <div class="empty-state">Aucun produit disponible.</div>
                    @endforelse
                </div>

                {{-- Cart --}}
                <div class="cart-section" id="cartSection" style="display: none;">
                    <div class="cart-section-title">Articles sélectionnés</div>
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th style="width: 110px; text-align: center;">Quantité</th>
                                <th style="width: 36px;"></th>
                            </tr>
                        </thead>
                        <tbody id="cartItems"></tbody>
                    </table>
                </div>

                <div id="emptyCartHint" class="empty-cart-hint">
                    Cliquez sur un produit ci-dessus pour l'ajouter à votre demande.
                </div>
            </div>

            {{-- ═══════════════════════════════════ COLONNE DROITE --}}
            <div class="sidebar-sticky">
                <div class="card">
                    <div class="card-title">
                        <span class="step-badge">2</span>
                        Finalisation
                    </div>

                    {{-- Summary --}}
                    <div class="summary-rows">
                        <div class="summary-row">
                            <span>Articles distincts</span>
                            <strong id="totalItems">0</strong>
                        </div>
                        <div class="summary-row">
                            <span>Quantité totale</span>
                            <strong id="totalQty">0</strong>
                        </div>
                    </div>

                    {{-- Justification --}}
                    <div class="field">
                        <label class="field-label">Motif de la demande *</label>
                        <textarea
                            name="justification"
                            id="justification"
                            placeholder="Ex : Rupture imminente, forte demande client, stock insuffisant..."
                            required
                        >{{ old('justification') }}</textarea>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="ac-btn ac-btn-primary" id="submitBtn" disabled>
                        <svg style="width:.9rem;height:.9rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        Envoyer la demande
                    </button>

                    <p style="font-size:.75rem; color: var(--ink-4); text-align:center; margin-top:.75rem; line-height: 1.4;">
                        La demande sera transmise à un administrateur pour approbation.
                    </p>
                </div>
            </div>

        </div>
    </form>
</div>

<script>
    let cart = {};

    document.addEventListener('DOMContentLoaded', function () {

        // ── Restauration du panier en cas d'erreur de validation ──
        const oldProducts = @json(old('products') ?? []);

        if (oldProducts.length > 0) {
            oldProducts.forEach(function (item) {
                const id  = parseInt(item.product_id);
                const qty = parseInt(item.quantity) || 1;

                const el = document.querySelector(`.product-item[onclick*="addToCart(${id},"]`);
                let name  = 'Produit #' + id;
                let stock = 0;

                if (el) {
                    name  = el.querySelector('h4').innerText.trim();
                    const badge = el.querySelector('.product-stock-badge');
                    if (badge) stock = parseInt(badge.innerText.replace(/[^0-9]/g, '')) || 0;
                }

                cart[id] = { id, name, stock, qty };
            });
            renderCart();
        }

        // ── Soumission ──
        document.getElementById('createForm').addEventListener('submit', function (e) {
            renderCart(); // Regénère les inputs cachés

            if (Object.keys(cart).length === 0) {
                e.preventDefault();
                alert('⚠️ Veuillez ajouter au moins un article avant d\'envoyer la demande.');
                return false;
            }
        });
    });

    // ── Filtre recherche ──
    function filterProducts() {
        const q = document.getElementById('productSearch').value.toLowerCase().trim();
        let visible = 0;
        document.querySelectorAll('.product-item').forEach(function (el) {
            const match = !q || el.dataset.search.includes(q);
            el.style.display = match ? 'flex' : 'none';
            if (match) visible++;
        });
    }

    // ── Ajouter au panier ──
    function addToCart(id, name, stock) {
        if (cart[id]) {
            cart[id].qty++;
        } else {
            cart[id] = { id, name, stock: stock || 0, qty: 1 };
        }
        renderCart();

        // Flash visuel sur l'article dans la liste
        const el = document.querySelector(`.product-item[onclick*="addToCart(${id},"]`);
        if (el) {
            el.style.transition = 'background .1s';
            el.style.background = 'var(--indigo-lt)';
            setTimeout(function () { el.style.background = ''; }, 300);
        }
    }

    function removeFromCart(id) {
        delete cart[id];
        renderCart();
    }

    function updateQty(id, delta) {
        if (!cart[id]) return;
        const next = cart[id].qty + delta;
        if (next <= 0) {
            removeFromCart(id);
        } else {
            cart[id].qty = next;
            renderCart();
        }
    }

    // ── Rendu complet ──
    function renderCart() {
        const tbody      = document.getElementById('cartItems');
        const hiddenDiv  = document.getElementById('hiddenInputs');
        const section    = document.getElementById('cartSection');
        const hint       = document.getElementById('emptyCartHint');
        const totalItems = document.getElementById('totalItems');
        const totalQty   = document.getElementById('totalQty');
        const submitBtn  = document.getElementById('submitBtn');

        tbody.innerHTML     = '';
        hiddenDiv.innerHTML = '';

        const keys = Object.keys(cart);

        if (keys.length === 0) {
            section.style.display = 'none';
            hint.style.display    = 'block';
            submitBtn.disabled    = true;
            totalItems.innerText  = '0';
            totalQty.innerText    = '0';
            return;
        }

        section.style.display = 'block';
        hint.style.display    = 'none';
        submitBtn.disabled    = false;

        let sumQty = 0;
        let index  = 0;

        keys.forEach(function (key) {
            const item = cart[key];
            sumQty += item.qty;

            // ── Ligne tableau ──
            const tr = document.createElement('tr');
            tr.className = 'cart-row-enter';
            tr.innerHTML =
                '<td class="cart-item-name">' + escapeHtml(item.name) + '</td>' +
                '<td style="text-align:center;">' +
                    '<div class="qty-control">' +
                        '<button type="button" class="qty-btn" onclick="updateQty(' + item.id + ', -1)">−</button>' +
                        '<span class="qty-value">' + item.qty + '</span>' +
                        '<button type="button" class="qty-btn" onclick="updateQty(' + item.id + ', 1)">+</button>' +
                    '</div>' +
                '</td>' +
                '<td style="text-align:right;">' +
                    '<button type="button" class="btn-remove" onclick="removeFromCart(' + item.id + ')" title="Retirer">' +
                        '<svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">' +
                            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>' +
                        '</svg>' +
                    '</button>' +
                '</td>';
            tbody.appendChild(tr);

            // ── Inputs cachés ──
            const inputId       = document.createElement('input');
            inputId.type        = 'hidden';
            inputId.name        = 'products[' + index + '][product_id]';
            inputId.value       = item.id;
            hiddenDiv.appendChild(inputId);

            const inputQty      = document.createElement('input');
            inputQty.type       = 'hidden';
            inputQty.name       = 'products[' + index + '][quantity]';
            inputQty.value      = item.qty;
            hiddenDiv.appendChild(inputQty);

            index++;
        });

        totalItems.innerText = keys.length;
        totalQty.innerText   = sumQty;
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }
</script>
@endsection