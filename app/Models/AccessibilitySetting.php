<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessibilitySetting extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'font_size',
        'contrast_mode',
        'text_to_speech_enabled',
        'language',
        'voice_speed'
    ];
    protected $casts = [
        'text_to_speech_enabled' => 'boolean',
        'voice_speed' => 'decimal:2'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function getFontSizeCssAttribute()
    {
        return match ($this->font_size) {
            'large' => '125%',
            'extra_large' => '150%',
            default => '100%'
        };
    }
    public function getContrastCssAttribute()
    {
        return $this->contrast_mode == 'high'
            ? 'filter: contrast(150%)'
            : '';
    }
}
