<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BudgetTransparency extends Model
{
    use HasFactory;
    protected $fillable = [
        'fiscal_year',
        'budget_type',
        'program_name',
        'activity_name',
        'budget_code',
        'budget_category_id',
        'allocation_amount',
        'realization_amount',
        'percentage',
        'quarter',
        'month',
        'description'
    ];
    protected $casts = [
        'fiscal_year' => 'integer',
        'allocation_amount' => 'decimal:2',
        'realization_amount' => 'decimal:2',
        'percentage' => 'decimal:2'
    ];
    public function category()
    {
        return $this->belongsTo(BudgetCategory::class);
    }
    public function scopeByFiscalYear($query, $year)
    {
        return $query->where('fiscal_year', $year);
    }
    public function scopeByBudgetType($query, $type)
    {
        return $query->where('budget_type', $type);
    }
    public function scopeByQuarter($query, $quarter)
    {
        return $query->where('quarter', $quarter);
    }
    public function getRealizationPercentageAttribute()
    {
        if ($this->allocation_amount > 0) {
            return round(($this->realization_amount / $this->allocation_amount) * 100, 2);
        }
        return 0;
    }
}
