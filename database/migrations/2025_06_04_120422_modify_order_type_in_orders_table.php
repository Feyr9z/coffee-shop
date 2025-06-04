<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            // Drop existing enum column
            $table->dropColumn('order_type');
            // Recreate with new options
            $table->enum('order_type', ['dine-in', 'takeaway', 'delivery'])->after('order_number');
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('order_type');
            $table->enum('order_type', ['dine-in', 'takeaway'])->after('order_number');
        });
    }
};
