<?php

namespace App\Models;

use App\Auth\CachedUserProvider;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name','username','email','password','avatar',
        'google_id','bio','year','department',
        'reputation','onboarded','role',
    ];

    protected $hidden = ['password','remember_token','google_id'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'onboarded'         => 'boolean',
        ];
    }

    // returns two-letter initials from the user's name, useful for avatar fallback
    public function getAvatarInitialsAttribute(): string
    {
        $words = explode(' ', $this->name ?? '');
        return strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
    }

    public function subjects()       { return $this->belongsToMany(Subject::class); }
    public function articles()       { return $this->hasMany(Article::class); }
    public function questions()      { return $this->hasMany(Question::class); }
    public function answers()        { return $this->hasMany(Answer::class); }
    public function documents()      { return $this->hasMany(Document::class); }
    public function votes()          { return $this->hasMany(Vote::class); }
    public function bookmarks()      { return $this->hasMany(Bookmark::class); }
    public function badges()         { return $this->belongsToMany(Badge::class, 'badge_user')->withPivot('earned_at'); }
    public function notifications()  { return $this->hasMany(Notification::class, 'notifiable_id')->where('notifiable_type', self::class)->orderByDesc('created_at'); }

    // people this user is following
    public function following() { return $this->belongsToMany(User::class, 'user_follows', 'follower_id', 'following_id')->withPivot('created_at'); }

    // people who follow this user
    public function followers() { return $this->belongsToMany(User::class, 'user_follows', 'following_id', 'follower_id')->withPivot('created_at'); }

    // check if this user follows another user
    public function isFollowing(User $user): bool
    {
        return $this->following()->where('following_id', $user->id)->exists();
    }

    // unread notification count for the bell badge
    public function unreadNotificationCount(): int
    {
        return $this->notifications()->whereNull('read_at')->count();
    }

    // checks whether this user has voted on a given model, returns the vote value or 0
    public function hasVoted($model): int
    {
        return Vote::where('user_id', $this->id)
            ->where('votable_type', get_class($model))
            ->where('votable_id', $model->id)
            ->value('value') ?? 0;
    }

    // checks whether this user has bookmarked a given model
    public function hasBookmarked($model): bool
    {
        return Bookmark::where('user_id', $this->id)
            ->where('bookmarkable_type', get_class($model))
            ->where('bookmarkable_id', $model->id)
            ->exists();
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }

    // bust the auth cache for this user — call after any update to the users row
    public function bustAuthCache(): void
    {
        CachedUserProvider::bust($this->id);
    }

    // generates a unique username from the user's display name by stripping special chars and appending a number if needed
    public static function generateUsername(string $name): string
    {
        $base = Str::lower(preg_replace('/[^a-zA-Z0-9]/', '', $name));
        $base = $base ?: 'user';
        $username = $base;
        $i = 1;
        while (static::where('username', $username)->exists()) {
            $username = $base . $i++;
        }
        return $username;
    }
}
