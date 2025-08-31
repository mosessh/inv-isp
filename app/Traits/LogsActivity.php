<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

trait LogsActivity
{
    public static function bootLogsActivity()
    {
        static::created(function ($model) {
            $model->logActivity('created', null, $model->getAttributes());
        });

        static::updating(function ($model) {
            $model->logActivity(
                'updated',
                $model->getOriginal(),
                $model->getDirty()
            );
        });

        static::deleted(function ($model) {
            $model->logActivity('deleted', $model->getOriginal(), null);
        });
    }

    protected function logActivity(string $action, $oldValues, $newValues)
    {
        ActivityLog::create([
            'user_id'     => Auth::id(),
            'action'      => $action,
            'entity_type' => static::class,
            'entity_id'   => $this->id,
            'old_values'  => $oldValues ? json_encode($oldValues) : null,
            'new_values'  => $newValues ? json_encode($newValues) : null,
        ]);
    }
}
