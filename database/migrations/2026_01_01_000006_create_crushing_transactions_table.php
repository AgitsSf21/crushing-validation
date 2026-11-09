<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCrushingTransactionsTable extends Migration
{
    public function up()
    {
        Schema::create('crushing_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('temp_ticket', 100)->nullable()->index();
            $table->foreignId('ticket_id')->nullable()->constrained('crushing_tickets')->onDelete('cascade');
            $table->string('line', 50);
            $table->string('model', 100);
            $table->string('part_number', 50);
            $table->string('part_name', 150);
            $table->integer('quantity');
            $table->string('jenis_ng', 150)->nullable();
            $table->string('source_type', 30)->default('manual');
            $table->decimal('price', 15, 2)->default(0);
            $table->string('shift', 10);
            $table->string('validation_status', 20)->default('Waiting');
            $table->timestamp('validated_at')->nullable();
            $table->string('validated_by', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('crushing_transactions');
    }
}