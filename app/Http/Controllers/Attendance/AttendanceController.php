<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Models\AttendanceLog;
use App\Services\AttendanceService;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function __construct(private readonly AttendanceService $attendanceService) {}

    /**
     * Display the authenticated employee's attendance for a given month.
     */
    public function index(Request $request): View
    {
        $employee = $request->user()->employee;

        abort_unless($employee, 403);

        $month = preg_match('/^\d{4}-\d{2}$/', $request->string('month')->toString()) > 0
            ? $request->string('month')->toString()
            : now()->format('Y-m');

        $start = CarbonImmutable::parse($month)->startOfMonth();
        $end = $start->endOfMonth();

        $logs = AttendanceLog::where('employee_id', $employee->id)
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->orderByDesc('date')
            ->get();

        return view('attendance.index', [
            'employee' => $employee,
            'month' => $month,
            'logs' => $logs,
            'today' => AttendanceLog::where('employee_id', $employee->id)
                ->whereDate('date', today())
                ->first(),
        ]);
    }

    /**
     * Record the authenticated employee's check-in for today.
     */
    public function checkIn(Request $request): RedirectResponse
    {
        $employee = $request->user()->employee;

        abort_unless($employee, 403);

        $now = now();

        $log = AttendanceLog::firstOrCreate(
            ['employee_id' => $employee->id, 'date' => $now->toDateString()],
            [
                'clock_in' => $now->format('H:i:s'),
                'status' => $this->attendanceService->computeStatus($now->format('H:i:s'), $employee->shift),
                'device_source' => 'web',
            ],
        );

        $flashKey = $log->wasRecentlyCreated ? 'success' : 'info';

        return redirect()
            ->route('attendance.index')
            ->with($flashKey, $log->wasRecentlyCreated ? __('Berhasil check in.') : __('Anda sudah check in hari ini pada :time.', ['time' => $log->clock_in]));
    }

    /**
     * Record the authenticated employee's check-out for today.
     */
    public function checkOut(Request $request): RedirectResponse
    {
        $employee = $request->user()->employee;

        abort_unless($employee, 403);

        $log = AttendanceLog::query()
            ->where('employee_id', $employee->id)
            ->whereDate('date', today())
            ->first();

        abort_unless($log?->clock_in !== null, 422);
        abort_unless($log->clock_out === null, 422);

        $log->update(['clock_out' => now()->format('H:i:s')]);

        return redirect()
            ->route('attendance.index')
            ->with('success', __('Berhasil check out pada :time.', ['time' => $log->clock_out]));
    }
}
