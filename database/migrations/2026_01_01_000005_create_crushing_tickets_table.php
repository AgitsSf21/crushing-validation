<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCrushingTicketsTable extends Migration
{
    public function up()
    {
        Schema::create('crushing_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 50)->unique()->index();
            $table->string('line', 50);
            $table->string('shift', 10);
            $table->string('status', 50)->default('Pending Pulling')->index();
            $table->string('need_leader_reason', 255)->nullable();
            $table->string('operator_npk', 50)->nullable()->index();
            $table->string('operator_name', 100)->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->string('approved_by', 100)->nullable();
            $table->text('remarks')->nullable();
            $table->string('maris_transaction_number', 100)->nullable();
            $table->timestamp('maris_input_at')->nullable();
            $table->string('maris_input_by', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('crushing_tickets');
    }
}