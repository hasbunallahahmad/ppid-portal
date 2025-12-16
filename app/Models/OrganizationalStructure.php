<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganizationalStructure extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'position',
        'parent_id',
        'level',
        'order',
        'is_active'
    ];
    protected $casts = [
        'is_active' => 'boolean'
    ];
    public function parent()
    {
        return $this->belongsTo(OrganizationalStructure::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(OrganizationalStructure::class, 'parent_id')
            ->orderBy('order');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByLevel($query, $level)
    {
        return $query->where('level', $level);
    }

    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }

    public function getHierarchyAttribute()
    {
        $hierarchy = [];
        $current = $this;

        while ($current) {
            array_unshift($hierarchy, $current);
            $current = $current->parent;
        }

        return collect($hierarchy);
    }
}
