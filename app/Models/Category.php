<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'name',
        'slug',
        'type',
        'description',
        'parent_id',
        'order',
        'is_active'
    ];
    protected $casts = [
        'is_active' => 'boolean',
        'deleted_at' => 'datetime'
    ];
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('order');
    }

    public function ppidPosts()
    {
        return $this->belongsToMany(
            PpidPost::class,
            'ppid_post_category',
            'category_id',
            'ppid_post_id'
        );
    }

    public function news()
    {
        return $this->belongsToMany(News::class, 'news_category');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
