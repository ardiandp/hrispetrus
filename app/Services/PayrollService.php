<?php

namespace App\Services;

use App\Enums\AttendanceStatus;
use App\Enums\PayrollStatus;
use App\Models\AttendanceLog;
use App\Models\Employee;
use App\Models\PayrollRecord;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class PayrollService
{
    public function __construct(
        private readonly LeaveService $leaveService,
        public float $latePenaltyRate = 0.25,
    ) {}

    /**
     * Generate payroll records for all active employees in a period.
     *
     * @return array{generated: int, updated: int, skipped: int}
     */
    public function generate(int $month, int $year): array
    {
        $start = CarbonImmutable::create($year, $month, 1)->startOfDay();
        $end = $start->endOfMonth();
        $workingDays = $this->workingDays($start, $end);

        $employees = Employee::query()
            ->where('is_active', true)
            ->with(['attendanceLogs' => fn ($query) => $query->whereBetween('date', [$start->toDateString(), $end->toDateString()])])
            ->get();

        $result = ['generated' => 0, 'updated' => 0, 'skipped' => 0];

        foreach ($employees as $employee) {
            if (! $this->isEligibleForPeriod($employee, $start, $end)) {
                $result['skipped']++;

                continue;
            }

            $existing = PayrollRecord::query()
                ->where('employee_id', $employee->id)
                ->where('period_month', $month)
                ->where('period_year', $year)
                ->first();

            if ($existing?->status === PayrollStatus::Paid) {
                $result['skipped']++;

                continue;
            }

            $stats = $this->statsFromLogs($employee->attendanceLogs);
            $amounts = $this->calculate((float) $employee->basic_salary, $stats, $workingDays);

            PayrollRecord::updateOrCreate(
                [
                    'employee_id' => $employee->id,
                    'period_month' => $month,
                    'period_year' => $year,
                ],
                [
                    'basic_salary' => $amounts['basicSalary'],
                    'total_allowance' => $amounts['totalAllowance'],
                    'total_deduction' => $amounts['totalDeduction'],
                    'net_salary' => $amounts['netSalary'],
                    'status' => PayrollStatus::Pending,
                ],
            );

            $result[$existing === null ? 'generated' : 'updated']++;
        }

        return $result;
    }

    /**
     * Create or refresh the payroll record for a single employee.
     *
     * @return array{bool, PayrollRecord}
     */
    public function saveForEmployee(Employee $employee, int $month, int $year): array
    {
        $start = CarbonImmutable::create($year, $month, 1)->startOfDay();
        $end = $start->endOfMonth();

        $logs = AttendanceLog::query()
            ->where('employee_id', $employee->id)
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get();

        $stats = $this->statsFromLogs($logs);
        $amounts = $this->calculate((float) $employee->basic_salary, $stats, $this->workingDays($start, $end));

        $record = PayrollRecord::updateOrCreate(
            [
                'employee_id' => $employee->id,
                'period_month' => $month,
                'period_year' => $year,
            ],
            [
                'basic_salary' => $amounts['basicSalary'],
                'total_allowance' => $amounts['totalAllowance'],
                'total_deduction' => $amounts['totalDeduction'],
                'net_salary' => $amounts['netSalary'],
                'status' => PayrollStatus::Pending,
            ],
        );

        return [$record->wasRecentlyCreated, $record];
    }

    /**
     * Compute salary components for a period.
     *
     * @param  array{absentDays: int, lateDays: int}  $stats
     * @return array{basicSalary: float, totalAllowance: float, totalDeduction: float, netSalary: float}
     */
    public function calculate(float $basicSalary, array $stats, int $workingDays): array
    {
        $dailyRate = $this->dailyRate($basicSalary, $workingDays);

        $totalDeduction = round($stats['absentDays'] * $dailyRate + $stats['lateDays'] * $dailyRate * $this->latePenaltyRate, 2);
        $totalAllowance = 0.0;
        $netSalary = max(0.0, round($basicSalary + $totalAllowance - $totalDeduction, 2));

        return [
            'basicSalary' => $basicSalary,
            'totalAllowance' => $totalAllowance,
            'totalDeduction' => $totalDeduction,
            'netSalary' => $netSalary,
        ];
    }

    public function dailyRate(float $basicSalary, int $workingDays): float
    {
        return $workingDays > 0 ? round($basicSalary / $workingDays, 2) : 0.0;
    }

    public function workingDays(CarbonInterface $start, CarbonInterface $end): int
    {
        return $this->leaveService->workingDays($start, $end);
    }

    private function isEligibleForPeriod(Employee $employee, CarbonInterface $start, CarbonInterface $end): bool
    {
        if ($employee->join_date !== null && $employee->join_date->gt($end)) {
            return false;
        }

        if ($employee->resignation_date !== null && $employee->resignation_date->lt($start)) {
            return false;
        }

        return true;
    }

    /**
     * @param  Collection<int, AttendanceLog>  $logs
     * @return array{absentDays: int, lateDays: int}
     */
    private function statsFromLogs(Collection $logs): array
    {
        return [
            'absentDays' => $logs->where('status', AttendanceStatus::Absent)->count(),
            'lateDays' => $logs->where('status', AttendanceStatus::Late)->count(),
        ];
    }
}
