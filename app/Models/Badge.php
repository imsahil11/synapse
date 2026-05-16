<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Badge extends Model
{
    protected $fillable = ['name','slug','description','icon','color','points_required'];

    public function users() { return $this->belongsToMany(User::class, 'badge_user')->withTimestamps(); }
}
