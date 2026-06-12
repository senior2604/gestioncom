{{-- resources/views/sales/cashier/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Caisse - Encaissements')

@push('styles')
<style>
/* Variables & Base */
:root {
    --white: #ffffff; --bg: #f7f7f5; --border: #e4e4de;
    --ink: #141412; --ink-2: #4a4a44; --ink-3: #9a9a90; --ink-4: #c8c8c0;
    --indigo: #3d4eac; --indigo-lt: #eef0fb;
    --green: #1a7a4a; --green-lt: #eaf5ef; --green-md: #a8d9bc;
    --red: #c0392b; --red-lt: #fdf0ee;
    --amber: #b05c00; --amber-lt: #fdf4e7;
    --r: 10px; --r-lg: 16px;
}
body { background: var(--bg); color: var(--ink); font-family: 'DM Sans', sans-serif; }
.db { max-width: 1400px; margin: 0 auto; padding: 2rem; }

/* Header */
.db-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 2px solid var(--ink); }
.db-header-left h1 { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 800; margin: 0; }
.db-header-left h1 em { color: var(--indigo); font-style: italic; }
.db-header-left span { font-family: 'DM Mono'; font-size: 0.7rem; color: var(--ink-3); text-transform: uppercase; }

/* Table */
.table-panel { background: var(--white); border: 1px solid var(--border); border-radius: var(--r-lg); overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
.mg-table { width: 100%; border-collapse: collapse; }
.mg-thead th { text-align: left; padding: 1rem 1.5rem; font-family: 'DM Mono'; font-size: 0.65rem; text-transform: uppercase; color: var(--ink-3); background: var(--bg); border-bottom: 1px solid var(--border); letter-spacing: 0.05em; }
.mg-tbody tr { border-bottom: 1px solid var(--border); transition: background 0.15s; }
.mg-tbody tr:last-child { border-bottom: none; }
.mg-tbody tr:hover { background: var(--bg); }
.mg-tbody td { padding: 1rem 1.5rem; vertical-align: middle; font-size: 0.9rem; }

/* Columns Styles */
.td-ref { font-family: 'DM Mono'; font-weight: 600; color: var(--ink); }
.td-user { font-weight: 600; color: var(--ink-2); }
.td-client { color: var(--ink-3); font-size: 0.85rem; }
.td-items { font-family: 'DM Mono'; font-size: 0.8rem; color: var(--ink-4); }
.td-time { font-family: 'DM Mono'; font-size: 0.75rem; color: var(--ink-4); }

/* Price & Discount Display */
.price-group { display: flex; flex-direction: column; gap: 2px; }
.price-original { font-size: 0.75rem; color: var(--ink-4); text-decoration: line-through; }
.price-discount { font-size: 0.75rem; color: var(--red); font-weight: 600; }
.price-final { font-family: 'Playfair Display'; font-size: 1.1rem; font-weight: 700; color: var(--ink); }
.currency { font-family: 'DM Mono'; font-size: 0.7rem; color: var(--ink-4); font-weight: 400; }

/* Buttons */
.ac-btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; border-radius: var(--r); font-weight: 600; font-size: 0.85rem; cursor: pointer; border: none; transition: all 0.15s; text-decoration: none; }
.ac-btn-primary { background: var(--ink); color: white; }
.ac-btn-primary:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
.ac-btn-ghost { background: transparent; color: var(--ink-3); border: 1px solid var(--border); }
.ac-btn-ghost:hover { background: var(--bg); color: var(--ink); }

/* Modal */
.modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 100; align-items: center; justify-content: center; backdrop-filter: blur(2px); }
.modal.active { display: flex; animation: fadeIn 0.2s ease; }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

.modal-content { background: white; padding: 2rem; border-radius: var(--r-lg); width: 90%; max-width: 500px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); position: relative; }
.modal-header { margin-bottom: 1.5rem; text-align: center; }
.modal-title { font-family: 'Playfair Display'; font-size: 1.5rem; font-weight: 800; margin: 0; }
.modal-subtitle { font-family: 'DM Mono'; font-size: 0.8rem; color: var(--ink-4); margin-top: 0.25rem; }

.total-display-box { background: var(--bg); padding: 1.5rem; border-radius: var(--r); text-align: center; margin-bottom: 1.5rem; border: 1px solid var(--border); }
.total-label { font-family: 'DM Mono'; font-size: 0.75rem; color: var(--ink-3); text-transform: uppercase; letter-spacing: 0.05em; }
.total-amount { font-family: 'Playfair Display'; font-size: 2.5rem; font-weight: 800; color: var(--ink); line-height: 1; margin-top: 0.5rem; }

