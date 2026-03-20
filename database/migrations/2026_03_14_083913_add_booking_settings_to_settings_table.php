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
        // Add booking approval mode setting
        DB::table('settings')->insert([
            [
                'key' => 'booking_approval_mode',
                'value' => 'automatic', // automatic or approval
                'type' => 'string',
                'description' => 'Booking approval mode: automatic (instant confirmation) or approval (admin must approve)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('settings')->where('key', 'booking_approval_mode')->delete();
    }
};
