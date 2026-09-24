<?php

namespace App\Observers;

use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Model;

class ActivityLogObserver
{
    private ActivityLogger $logger;

    public function __construct()
    {
        $this->logger = app(ActivityLogger::class);
    }

    public function created(Model $model): void
    {
        $this->logger->created($model);
    }

    public function updated(Model $model): void
    {
        $this->logger->updated($model);
    }

    public function deleted(Model $model): void
    {
        $this->logger->deleted($model);
    }
}
