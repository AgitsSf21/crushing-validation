<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePartsTable extends Migration
{
    public function up()
    {
        Schema::create('parts', function (Blueprint $table) {
            $table->id();
            $table->string('line', 50);
            $table->string('model', 50);
            $table->string('part_number', 50);
            $table->string('sku', 100)->nullable()->index();
            $table->decimal('qty_child', 12, 3)->default(1);
            $table->string('part_name', 150);
            $table->string('return_location', 100)->nullable();
            $table->decimal('price', 15, 2)->default(0);
            $table->string('photo', 255)->nullable();
            $table->timestamps();

            $table->unique(['line', 'model', 'part_number'], 'uq_parts_line_model_number');
        });
    }

    public function down()
    {
        Schema::dropIfExists('parts');
    }
}