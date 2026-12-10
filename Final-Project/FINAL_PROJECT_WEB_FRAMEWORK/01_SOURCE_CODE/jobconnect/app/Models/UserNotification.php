<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserNotification extends Model
{
    protected $fillable = ['user_id', 'type', 'title', 'message', 'url', 'read_at'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Helper untuk membuat notifikasi baru. */
    public static function send(int $userId, string $title, string $message, ?string $url = null, string $type = 'info'): self
    {
        return self::create(compact('title', 'message', 'url', 'type') + ['user_id' => $userId]);
    }
}
