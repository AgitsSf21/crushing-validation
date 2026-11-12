<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLeaderNotesToCrushingTicketsTable extends Migration
{
    public function up()
    {
        Schema::table('crushing_tickets', function (Blueprint $table) {
            if (!Schema::hasColumn('crushing_tickets', 'leader_notes')) {
                $table->text('leader_notes')->nullable()->after('need_leader_reason');
            }
        });
    }

    public function down()
    {
        Schema::table('crushing_tickets', function (Blueprint $table) {
            if (Schema::hasColumn('crushing_tickets', 'leader_notes')) {
                $table->dropColumn('leader_notes');
            }
        });
    }
}

