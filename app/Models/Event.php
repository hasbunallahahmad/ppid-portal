<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'location',
        'event_type',
        'external_url',
        'is_external',
        'organizer',
        'contact_person',
        'is_featured'
    ];
    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_external' => 'boolean',
        'is_featured' => 'boolean',
        'deleted_at' => 'datetime'
    ];
    public function categories()
    {
        return $this->belongsToMany(EventCategory::class, 'event_event_category');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>=', now())
            ->orderBy('start_date', 'asc');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeExternal($query)
    {
        return $query->where('is_external', true);
    }

    public function getDurationAttribute()
    {
        return $this->start_date->diff($this->end_date);
    }

    public function isHappeningNow()
    {
        $now = now();
        return $now->between($this->start_date, $this->end_date);
    }
}
