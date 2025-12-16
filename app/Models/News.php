<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class News extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'title',
        'slug',
        'content',
        'excerpt',
        'featured_image',
        'source',
        'external_url',
        'social_media_id',
        'published_at',
        'is_published',
        'views_count'
    ];
    protected $casts = [
        'published_at' => 'datetime',
        'is_published' => 'boolean',
        'deleted_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->title);
            }
        });
    }
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'news_category');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'news_tag');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeBySource($query, $source)
    {
        return $query->where('source', $source);
    }

    public function incrementViews()
    {
        $this->increment('views_count');
    }
}
