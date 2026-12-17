<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();

            // Basics
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category');
            $table->string('level')->default('all');          // beginner | intermediate | advanced | all
            $table->string('instructor')->default('Chogyal Rinpoche');
            $table->string('language')->default('en');        // en | zh | en_zh

            // Cover & summary
            $table->string('image_path')->nullable();
            $table->text('excerpt');
            $table->string('intro_video_url')->nullable();

            // Full description (overview, what you will learn, syllabus, requirements)
            $table->longText('content');

            // Schedule & format
            $table->string('format')->default('online');      // online | in_person | hybrid
            $table->string('duration')->nullable();           // e.g. "6 weeks"
            $table->unsignedInteger('lessons_count')->nullable();
            $table->date('start_date')->nullable();           // empty = self-paced / anytime
            $table->date('end_date')->nullable();
            $table->string('schedule')->nullable();           // e.g. "Saturdays, 10:00–12:00 (Nepal time)"
            $table->string('location')->nullable();

            // Enrolment
            $table->decimal('price', 10, 2)->nullable();      // empty = free
            $table->string('currency', 3)->default('USD');
            $table->string('enrollment_url')->nullable();     // external registration link

            // Visibility
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
