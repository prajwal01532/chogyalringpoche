<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A browser that gets a system notification when a new chat message arrives (see App\Support\WebPush). */
class PushSubscription extends Model
{
    protected $fillable = ['student_id', 'user_id', 'endpoint_hash', 'endpoint', 'p256dh', 'auth'];

    public static function hashOf(string $endpoint): string
    {
        return hash('sha256', $endpoint);
    }
}
