<?php
// app/Http/Controllers/AuditController.php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuditController extends Controller
{
    /**
     * Liste des logs d'audit
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        
        // ✅ Seuls admin, comptable et stock_manager peuvent voir les logs
        if (!$user->isAdmin() && !$user->isAccountant() && !$user->isStockManager()) {
            abort(403, 'Accès refusé.');
        }
        
        $query = AuditLog::where('entity_id', $user->entity_id);
        
        // ✅ Filtres
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('table_name')) {
            $query->where('table_name', $request->table_name);
        }
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }
        if ($request->filled('start_date')) {
            $query->where('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->where('created_at', '<=', $request->end_date);
        }
        
        $logs = $query->with('user')
            ->latest()
            ->paginate(50)
            ->withQueryString();
            
        $users = User::where('entity_id', $user->entity_id)
            ->where('is_active', true)
            ->orderBy('name')
            ->pluck('name', 'id');
            
        $tables = DB::table('audit_logs')
            ->where('entity_id', $user->entity_id)
            ->distinct()
            ->pluck('table_name');
            
        $actions = ['created', 'updated', 'deleted', 'approved', 'rejected', 'shipped', 'received'];
        
        return view('admin.audit.index', compact('logs', 'users', 'tables', 'actions'));
    }

    /**
     * Afficher un log détaillé
     */
    public function show(AuditLog $auditLog)
    {
        $user = auth()->user();
        
        if (!$user->isAdmin() && !$user->isAccountant() && !$user->isStockManager()) {
            abort(403, 'Accès refusé.');
        }
        
        if ($auditLog->entity_id !== $user->entity_id) {
            abort(403, 'Accès refusé.');
        }
        
        $auditLog->load('user');
        
        // ✅ Décoder les valeurs JSON pour l'affichage
        $oldValues = json_decode($auditLog->old_values ?? '[]', true);
        $newValues = json_decode($auditLog->new_values ?? '[]', true);
        
        return view('admin.audit.show', compact('auditLog', 'oldValues', 'newValues'));
    }

    /**
     * Export des logs en CSV
     */
    public function export(Request $request)
    {
        $user = auth()->user();
        
        if (!$user->isAdmin() && !$user->isAccountant()) {
            abort(403, 'Seul un admin ou comptable peut exporter les logs.');
        }
        
        $query = AuditLog::where('entity_id', $user->entity_id);
        
        if ($request->filled('start_date')) {
            $query->where('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->where('created_at', '<=', $request->end_date);
        }
        
        $logs = $query->with('user')->latest()->get();
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="audit_logs_' . date('Y-m-d') . '.csv"',
        ];
        
        return response()->streamDownload(function () use ($logs) {
            $output = fopen('php://output', 'w');
            
            fputcsv($output, [
                'Date', 'User', 'Action', 'Table', 'Record ID', 'IP', 'Old Values', 'New Values'
            ], ';');
            
            foreach ($logs as $log) {
                fputcsv($output, [
                    $log->created_at->format('d/m/Y H:i'),
                    $log->user?->name ?? 'Système',
                    $log->action,
                    $log->table_name,
                    $log->record_id,
                    $log->ip_address,
                    $log->old_values,
                    $log->new_values,
                ], ';');
            }
            
            fclose($output);
        }, 'audit_logs_' . date('Y-m-d') . '.csv', $headers);
    }
}