<?php

namespace App\Services;

use App\Enums\LeaveRequestStatus;
use App\Models\Employee;
use App\Models\Holiday;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

class LeaveService
{
    /**
     * Count working days between two dates, excluding weekends and holidays.
     */
    public function workingDays(CarbonInterface $start, CarbonInterface $end): int
    {
        $holidays = Holiday::query()
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->pluck('date')
            ->map(fn (CarbonInterface $date) => $date->toDateString());

        $days = 0;

        for ($date = CarbonImmutable::instance($start); $date->lte($end); $date = $date->addDay()) {
            if ($date->isWeekend()) {
                continue;
            }

            if ($holidays->contains($date->toDateString())) {
                continue;
            }

            $days++;
        }

        return $days;
    }

    /**
     * Sum of pending and approved leave days consumed in the given year.
     */
    public function usedDays(Employee $employee, LeaveType $leaveType, ?int $year = null): float
    {
        $year ??= now()->year;

        return (float) LeaveRequest::query()
            ->where('employee_id', $employee->id)
            ->where('leave_type_id', $leaveType->id)
            ->whereYear('start_date', $year)
            ->whereIn('status', [LeaveRequestStatus::Pending, LeaveRequestStatus::Approved])
            ->sum('duration_days');
    }

    /**
     * Remainder of the leave type quota after consumed days in the current year.
     */
    public function availableQuota(Employee $employee, LeaveType $leaveType): float
    {
        return max(0.0, (float) $leaveType->quota_days - $this->usedDays($employee, $leaveType));
    }

    /**
     * Check for a conflicting non-cancelled leave request in the given date range.
     */
    public function hasOverlap(Employee $employee, string $startDate, string $endDate, ?int $ignoreId = null): bool
    {
        $query = LeaveRequest::query()
            ->where('employee_id', $employee->id)
            ->whereIn('status', [LeaveRequestStatus::Pending, LeaveRequestStatus::Approved])
            ->where('start_date', '<=', $endDate)
            ->where('end_date', '>=', $startDate);

        if ($ignoreId !== null) {
            $query->where('id', '!=', $ignoreId);
        }

        return $query->exists();
    }
}
