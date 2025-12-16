<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EventCategory extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'name',
        'slug',
        'color',
        'description',
        'is_active'
    ];
    protected $casts = [
        'is_active' => 'boolean',
        'deleted_at' => 'datetime'
    ];
    public function events()
    {
        return $this->belongsToMany(Event::class, 'event_event_category');
    }
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
