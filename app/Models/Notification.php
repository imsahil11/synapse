<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Notification extends Model
{
    // notifications use uuid primary keys to match the DB schema
    public $incrementing = false;
    protected $keyType   = 'string';

    protected $fillable = [
        'id', 'type', 'notifiable_id', 'notifiable_type', 'data', 'read_at',
    ];

    protected $casts = [
        'data'    => 'array',
        'read_at' => 'datetime',
    ];

    // auto-generate a uuid when creating a notification
    protected static function boot(): void
    {
        parent::boot();
        static::creating(fn ($model) => $model->id = $model->id ?: (string) Str::uuid());
    }

    public function notifiable() { return $this->morphTo(); }

    public function isUnread(): bool { return is_null($this->read_at); }

    // convenience factory — create a notification for a user with a type and data payload
    public static function notify(User $user, string $type, array $data): self
    {
        $notification = static::create([
            'id'              => (string) Str::uuid(), // explicit so it works even when model events are suppressed (e.g. seeding)
            'type'            => $type,
            'notifiable_id'   => $user->id,
            'notifiable_type' => User::class,
            'data'            => $data,
        ]);
        // bust the bell count cache so the badge updates on next poll
        Cache::forget('notif.unread.'.$user->id);
        return $notification;
    }
}
