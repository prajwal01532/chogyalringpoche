<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Chat: reply to a message, react with an emoji, "Remove for you" and "Unsend for everyone".
 * Nothing is ever erased: a removed or unsent message stays in the table, so the admins can still read
 * what a user removed or unsent (they see it labelled). A user never sees what was removed for them or unsent.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chat_messages', function (Blueprint $table) {
            $table->foreignId('reply_to_id')->nullable()->after('student_message_id')->constrained('chat_messages')->nullOnDelete();
            $table->string('student_reaction', 16)->nullable();   // the user's emoji on this message
            $table->string('admin_reaction', 16)->nullable();     // Rinpoche's emoji on this message
            $table->timestamp('removed_by_student_at')->nullable(); // "Remove for you" by the user
            $table->timestamp('removed_by_admin_at')->nullable();   // "Remove for you" by the admins
            $table->timestamp('unsent_at')->nullable();              // "Unsend for everyone" by whoever wrote it
            $table->index(['student_id', 'updated_at']);
        });
    }

    public function down(): void
    {
        Schema::table('chat_messages', function (Blueprint $table) {
            $table->dropIndex(['student_id', 'updated_at']);
            $table->dropConstrainedForeignId('reply_to_id');
            $table->dropColumn(['student_reaction', 'admin_reaction', 'removed_by_student_at', 'removed_by_admin_at', 'unsent_at']);
        });
    }
};
