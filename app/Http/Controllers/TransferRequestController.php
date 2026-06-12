<?php
// app/Http/Controllers/TransferRequestController.php

namespace App\Http\Controllers;

use App\Models\TransferRequest;
use App\Models\TransferRequestLine;
use App\Models\Product;
use App\Models\Magasin;
use App\Models\Transfer;
use App\Models\TransferLine;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TransferRequestController extends Controller
{
    /**
     * Liste des demandes de transfert
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $filters = $request->only(['status', 'from_magasin_id', 'to_magasin_id']);

        $query = TransferRequest::where('entity_id', $user->entity_id)
            ->with(['fromMagasin', 'toMagasin', 'createdBy', 'lines.product']);

        // ✅ Filtrage par rôle
        if (!$user->isAdmin() && !$user->isStockManager()) {
            // Vendeur/Caissier : voit toutes les demandes de SON magasin
            $query->where(function ($q) use ($user) {
                $q->where('to_magasin_id', $user->magasin_id)
                  ->orWhere('from_magasin_id', $user->magasin_id);
            });
        }

        // Filtres optionnels
        if ($filters['status'] ?? null) {
            $query->where('status', $filters['status']);
        }
        if ($filters['from_magasin_id'] ?? null) {
            $query->where('from_magasin_id', $filters['from_magasin_id']);
        }
        if ($filters['to_magasin_id'] ?? null) {
            $query->where('to_magasin_id', $filters['to_magasin_id']);
        }

        $requests = $query->latest()->paginate(20)->withQueryString();

        $magasins = Magasin::where('entity_id', $user->entity_id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        // Compteur de demandes en attente (pour l'alerte admin)
        $pendingCount = 0;
        if ($user->isAdmin() || $user->isStockManager()) {
            $pendingCount = TransferRequest::where('entity_id', $user->entity_id)
                ->where('status', 'pending_request')
                ->count();
        }

        return view('stock.transfer-requests.index', compact('requests', 'magasins', 'filters', 'pendingCount'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        $user = auth()->user();

        if (!$user->canCreateTransfer()) {
            abort(403, 'Vous n\'êtes pas autorisé à créer des demandes.');
        }

        $products = Product::where('entity_id', $user->entity_id)
            ->where('magasin_id', $user->magasin_id)
            ->where('is_active', true)
            ->with('category')
            ->orderBy('name')
            ->get();

        return view('stock.transfer-requests.create', compact('products'));
    }

    /**
     * Enregistrer une nouvelle demande
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        if (!$user->canCreateTransfer()) {
            abort(403, 'Vous n\'êtes pas autorisé à créer des demandes.');
        }

        $validated = $request->validate([
            'justification'         => 'nullable|string|max:500',
            'products'              => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity'   => 'required|integer|min:1',
        ]);

        $toMagasinId   = $user->magasin_id;
        $fromMagasinId = null;

        DB::beginTransaction();
        try {
            $transferRequest = TransferRequest::create([
                'entity_id'       => $user->entity_id,
                'from_magasin_id' => $fromMagasinId,
                'to_magasin_id'   => $toMagasinId,
                'created_by'      => $user->id,
                'reference'       => TransferRequest::generateReference(),
                'status'          => 'pending_request',
                'justification'   => $validated['justification'] ?? null,
            ]);

            foreach ($validated['products'] as $item) {
                TransferRequestLine::create([
                    'transfer_request_id' => $transferRequest->id,
                    'product_id'          => $item['product_id'],
                    'quantity_requested'  => $item['quantity'],
                ]);
            }

            DB::commit();

            Log::info('TransferRequest created', [
                'id'            => $transferRequest->id,
                'reference'     => $transferRequest->reference,
                'to_magasin_id' => $toMagasinId,
                'created_by'    => $user->id,
            ]);

            return redirect()->route('stock.transfer-requests.show', $transferRequest)
                ->with('success', 'Demande créée avec succès. En attente d\'affectation d\'un magasin source par l\'admin.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('TransferRequest creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Afficher une demande
     */
    public function show(TransferRequest $transferRequest)
    {
        $user = auth()->user();

        $isOwner        = ($transferRequest->created_by === $user->id);
        $isDestinataire = ($transferRequest->to_magasin_id === $user->magasin_id);
        $isSource       = ($transferRequest->from_magasin_id === $user->magasin_id);

        if (!$user->isAdmin() && !$user->isStockManager() && !$isOwner && !$isDestinataire && !$isSource) {
            abort(403, 'Accès refusé.');
        }

        $transferRequest->load(['fromMagasin', 'toMagasin', 'createdBy', 'approvedBy', 'lines.product', 'convertedTransfer']);

        $allMagasins = [];
        if ($user->isAdmin() || $user->isStockManager()) {
            $allMagasins = Magasin::where('entity_id', $user->entity_id)
                ->where('is_active', true)
                ->orderBy('name')
                ->get();
        }

        return view('stock.transfer-requests.show', compact('transferRequest', 'allMagasins'));
    }

    /**
     * Générer le PDF du Bon de Demande
     */
    public function printRequest(TransferRequest $transferRequest)
    {
        $user = auth()->user();

        $isOwner        = ($transferRequest->created_by === $user->id);
        $isDestinataire = ($transferRequest->to_magasin_id === $user->magasin_id);
        $isSource       = ($transferRequest->from_magasin_id === $user->magasin_id);

        if (!$user->isAdmin() && !$user->isStockManager() && !$isOwner && !$isDestinataire && !$isSource) {
            abort(403, 'Accès refusé.');
        }

        $transferRequest->load([
            'fromMagasin',
            'toMagasin',
            'createdBy',
            'approvedBy',
            'lines.product',
        ]);

        $pdf = Pdf::loadView('stock.transfer-requests.pdf', compact('transferRequest'))
            ->setPaper('a4', 'portrait');

        $filename = 'bon-demande-' . $transferRequest->reference . '.pdf';

        return $pdf->stream($filename);
    }

    /**
     * Approuver une demande → Crée un transfert automatiquement
     */
    public function approve(TransferRequest $transferRequest, Request $request)
    {
        $user = auth()->user();

        if (!$user->canApproveTransfer()) {
            abort(403, 'Vous n\'êtes pas autorisé à approuver des demandes.');
        }

        if ($transferRequest->status !== 'pending_request') {
            return back()->withErrors(['status' => 'Cette demande ne peut plus être approuvée.']);
        }

        $rules = [
            'lines'                     => 'nullable|array',
            'lines.*.id'                => 'required_with:lines|exists:transfer_request_lines,id',
            'lines.*.quantity_approved' => 'required_with:lines|integer|min:0',
        ];

        if (is_null($transferRequest->from_magasin_id)) {
            $rules['from_magasin_id'] = 'required|exists:magasins,id';
        }

        $validated = $request->validate($rules);

        if (isset($validated['from_magasin_id'])) {
            $transferRequest->update([
                'from_magasin_id' => $validated['from_magasin_id'],
            ]);
        }

        $transfer = $this->createTransferFromRequest($transferRequest, $validated['lines'] ?? []);

        $transferRequest->update([
            'status'                => 'converted',
            'approved_by'           => $user->id,
            'converted_transfer_id' => $transfer->id,
        ]);

        Log::info('TransferRequest approved and converted', [
            'request_id'  => $transferRequest->id,
            'transfer_id' => $transfer->id,
            'by'          => $user->id,
        ]);

        return redirect()->route('stock.transfers.show', $transfer)
            ->with('success', 'Demande approuvée. Transfert créé automatiquement.');
    }

    /**
     * Helper : Créer un transfert depuis une demande
     */
    protected function createTransferFromRequest(TransferRequest $request, array $adjustedLines = []): Transfer
    {
        $user = auth()->user();

        if (is_null($request->from_magasin_id)) {
            throw new \Exception("Impossible de créer le transfert : aucun magasin source défini.");
        }

        $linesData = [];
        foreach ($request->lines as $line) {
            $adjustedQty = $line->quantity_requested;

            $adjusted = collect($adjustedLines)->firstWhere('id', $line->id);
            if ($adjusted && isset($adjusted['quantity_approved'])) {
                $adjustedQty = max(0, (int) $adjusted['quantity_approved']);
            }

            $linesData[] = [
                'product_id'         => $line->product_id,
                'quantity'           => $adjustedQty,
                'quantity_requested' => $line->quantity_requested,
                'quantity_approved'  => $adjustedQty,
                'unit_cost'          => $line->product?->purchase_price ?? 0,
            ];
        }

        $transfer = Transfer::create([
            'entity_id'       => $request->entity_id,
            'from_magasin_id' => $request->from_magasin_id,
            'to_magasin_id'   => $request->to_magasin_id,
            'created_by'      => $request->created_by,
            'approved_by'     => $request->approved_by ?? $user->id,
            'reference'       => Transfer::generateReference(),
            'status'          => 'approved',
            'transfer_date'   => now(),
            'approved_at'     => now(),
            'notes'           => "Créé automatiquement depuis la demande #{$request->reference}",
        ]);

        foreach ($linesData as $lineData) {
            TransferLine::create([
                'transfer_id' => $transfer->id,
                ...$lineData,
            ]);
        }

        $transfer->refresh();
        $transfer->update([
            'total_items' => $transfer->lines->sum('quantity'),
            'total_value' => $transfer->lines->sum(fn($l) => $l->quantity * $l->unit_cost),
        ]);

        return $transfer;
    }

    /**
     * Refuser une demande
     */
    public function reject(TransferRequest $transferRequest, Request $request)
    {
        $user = auth()->user();

        if (!$user->canApproveTransfer()) {
            abort(403, 'Vous n\'êtes pas autorisé à refuser des demandes.');
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $transferRequest->update([
            'status'           => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
            'approved_by'      => $user->id,
        ]);

        Log::info('TransferRequest rejected', [
            'id'     => $transferRequest->id,
            'by'     => $user->id,
            'reason' => $validated['rejection_reason'],
        ]);

        return back()->with('success', 'Demande refusée. Le demandeur a été notifié.');
    }

    /**
     * Annuler une demande (par le créateur ou un admin)
     */
    public function cancel(TransferRequest $transferRequest)
    {
        $user = auth()->user();

        if ($transferRequest->created_by !== $user->id && !$user->isAdmin()) {
            abort(403, 'Vous ne pouvez annuler que vos propres demandes.');
        }

        if (!in_array($transferRequest->status, ['pending_request'])) {
            return back()->withErrors(['status' => 'Cette demande ne peut plus être annulée.']);
        }

        $transferRequest->update([
            'status'       => 'cancelled',
            'cancelled_by' => $user->id,
            'cancelled_at' => now(),
        ]);

        Log::info('TransferRequest cancelled', [
            'id' => $transferRequest->id,
            'by' => $user->id,
        ]);

        return back()->with('success', 'Demande annulée.');
    }
}