<?php
// app/Http/Controllers/UserController.php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Magasin;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // 🔐 Vérification des permissions via Policy
        $this->authorize('viewAny', User::class);
        
        $filters = $request->only(['search', 'role', 'status', 'magasin']);
        
        $query = User::where('entity_id', auth()->user()->entity_id)->with('magasin');

        if ($filters['search'] ?? null) {
            $query->where(function($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['search']}%")
                  ->orWhere('email', 'like', "%{$filters['search']}%");
            });
        }

        if ($filters['role'] ?? null) { $query->where('role', $filters['role']); }
        if ($filters['status'] ?? null) { $query->where('is_active', $filters['status'] === 'active'); }
        if ($filters['magasin'] ?? null) { $query->where('magasin_id', $filters['magasin']); }

        $users = $query->latest()->paginate(20)->withQueryString();
        $roles = ['admin', 'accountant', 'stock_manager', 'commercial', 'cashier'];
        $magasins = Magasin::where('entity_id', auth()->user()->entity_id)->get();

        return view('users.index', compact('users', 'roles', 'magasins', 'filters'));
    }

    public function create()
    {
        $this->authorize('create', User::class);
        
        $roles = ['admin', 'accountant', 'stock_manager', 'commercial', 'cashier'];
        $magasins = Magasin::where('entity_id', auth()->user()->entity_id)->get();
        
        return view('users.create', compact('roles', 'magasins'));
    }

    public function store(StoreUserRequest $request)
    {
        $this->authorize('create', User::class);
        
        DB::transaction(function () use ($request) {
            $user = User::create([
                'entity_id' => auth()->user()->entity_id,
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'magasin_id' => $request->magasin_id ?? null,
                'is_active' => $request->boolean('is_active'),
                'email_verified_at' => now(),
            ]);

            // Audit log (optionnel - commenter si AuditLog n'existe pas)
            if (class_exists(\App\Models\AuditLog::class)) {
                \App\Models\AuditLog::create([
                    'entity_id' => auth()->user()->entity_id,
                    'user_id' => auth()->id(),
                    'action' => 'user_created',
                    'table_name' => 'users',
                    'record_id' => $user->id,
                    'new_values' => $user->toArray(),
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);
            }
        });

        return redirect()->route('users.index')->with('success', 'Utilisateur créé avec succès.');
    }

    public function show(User $user)
    {
        $this->authorize('view', $user);
        
        $user->load('magasin');
        
        $stats = [
            'last_login' => $user->last_login_at?->diffForHumans() ?? 'Jamais',
            'login_count' => $user->login_count ?? 0,
        ];
        
        return view('users.show', compact('user', 'stats'));
    }

    public function edit(User $user)
    {
        $this->authorize('update', $user);
        
        $roles = ['admin', 'accountant', 'stock_manager', 'commercial', 'cashier'];
        $magasins = Magasin::where('entity_id', auth()->user()->entity_id)->get();
        
        return view('users.edit', compact('user', 'roles', 'magasins'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $this->authorize('update', $user);
        
        $oldValues = $user->toArray();

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'magasin_id' => $request->magasin_id ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        // Audit log (optionnel)
        if (class_exists(\App\Models\AuditLog::class)) {
            \App\Models\AuditLog::create([
                'entity_id' => auth()->user()->entity_id,
                'user_id' => auth()->id(),
                'action' => 'user_updated',
                'table_name' => 'users',
                'record_id' => $user->id,
                'old_values' => $oldValues,
                'new_values' => $user->toArray(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        }

        return redirect()->route('users.show', $user)->with('success', 'Utilisateur mis à jour avec succès.');
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);
        
        // Soft delete via is_active
        $user->update(['is_active' => false]);
        
        return redirect()->route('users.index')->with('success', 'Utilisateur désactivé avec succès.');
    }

    public function resetPassword(User $user)
    {
        $this->authorize('resetPassword', $user);
        
        $tempPassword = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 10);
        
        $user->update([
            'password' => Hash::make($tempPassword),
            'must_change_password' => true,
        ]);
        
        return redirect()->route('users.show', $user)
            ->with('success', "Mot de passe réinitialisé : <strong>{$tempPassword}</strong>")
            ->with('warning', 'L\'utilisateur devra changer son mot de passe à la prochaine connexion.');
    }
}