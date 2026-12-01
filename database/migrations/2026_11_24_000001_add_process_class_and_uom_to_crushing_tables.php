<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProcessClassAndUomToCrushingTables extends Migration
{
    public function up()
    {
        Schema::table('crushing_tickets', function (Blueprint $table) {
            if (!Schema::hasColumn('crushing_tickets', 'process_class')) {
                $table->string('process_class', 50)->nullable()->default('ASSY')->after('shift');
            }
        });

        Schema::table('crushing_transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('crushing_transactions', 'uom')) {
                $table->string('uom', 20)->nullable()->default('Pcs')->after('quantity');
            }
        });
    }

    public function down()
    {
        Schema::table('crushing_tickets', function (Blueprint $table) {
            if (Schema::hasColumn('crushing_tickets', 'process_class')) {
                $table->dropColumn('process_class');
            }
        });

        Schema::table('crushing_transactions', function (Blueprint $table) {
            if (Schema::hasColumn('crushing_transactions', 'uom')) {
                $table->dropColumn('uom');
            }
        });
    }
}
