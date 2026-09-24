<?php

namespace App\Providers;

use App\Models\Department;
use App\Models\Division;
use App\Models\Employee;
use App\Models\Holiday;
use App\Models\LeaveType;
use App\Models\Position;
use App\Models\Shift;
use App\Models\SubDepartment;
use App\Observers\ActivityLogObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::preventLazyLoading(! app()->isProduction());

        Paginator::useBootstrapThree();

        foreach ($this->auditableModels() as $model) {
            $model::observe(ActivityLogObserver::class);
        }
    }

    /**
     * Models whose create/update/delete events must be recorded in the audit log.
     *
     * @return class-string[]
     */
    private function auditableModels(): array
    {
        return [
            Employee::class,
            Division::class,
            Department::class,
            SubDepartment::class,
            Position::class,
            Shift::class,
            LeaveType::class,
            Holiday::class,
        ];
    }
}
