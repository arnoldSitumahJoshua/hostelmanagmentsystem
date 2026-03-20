<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->integer('number_of_chairs')->nullable()->default(0)->after('capacity');
            $table->integer('number_of_desks')->nullable()->default(0)->after('number_of_chairs');
            $table->integer('number_of_keys')->nullable()->default(0)->after('number_of_desks');
            $table->boolean('track_furniture')->default(true)->after('number_of_keys');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn(['number_of_chairs', 'number_of_desks', 'number_of_keys', 'track_furniture']);
        });
    }
};
