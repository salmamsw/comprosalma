<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterPriceToBigintInServicesTable extends Migration
{
    public function up()
    {
        Schema::table('services', function (Blueprint $table) {
            $table->bigInteger('price')->change();
        });
    }

    public function down()
    {
        Schema::table('services', function (Blueprint $table) {
            $table->integer('price')->change();
        });
    }
}
