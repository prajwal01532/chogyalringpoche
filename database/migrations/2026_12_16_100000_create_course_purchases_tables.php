<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // People who bought a course. They sign in with an emailed link, no password.
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('name')->nullable();
            $table->string('dodo_customer_id')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // One row per payment. Status "paid" unlocks the course; "refunded" and "disputed" do not.
        Schema::create('course_purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('dodo_payment_id')->nullable()->unique(); // empty for a course given by an admin
            $table->unsignedInteger('amount')->nullable();           // smallest currency unit, e.g. 1900 = USD 19.00
            $table->string('currency', 3)->nullable();
            $table->string('status')->default('paid');               // paid | refunded | disputed
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['student_id', 'course_id', 'status']);
        });

        // Webhook ids already handled, so a webhook Dodo sends twice is applied once.
        Schema::create('dodo_webhook_events', function (Blueprint $table) {
            $table->id();
            $table->string('webhook_id')->unique();
            $table->string('type');
            $table->timestamps();
        });

        // The Dodo product that sells each course. Products are per mode (test/live), so these are
        // not sent to the live site by SiteSync: each site creates its own.
        Schema::table('courses', function (Blueprint $table) {
            $table->string('dodo_product_id')->nullable();
            $table->string('dodo_product_mode')->nullable();
            $table->unsignedInteger('dodo_product_price')->nullable();
            $table->string('dodo_product_currency', 3)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['dodo_product_id', 'dodo_product_mode', 'dodo_product_price', 'dodo_product_currency']);
        });
        Schema::dropIfExists('dodo_webhook_events');
        Schema::dropIfExists('course_purchases');
        Schema::dropIfExists('students');
    }
};
