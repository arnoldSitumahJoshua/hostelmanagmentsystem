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
            // Add block_id column
            $table->foreignId('block_id')->nullable()->after('id')->constrained('blocks')->nullOnDelete();

            // Rename building to block_name for backward compatibility
            $table->renameColumn('building', 'old_building');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropForeign(['block_id']);
            $table->dropColumn('block_id');
            $table->renameColumn('old_building', 'building');
        });
    }
};
