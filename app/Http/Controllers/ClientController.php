<?php
// app/Http/Controllers/ClientController.php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Actions\Clients\CreateClient;
use App\Actions\Clients\UpdateClient;
use App\Actions\Clients\DeleteClient;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'category', 'payment_mode', 'zone', 'status']);
        
        $query = Client::where('entity_id', auth()->user()->entity_id);

        // Filtres (Section 5.1 & 5.3)
        if ($filters['search'] ?? null) {
            $query->where(function($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['search']}%")
                  ->orWhere('email', 'like', "%{$filters['search']}%")
                  ->orWhere('phone', 'like', "%{$filters['search']}%")
                  ->orWhere('num_fiscal', 'like', "%{$filters['search']}%");
            });
        }

        if ($filters['category'] ?? null) {
            $query->where('category', $filters['category']);
        }

        if ($filters['payment_mode'] ?? null) {
            $query->where('payment_mode', $filters['payment_mode']);
        }

        if ($filters['zone'] ?? null) {
            $query->where('zone', $filters['zone']);
        }

        if (isset($filters['status'])) {
            $query->where('is_active', $filters['status'] === 'active');
        }

        // Segmentation clients (Section 5.3)
        $clients = $query->withCount(['purchases' ?? []])
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $categories = ['vip', 'regular', 'occasional'];
        $paymentModes = ['cash', 'check', 'transfer', 'card', 'credit'];

        return view('clients.index', compact('clients', 'categories', 'paymentModes', 'filters'));
    }

    public function create()
    {
        $categories = ['vip', 'regular', 'occasional'];
        $paymentModes = ['cash', 'check', 'transfer', 'card', 'credit'];

        return view('clients.create', compact('categories', 'paymentModes'));
    }

    public function store(StoreClientRequest $request, CreateClient $action)
    {
        $client = $action->execute($request->validated());

        return redirect()->route('clients.show', $client)
            ->with('success', 'Client créé avec succès.');
    }

    public function show(Client $client)
    {
        $this->authorize('view', $client);

        $client->load(['purchases' => function($q) {
            $q->with(['magasin', 'user'])->latest()->take(10);
        }]);

        // Statistiques client (Section 5.3)
        $stats = [
            'total_purchases' => $client->purchase_count,
            'total_revenue' => $client->total_revenue,
            'average_purchase' => $client->purchase_count > 0 
                ? $client->total_revenue / $client->purchase_count 
                : 0,
            'last_purchase' => $client->last_purchase_date,
        ];

        return view('clients.show', compact('client', 'stats'));
    }

    public function edit(Client $client)
    {
        $this->authorize('update', $client);

        $categories = ['vip', 'regular', 'occasional'];
        $paymentModes = ['cash', 'check', 'transfer', 'card', 'credit'];

        return view('clients.edit', compact('client', 'categories', 'paymentModes'));
    }

    public function update(UpdateClientRequest $request, Client $client, UpdateClient $action)
    {
        $this->authorize('update', $client);

        $action->execute($client, $request->validated());

        return redirect()->route('clients.show', $client)
            ->with('success', 'Client mis à jour avec succès.');
    }

    public function destroy(Client $client, DeleteClient $action)
    {
        $this->authorize('delete', $client);

        $action->execute($client);

        return redirect()->route('clients.index')
            ->with('success', 'Client supprimé avec succès.');
    }

    // Relevé de compte client (Section 5.1)
    public function statements(Client $client)
    {
        $this->authorize('view', $client);

        $statements = $client->transactions()
            ->with(['magasin', 'user'])
            ->latest()
            ->paginate(50);

        return view('clients.statements', compact('client', 'statements'));
    }
}