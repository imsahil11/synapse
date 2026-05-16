<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id','subject_id','title','slug','content','excerpt',
        'cover_image','status','views','vote_count','read_time','published_at',
    ];
    protected $casts = ['published_at' => 'datetime'];

    public function user()     { return $this->belongsTo(User::class); }
    public function subject()  { return $this->belongsTo(Subject::class); }
    public function tags()     { return $this->morphToMany(Tag::class, 'taggable'); }
    public function votes()    { return $this->morphMany(Vote::class, 'votable'); }
    public function comments() { return $this->morphMany(Comment::class, 'commentable'); }
    public function bookmarks(){ return $this->morphMany(Bookmark::class, 'bookmarkable'); }

    // generates a unique slug from the title, appending a count suffix if the slug already exists
    public static function generateSlug(string $title): string
    {
        $slug  = Str::slug($title);
        $count = static::where('slug', 'like', "$slug%")->count();
        return $count ? "$slug-$count" : $slug;
    }

    public function scopePublished($q) { return $q->where('status','published'); }
    public function scopeLatest($q)    { return $q->orderByDesc('published_at'); }
}
