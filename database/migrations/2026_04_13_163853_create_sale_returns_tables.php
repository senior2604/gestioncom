<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Table principale des retours (Avoirs)
        Schema::create('sale_returns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entity_id')->constrained()->onDelete('cascade');
            $table->foreignId('original_sale_id')->constrained('sales')->onDelete('restrict'); // Lien vers la vente originale
            $table->foreignId('client_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('magasin_id')->constrained('magasins')->onDelete('restrict');
            $table->foreignId('user_id')->constrained('users'); // Qui a fait le retour
            
            $table->string('reference')->unique(); // Ex: AVOIR-2026-001
            $table->enum('status', ['pending', 'validated', 'refunded'])->default('pending');
            
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->text('reason')->nullable(); // Motif du retour
            
            $table->timestamp('validated_at')->nullable();
            $table->foreignId('validated_by')->nullable()->constrained('users');
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['original_sale_id', 'status']);
        });

        // 2. Table des lignes de retour (Détail des produits)
        Schema::create('sale_return_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_return_id')->constrained('sale_returns')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict');
            $table->foreignId('original_sale_line_id')->nullable()->constrained('sale_lines')->onDelete('set null'); // Lien vers la ligne originale
            
            $table->integer('quantity')->default(1);
            $table->decimal('unit_price', 15, 2); // Prix au moment du retour
            $table->decimal('subtotal', 15, 2);
            
            $table->enum('condition', ['good', 'damaged', 'expired'])->default('good'); // État du produit retourné
            $table->text('notes')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_return_lines');
        Schema::dropIfExists('sale_returns');
    }
};