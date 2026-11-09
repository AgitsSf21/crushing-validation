<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('npk', 50)->nullable()->unique()->index();
            $table->string('username', 50)->unique()->index();
            $table->string('nickname', 50)->nullable();
            $table->string('full_name', 100)->nullable();
            $table->string('name')->nullable();
            $table->string('email', 100)->nullable()->unique();
            $table->string('password', 255)->nullable();
            $table->string('role', 50)->default('operator')->index();
            $table->unsignedBigInteger('dept_id')->nullable()->index();
            $table->unsignedBigInteger('detail_dept_id')->nullable()->index();
            $table->unsignedBigInteger('position_id')->nullable()->index();
            $table->string('gender', 10)->nullable();
            $table->date('tgl_masuk')->nullable();
            $table->date('tgl_lahir')->nullable();
            $table->string('golongan', 50)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->softDeletes();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
}
