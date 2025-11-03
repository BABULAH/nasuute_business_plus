<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('factures', function (Blueprint $table) {
            $table->id();
            $table->string('numero');
$table->string('date');
$table->string('client');
$table->unsignedBigInteger('id_produit');
$table->foreign('id_produit')->references('id')->on('produits')->onDelete('cascade')->onUpdate('cascade');
$table->string('quantite');
$table->string('prixUnitaire');
$table->string('montantHT');
$table->string('tvaTotal');
$table->string('montantTTC');
$table->string('signature');

            $table->timestamps();
        });    }

    public function down()
    {
        Schema::dropIfExists('factures');    }
};