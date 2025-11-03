<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bordereau_livraisons', function (Blueprint $table) {
            $table->id();
            $table->string('numero');
$table->string('date');
$table->string('client');
$table->string('ville');
$table->unsignedBigInteger('id_produit');
$table->foreign('id_produit')->references('id')->on('produits')->onDelete('cascade')->onUpdate('cascade');
$table->string('quantite');

            $table->timestamps();
        });    }

    public function down()
    {
        Schema::dropIfExists('bordereau_livraisons');    }
};