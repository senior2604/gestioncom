<?php
// app/Http/Controllers/Purchases/SupplierInvoiceController.php

namespace App\Http\Controllers\Purchases;

use App\Http\Controllers\Controller;
use App\Models\SupplierInvoice;
use App\Models\Fournisseur;
use App\Models\PurchaseOrder;
use App\Models\Magasin;
use App\Http\Requests\StoreSupplierInvoiceRequest;
use App\Actions\Purchases\CreateSupplierInvoice;
use App\Actions\Purchases\MatchInvoiceWithOrder;
use App\Actions\Purchases\RecordInvoicePayment;
use Illuminate\Http\Request;

class SupplierInvoiceController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['fournisseur', 'status', 'start_date', 'end_date', 'payment_status']);
        
        $query = SupplierInvoice::with(['fournisseur', 'magasin', 'purchaseOrder', 'user'])
            ->where('entity_id', auth()->user()->entity_id);

        // Filtres (Section 6.3)
        if ($filters['fournisseur'] ?? null) {
            $query->where('fournisseur_id', $filters['fournisseur']);
        }

        if ($filters['status'] ?? null) {
            $query->where('status', $filters['status']);
        }

        if ($filters['payment_status'] ?? null) {
            if ($filters['payment_status'] === 'paid') {
                $query->where('amount_remaining', 0);
            } elseif ($filters['payment_status'] === 'pending') {
                $query->where('amount_remaining', '>', 0);
            }
        }

        if ($filters['start_date'] ?? null) {
            $query->where('invoice_date', '>=', $filters['start_date']);
        }

        if ($filters['end_date'] ?? null) {
            $query->where('invoice_date', '<=', $filters['end_date']);
        }

        $invoices = $query->latest('invoice_date')->paginate(20)->withQueryString();
        $fournisseurs = Fournisseur::where('entity_id', auth()->user()->entity_id)->get();
        $statuses = ['pending', 'partial', 'paid', 'cancelled'];

        return view('purchases.invoices.index', compact('invoices', 'fournisseurs', 'filters', 'statuses'));
    }

    public function create()
    {
        $fournisseurs = Fournisseur::where('entity_id', auth()->user()->entity_id)->where('is_active', true)->get();
        $magasins = Magasin::where('entity_id', auth()->user()->entity_id)->where('is_active', true)->get();
        $purchaseOrders = PurchaseOrder::where('entity_id', auth()->user()->entity_id)
            ->whereIn('status', ['received', 'partial'])
            ->get();

        return view('purchases.invoices.create', compact('fournisseurs', 'magasins', 'purchaseOrders'));
    }

    public function store(StoreSupplierInvoiceRequest $request, CreateSupplierInvoice $action)
    {
        $invoice = $action->execute($request->validated());

        return redirect()->route('purchases.invoices.show', $invoice)
            ->with('success', 'Facture fournisseur enregistrée avec succès.');
    }

    public function show(SupplierInvoice $invoice)
    {
        $this->authorize('view', $invoice);

        $invoice->load(['fournisseur', 'magasin', 'purchaseOrder', 'user', 'lines.product', 'payments']);

        return view('purchases.invoices.show', compact('invoice'));
    }

    public function edit(SupplierInvoice $invoice)
    {
        $this->authorize('update', $invoice);

        $fournisseurs = Fournisseur::where('entity_id', auth()->user()->entity_id)->where('is_active', true)->get();
        $magasins = Magasin::where('entity_id', auth()->user()->entity_id)->where('is_active', true)->get();
        $purchaseOrders = PurchaseOrder::where('entity_id', auth()->user()->entity_id)
            ->whereIn('status', ['received', 'partial'])
            ->get();

        return view('purchases.invoices.edit', compact('invoice', 'fournisseurs', 'magasins', 'purchaseOrders'));
    }

    public function update(StoreSupplierInvoiceRequest $request, SupplierInvoice $invoice, CreateSupplierInvoice $action)
    {
        $this->authorize('update', $invoice);

        $action->update($invoice, $request->validated());

        return redirect()->route('purchases.invoices.show', $invoice)
            ->with('success', 'Facture mise à jour avec succès.');
    }

    // Rapprochement facture avec bon de commande (Section 6.3.2)
    public function match(SupplierInvoice $invoice, Request $request, MatchInvoiceWithOrder $action)
    {
        $this->authorize('match', $invoice);

        $action->execute($invoice, $request->validated());

        return redirect()->route('purchases.invoices.show', $invoice)
            ->with('success', 'Facture rapprochée avec le bon de commande.');
    }

    // Enregistrer un paiement (Section 6.3.3)
    public function recordPayment(SupplierInvoice $invoice, Request $request, RecordInvoicePayment $action)
    {
        $this->authorize('payment', $invoice);

        $action->execute($invoice, $request->validated());

        return redirect()->route('purchases.invoices.show', $invoice)
            ->with('success', 'Paiement enregistré avec succès.');
    }
}