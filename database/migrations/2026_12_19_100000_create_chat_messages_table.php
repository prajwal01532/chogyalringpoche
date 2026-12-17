<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * One chat conversation per website user, with Chogyal Rinpoche (answered by the site admins).
 * Messages the admins already sent to users (student_messages) are copied in, so the chat
 * starts with the user's earlier inbox.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->boolean('from_admin')->default(false);                     // false = written by the user
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // admin who wrote it
            $table->foreignId('student_message_id')->nullable()->constrained()->nullOnDelete(); // a broadcast it came from
            $table->text('body');
            $table->timestamp('read_at')->nullable();                           // read by the other side
            $table->timestamps();

            $table->index(['student_id', 'id']);
            $table->index(['from_admin', 'read_at']);
        });

        $rows = DB::table('student_message_recipients')
            ->join('student_messages', 'student_messages.id', '=', 'student_message_recipients.student_message_id')
            ->orderBy('student_messages.created_at')
            ->get([
                'student_message_recipients.student_id',
                'student_message_recipients.read_at',
                'student_messages.id as message_id',
                'student_messages.subject',
                'student_messages.body',
                'student_messages.user_id',
                'student_messages.created_at',
            ]);

        foreach ($rows->chunk(500) as $chunk) {
            DB::table('chat_messages')->insert($chunk->map(fn ($r) => [
                'student_id' => $r->student_id,
                'from_admin' => true,
                'user_id' => $r->user_id,
                'student_message_id' => $r->message_id,
                'body' => trim($r->subject . "\n\n" . $r->body),
                'read_at' => $r->read_at,
                'created_at' => $r->created_at,
                'updated_at' => $r->created_at,
            ])->all());
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};
