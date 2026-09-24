<?php

namespace App\Http\Controllers\Payroll;

use App\Http\Controllers\Controller;
use App\Models\PayrollRecord;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $records = $request->user()->employee?->payrollRecords()
            ->orderByDesc('period_year')
            ->orderByDesc('period_month')
            ->paginate(12);

        return view('payroll.index', ['records' => $records]);
    }

    public function show(PayrollRecord $payroll)
    {
        $user = auth()->user();

        abort_unless(
            $payroll->employee?->user_id === $user->id || $user->hasRole(['super-admin', 'hr']),
            403,
        );

        $payroll->load(['employee.division', 'employee.position']);

        return view('payroll.show', ['payroll' => $payroll]);
    }
}
