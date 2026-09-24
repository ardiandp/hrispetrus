<?php

namespace App\Http\Controllers;

use App\Models\AttendanceLog;
use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $employee = $request->user()->employee;
        $isManager = $request->user()->hasRole('manager');
        $isEmployee = $request->user()->hasRole('employee');

        $totalEmployees = $isEmployee
            ? 1
            : ($isManager
                ? Employee::where('manager_id', $employee?->id)->count()
                : Employee::where('is_active', true)->count());

        $pendingApprovals = $isManager
            ? LeaveRequest::where('status', 'pending')
                ->whereHas('employee', fn ($query) => $query->where('manager_id', $employee?->id))
                ->count()
            : LeaveRequest::where('status', 'pending')->count();

        $todayAttendance = $isEmployee
            ? AttendanceLog::where('employee_id', $employee?->id)->whereDate('date', today())->count()
            : AttendanceLog::whereDate('date', today())->count();

        $recentPendingRequests = $isManager
            ? LeaveRequest::with(['employee', 'leaveType'])
                ->where('status', 'pending')
                ->whereHas('employee', fn ($query) => $query->where('manager_id', $employee?->id))
                ->latest('start_date')
                ->limit(5)
                ->get()
            : LeaveRequest::with(['employee', 'leaveType'])
                ->where('status', 'pending')
                ->latest('start_date')
                ->limit(5)
                ->get();

        return view('dashboard', [
            'totalEmployees' => $totalEmployees,
            'pendingApprovals' => $pendingApprovals,
            'todayAttendance' => $todayAttendance,
            'recentPendingRequests' => $recentPendingRequests,
        ]);
    }
}
