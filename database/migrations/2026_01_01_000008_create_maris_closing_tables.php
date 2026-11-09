<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMarisClosingTables extends Migration
{
    public function up()
    {
        Schema::create('maris_closing_periods', function (Blueprint $table) {
            $table->id();
            $table->string('period_number', 40)->unique()->index();
            $table->timestamp('closed_at')->index();
            $table->string('closed_by', 100);
            $table->integer('ticket_count')->default(0);
            $table->decimal('total_amount', 18, 2)->default(0);
            $table->string('notes', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('maris_closing_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('maris_closing_periods')->onDelete('cascade');
            $table->foreignId('ticket_id')->unique()->constrained('crushing_tickets')->onDelete('cascade');
            $table->string('ticket_number_snapshot', 50);
            $table->string('maris_number_snapshot', 100);
            $table->decimal('amount_snapshot', 18, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('maris_closing_tickets');
        Schema::dropIfExists('maris_closing_periods');
    }
}