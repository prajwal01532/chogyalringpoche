<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Student accounts and dashboard:
 * - students can register with a password (email must be verified before password login);
 * - a course can give access for a limited number of days (empty = lifetime), stored per purchase;
 * - students mark lessons complete, so the dashboard shows progress and time left;
 * - admins send messages to selected students (email + dashboard inbox).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('password')->nullable();              // null = signs in by emailed link only
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('last_login_at')->nullable();
        });

        // Separate from the admins' password_reset_tokens: the same email may be an admin and a student.
        Schema::create('student_password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->unsignedInteger('access_days')->nullable();  // empty = lifetime access
        });

        Schema::table('course_purchases', function (Blueprint $table) {
            $table->timestamp('expires_at')->nullable();         // empty = lifetime access
        });

        Schema::create('lesson_completions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_lesson_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['student_id', 'course_lesson_id']);
        });

        Schema::create('student_messages', function (Blueprint $table) {
            $table->id();
            $table->string('subject');
            $table->text('body');
            $table->boolean('emailed')->default(true);
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // admin who sent it
            $table->timestamps();
        });

        Schema::create('student_message_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_message_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->unique(['student_message_id', 'student_id']);
            $table->index(['student_id', 'read_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_message_recipients');
        Schema::dropIfExists('student_messages');
        Schema::dropIfExists('lesson_completions');
        Schema::table('course_purchases', fn (Blueprint $table) => $table->dropColumn('expires_at'));
        Schema::table('courses', fn (Blueprint $table) => $table->dropColumn('access_days'));
        Schema::dropIfExists('student_password_reset_tokens');
        Schema::table('students', fn (Blueprint $table) => $table->dropColumn(['password', 'email_verified_at', 'last_login_at']));
    }
};
