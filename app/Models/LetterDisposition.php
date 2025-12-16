<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LetterDisposition extends Model
{
    use HasFactory;
    protected $fillable = [
        'letter_id',
        'assigned_to',
        'disposition_note',
        'status',
        'due_date',
        'completed_at'
    ];
    protected $casts = [
        'due_date' => 'date',
        'completed_at' => 'datetime'
    ];
    public function letter()
    {
        return $this->belongsTo(Letter::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now())
            ->where('status', '!=', 'completed');
    }

    public function markAsCompleted()
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now()
        ]);
    }

    public function getIsOverdueAttribute()
    {
        return $this->due_date &&
            $this->due_date->lt(now()) &&
            $this->status != 'completed';
    }
}
