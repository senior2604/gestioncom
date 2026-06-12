<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expense_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entity_id')->constrained('entities')->onDelete('cascade');
            $table->string('name', 100);
            $table->string('code', 20)->nullable();
            $table->string('account_code', 20)->nullable(); // Pour mapping comptable
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['entity_id', 'is_active']);
            $table->unique(['entity_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expense_categories');
    }
};