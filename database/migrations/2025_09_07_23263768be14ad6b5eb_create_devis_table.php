<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('devis', function (Blueprint $table) {
            $table->id();
            $table->string('numero');
$table->string('date_creation');
$table->string('date_echeance');
$table->string('client');
$table->unsignedBigInteger('id_produit');
$table->foreign('id_produit')->references('id')->on('produits')->onDelete('cascade')->onUpdate('cascade');
$table->string('quantite');
$table->string('prix_unitaire');
$table->string('prix_total');
$table->string('total');

            $table->timestamps();
        });    }

    public function down()
    {
        Schema::dropIfExists('devis');    }
};