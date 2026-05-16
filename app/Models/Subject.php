<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Subject extends Model
{
    use HasFactory;
    protected $fillable = ['code','slug','name','color','icon','description'];

    // cached version — subjects rarely change, no need to hit DB on every page
    // store as plain array (not Eloquent objects) to avoid __PHP_Incomplete_Class on unserialize
    public static function cached(): \Illuminate\Database\Eloquent\Collection
    {
        $rows = Cache::remember('subjects.all', 3600, fn () => static::all()->toArray());
        return static::hydrate($rows);
    }

    // call this after any admin create/update/delete of subjects
    public static function bustCache(): void
    {
        Cache::forget('subjects.all');
    }

    public function users()     { return $this->belongsToMany(User::class); }
    public function articles()  { return $this->hasMany(Article::class); }
    public function questions() { return $this->hasMany(Question::class); }
    public function documents() { return $this->hasMany(Document::class); }

    // returns tailwind classes for the subject chip based on its color field
    public function getTailwindColorAttribute(): string
    {
        return [
            'navy'    => 'text-navy    ring-navy/25    bg-navy/5',
            'teal'    => 'text-teal    ring-teal/25    bg-teal/5',
            'rust'    => 'text-rust    ring-rust/25    bg-rust/5',
            'violet'  => 'text-[#7C3AED] ring-[#7C3AED]/25 bg-[#7C3AED]/5',
            'emerald' => 'text-[#059669] ring-[#059669]/25 bg-[#059669]/5',
            'amber'   => 'text-[#A16207] ring-[#A16207]/25 bg-[#A16207]/5',
            'pink'    => 'text-[#BE185D] ring-[#BE185D]/25 bg-[#BE185D]/5',
            'indigo'  => 'text-[#4338CA] ring-[#4338CA]/25 bg-[#4338CA]/5',
        ][$this->color] ?? 'text-ink-500 ring-ink-200 bg-ink-50';
    }
}
