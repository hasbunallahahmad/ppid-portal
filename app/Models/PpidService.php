<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpidService extends Model
{
    use HasFactory;
    protected $fillable = [
        'service_name',
        'service_type',
        'description',
        'required_documents',
        'processing_time',
        'service_flow',
        'contact_info',
        'is_active'
    ];
    protected $casts = [
        'required_documents' => 'array',
        'service_flow' => 'array',
        'contact_info' => 'array',
        'is_active' => 'boolean'
    ];

    public function informationRequests()
    {
        return $this->hasMany(InformationRequest::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('service_type', $type);
    }

    public function getFormattedServiceFlowAttribute()
    {
        return collect($this->service_flow ?? [])
            ->map(fn($step, $index) => ($index + 1) . '. ' . $step)
            ->implode("\n");
    }
}
