<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PollOption extends Model
{
    public $timestamps  = false;
    protected $fillable = ['poll_id', 'text', 'votes_count'];

    public function poll() { return $this->belongsTo(Poll::class); }

    public function percentage(int $total): float
    {
        return $total > 0 ? round(($this->votes_count / $total) * 100, 1) : 0;
    }
}
