<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    use HasFactory;
    protected $fillable = ['question_id','user_id','content','is_accepted','vote_count'];
    protected $casts = ['is_accepted' => 'boolean'];

    public function question() { return $this->belongsTo(Question::class); }
    public function user()     { return $this->belongsTo(User::class); }
    public function votes()    { return $this->morphMany(Vote::class, 'votable'); }
    public function comments() { return $this->morphMany(Comment::class, 'commentable'); }
}
