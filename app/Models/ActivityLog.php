<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\CausesActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ActivityLog extends Model
{
    use HasFactory, CausesActivity;
    protected $fillable = [
        'log_name',
        'description',
        'subject_type',
        'subject_id',
        'causer_type',
        'causer_id',
        'properties'
    ];

    protected $casts = [
        'properties' => 'array'
    ];

    public function subject()
    {
        return $this->morphTo();
    }

    public function causer()
    {
        return $this->morphTo();
    }

    public function scopeByLogName($query, $logName)
    {
        return $query->where('log_name', $logName);
    }

    public function scopeByCauser($query, $type, $id)
    {
        return $query->where('causer_type', $type)
            ->where('causer_id', $id);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'role', 'phone'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('users')
            ->setDescriptionForEvent(fn(string $eventName) => "User {$eventName}: {$this->email}");
    }

    public function getLogNameFormattedAttribute()
    {
        $customNames = config('activitylog.custom_log_names', []);

        return $customNames[$this->log_name] ?? ucfirst(str_replace('_', ' ', $this->log_name));
    }

    public function getDescriptionFormattedAttribute()
    {
        $description = $this->description;

        if ($this->subject_type && $this->subject_id) {
            $subjectClass = $this->subject_type;
            if (class_exists($subjectClass)) {
                $subject = $subjectClass::withTrashed()->find($this->subject_id);
                if ($subject) {
                    $description .= " - " . ($subject->title ?? $subject->name ?? "ID: {$this->subject_id}");
                }
            }
        }

        return $description;
    }

    public function getPropertiesFormattedAttribute()
    {
        $properties = $this->properties ?? [];

        if (isset($properties['attributes']) && isset($properties['old'])) {
            $changes = [];
            foreach ($properties['attributes'] as $key => $newValue) {
                $oldValue = $properties['old'][$key] ?? null;
                if ($oldValue != $newValue) {
                    $changes[] = [
                        'field' => $key,
                        'old' => $oldValue,
                        'new' => $newValue
                    ];
                }
            }
            return $changes;
        }

        return $properties;
    }
}
