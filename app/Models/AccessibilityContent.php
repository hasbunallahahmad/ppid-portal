<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessibilityContent extends Model
{
    use HasFactory;
    protected $fillable = [
        'content_type',
        'content_id',
        'audio_file_path',
        'transcript'
    ];
    public function content()
    {
        return $this->morphTo();
    }
    public function scopeByContent($query, $type, $id)
    {
        return $query->where('content_type', $type)
            ->where('content_id', $id);
    }
    public function getHasAudioAttribute()
    {
        return !empty($this->audio_file_path);
    }
}
