<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = ['name','slug','color'];

    public function articles()  { return $this->morphedByMany(Article::class, 'taggable'); }
    public function questions() { return $this->morphedByMany(Question::class, 'taggable'); }
    public function documents() { return $this->morphedByMany(Document::class, 'taggable'); }

    // finds an existing tag by slug or creates a new one — used when saving tags from a comma-separated input
    public static function findOrCreateByName(string $name): self
    {
        $slug = \Illuminate\Support\Str::slug($name);
        return static::firstOrCreate(['slug' => $slug], [
            'name'  => $name,
            'slug'  => $slug,
            'color' => null,
        ]);
    }
}
