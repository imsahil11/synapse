<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id','subject_id','title','body',
        'is_answered','accepted_answer_id','views','vote_count',
    ];
    protected $casts = ['is_answered' => 'boolean'];

    public function user()           { return $this->belongsTo(User::class); }
    public function subject()        { return $this->belongsTo(Subject::class); }
    public function answers()        { return $this->hasMany(Answer::class)->orderByDesc('vote_count'); }
    public function acceptedAnswer() { return $this->belongsTo(Answer::class, 'accepted_answer_id'); }
    public function tags()           { return $this->morphToMany(Tag::class, 'taggable'); }
    public function votes()          { return $this->morphMany(Vote::class, 'votable'); }
    public function bookmarks()      { return $this->morphMany(Bookmark::class, 'bookmarkable'); }

    public function scopeUnanswered($q) { return $q->where('is_answered', false); }
    public function scopeTop($q)        { return $q->orderByDesc('vote_count'); }
}
