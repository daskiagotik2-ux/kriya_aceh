<?php

namespace App\Models\Concerns;

use App\Models\AdminActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait AuditsAdminChanges
{
    protected static function bootAuditsAdminChanges(): void
    {
        $record = function (Model $model, string $event): void {
            $user = auth()->user();
            if ($user?->role !== 'admin') {
                return;
            }

            $fields = $event === 'deleted'
                ? array_keys($model->getAttributes())
                : array_keys($model->getChanges());
            $fields = array_values(array_diff($fields, ['created_at', 'updated_at', 'password', 'remember_token']));

            AdminActivityLog::create([
                'user_id' => $user->id,
                'action' => Str::snake(class_basename($model)).'.'.$event,
                'subject_type' => class_basename($model),
                'subject_id' => $model->getKey(),
                'properties' => ['fields' => $fields],
                'ip_address' => app()->runningInConsole() ? null : request()->ip(),
            ]);
        };

        static::created(fn (Model $model) => $record($model, 'created'));
        static::updated(fn (Model $model) => $record($model, 'updated'));
        static::deleted(fn (Model $model) => $record($model, 'deleted'));
    }
}
