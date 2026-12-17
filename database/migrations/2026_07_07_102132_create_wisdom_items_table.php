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
        Schema::create('wisdom_items', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->string('title');
            $blueprint->text('description');
            $blueprint->string('type')->default('video'); // video, article, audio
            $blueprint->string('duration');
            $blueprint->string('location')->nullable();
            $blueprint->string('image_path')->nullable();
            $blueprint->string('link')->nullable();
            $blueprint->boolean('is_featured')->default(false);
            $blueprint->date('published_at');
            $blueprint->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wisdom_items');
    }
};
