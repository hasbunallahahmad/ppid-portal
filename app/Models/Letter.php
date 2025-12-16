<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Letter extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'letter_number',
        'letter_type',
        'subject',
        'sender',
        'recipient',
        'letter_date',
        'received_date',
        'priority',
        'status',
        'file_path',
        'notes'
    ];
    protected $casts = [
        'letter_date' => 'date',
        'received_date' => 'date',
        'deleted_at' => 'datetime'
    ];
    public function dispositions()
    {
        return $this->hasMany(LetterDisposition::class);
    }

    public function scopeIncoming($query)
    {
        return $query->where('letter_type', 'incoming');
    }

    public function scopeOutgoing($query)
    {
        return $query->where('letter_type', 'outgoing');
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function getIsOverdueAttribute()
    {
        if ($this->dispositions->isEmpty()) {
            return false;
        }

        return $this->dispositions
            ->where('due_date', '<', now())
            ->where('status', '!=', 'completed')
            ->isNotEmpty();
    }
}
