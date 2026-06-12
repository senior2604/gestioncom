<?php
// app/Http/Controllers/PosController.php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Client;
use Illuminate\Http\Request;

class PosController extends Controller
{
    public function index()
    {
        // Un caissier ne voit que les produits actifs de SON magasin (si limité)
        $query = Product::where('entity_id', auth()->user()->entity_id)
            ->where('is_active', true)
            ->where('stock_qty', '>', 0); // Seulement les produits en stock
        
        if (auth()->user()->magasin_id) {
            $query->where('magasin_id', auth()->user()->magasin_id);
        }
        
        $products = $query->with('category')->orderBy('name')->take(100)->get();
        
        // Clients pour la vente (limité à 50 pour la performance)
        $clients = Client::where('entity_id', auth()->user()->entity_id)
            ->where('is_active', true)
            ->orderBy('name')
            ->take(50)
            ->get();
        
        return view('pos.index', compact('products', 'clients'));
    }
    
    public function processSale(Request $request)
    {
        // Validation minimale
        $validated = $request->validate([
            'client_id' => 'nullable|exists:clients,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'payment_mode' => 'required|in:cash,card,check,mobile',
            'amount_paid' => 'required|numeric|min:0',
        ]);
        
        // 🚨 Ici, tu enregistrerais la vente en base + mise à jour stock
        // Pour l'instant, simulation de succès :
        
        return redirect()->route('pos.index')
            ->with('success', '✅ Vente enregistrée avec succès !');
    }
    
    public function history()
    {
        // Historique des ventes du caissier actuel
        return view('pos.history');
    }
    
    public function closeShift()
    {
        // Rapport de clôture de caisse
        return view('pos.close');
    }
}