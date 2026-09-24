<?php

namespace App\Http\Controllers\Ess;

use App\Enums\LeaveRequestStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLeaveRequest;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\User;
use App\Notifications\LeaveRequestSubmitted;
use App\Services\LeaveService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaveRequestController extends Controller
{
    public function __construct(private readonly LeaveService $leaveService) {}

    /**
     * Display the authenticated employee's leave requests.
     */
    public function index(Request $request): View
    {
        return view('ess.leave-requests.index', [
            'leaveRequests' => LeaveRequest::with(['leaveType'])
                ->where('employee_id', $request->user()->employee->id)
                ->orderByDesc('created_at')
                ->paginate(10),
        ]);
    }

    /**
     * Show the form for creating a new leave request.
     */
    public function create(Request $request): View
    {
        $employee = $request->user()->employee;

        return view('ess.leave-requests.create', [
            'leaveTypes' => LeaveType::where('is_active', true)
                ->orderBy('name')
                ->get()
                ->map(fn (LeaveType $leaveType) => [
                    'id' => $leaveType->id,
                    'name' => $leaveType->name,
                    'is_quota' => (float) $leaveType->quota_days > 0,
                    'available_days' => $this->leaveService->availableQuota($employee, $leaveType),
                ]),
        ]);
    }

    /**
     * Store a newly created leave request.
     */
    public function store(StoreLeaveRequest $request): RedirectResponse
    {
        $employee = $request->user()->employee;

        $start = $request->date('start_date');
        $end = $request->date('end_date');

        $leaveRequest = LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type_id' => $request->integer('leave_type_id'),
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'duration_days' => $this->leaveService->workingDays($start, $end),
            'reason' => $request->validated('reason'),
            'status' => LeaveRequestStatus::Pending,
        ]);

        $managerUser = $employee->manager?->user;

        if ($managerUser) {
            $managerUser->notify(new LeaveRequestSubmitted($leaveRequest));
        }

        return redirect()
            ->route('ess.leave-requests.show', $leaveRequest)
            ->with('success', __('Pengajuan cuti berhasil dikirim.'));
    }

    /**
     * Display the specified leave request.
     */
    public function show(Request $request, LeaveRequest $leaveRequest): View
    {
        abort_unless($this->canView($request->user(), $leaveRequest), 403);

        return view('ess.leave-requests.show', [
            'leaveRequest' => $leaveRequest->load(['employee.user', 'leaveType', 'approver']),
        ]);
    }

    /**
     * Cancel a pending leave request by its owner.
     */
    public function cancel(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        abort_unless($request->user()->employee?->id === $leaveRequest->employee_id, 403);
        abort_unless($leaveRequest->status === LeaveRequestStatus::Pending, 422);

        $leaveRequest->update(['status' => LeaveRequestStatus::Cancelled]);

        return redirect()
            ->route('ess.leave-requests.show', $leaveRequest)
            ->with('success', __('Pengajuan cuti dibatalkan.'));
    }

    /**
     * @param  User  $user
     */
    private function canView($user, LeaveRequest $leaveRequest): bool
    {
        return $user->hasRole(['super-admin', 'hr'])
            || $user->employee?->id === $leaveRequest->employee_id;
    }
}
