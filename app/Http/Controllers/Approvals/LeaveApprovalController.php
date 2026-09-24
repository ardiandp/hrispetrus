<?php

namespace App\Http\Controllers\Approvals;

use App\Enums\LeaveRequestStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\RejectLeaveRequest;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Notifications\LeaveRequestDecided;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LeaveApprovalController extends Controller
{
    /**
     * Display pending leave requests addressed to the authenticated user.
     */
    public function index(Request $request): View
    {
        $query = LeaveRequest::with(['employee.user', 'leaveType'])
            ->where('status', LeaveRequestStatus::Pending);

        if (! $request->user()->hasRole(['super-admin', 'hr'])) {
            $query->whereHas('employee', fn ($query) => $query->where('manager_id', $request->user()->employee?->id));
        }

        return view('approvals.leave-requests.index', [
            'leaveRequests' => $query->orderBy('start_date')->paginate(10),
        ]);
    }

    /**
     * Display the specified leave request for approval.
     */
    public function show(Request $request, LeaveRequest $leaveRequest): View
    {
        abort_unless($this->canApprove($request->user(), $leaveRequest), 403);

        return view('approvals.leave-requests.show', [
            'leaveRequest' => $leaveRequest->load(['employee.user', 'employee.position', 'employee.manager.user', 'leaveType', 'approver']),
        ]);
    }

    /**
     * Approve the specified leave request.
     */
    public function approve(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        abort_unless($this->canApprove($request->user(), $leaveRequest), 403);
        abort_unless($leaveRequest->status === LeaveRequestStatus::Pending, 422);

        DB::transaction(function () use ($request, $leaveRequest): void {
            $leaveRequest->update([
                'status' => LeaveRequestStatus::Approved,
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
            ]);

            $this->notifyEmployee($leaveRequest);
        });

        return redirect()
            ->route('approvals.leave-requests.index')
            ->with('success', __('Pengajuan cuti disetujui.'));
    }

    /**
     * Reject the specified leave request.
     */
    public function reject(RejectLeaveRequest $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        abort_unless($this->canApprove($request->user(), $leaveRequest), 403);
        abort_unless($leaveRequest->status === LeaveRequestStatus::Pending, 422);

        DB::transaction(function () use ($request, $leaveRequest): void {
            $leaveRequest->update([
                'status' => LeaveRequestStatus::Rejected,
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
                'rejection_reason' => $request->validated('rejection_reason'),
            ]);

            $this->notifyEmployee($leaveRequest);
        });

        return redirect()
            ->route('approvals.leave-requests.index')
            ->with('success', __('Pengajuan cuti ditolak.'));
    }

    /**
     * Notify the requesting employee that their leave request was decided.
     */
    private function notifyEmployee(LeaveRequest $leaveRequest): void
    {
        $employeeUser = $leaveRequest->employee?->user;

        if ($employeeUser) {
            $employeeUser->notify(new LeaveRequestDecided($leaveRequest));
        }
    }

    /**
     * Determine whether the user may approve the given leave request.
     */
    private function canApprove(User $user, LeaveRequest $leaveRequest): bool
    {
        if ($user->hasRole(['super-admin', 'hr'])) {
            return true;
        }

        return $user->employee?->id === $leaveRequest->employee?->manager_id;
    }
}
