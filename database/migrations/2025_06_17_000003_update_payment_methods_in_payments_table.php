<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, modify the column to allow VARCHAR to store all payment methods
        Schema::table('payments', function (Blueprint $table) {
            // Drop the ENUM and create a VARCHAR column instead
            DB::statement("ALTER TABLE payments MODIFY COLUMN payment_method VARCHAR(20)");
        });

        // Update any existing records
        DB::table('payments')
            ->whereNull('payment_method')
            ->update(['payment_method' => 'cash']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Convert back to original type if needed
            DB::statement("ALTER TABLE payments MODIFY COLUMN payment_method VARCHAR(20)");
        });
    }
};
