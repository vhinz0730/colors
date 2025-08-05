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
        Schema::create('colors', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('color_photo_path', 2048);
            $table->string('tint')->nullable();
            $table->string('hue')->nullable();
            $table->string('shade')->nullable();
            $table->string('tone')->nullable();
            $table->string('base')->nullable();
            $table->string('color')->nullable();
            $table->string('gray')->nullable();
            $table->string('cyan')->nullable();
            $table->string('magenta')->nullable();
            $table->string('yellow')->nullable();
            $table->string('black')->nullable();
            $table->string('white')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('colors');
    }
};
