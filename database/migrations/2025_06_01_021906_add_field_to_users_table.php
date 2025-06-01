<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable();
            $table->integer('points')->default(0);
            $table->string('membership_level')->default('bronze');
            $table->string('avatar')->nullable();
            $table->text('address')->nullable();
            $table->date('birthdate')->nullable();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'points', 'membership_level', 'avatar', 'address', 'birthdate']);
        });
    }
};
