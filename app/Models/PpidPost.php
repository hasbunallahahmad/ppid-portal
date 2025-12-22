<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PpidPost extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'category',
        'excerpt',
        'attachment_path',
        'user_id',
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
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'ppid_post_category');
    }
    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'ppid_post_tag');
    }
    public function accessibilityContent()
    {
        return $this->morphOne(AccessibilityContent::class, 'content');
    }
    public function scopeBerkala($query)
    {
        return $query->where('category', 'berkala');
    }

    public function scopeSetiapSaat($query)
    {
        return $query->where('category', 'setiap_saat');
    }

    public function scopeSertaMerta($query)
    {
        return $query->where('category', 'serta_merta');
    }

    public function scopeDikecualikan($query)
    {
        return $query->where('category', 'dikecualikan');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function incrementViews()
    {
        $this->increment('views_count');
    }

    public function setContentAttribute($value)
    {
        $clean = preg_replace('/\[file name\]:.*?\[file content end\]/s', '', $value);
        // Use the 'richtext' purifier settings so tables and other RTE tags are preserved
        $this->attributes['content'] = trim(clean($clean, 'richtext'));
    }
}
