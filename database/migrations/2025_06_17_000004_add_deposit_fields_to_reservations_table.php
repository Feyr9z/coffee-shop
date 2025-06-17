<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->decimal('deposit_amount', 10, 2)->nullable();
            $table->string('deposit_status')->default('pending'); // pending, paid, refunded
            $table->foreignId('payment_id')->nullable()->constrained('payments')->onDelete('set null');
            $table->timestamp('deposit_paid_at')->nullable();
        });
    }

    public function down()
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropForeign(['payment_id']);
            $table->dropColumn([
                'deposit_amount',
                'deposit_status',
                'payment_id',
                'deposit_paid_at'
            ]);
        });
    }
};
