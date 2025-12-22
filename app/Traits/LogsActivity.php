<?php

namespace App\Traits;

use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity as SpatieLogsActivity;

trait LogsActivity
{
    use SpatieLogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName($this->getTable())
            ->setDescriptionForEvent(fn(string $eventName) => $this->getLogDescription($eventName));
    }

    protected function getLogDescription(string $eventName): string
    {
        $modelName = class_basename($this);

        switch ($eventName) {
            case 'created':
                return "Membuat {$modelName} baru: " . ($this->title ?? $this->name ?? "ID: {$this->id}");
            case 'updated':
                return "Memperbarui {$modelName}: " . ($this->title ?? $this->name ?? "ID: {$this->id}");
            case 'deleted':
                return "Menghapus {$modelName}: " . ($this->title ?? $this->name ?? "ID: {$this->id}");
            case 'restored':
                return "Memulihkan {$modelName}: " . ($this->title ?? $this->name ?? "ID: {$this->id}");
            default:
                return "Melakukan aksi pada {$modelName}: " . ($this->title ?? $this->name ?? "ID: {$this->id}");
        }
    }
}
