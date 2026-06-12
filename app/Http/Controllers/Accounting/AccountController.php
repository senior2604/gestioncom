<?php
// app/Http/Controllers/Accounting/AccountController.php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Http\Requests\StoreAccountRequest;
use App\Actions\Accounting\CreateAccount;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $query = Account::where('entity_id', auth()->user()->entity_id)
            ->with(['parent', 'children']);

        if ($request->input('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->input('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('code', 'like', "%{$request->search}%");
            });
        }

        $accounts = $query->orderBy('code')->get();

        return view('accounting.accounts.index', compact('accounts'));
    }

    public function store(StoreAccountRequest $request, CreateAccount $action)
    {
        $action->execute($request->validated());

        return redirect()->route('accounting.accounts.index')
            ->with('success', 'Compte créé avec succès.');
    }
}