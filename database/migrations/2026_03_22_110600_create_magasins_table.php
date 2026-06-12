<?php
// database/migrations/2026_03_22_110600_create_magasins_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('magasins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entity_id')->constrained('entities')->onDelete('cascade');
            $table->foreignId('parent_id')->nullable()->constrained('magasins')->onDelete('set null');
            $table->string('name');
            $table->string('code')->unique();
            $table->string('type'); // entrepot, magasin, boutique
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['entity_id', 'type']);
            $table->index(['parent_id', 'type']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('magasins');
    }
};