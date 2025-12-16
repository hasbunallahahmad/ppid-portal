<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SocialMediaConnection extends Model
{
    use HasFactory;
    protected $fillable = [
        'platform',
        'access_token',
        'page_id',
        'username',
        'is_active',
        'last_sync'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_sync' => 'datetime'
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    public function scopeByPlatform($query, $platform)
    {
        return $query->where('platform', $platform);
    }

    public function needsSync()
    {
        if (!$this->last_sync) {
            return true;
        }

        // Sync setiap 1 jam
        return $this->last_sync->diffInHours(now()) >= 1;
    }
}
