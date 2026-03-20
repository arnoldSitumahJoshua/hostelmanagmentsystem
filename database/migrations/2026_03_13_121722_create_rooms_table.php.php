<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('room_number')->unique();
            $table->integer('capacity')->default(4);
            $table->integer('current_occupants')->default(0);
            $table->string('floor')->nullable();
            $table->string('building')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Index for faster queries
            $table->index('room_number');
            $table->index('is_active');
        });
    }

    public function down()
    {
        Schema::dropIfExists('rooms');
    }
};
