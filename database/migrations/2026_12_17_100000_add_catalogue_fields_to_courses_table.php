<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fields from the $9.99 micro-course catalogue blueprint:
 * - a PDF workbook delivered only to buyers (kept on the private disk, never in public/storage);
 * - a release date, so new courses can be announced as "coming soon" and open on schedule;
 * - a social keyword ("TUMMO") that becomes the short link /c/tummo for bios and DMs.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('workbook_path')->nullable();     // private disk: course-workbooks/xyz.pdf
            $table->string('workbook_label')->nullable();    // e.g. "8-page PDF practice guide"
            $table->date('release_date')->nullable();        // empty = available now
            $table->string('social_keyword', 40)->nullable()->unique();
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropUnique(['social_keyword']);
            $table->dropColumn(['workbook_path', 'workbook_label', 'release_date', 'social_keyword']);
        });
    }
};
