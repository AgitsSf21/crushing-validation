<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPhotoAndDescriptionToCrushingTables extends Migration
{
    public function up()
    {
        Schema::table('crushing_transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('crushing_transactions', 'photo_path')) {
                $table->string('photo_path', 255)->nullable()->after('validation_status');
            }
            if (!Schema::hasColumn('crushing_transactions', 'description')) {
                $table->text('description')->nullable()->after('photo_path');
            }
        });

        Schema::table('crushing_tickets', function (Blueprint $table) {
            if (!Schema::hasColumn('crushing_tickets', 'pulling_chat_alert')) {
                $table->text('pulling_chat_alert')->nullable()->after('remarks');
            }
        });
    }

    public function down()
    {
        Schema::table('crushing_transactions', function (Blueprint $table) {
            if (Schema::hasColumn('crushing_transactions', 'photo_path')) {
                $table->dropColumn('photo_path');
            }
            if (Schema::hasColumn('crushing_transactions', 'description')) {
                $table->dropColumn('description');
            }
        });

        Schema::table('crushing_tickets', function (Blueprint $table) {
            if (Schema::hasColumn('crushing_tickets', 'pulling_chat_alert')) {
                $table->dropColumn('pulling_chat_alert');
            }
        });
    }
}

