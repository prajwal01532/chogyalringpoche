<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Admins can delete a sent message from "Messages to users" without taking it away from the users:
 * the row stays (users keep it in their inbox and chat), it is only hidden from the admin list.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_messages', function (Blueprint $table) {
            $table->timestamp('admin_deleted_at')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::table('student_messages', function (Blueprint $table) {
            $table->dropIndex(['admin_deleted_at']);
            $table->dropColumn('admin_deleted_at');
        });
    }
};
