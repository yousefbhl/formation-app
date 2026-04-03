<?php
namespace App\Traits;

use App\Models\ActivityLog;

trait LogsActivity
{
    public static function bootLogsActivity(): void
    {
        foreach (['created', 'updated', 'deleted'] as $event) {
            static::$event(function ($model) use ($event) {
                if (auth()->check()) {
                    ActivityLog::create([
                        'user_id'    => auth()->id(),
                        'action'     => $event,
                        'model_type' => get_class($model),
                        'model_id'   => $model->id,
                        'ip_address' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                    ]);
                }
            });
        }
    }
}
