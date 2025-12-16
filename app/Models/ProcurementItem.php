<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProcurementItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'procurement_category',
        'year',
        'budget_amount',
        'realization_amount',
        'pdf_file_path',
        'status',
        'announcement_date'
    ];
    protected $casts = [
        'announcement_date' => 'datetime',
        'budget_amount' => 'decimal:2',
        'realization_amount' => 'decimal:2',
        'deleted_at' => 'datetime'
    ];
    public function details()
    {
        return $this->hasMany(ProcurementDetail::class);
    }

    public function getPercentageAttribute()
    {
        if ($this->budget_amount > 0) {
            return ($this->realization_amount / $this->budget_amount) * 100;
        }
        return 0;
    }

    public function getTotalProcurementValue()
    {
        return $this->details()->sum('total_price');
    }

    public function scopeByYear($query, $year)
    {
        return $query->where('year', $year);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('procurement_category', $category);
    }
}
