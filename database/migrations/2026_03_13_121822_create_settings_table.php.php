<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('string');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Insert default settings
        DB::table('settings')->insert([
            ['key' => 'default_room_capacity', 'value' => '4', 'type' => 'integer', 'description' => 'Default capacity for new rooms', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'max_booking_days', 'value' => '365', 'type' => 'integer', 'description' => 'Maximum days in advance for booking', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'min_booking_days', 'value' => '30', 'type' => 'integer', 'description' => 'Minimum days for booking duration', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('settings');
    }
};
