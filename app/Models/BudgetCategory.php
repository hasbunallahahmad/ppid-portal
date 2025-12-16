<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BudgetCategory extends Model
{
    use HasFactory;
    protected $fillable = [
        'code',
        'name',
        'type',
        'description',
        'is_active'
    ];
    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function budgets()
    {
        return $this->hasMany(BudgetTransparency::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }
}
