<?php
// database/migrations/xxxx_create_journal_entries_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entity_id')->constrained('entities')->onDelete('cascade');
            
            // ✅ CORRECTION : Ajout de ->nullable() avant ->constrained()
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            
            $table->string('reference')->unique();
            $table->date('date');
            $table->string('description')->nullable();
            $table->enum('status', ['draft', 'posted', 'cancelled'])->default('draft');
            
            $table->decimal('total_debit', 15, 2)->default(0);
            $table->decimal('total_credit', 15, 2)->default(0);
            $table->boolean('is_balanced')->default(false);
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['entity_id', 'date']);
            $table->index(['entity_id', 'status']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('journal_entries');
    }
};