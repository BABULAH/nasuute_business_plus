<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::table('bordereau_livraisons', function (Blueprint $table) {
        $table->unsignedBigInteger('devis_id')->nullable()->after('ville');

        // 🔗 clé étrangère vers devis
        $table->foreign('devis_id')->references('id')->on('devis')->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('bordereau_livraisons', function (Blueprint $table) {
        $table->dropForeign(['devis_id']);
        $table->dropColumn('devis_id');
    });
}

};
