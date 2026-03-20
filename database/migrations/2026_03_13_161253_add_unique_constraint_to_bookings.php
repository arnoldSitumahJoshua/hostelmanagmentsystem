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
        // First, clean up any duplicate active bookings
        DB::statement("
            DELETE b1 FROM bookings b1
            INNER JOIN bookings b2 
            WHERE b1.id > b2.id 
            AND b1.user_id = b2.user_id 
            AND b1.status IN ('pending', 'confirmed')
            AND b2.status IN ('pending', 'confirmed')
        ");

        // Add a partial unique index (MySQL 5.7+ doesn't support partial indexes directly)
        // Instead, we'll use a unique constraint and handle it in application logic
        // But we can add a composite index for better performance
        Schema::table('bookings', function (Blueprint $table) {
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'status']);
        });
    }
};