.form-group { margin-bottom: 1.25rem; }
.form-label { display: block; font-family: 'DM Mono'; font-size: 0.75rem; font-weight: 600; color: var(--ink-3); margin-bottom: 0.5rem; text-transform: uppercase; }
.form-select, .form-input { width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--r); font-size: 1rem; font-family: 'DM Sans'; background: var(--white); transition: border-color 0.15s; box-sizing: border-box; }
.form-select:focus, .form-input:focus { outline: none; border-color: var(--indigo); box-shadow: 0 0 0 3px rgba(61,78,172,0.1); }

.quick-amounts { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.5rem; margin-top: 0.5rem; }
.q-btn { padding: 0.5rem; border: 1px solid var(--border); background: var(--white); border-radius: 6px; font-family: 'DM Mono'; font-size: 0.8rem; cursor: pointer; transition: all 0.1s; }
.q-btn:hover { background: var(--bg); border-color: var(--ink-3); }
.q-btn:active { transform: scale(0.95); }

.change-display { margin-top: 1rem; padding: 1rem; border-radius: var(--r); text-align: center; font-weight: 700; display: none; }
.change-display.success { background: var(--green-lt); color: var(--green); display: block; border: 1px solid var(--green-md); }
.change-display.error { background: var(--red-lt); color: var(--red); display: block; border: 1px solid var(--red-md); }

.modal-actions { display: flex; gap: 1rem; justify-content: flex-end; margin-top: 1.5rem; }
.btn-lg { padding: 0.75rem 1.5rem; font-size: 1rem; }

/* Empty State */
.empty-state { text-align: center; padding: 4rem 2rem; color: var(--ink-4); }
.empty-icon { width: 64px; height: 64px; margin: 0 auto 1.5rem; opacity: 0.3; }
</style>
@endpush

