<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transfer_requests', function (Blueprint $table) {
            // Supprimer la foreign key d'abord, puis modifier, puis recréer
            $table->dropForeign(['from_magasin_id']);
            $table->unsignedBigInteger('from_magasin_id')->nullable()->change();
            $table->foreign('from_magasin_id')->references('id')->on('magasins')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('transfer_requests', function (Blueprint $table) {
            $table->dropForeign(['from_magasin_id']);
            $table->unsignedBigInteger('from_magasin_id')->nullable(false)->change();
            $table->foreign('from_magasin_id')->references('id')->on('magasins');
        });
    }
};