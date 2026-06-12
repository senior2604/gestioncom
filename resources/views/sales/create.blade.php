{{-- resources/views/sales/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Nouvelle Vente')

@push('styles')
<style>
    :root {
        --white: #ffffff; --bg: #f7f7f5; --border: #e4e4de;
        --ink: #141412; --ink-2: #4a4a44; --ink-3: #9a9a90;
        --indigo: #3d4eac; --indigo-lt: #eef0fb;
        --green: #1a7a4a; --green-lt: #eaf5ef; --green-dark: #14532d;
        --red: #c0392b; --red-lt: #fdf0ee; --red-md: #f0b8b2;
        --amber: #b05c00; --amber-lt: #fffbeb;
        --r: 10px; --r-lg: 16px;
    }
    body { background: var(--bg); color: var(--ink); font-family: 'DM Sans', sans-serif; }
    
    .db { max-width: 1200px; margin: 0 auto; padding: 2rem; }
    .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 2px solid var(--ink); }
    .header h1 { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 800; margin: 0; }
    .header h1 em { color: var(--indigo); font-style: italic; }
    
    .layout { display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; }
    
    .card { background: var(--white); border: 1px solid var(--border); border-radius: var(--r-lg); padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
    .card-title { font-size: 1.1rem; font-weight: 700; margin-bottom: 1rem; display: flex; justify-content: space-between; align-items: center; }
    
    .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem; max-height: 500px; overflow-y: auto; padding-right: 0.5rem; }
    .product-item { border: 1px solid var(--border); border-radius: var(--r); padding: 1rem; cursor: pointer; transition: all 0.2s; position: relative; }
    .product-item:hover { border-color: var(--indigo); background: var(--indigo-lt); transform: translateY(-2px); }
    .product-name { font-weight: 600; font-size: 0.9rem; margin-bottom: 0.25rem; }
    .product-ref { font-family: 'DM Mono', monospace; font-size: 0.7rem; color: var(--ink-3); }
    .product-stock { position: absolute; top: 0.5rem; right: 0.5rem; background: var(--green-lt); color: var(--green); font-size: 0.65rem; font-weight: 700; padding: 0.2rem 0.4rem; border-radius: 4px; }
    
    .cart-lines { display: flex; flex-direction: column; gap: 0.5rem; max-height: 400px; overflow-y: auto; }
    .cart-line { display: flex; align-items: center; gap: 1rem; padding: 0.75rem; background: var(--bg); border-radius: var(--r); border: 1px solid var(--border); }
    .cart-line-info { flex: 1; }
    .cart-line-name { font-weight: 600; font-size: 0.9rem; }
    .cart-line-price { font-family: 'DM Mono', monospace; font-size: 0.8rem; color: var(--ink-3); }
    .cart-line-qty { display: flex; align-items: center; gap: 0.5rem; }
    .btn-remove { color: var(--red); background: none; border: none; cursor: pointer; font-size: 1.2rem; }
    
    .summary-row { display: flex; justify-content: space-between; margin-bottom: 0.75rem; font-size: 0.95rem; }
    .summary-total { border-top: 2px solid var(--border); padding-top: 1rem; margin-top: 1rem; font-size: 1.25rem; font-weight: 800; color: var(--ink); }
    .discount-row { color: var(--red); font-weight: 600; display: none; }
    
    .discount-block { margin: 1rem 0; padding: 1rem; background: var(--amber-lt); border: 1px dashed var(--amber); border-radius: var(--r); }
    .discount-label { font-size: 0.85rem; font-weight: 600; color: var(--amber); display: block; margin-bottom: 0.5rem; }
    .discount-inputs { display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem; }
    
    /* ══ NOUVEAU : Styles pour la section paiement ══ */
    .payment-section { margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--border); }
    .payment-type { display: flex; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 1rem; }
    .payment-type label { 
        display: flex; align-items: center; gap: 0.35rem; 
        font-size: 0.875rem; cursor: pointer; 
        padding: 0.4rem 0.75rem; border-radius: var(--r);
        border: 1px solid var(--border); background: var(--bg);
        transition: all 0.15s;
    }
    .payment-type label:hover { border-color: var(--indigo); background: var(--indigo-lt); }
    .payment-type input[type="radio"] { accent-color: var(--indigo); }
    
    .payment-field { margin-bottom: 1rem; display: none; }
    .payment-field.show { display: block; animation: fadeDown 0.2s ease; }
    @keyframes fadeDown { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: translateY(0); } }
    
    .payment-alert { 
        padding: 0.6rem 0.875rem; background: var(--amber-lt); 
        border: 1px solid var(--amber-md); border-radius: var(--r); 
        font-size: 0.8rem; color: var(--amber); margin-bottom: 1rem;
        display: none;
    }
    .payment-alert.show { display: block; }
    
    .btn { display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.75rem 1.5rem; border-radius: var(--r); font-weight: 600; cursor: pointer; border: none; transition: all 0.15s; text-decoration: none; }
    .btn-primary { background: var(--ink); color: white; width: 100%; font-size: 1rem; }
    .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
    .btn-ghost { background: transparent; color: var(--ink-3); border: 1px solid var(--border); }
    
    select, input[type="text"], input[type="number"], input[type="date"] { 
        width: 100%; padding: 0.6rem; border: 1px solid var(--border); 
        border-radius: var(--r); margin-bottom: 0; background: var(--bg); 
        box-sizing: border-box; font-family: 'DM Sans', sans-serif;
    }
    select:focus, input[type="text"]:focus, input[type="number"]:focus, input[type="date"]:focus {
        outline: none; border-color: var(--indigo); box-shadow: 0 0 0 3px rgba(61,78,172,0.08); background: var(--white);
    }

    #successToast {
        visibility: hidden;
        min-width: 350px;
        background-color: var(--green);
        color: #fff;
        text-align: center;
        border-radius: var(--r-lg);
        padding: 1.5rem;
        position: fixed;
        z-index: 1000;
        left: 50%;
        top: 10%;
        transform: translateX(-50%) translateY(-20px);
        box-shadow: 0 10px 25px rgba(26,122,74,0.4);
        opacity: 0;
        transition: opacity 0.4s, transform 0.4s;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
    }
    #successToast.show {
        visibility: visible;
        opacity: 1;
        transform: translateX(-50%) translateY(0);
    }
    #successToast h3 { margin: 0; font-family: 'Playfair Display', serif; font-size: 1.25rem; }
    #successToast p { margin: 0; font-family: 'DM Mono', monospace; font-size: 0.85rem; opacity: 0.9; }
    .toast-icon { width: 2.5rem; height: 2.5rem; fill: none; stroke: currentColor; stroke-width: 2; }

    @media (max-width: 900px) { .layout { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
<div class="db">

    @if ($errors->any())
        <div style="background: #fef2f2; border: 2px solid #ef4444; color: #b91c1c; padding: 1.5rem; border-radius: var(--r); margin-bottom: 2rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3 style="margin-top:0; font-size: 1.2rem; font-weight: 800; display:flex; align-items:center; gap:0.5rem;">
                <svg style="width:1.5rem;height:1.5rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Erreurs lors de la soumission
            </h3>
            <ul style="list-style-type: disc; padding-left: 1.5rem; margin-top: 0.5rem;">
                @foreach ($errors->all() as $error)
                    <li style="margin-bottom: 0.25rem; font-weight: 600;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Notification Toast --}}
    <div id="successToast">
        <svg class="toast-icon" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <h3>Vente enregistrée avec succès !</h3>
        <p>Transfert vers l'historique des ventes...</p>
    </div>

    <header class="header">
        <div>
            <span style="font-family:'DM Mono'; font-size:0.7rem; color:var(--ink-3); text-transform:uppercase;">// Ventes</span>
            <h1>Nouvelle <em>Vente</em></h1>
        </div>
        <a href="{{ route('sales.index') }}" class="btn btn-ghost">← Retour à l'historique</a>
    </header>

    <form action="{{ route('sales.store') }}" method="POST" id="saleForm">
        @csrf
        <input type="hidden" name="subtotal"       id="subtotal_input"       value="0">
        <input type="hidden" name="discount_type"  id="discount_type_input"  value="none">
        <input type="hidden" name="discount_value" id="discount_value_input" value="0">
        <input type="hidden" name="total"          id="total_input"          value="0">
        <div id="cart-items-input" style="display:none;"></div>

        <div class="layout">
            {{-- COLONNE GAUCHE --}}
            <div style="display:flex; flex-direction:column; gap:1.5rem;">

                {{-- Produits --}}
                <div class="card">
                    <div class="card-title">1. Ajouter des produits</div>
                    <input type="text" id="productSearch" placeholder="🔍 Rechercher..." onkeyup="filterProducts()" style="margin-bottom:1rem;">
                    <div class="product-grid" id="productGrid">
                        @forelse($products as $product)
                        <div class="product-item"
                             onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->sale_price_detail }}, '{{ $product->reference }}', {{ $product->stock_qty }})"
                             data-name="{{ strtolower($product->name) }}"
                             data-ref="{{ strtolower($product->reference) }}">
                            <div class="product-stock">{{ $product->stock_qty }} en stock</div>
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="product-ref">{{ $product->reference }}</div>
                            <div style="margin-top:0.5rem; font-weight:700; color:var(--indigo);">
                                {{ number_format($product->sale_price_detail, 0, ',', ' ') }} FCFA
                            </div>
                        </div>
                        @empty
                        <div style="grid-column: 1/-1; text-align:center; padding: 2rem; color: var(--ink-3);">
                            Aucun produit disponible.
                        </div>
                        @endforelse
                    </div>
                </div>

                {{-- Panier --}}
                <div class="card">
                    <div class="card-title">2. Panier en cours</div>
                    
                    <div id="emptyCartMsg" style="text-align:center; color:var(--ink-3); padding:2rem; display:block;">
                        Votre panier est vide. Cliquez sur un produit.
                    </div>

                    <div class="cart-lines" id="cartLines">
                        {{-- La liste sera injectée ici par JS --}}
                    </div>
                </div>
            </div>

            {{-- COLONNE DROITE --}}
            <div>
                <div class="card" style="position:sticky; top:2rem;">
                    <div class="card-title">3. Finalisation</div>

                    <label style="font-size:0.85rem; font-weight:600; color:var(--ink-3); display:block; margin-bottom:0.4rem;">Client</label>
                    <select name="client_id" id="client_select" style="margin-bottom:1rem;" onchange="checkClientRequired()">
                        <option value="">-- Client Comptoir --</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}">{{ $client->name }}</option>
                        @endforeach
                    </select>

                    <div class="discount-block">
                        <label class="discount-label">🏷️ Remise</label>
                        <div class="discount-inputs">
                            <select name="discount_type" id="discountType" onchange="calculateFinalTotal()">
                                <option value="none">Aucune</option>
                                <option value="percent">%</option>
                                <option value="fixed">FCFA</option>
                            </select>
                            <input type="number" name="discount_value" id="discountValue" placeholder="0" min="0" step="0.01" oninput="calculateFinalTotal()" style="display:none;">
                        </div>
                    </div>

                    {{-- ✅ NOUVEAU : SECTION PAIEMENT (Cash / Crédit / Partiel) --}}
                    <div class="payment-section">
                        <label class="discount-label">💰 Type de paiement</label>
                        
                        <div class="payment-type">
                            <label>
                                <input type="radio" name="payment_status" value="cash" checked onchange="togglePaymentFields()">
                                Cash
                            </label>
                            <label>
                                <input type="radio" name="payment_status" value="credit" onchange="togglePaymentFields()">
                                🔗 Crédit
                            </label>
                            <label>
                                <input type="radio" name="payment_status" value="partial" onchange="togglePaymentFields()">
                                💰 Partiel
                            </label>
                        </div>

                        {{-- Alert: Client requis pour crédit --}}
                        <div id="client_required_alert" class="payment-alert">
                            ⚠️ Un client doit être sélectionné pour les ventes à crédit.
                        </div>

                        {{-- Champ: Montant payé (visible si Partiel) --}}
                        <div id="amount_paid_field" class="payment-field">
                            <label style="font-size:0.75rem; color:var(--ink-3); display:block; margin-bottom:0.35rem;">Montant payé aujourd'hui</label>
                            <input type="number" name="amount_paid" id="amount_paid" step="0.01" min="1" placeholder="Ex: 5000" oninput="checkPartialAmount()">
                            <div id="amount_paid_help" style="font-size:0.7rem; color:var(--ink-4); margin-top:0.25rem;"></div>
                        </div>

                        {{-- Champ: Date d'échéance (visible si Crédit ou Partiel) --}}
                        <div id="due_date_field" class="payment-field">
                            <label style="font-size:0.75rem; color:var(--ink-3); display:block; margin-bottom:0.35rem;">
                                Date d'échéance <span style="color:var(--red);">*</span>
                            </label>
                            <input type="date" name="due_date" id="due_date" min="{{ now()->format('Y-m-d') }}">
                        </div>
                    </div>
                    {{-- ✅ FIN SECTION PAIEMENT --}}

                    <div style="margin-top:1.5rem;">
                        <div class="summary-row">
                            <span style="color:var(--ink-3);">Sous-total</span>
                            <span id="subtotalDisplay">0 FCFA</span>
                        </div>
                        <div class="summary-row discount-row" id="discountRow">
                            <span>Remise</span>
                            <span id="discountDisplay">- 0 FCFA</span>
                        </div>
                        <div class="summary-row summary-total">
                            <span>NET À PAYER</span>
                            <span id="totalDisplay">0 FCFA</span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="margin-top:1.5rem;" id="submitBtn" disabled>
                        📤 Envoyer au Caissier
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    // Variable Globale
    let cart = {};

    // Initialisation
    document.addEventListener('DOMContentLoaded', function() {
        renderCart();
        togglePaymentFields(); // Init payment fields visibility
        
        const form = document.getElementById('saleForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                // Validation finale avant soumission
                if (Object.keys(cart).length === 0) {
                    e.preventDefault();
                    alert("Panier vide !");
                    return;
                }
                
                const paymentType = document.querySelector('input[name="payment_status"]:checked').value;
                const clientSelect = document.getElementById('client_select');
                
                // Vérification: Client requis pour crédit/partiel
                if ((paymentType === 'credit' || paymentType === 'partial') && !clientSelect.value) {
                    e.preventDefault();
                    alert("⚠️ Veuillez sélectionner un client pour une vente à crédit.");
                    clientSelect.focus();
                    return;
                }
                
                // Vérification: Montant partiel cohérent
                if (paymentType === 'partial') {
                    const amountPaid = parseFloat(document.getElementById('amount_paid').value) || 0;
                    const total = parseFloat(document.getElementById('total_input').value) || 0;
                    if (amountPaid <= 0 || amountPaid >= total) {
                        e.preventDefault();
                        alert("⚠️ Pour un paiement partiel, le montant doit être entre 1 et le total de la vente.");
                        document.getElementById('amount_paid').focus();
                        return;
                    }
                }
                
                // Vérification: Date d'échéance requise
                if ((paymentType === 'credit' || paymentType === 'partial') && !document.getElementById('due_date').value) {
                    e.preventDefault();
                    alert("⚠️ Veuillez sélectionner une date d'échéance.");
                    document.getElementById('due_date').focus();
                    return;
                }
                
                // Tout est bon → soumettre
                const btn = document.getElementById('submitBtn');
                btn.innerHTML = '⏳...'; btn.disabled = true;
                document.getElementById('successToast').classList.add('show');
            });
        }
    });

    // ══ NOUVEAU : Gestion des champs de paiement ══
    function togglePaymentFields() {
        const paymentType = document.querySelector('input[name="payment_status"]:checked').value;
        const amountPaidField = document.getElementById('amount_paid_field');
        const dueDateField = document.getElementById('due_date_field');
        const clientAlert = document.getElementById('client_required_alert');
        const amountPaidHelp = document.getElementById('amount_paid_help');
        const amountPaidInput = document.getElementById('amount_paid');
        const dueDateInput = document.getElementById('due_date');
        
        // Reset: cacher tous les champs conditionnels
        amountPaidField.classList.remove('show');
        dueDateField.classList.remove('show');
        clientAlert.classList.remove('show');
        
        // Réinitialiser les required
        amountPaidInput.required = false;
        dueDateInput.required = false;
        
        if (paymentType === 'credit') {
            // Crédit: seulement date d'échéance + alert client
            dueDateField.classList.add('show');
            clientAlert.classList.add('show');
            dueDateInput.required = true;
            
        } else if (paymentType === 'partial') {
            // Partiel: montant payé + date d'échéance + alert client
            amountPaidField.classList.add('show');
            dueDateField.classList.add('show');
            clientAlert.classList.add('show');
            
            // Update helper text avec le total actuel
            const total = parseFloat(document.getElementById('total_input').value) || 0;
            amountPaidHelp.textContent = `Maximum: ${total.toLocaleString('fr-FR')} FCFA`;
            
            amountPaidInput.required = true;
            dueDateInput.required = true;
            
        } else {
            // Cash: rien de spécial
            amountPaidInput.value = '';
            dueDateInput.value = '';
        }
        
        // Re-check client requirement
        checkClientRequired();
    }
    
    function checkClientRequired() {
        const paymentType = document.querySelector('input[name="payment_status"]:checked').value;
        const clientSelect = document.getElementById('client_select');
        const clientAlert = document.getElementById('client_required_alert');
        
        if ((paymentType === 'credit' || paymentType === 'partial') && !clientSelect.value) {
            clientAlert.classList.add('show');
        } else {
            clientAlert.classList.remove('show');
        }
    }
    
    function checkPartialAmount() {
        const amountPaid = parseFloat(document.getElementById('amount_paid').value) || 0;
        const total = parseFloat(document.getElementById('total_input').value) || 0;
        const help = document.getElementById('amount_paid_help');
        
        if (amountPaid >= total && total > 0) {
            help.style.color = 'var(--red)';
            help.textContent = `⚠️ Le montant ne peut pas dépasser ${total.toLocaleString('fr-FR')} FCFA`;
        } else if (amountPaid > 0) {
            help.style.color = 'var(--green)';
            help.textContent = `Reste à payer: ${(total - amountPaid).toLocaleString('fr-FR')} FCFA`;
        } else {
            help.style.color = 'var(--ink-4)';
            help.textContent = `Maximum: ${total.toLocaleString('fr-FR')} FCFA`;
        }
    }
    // ══ FIN GESTION PAIEMENT ══

    // Ajout au panier
    function addToCart(id, name, price, ref, stock) {
        id = parseInt(id); price = parseFloat(price); stock = parseInt(stock);
        if (!cart[id]) {
            cart[id] = { id, name, price, ref, qty: 1, max: stock };
        } else if (cart[id].qty < cart[id].max) {
            cart[id].qty++;
        } else {
            alert("Stock max atteint !");
            return;
        }
        renderCart();
    }

    // Suppression
    function removeFromCart(id) {
        if(confirm("Supprimer ?")) { delete cart[parseInt(id)]; renderCart(); }
    }

    // Modification Quantité (+ / -)
    window.updateQty = function(id, change) {
        id = parseInt(id); change = parseInt(change);
        if (!cart[id]) return;
        
        const newQty = cart[id].qty + change;
        if (newQty <= 0) {
            if(confirm("Supprimer l'article ?")) { delete cart[id]; renderCart(); }
        } else if (newQty > cart[id].max) {
            alert("Stock max atteint !");
        } else {
            cart[id].qty = newQty;
            renderCart();
        }
    };

    // Affichage (Render)
    function renderCart() {
        const container = document.getElementById('cartLines');
        const emptyMsg = document.getElementById('emptyCartMsg');
        const submitBtn = document.getElementById('submitBtn');
        const inputsContainer = document.getElementById('cart-items-input');

        if (!container || !emptyMsg || !submitBtn || !inputsContainer) return;

        let total = 0, count = 0, html = '', inputsHtml = '';

        if (!cart || Object.keys(cart).length === 0) {
            container.innerHTML = '';
            emptyMsg.style.display = 'block';
            inputsContainer.innerHTML = '';
            submitBtn.disabled = true;
            updateTotalsDisplay(0);
            return;
        }

        emptyMsg.style.display = 'none';
        
        for (let key in cart) {
            if (cart.hasOwnProperty(key)) {
                const item = cart[key];
                const lineTotal = item.qty * item.price;
                total += lineTotal;
                count += item.qty;

                html += '<div class="cart-line">';
                html += '<div class="cart-line-info"><div class="cart-line-name">' + escapeHtml(item.name) + '</div>';
                html += '<div class="cart-line-price">' + formatMoney(item.price) + ' x ' + item.qty + '</div></div>';
                html += '<div class="cart-line-qty">';
                html += '<button type="button" class="btn-ghost" onclick="window.updateQty(' + item.id + ', -1)">-</button>';
                html += '<span style="font-weight:700; width:20px; text-align:center;">' + item.qty + '</span>';
                html += '<button type="button" class="btn-ghost" onclick="window.updateQty(' + item.id + ', 1)">+</button>';
                html += '</div>';
                html += '<div style="font-weight:700; width:80px; text-align:right;">' + formatMoney(lineTotal) + '</div>';
                html += '<button type="button" class="btn-remove" onclick="removeFromCart(' + item.id + ')">&times;</button>';
                html += '</div>';

                inputsHtml += '<input type="hidden" name="lines[' + count + '][product_id]" value="' + item.id + '">';
                inputsHtml += '<input type="hidden" name="lines[' + count + '][quantity]" value="' + item.qty + '">';
            }
        }

        container.innerHTML = html;
        inputsContainer.innerHTML = inputsHtml;
        submitBtn.disabled = false;
        updateTotalsDisplay(total);
        
        // Re-check partial amount help when cart changes
        if (document.querySelector('input[name="payment_status"]:checked').value === 'partial') {
            checkPartialAmount();
        }
    }

    function updateTotalsDisplay(total) {
        document.getElementById('subtotalDisplay').innerText = formatMoney(total) + ' FCFA';
        document.getElementById('subtotal_input').value = total;
        calculateFinalTotal(total);
    }

    function calculateFinalTotal(subtotalParam) {
        const type = document.getElementById('discountType').value;
        const valEl = document.getElementById('discountValue');
        const valInp = document.getElementById('discount_value_input');
        const row = document.getElementById('discountRow');
        const display = document.getElementById('discountDisplay');
        const totalDisplay = document.getElementById('totalDisplay');
        const totalInput = document.getElementById('total_input');
        const subInput = document.getElementById('subtotal_input');

        let subtotal = subtotalParam !== undefined ? subtotalParam : (parseFloat(subInput.value) || 0);
        const val = parseFloat(valEl.value) || 0;

        valEl.style.display = (type === 'none') ? 'none' : 'block';
        document.getElementById('discount_type_input').value = type;

        let discount = 0, final = subtotal;
        if (type !== 'none' && val > 0) {
            discount = (type === 'percent') ? subtotal * (val / 100) : val;
            final = Math.max(0, subtotal - discount);
            row.style.display = 'flex';
            display.innerText = '- ' + formatMoney(discount);
            valInp.value = discount;
        } else {
            row.style.display = 'none';
            valInp.value = 0;
        }

        totalDisplay.innerText = formatMoney(final) + ' FCFA';
        totalInput.value = final;
        
        // Update partial amount helper if visible
        if (document.querySelector('input[name="payment_status"]:checked').value === 'partial') {
            checkPartialAmount();
        }
    }

    function formatMoney(amount) { return Math.round(amount).toLocaleString('fr-FR'); }
    function escapeHtml(text) {
        if (!text) return text;
        return text.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;");
    }
    function filterProducts() {
        const q = document.getElementById('productSearch').value.toLowerCase();
        document.querySelectorAll('.product-item').forEach(el => {
            const n = el.getAttribute('data-name'), r = el.getAttribute('data-ref');
            el.style.display = ((n && n.includes(q)) || (r && r.includes(q))) ? 'block' : 'none';
        });
    }
</script>
@endsection