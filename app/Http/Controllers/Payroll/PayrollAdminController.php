<?php

namespace App\Http\Controllers\Payroll;

use App\Enums\PayrollStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdatePayrollRequest;
use App\Models\Division;
use App\Models\PayrollRecord;
use App\Services\PayrollService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PayrollAdminController extends Controller
{
    public function __construct(
        private readonly PayrollService $payrollService,
    ) {}

    public function index(Request $request): View
    {
        [$month, $year] = $this->resolvePeriod($request);

        $query = PayrollRecord::query()
            ->with(['employee.division', 'employee.position'])
            ->where('period_month', $month)
            ->where('period_year', $year);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('division_id')) {
            $query->whereHas('employee', fn ($q) => $q->where('division_id', $request->input('division_id')));
        }

        if ($request->filled('q')) {
            $search = trim($request->input('q'));
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        $records = $query->orderByDesc('net_salary')->paginate(15)->withQueryString();

        return view('payroll.admin.index', [
            'records' => $records,
            'month' => sprintf('%04d-%02d', $year, $month),
            'divisions' => Division::query()->orderBy('name')->get(),
            'totals' => [
                'records' => $records->total(),
                'gross' => $records->sum('basic_salary') + $records->sum('total_allowance'),
                'deduction' => $records->sum('total_deduction'),
                'net' => $records->sum('net_salary'),
            ],
        ]);
    }

    public function generate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'period' => ['required', 'regex:/^\d{4}-\d{2}$/'],
        ]);

        [$year, $month] = array_map('intval', explode('-', $validated['period']));

        $result = $this->payrollService->generate($month, $year);

        return back()
            ->with('success', "Payroll {$month}/{$year} selesai: {$result['generated']} baru, {$result['updated']} diperbarui, {$result['skipped']} dilewati.");
    }

    public function edit(PayrollRecord $payroll)
    {
        abort_if($payroll->status === PayrollStatus::Paid, 403);

        $payroll->load(['employee.division', 'employee.position']);

        return view('payroll.admin.edit', ['payroll' => $payroll]);
    }

    public function update(PayrollRecord $payroll, UpdatePayrollRequest $request): RedirectResponse
    {
        abort_if($payroll->status === PayrollStatus::Paid, 403);

        $validated = $request->validated();

        $netSalary = max(0.0, round((float) $validated['basic_salary'] + (float) $validated['total_allowance'] - (float) $validated['total_deduction'], 2));

        $payroll->update([
            'basic_salary' => $validated['basic_salary'],
            'total_allowance' => $validated['total_allowance'],
            'total_deduction' => $validated['total_deduction'],
            'net_salary' => $netSalary,
            'status' => PayrollStatus::from($validated['status']),
        ]);

        return redirect()
            ->route('payroll.admin.index', ['month' => sprintf('%04d-%02d', $payroll->period_year, $payroll->period_month)])
            ->with('success', 'Payroll berhasil diperbarui.');
    }

    public function show(PayrollRecord $payroll): View
    {
        $payroll->load(['employee.division', 'employee.position']);

        return view('payroll.show', ['payroll' => $payroll]);
    }

    /**
     * @return array{int, int} [month, year]
     */
    private function resolvePeriod(Request $request): array
    {
        $period = $request->input('month');

        if ($period !== null && preg_match('/^\d{4}-\d{2}$/', $period)) {
            [$year, $month] = array_map('intval', explode('-', $period));

            if ($month >= 1 && $month <= 12) {
                return [$month, $year];
            }
        }

        return [now()->month, now()->year];
    }
}
