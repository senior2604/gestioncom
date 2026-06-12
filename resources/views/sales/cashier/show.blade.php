{{-- resources/views/sales/cashier/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Détail Vente #' . $sale->reference)

@push('styles')
<style>
    :root { --white:#fff; --bg:#f7f7f5; --border:#e4e4de; --ink:#141412; --red:#c0392b; --green:#1a7a4a; --amber:#b05c00; --r:10px; }
    body { background:var(--bg); color:var(--ink); font-family:'DM Sans',sans-serif; }
    .db { max-width:1100px; margin:0 auto; padding:2rem; }
    
    .header { display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem; padding-bottom:1.5rem; border-bottom:2px solid var(--ink); }
    .header h1 { font-family:'Playfair Display'; font-size:2rem; margin:0; }
    .badge { padding:0.4rem 1rem; border-radius:50px; font-size:0.8rem; font-weight:700; text-transform:uppercase; background:#fef3c7; color:#d97706; }
    
    .grid-layout { display:grid; grid-template-columns: 2fr 1fr; gap:2rem; }
    
    .card { background:var(--white); border:1px solid var(--border); border-radius:var(--r); padding:1.5rem; box-shadow:0 1px 3px rgba(0,0,0,0.05); }
    .card-title { font-size:1.1rem; font-weight:700; margin-top:0; margin-bottom:1rem; display:flex; justify-content:space-between; align-items:center; }
    
    table { width:100%; border-collapse:collapse; }
    th { text-align:left; font-size:0.7rem; text-transform:uppercase; color:#9a9a90; border-bottom:1px solid var(--border); padding:0.75rem 0.5rem; font-family:'DM Mono'; }
    td { padding:1rem 0.5rem; border-bottom:1px solid #f3f4f6; vertical-align:middle; }
    
    .btn { display:inline-flex; align-items:center; justify-content:center; gap:0.5rem; padding:0.6rem 1.2rem; border-radius:var(--r); font-weight:600; cursor:pointer; border:none; text-decoration:none; transition:all 0.15s; }
    .btn-danger { background:var(--red-lt); color:var(--red); border:1px solid var(--red); font-size:0.8rem; padding:0.4rem 0.8rem; }
    .btn-danger:hover { background:var(--red); color:white; }
    
    .btn-success { background:var(--green); color:white; width:100%; font-size:1.1rem; padding:1rem; margin-top:1rem; }
    .btn-success:hover { transform:translateY(-2px); box-shadow:0 4px 12px rgba(26,122,74,0.3); }
    
    .btn-secondary { background:var(--white); border:1px solid var(--border); color:var(--ink); width:100%; margin-top:0.5rem; }
    
    .total-row { display:flex; justify-content:space-between; margin-bottom:0.75rem; font-size:0.95rem; }
    .total-final { border-top:2px solid var(--ink); padding-top:1rem; margin-top:1rem; font-size:1.5rem; font-weight:800; font-family:'Playfair Display'; }
    
    .alert-info { background:#eff6ff; border:1px solid #bfdbfe; color:#1e40af; padding:1rem; border-radius:var(--r); margin-bottom:1.5rem; font-size:0.9rem; display:flex; gap:0.75rem; align-items:start; }

    /* Styles pour la modale intégrée */
    .modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(2px); }
    .modal.active { display: flex; animation: fadeIn 0.2s ease; }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    .modal-content { background: white; padding: 2rem; border-radius: var(--r-lg); width: 90%; max-width: 500px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); position: relative; }
</style>
@endpush

@section('content')
<div class="db">

    {{-- ✅ BLOC D'AFFICHAGE DES ERREURS (AJOUT CRUCIAL AVEC LOGS) --}}
    @if ($errors->any())
        <div style="background: #fef2f2; border: 2px solid #ef4444; color: #b91c1c; padding: 1.5rem; border-radius: var(--r); margin-bottom: 2rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3 style="margin-top:0; font-size: 1.2rem; font-weight: 800; display:flex; align-items:center; gap:0.5rem;">
                <svg style="width:1.5rem;height:1.5rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Erreur lors du paiement
            </h3>
            <ul style="list-style-type: disc; padding-left: 1.5rem; margin-top: 0.5rem;">
                @foreach ($errors->all() as $error)
                    <li style="margin-bottom: 0.25rem; font-weight: 600;">{{ $error }}</li>
                @endforeach
            </ul>
            <p style="font-size: 0.85rem; margin-top: 1rem; opacity: 0.8;">
                Vérifie aussi la console (F12) et le fichier <code>storage/logs/laravel.log</code>.
            </p>
            {{-- Log JS pour signaler l'erreur affichée --}}
            <script>console.error("❌ [VUE ERROR] Erreurs détectées depuis le serveur:", @json($errors->all()));</script>
        </div>
    @endif

    <header class="header">
        <div>
            <span style="font-family:'DM Mono'; font-size:0.7rem; color:#9a9a90; text-transform:uppercase;">Vente #{{ $sale->reference }}</span>
            <h1>Détail de la commande</h1>
        </div>
        <span class="badge">⏳ En attente de paiement</span>
    </header>

    @if(session('success'))
        <div style="background:var(--green-lt); color:var(--green); padding:1rem; border-radius:var(--r); margin-bottom:1.5rem; border:1px solid var(--green-md);">
            ✅ {{ session('success') }}
            <script>console.log("✅ [VUE SUCCESS] Message de succès:", "{{ session('success') }}");</script>
        </div>
    @endif

    <div class="grid-layout">
        
        {{-- COLONNE GAUCHE : LISTE DES ARTICLES --}}
        <div class="card">
            <div class="card-title">
                Articles ({{ $sale->lines->count() }})
                <span style="font-size:0.8rem; font-weight:400; color:#9a9a90; font-family:'DM Mono';">Modifiable avant paiement</span>
            </div>

            <div class="alert-info">
                <svg style="width:1.25rem;height:1.25rem;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div>
                    <strong>Mode Édition Caissier</strong><br>
                    Vous pouvez supprimer des articles ci-dessous. Le stock sera automatiquement réintégré et le total recalculé.
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th style="width:80px; text-align:center;">Qté</th>
                        <th style="width:100px; text-align:right;">Prix Unit.</th>
                        <th style="width:100px; text-align:right;">Total</th>
                        <th style="width:50px;"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sale->lines as $line)
                    <tr>
                        <td>
                            <div style="font-weight:600;">{{ $line->product->name }}</div>
                            <div style="font-size:0.75rem; color:#9a9a90; font-family:'DM Mono';">{{ $line->product->reference }}</div>
                        </td>
                        <td style="text-align:center; font-weight:600;">{{ $line->quantity }}</td>
                        <td style="text-align:right; font-family:'DM Mono'; font-size:0.9rem;">{{ number_format($line->unit_price, 0,',',' ') }}</td>
                        <td style="text-align:right; font-weight:700; font-family:'Playfair Display';">{{ number_format($line->subtotal, 0,',',' ') }}</td>
                        <td>
                            <form action="{{ route('sales.cashier.lines.destroy', $line) }}" method="POST" onsubmit="return confirm('Supprimer cet article de la commande ?\nLe stock sera réintégré.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" title="Supprimer la ligne">&times;</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding:2rem; color:#9a9a90;">
                            Aucun article dans cette commande.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- COLONNE DROITE : RÉSUMÉ & PAIEMENT DIRECT --}}
        <div>
            <div class="card" style="position:sticky; top:2rem;">
                <div class="card-title">Résumé Financier</div>
                
                <div class="total-row">
                    <span style="color:#9a9a90;">Sous-total</span>
                    <span>{{ number_format($sale->subtotal, 0,',',' ') }} FCFA</span>
                </div>
                
                @if($sale->discount > 0)
                <div class="total-row" style="color:var(--red);">
                    <span>Remise</span>
                    <span>- {{ number_format($sale->discount, 0,',',' ') }} FCFA</span>
                </div>
                @endif
                
                <div class="total-row total-final">
                    <span>NET À PAYER</span>
                    <span>{{ number_format($sale->total, 0,',',' ') }} <span style="font-size:1rem; font-family:'DM Mono'; color:#9a9a90;">FCFA</span></span>
                </div>

                <div style="margin-top:2rem; display:flex; flex-direction:column; gap:0.75rem;">
                    {{-- ✅ BOUTON : Ouvre la modale de paiement --}}
                    <button onclick="openPaymentModal({{ $sale->id }}, {{ $sale->total }}, '{{ $sale->user->name }}')" class="btn btn-success">
                        <svg style="width:1.25rem;height:1.25rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        💰 Payer Maintenant
                    </button>
                    
                    <p style="font-size:0.8rem; color:#9a9a90; text-align:center; margin-top:0.25rem;">
                        Ou retournez à la liste si vous ne souhaitez pas payer tout de suite.
                    </p>
                    
                    <a href="{{ route('sales.caisse') }}" class="btn btn-secondary">
                        ← Retour à la liste
                    </a>
                </div>

                <div style="margin-top:2rem; padding-top:1.5rem; border-top:1px dashed var(--border); font-size:0.85rem; color:#9a9a90; line-height:1.6;">
                    <div><strong>Vendeur:</strong> {{ $sale->user->name }}</div>
                    <div><strong>Date:</strong> {{ $sale->created_at->format('d/m/Y H:i') }}</div>
                    @if($sale->client)
                    <div><strong>Client:</strong> {{ $sale->client->name }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ✅ MODALE DE PAIEMENT INTÉGRÉE AVEC LOGS --}}
<div id="paymentModal" class="modal">
    <div class="modal-content">
        <button onclick="closeModal()" style="position: absolute; top: 1rem; right: 1rem; background: none; border: none; font-size: 1.5rem; color: var(--ink-4); cursor: pointer;">&times;</button>
        
        <div style="text-align: center; margin-bottom: 1.5rem;">
            <h2 style="font-family: 'Playfair Display'; font-size: 1.5rem; font-weight: 800; margin: 0;">Encaissement [DEBUG]</h2>
            <p style="font-family: 'DM Mono'; font-size: 0.8rem; color: var(--ink-4); margin-top: 0.25rem;">
                Vente #<span id="mId"></span> • Vendeur: <span id="mSeller"></span>
            </p>
        </div>

        <div style="background: var(--bg); padding: 1.5rem; border-radius: var(--r); text-align: center; margin-bottom: 1.5rem; border: 1px solid var(--border);">
            <div style="font-family: 'DM Mono'; font-size: 0.75rem; color: var(--ink-3); text-transform: uppercase; letter-spacing: 0.05em;">Net à Payer</div>
            <div style="font-family: 'Playfair Display'; font-size: 2.5rem; font-weight: 800; color: var(--ink); line-height: 1; margin-top: 0.5rem;">
                <span id="mTotal">0</span> <span style="font-size: 1rem; font-family: 'DM Mono'; color: var(--ink-4);">FCFA</span>
            </div>
        </div>

        <form action="{{ route('sales.process.payment', $sale) }}" method="POST" id="payForm" onsubmit="return validateFormDebug()">
            @csrf
            @method('PUT')
            
            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; font-family: 'DM Mono'; font-size: 0.75rem; font-weight: 600; color: var(--ink-3); margin-bottom: 0.5rem; text-transform: uppercase;">Mode de paiement</label>
                <select name="payment_method" id="paymentMethod" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--r); font-size: 1rem; font-family: 'DM Sans'; background: var(--white);" required onchange="console.log('🔄 [LOG] Mode de paiement changé:', this.value)">
                    <option value="cash">🪙 Espèces</option>
                    <option value="mobile_money">📱 Mobile Money (OM/MTN)</option>
                    <option value="card">💳 Carte Bancaire</option>
                </select>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-family: 'DM Mono'; font-size: 0.75rem; font-weight: 600; color: var(--ink-3); margin-bottom: 0.5rem; text-transform: uppercase;">Montant reçu</label>
                <!-- ✅ CORRECTION : L'input sera pré-rempli par JS -->
                <input type="number" name="paid_amount" id="paidAmount" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--r); font-size: 1rem; font-family: 'DM Sans'; background: var(--white);" placeholder="0" step="1" required autofocus oninput="console.log('📝 [LOG] Saisie montant:', this.value)">
                
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.5rem; margin-top: 0.5rem;">
                    <button type="button" onclick="setAmountExact()" style="padding: 0.5rem; border: 1px solid var(--border); background: var(--white); border-radius: 6px; font-family: 'DM Mono'; font-size: 0.8rem; cursor: pointer; transition: all 0.1s;" onmouseover="this.style.background='var(--bg)'" onmouseout="this.style.background='var(--white)'">Exact</button>
                    <button type="button" onclick="setAmountRound(1000)" style="padding: 0.5rem; border: 1px solid var(--border); background: var(--white); border-radius: 6px; font-family: 'DM Mono'; font-size: 0.8rem; cursor: pointer; transition: all 0.1s;" onmouseover="this.style.background='var(--bg)'" onmouseout="this.style.background='var(--white)'">+1k</button>
                    <button type="button" onclick="setAmountRound(5000)" style="padding: 0.5rem; border: 1px solid var(--border); background: var(--white); border-radius: 6px; font-family: 'DM Mono'; font-size: 0.8rem; cursor: pointer; transition: all 0.1s;" onmouseover="this.style.background='var(--bg)'" onmouseout="this.style.background='var(--white)'">+5k</button>
                </div>

                <div id="changeDisplay" style="margin-top: 1rem; padding: 1rem; border-radius: var(--r); text-align: center; font-weight: 700; display: none;"></div>
            </div>
            
            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <button type="button" onclick="closeModal()" style="padding: 0.75rem 1.5rem; border: 1px solid var(--border); background: transparent; border-radius: var(--r); font-weight: 600; cursor: pointer; color: var(--ink-2);">Annuler</button>
                <button type="submit" style="padding: 0.75rem 1.5rem; background: var(--ink); color: white; border: none; border-radius: var(--r); font-weight: 600; cursor: pointer; transition: transform 0.1s;" onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='translateY(0)'">
                    Valider & Imprimer
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let currentTotal = 0;

// ✅ FONCTION CORRIGÉE : Pré-remplissage automatique + LOGS
function openPaymentModal(id, total, seller) {
    console.group("🔍 [DEBUG] OUVERTURE MODALE PAIEMENT");
    console.log("ID Vente:", id);
    console.log("Total attendu:", total);
    
    currentTotal = parseFloat(total); // S'assurer que c'est un nombre
    
    document.getElementById('mId').innerText = id.toString().padStart(5, '0');
    document.getElementById('mTotal').innerText = currentTotal.toLocaleString('fr-FR');
    document.getElementById('mSeller').innerText = seller;
    
    const input = document.getElementById('paidAmount');
    
    // ✅ CORRECTION MAJEURE : On remplit directement avec le total
    input.value = currentTotal; 
    input.min = currentTotal;
    input.focus();
    
    console.log("✅ Input 'paid_amount' rempli avec :", input.value);
    
    // On affiche directement "Compte exact"
    calculateChange(currentTotal);
    
    document.getElementById('changeDisplay').style.display = 'none';
    document.getElementById('paymentModal').classList.add('active');
    console.groupEnd();
}

function closeModal() {
    console.log("❌ [DEBUG] Modale fermée.");
    document.getElementById('paymentModal').classList.remove('active');
}

function setAmountExact() {
    document.getElementById('paidAmount').value = currentTotal;
    calculateChange(currentTotal);
    console.log("🎯 [LOG] Bouton EXACT cliqué. Valeur définie:", currentTotal);
}

function setAmountRound(rounding) {
    const current = parseFloat(document.getElementById('paidAmount').value) || currentTotal;
    const newVal = Math.ceil((current + rounding) / 100) * 100;
    document.getElementById('paidAmount').value = newVal;
    calculateChange(newVal);
    console.log("🔢 [LOG] Bouton ARRONDI cliqué. Nouvelle Valeur:", newVal);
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
            display.style.background = 'var(--green-lt)';
            display.style.color = 'var(--green)';
            display.style.border = '1px solid var(--green-md)';
            display.style.display = 'block';
            console.log("💵 [LOG] Monnaie calculée (Positive):", change);
        } else {
            display.innerText = '❌ Manque : ' + Math.abs(change).toLocaleString('fr-FR') + ' FCFA';
            display.style.background = 'var(--red-lt)';
            display.style.color = 'var(--red)';
            display.style.border = '1px solid var(--red-md)';
            display.style.display = 'block';
            console.warn("⚠️ [LOG] Montant insuffisant. Manque:", Math.abs(change));
        }
    } else {
        display.style.display = 'none';
    }
}

// ✅ FONCTION DE VALIDATION DEBUG (Exécutée avant l'envoi)
function validateFormDebug() {
    const paidAmount = document.getElementById('paidAmount').value;
    const paymentMethod = document.getElementById('paymentMethod').value;
    const formAction = document.getElementById('payForm').action;
    
    console.group("🚀 [DEBUG] TENTATIVE D'ENVOI DU FORMULAIRE");
    console.log("URL Cible:", formAction);
    console.log("Méthode:", "PUT (via @@method)");
    console.log("💰 paid_amount à envoyer:", paidAmount);
    console.log("💳 payment_method à envoyer:", paymentMethod);
    console.log("Token CSRF:", document.querySelector('input[name="_token"]').value.substring(0, 10) + "...");
    
    if (!paidAmount || paidAmount == 0) {
        console.error("❌ ERREUR CRITIQUE : Le montant est vide ou zéro !");
        alert("⚠️ ERREUR DEBUG : Le montant reçu est VIDE ou ZÉRO !\n\nValeur détectée : " + paidAmount + "\n\nLe formulaire NE SERA PAS envoyé.");
        console.groupEnd();
        return false; // Bloque l'envoi
    }
    
    // Message de confirmation avant envoi réel
    const confirmMsg = `CONFIRMATION ENVOI :\n\nVente ID: ${document.getElementById('mId').innerText}\nMontant Reçu: ${paidAmount} FCFA\nPaiement: ${paymentMethod}\n\nCliquez sur OK pour envoyer au serveur.`;
    
    const userConfirmed = confirm(confirmMsg);
    
    if (userConfirmed) {
        console.log("✅ Utilisateur a confirmé. Envoi en cours...");
    } else {
        console.log("⛔ Utilisateur a annulé l'envoi.");
    }
    
    console.groupEnd();
    return userConfirmed; 
}

window.onclick = function(e) {
    if (e.target == document.getElementById('paymentModal')) closeModal();
}
document.addEventListener('keydown', function(e) {
    if (e.key === "Escape") closeModal();
});

// Log au chargement de la page
console.log("📄 [PAGE LOAD] Page de détail de vente chargée. Vente ID: {{ $sale->id }}, Statut: {{ $sale->status }}");
</script>
@endsection