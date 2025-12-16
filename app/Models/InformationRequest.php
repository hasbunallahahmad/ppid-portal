<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InformationRequest extends Model
{
    use HasFactory;
    protected $fillable = [
        'request_number',
        'requester_name',
        'requester_email',
        'requester_phone',
        'identity_number',
        'address',
        'information_needed',
        'purpose',
        'delivery_method',
        'status',
        'assigned_to',
        'response',
        'response_file_path',
        'submitted_at',
        'processed_at'
    ];
    protected $casts = [
        'submitted_at' => 'datetime',
        'processed_at' => 'datetime'
    ];
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->request_number)) {
                $model->request_number = 'PPID-' . date('Ymd') . '-' . Str::random(6);
            }
            if (empty($model->submitted_at)) {
                $model->submitted_at = now();
            }
        });
    }
    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function service()
    {
        return $this->belongsTo(PpidService::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeProcessing($query)
    {
        return $query->where('status', 'processing');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function markAsProcessing()
    {
        $this->update(['status' => 'processing']);
    }

    public function markAsCompleted($response, $filePath = null)
    {
        $this->update([
            'status' => 'completed',
            'response' => $response,
            'response_file_path' => $filePath,
            'processed_at' => now()
        ]);
    }

    public function getProcessingTimeAttribute()
    {
        if ($this->processed_at && $this->submitted_at) {
            return $this->submitted_at->diffInDays($this->processed_at);
        }
        return null;
    }
}
