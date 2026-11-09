<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNgMastersTable extends Migration
{
    public function up()
    {
        Schema::create('ng_classifications', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->timestamps();
        });

        Schema::create('ng_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150)->unique();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ng_types');
        Schema::dropIfExists('ng_classifications');
    }
}