@section('content')
<div class="db">
    <header class="db-header">
        <div class="db-header-left">
            <span>// Caisse — Encaissements</span>
            <h1>Ventes en <em>Attente</em></h1>
        </div>
        <div>
            <span style="background: var(--amber-lt); color: var(--amber); padding: 0.5rem 1rem; border-radius: 50px; font-weight: 700; font-family: 'DM Mono'; font-size: 0.9rem;">
                {{ $pendingSales->total() }} À ENCAISSER
            </span>
        </div>
    </header>

    @if(session('success'))
        <div style="background: var(--green-lt); color: var(--green); padding: 1rem; border-radius: var(--r); margin-bottom: 1.5rem; border: 1px solid var(--green-md); display: flex; align-items: center; gap: 0.75rem;">
            <svg style="width: 1.25rem; height: 1.25rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <strong>{{ session('success') }}</strong>
        </div>
    @endif

    <div class="table-panel">
        <table class="mg-table">
            <thead class="mg-thead">
                <tr>
                    <th>Réf</th>
                    <th>Vendeur</th>
                    <th>Client</th>
                    <th>Articles</th>
                    <th>Heure</th>
                    <th>Montant</th>
                    <th style="text-align: right">Actions</th>
                </tr>
            </thead>
            <tbody class="mg-tbody">
                @forelse($pendingSales as $sale)
                <tr>
                    <td class="td-ref">#{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</td>
                    <td class="td-user">{{ $sale->user?->name ?? 'Inconnu' }}</td>
                    <td class="td-client">{{ $sale->client?->name ?? 'Comptoir' }}</td>
                    <td class="td-items">{{ $sale->lines->sum('quantity') }} art.</td>
                    <td class="td-time">{{ $sale->created_at->format('H:i') }}</td>
                    <td>
                        <div class="price-group">
                            @if($sale->discount > 0)
                                <span class="price-original">{{ number_format($sale->subtotal, 0, ',', ' ') }}</span>
                                <span class="price-discount">- {{ number_format($sale->discount, 0, ',', ' ') }}</span>
                            @endif
                            <span class="price-final">
                                {{ number_format($sale->total, 0, ',', ' ') }} 
                                <span class="currency">FCFA</span>
                            </span>
                        </div>
                    </td>
                    <td style="text-align: right;">
                        {{-- ✅ NOUVEAU : Bouton Voir/Détail (Pour modifier/supprimer des articles) --}}
                        <a href="{{ route('sales.cashier.show', $sale) }}" class="ac-btn ac-btn-ghost" style="margin-right: 0.5rem;" title="Voir et modifier la commande">
                            <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            Voir
                        </a>
                        
                        {{-- Bouton Encaisser (Ouvre la modale) --}}
                        <button onclick="openPaymentModal({{ $sale->id }}, {{ $sale->total }}, '{{ $sale->user?->name ?? 'Inconnu' }}')" 
                                class="ac-btn ac-btn-primary">
                            <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            Encaisser
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <h3 style="font-family: 'Playfair Display'; font-size: 1.25rem; color: var(--ink-3); margin-bottom: 0.5rem;">Tout est à jour !</h3>
                            <p style="font-family: 'DM Mono'; font-size: 0.85rem;">Aucune vente en attente de paiement.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        @if($pendingSales->hasPages())
        <div style="padding: 1rem; border-top: 1px solid var(--border); background: var(--bg);">
            {{ $pendingSales->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Modale de Paiement Avancée -->
<div id="paymentModal" class="modal">
    <div class="modal-content">
        <button onclick="closeModal()" style="position: absolute; top: 1rem; right: 1rem; background: none; border: none; font-size: 1.5rem; color: var(--ink-4); cursor: pointer;">&times;</button>
        
        <div class="modal-header">
            <h2 class="modal-title">Encaissement</h2>
            <p class="modal-subtitle">Vente #<span id="mId"></span> • Vendeur: <span id="mSeller"></span></p>
        </div>

        <div class="total-display-box">
            <div class="total-label">Net à Payer</div>
            <div class="total-amount"><span id="mTotal">0</span> <span style="font-size: 1rem; font-family: 'DM Mono'; color: var(--ink-4);">FCFA</span></div>
        </div>

        <form action="{{ route('sales.process.payment', '__ID__') }}" method="POST" id="payForm">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label class="form-label">Mode de paiement</label>
                <select name="payment_method" class="form-select" required>
                    <option value="cash">🪙 Espèces</option>
                    <option value="mobile_money">📱 Mobile Money (OM/MTN)</option>
                    <option value="card">💳 Carte Bancaire</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Montant reçu</label>
                <input type="number" name="paid_amount" id="paidAmount" class="form-input" placeholder="0" step="1" required autofocus>
                
                <!-- Boutons rapides -->
                <div class="quick-amounts">
                    <button type="button" class="q-btn" onclick="setAmountExact()">Exact</button>
                    <button type="button" class="q-btn" onclick="setAmountRound(1000)">+1k</button>
                    <button type="button" class="q-btn" onclick="setAmountRound(5000)">+5k</button>
                    <button type="button" class="q-btn" onclick="setAmountRound(10000)">+10k</button>
                    <button type="button" class="q-btn" onclick="setAmountRound(50000)">+50k</button>
                    <button type="button" class="q-btn" onclick="setAmountRound(100000)">+100k</button>
                </div>

                <div id="changeDisplay" class="change-display"></div>
            </div>
            
            <div class="modal-actions">
                <button type="button" onclick="closeModal()" class="ac-btn ac-btn-ghost">Annuler</button>
                <button type="submit" class="ac-btn ac-btn-primary btn-lg">
                    Valider & Imprimer
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let currentTotal = 0;

function openPaymentModal(id, total, seller) {
    currentTotal = total;
    document.getElementById('mId').innerText = id.toString().padStart(5, '0');
    document.getElementById('mTotal').innerText = total.toLocaleString('fr-FR');
    document.getElementById('mSeller').innerText = seller;
    document.getElementById('payForm').action = document.getElementById('payForm').action.replace('__ID__', id);
    
    const input = document.getElementById('paidAmount');
    input.value = '';
    input.min = total;
    input.focus();
    
    document.getElementById('changeDisplay').className = 'change-display';
    document.getElementById('changeDisplay').style.display = 'none';
    
    document.getElementById('paymentModal').classList.add('active');
}

function closeModal() {
    document.getElementById('paymentModal').classList.remove('active');
}

function setAmountExact() {
    document.getElementById('paidAmount').value = currentTotal;
    calculateChange(currentTotal);
}

function setAmountRound(rounding) {
    const current = parseFloat(document.getElementById('paidAmount').value) || currentTotal;
    const newVal = Math.ceil((current + rounding) / 100) * 100; // Arrondi propre
    document.getElementById('paidAmount').value = newVal;
    calculateChange(newVal);
}

document.getElementById('paidAmount').addEventListener('input', function(e) {
    calculateChange(parseFloat(e.target.value) || 0);
});

function calculateChange(paid) {
    const display = document.getElementById('changeDisplay');
    const change = paid - currentTotal;
    
    if (paid > 0) {
        if (change >= 0) {
            display.innerText = '✅ Monnaie à rendre : ' + change.toLocaleString('fr-FR') + ' FCFA';
            display.className = 'change-display success';
        } else {
            display.innerText = '❌ Manque : ' + Math.abs(change).toLocaleString('fr-FR') + ' FCFA';
            display.className = 'change-display error';
        }
    } else {
        display.style.display = 'none';
    }
}

// Fermer si clic dehors
window.onclick = function(e) {
    if (e.target == document.getElementById('paymentModal')) closeModal();
}
// Fermer avec Echap
document.addEventListener('keydown', function(e) {
    if (e.key === "Escape") closeModal();
});
</script>
@endsection