<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\InteractsWithMedia;

class MediaLibrary extends Model
{
    use HasFactory, SoftDeletes, InteractsWithMedia;
    protected $fillable = [
        'file_name',
        'file_path',
        'file_type',
        'file_size',
        'mime_type',
        'disk',
        'metadata',
        'user_id'
    ];
    protected $casts = [
        'metadata' => 'array',
        'deleted_at' => 'datetime'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFullUrlAttribute()
    {
        if ($this->disk === 'public') {
            return asset('storage/' . $this->file_path);
        }
        return $this->file_path;
    }

    public function getFileSizeFormattedAttribute()
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $size = $this->file_size;
        $unit = 0;

        while ($size >= 1024 && $unit < count($units) - 1) {
            $size /= 1024;
            $unit++;
        }

        return round($size, 2) . ' ' . $units[$unit];
    }
}
