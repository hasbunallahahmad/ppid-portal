<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'slug', 'type'];

    public function ppidPosts()
    {
        return $this->belongsToMany(PpidPost::class, 'post_tag');
    }

    public function news()
    {
        return $this->belongsToMany(News::class, 'news_tag');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }
}
