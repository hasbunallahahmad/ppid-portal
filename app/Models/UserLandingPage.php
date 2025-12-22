<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserLandingPage extends Model
{
    protected $table = 'user_landing_pages';

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'logo',
        'banner_image',
        'is_published',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that owns the landing page
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the public URL for this landing page
     */
    public function getPublicUrl(): string
    {
        return route('public.user.landing', ['slug' => $this->slug]);
    }

    /**
     * Scope to get published landing pages only
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
}
