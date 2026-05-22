<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Poll extends Model
{
    protected $fillable = ['user_id', 'subject_id', 'question', 'description', 'closes_at', 'is_multiple'];
    protected $casts    = ['closes_at' => 'datetime', 'is_multiple' => 'boolean'];

    public function user()    { return $this->belongsTo(User::class); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function options() { return $this->hasMany(PollOption::class); }
    public function votes()   { return $this->hasMany(PollVote::class); }

    public function isClosed(): bool
    {
        return $this->closes_at && $this->closes_at->isPast();
    }

    public function totalVotes(): int
    {
        return $this->options->sum('votes_count');
    }

    public function userVote(int $userId): ?PollVote
    {
        return $this->votes->where('user_id', $userId)->first();
    }
}
