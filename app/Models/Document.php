<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id','subject_id','title','description',
        'file_url','cloudinary_public_id','file_type',
        'file_size','downloads','vote_count','thumbnail_url',
    ];

    public function user()     { return $this->belongsTo(User::class); }
    public function subject()  { return $this->belongsTo(Subject::class); }
    public function tags()     { return $this->morphToMany(Tag::class, 'taggable'); }
    public function votes()    { return $this->morphMany(Vote::class, 'votable'); }
    public function bookmarks(){ return $this->morphMany(Bookmark::class, 'bookmarkable'); }

    public function getFileSizeHumanAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) return round($bytes / 1048576, 1) . ' MB';
        if ($bytes >= 1024)    return round($bytes / 1024, 0) . ' KB';
        return $bytes . ' B';
    }
}
