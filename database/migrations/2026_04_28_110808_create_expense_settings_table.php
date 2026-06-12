<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expense_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entity_id')->constrained('entities')->onDelete('cascade')->unique(); // 1 ligne par entité
            $table->decimal('urgent_max_amount', 12, 2)->default(25000.00); // Max par dépense urgente
            $table->integer('urgent_max_per_day')->default(2); // Nb max / jour / caissier
            $table->decimal('urgent_total_max_per_day', 12, 2)->default(50000.00); // Total max / jour / caissier
            $table->boolean('normal_requires_approval')->default(true); // Toujours TRUE
            $table->foreignId('updated_by')->constrained('users')->onDelete('cascade'); // Comptable uniquement
            $table->timestamps();
            $table->softDeletes();

            // Index pour audit
            $table->index('updated_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expense_settings');
    }
};