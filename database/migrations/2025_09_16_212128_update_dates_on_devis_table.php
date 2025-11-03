<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('devis', function (Blueprint $table) {
        $table->datetime('date_creation')->nullable(false)->change();
        $table->datetime('date_echeance')->nullable(false)->change();
    });
}

public function down()
{
    Schema::table('devis', function (Blueprint $table) {
        $table->string('date_creation')->nullable()->change();
        $table->string('date_echeance')->nullable()->change();
    });
}

};
