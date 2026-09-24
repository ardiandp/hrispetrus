<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

class ActivityLogger
{
    public function log(string $action, Model $model, ?array $oldData = null, ?array $newData = null): ActivityLog
    {
        return ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'table_name' => $model->getTable(),
            'record_id' => $model->getKey(),
            'old_data' => $oldData,
            'new_data' => $newData,
            'ip_address' => request()->ip(),
        ]);
    }

    public function created(Model $model): ActivityLog
    {
        return $this->log('created', $model, null, $model->getAttributes());
    }

    public function updated(Model $model): ActivityLog
    {
        $changes = array_intersect_key($model->getOriginal(), $model->getDirty());

        return $this->log('updated', $model, $changes ?: null, $model->getDirty() ?: null);
    }

    public function deleted(Model $model): ActivityLog
    {
        return $this->log('deleted', $model, $model->getAttributes());
    }
}
