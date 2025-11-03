<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bordereau_produits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bordereau_livraison_id')->constrained()->onDelete('cascade');
            $table->foreignId('produit_id')->constrained()->onDelete('cascade');
            $table->integer('quantite');
            $table->string('designation')->nullable();
            $table->decimal('prix_unitaire', 10, 2)->nullable();
            $table->decimal('prix_total', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bordereau_produits');
    }
};
