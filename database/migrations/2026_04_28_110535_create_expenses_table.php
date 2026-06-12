<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entity_id')->constrained('entities')->onDelete('cascade');
            $table->foreignId('magasin_id')->constrained('magasins')->onDelete('cascade');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade'); // Caissier
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null'); // Comptable
            $table->foreignId('expense_category_id')->constrained('expense_categories')->onDelete('restrict');
            
            $table->string('reference', 50)->unique(); // DEP-2026-00001
            $table->decimal('amount', 12, 2);
            $table->string('description', 255);
            $table->enum('priority', ['normal', 'urgent'])->default('normal');
            $table->string('urgency_reason', 100)->nullable(); // Si urgent
            $table->enum('status', ['pending', 'approved', 'rejected', 'recorded', 'pending_retroactive'])->default('pending');
            $table->text('rejected_reason')->nullable();
            $table->enum('payment_method', ['cash', 'mobile_money', 'card', 'bank_transfer'])->default('cash');
            $table->date('expense_date');
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('recorded_at')->nullable();
            
            // ✅ CORRIGÉ : Pas de foreign key car accounting_entries n'existe pas encore
            $table->unsignedBigInteger('accounting_entry_id')->nullable();
            // On ajoutera la contrainte plus tard quand le module compta sera créé
            
            $table->timestamps();
            $table->softDeletes();

            // Indexes pour performance
            $table->index(['entity_id', 'magasin_id', 'status']);
            $table->index(['entity_id', 'created_by', 'status']);
            $table->index(['priority', 'status']); // Pour trier urgentes d'abord
            $table->index(['expense_date']);
            $table->index(['status', 'approved_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};