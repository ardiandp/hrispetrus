<?php

namespace App\Http\Controllers\Recruitment;

use App\Enums\RecruitmentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\RejectRecruitmentRequest;
use App\Models\Recruitment;
use App\Models\User;
use App\Notifications\RecruitmentRequestDecided;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RecruitmentApprovalController extends Controller
{
    /**
     * Display pending recruitment requests that the user may approve.
     */
    public function index(Request $request): View
    {
        $query = Recruitment::with(['requester', 'position', 'department'])
            ->withCount('candidates')
            ->where('status', RecruitmentStatus::Pending);

        return view('recruitment.approvals', [
            'recruitments' => $query->orderByDesc('created_at')->paginate(10),
        ]);
    }

    public function approve(Request $request, Recruitment $recruitment): RedirectResponse
    {
        abort_unless($this->canApprove($request->user(), $recruitment), 403);
        abort_unless($recruitment->status === RecruitmentStatus::Pending, 422);

        DB::transaction(function () use ($request, $recruitment): void {
            $recruitment->update([
                'status' => RecruitmentStatus::Approved,
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
                'rejection_reason' => null,
            ]);

            $this->notifyRequester($recruitment);
        });

        return redirect()
            ->route('recruitment.approval.index')
            ->with('success', __('Permintaan rekrutmen disetujui.'));
    }

    public function reject(RejectRecruitmentRequest $request, Recruitment $recruitment): RedirectResponse
    {
        abort_unless($this->canApprove($request->user(), $recruitment), 403);
        abort_unless($recruitment->status === RecruitmentStatus::Pending, 422);

        DB::transaction(function () use ($request, $recruitment): void {
            $recruitment->update([
                'status' => RecruitmentStatus::Rejected,
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
                'rejection_reason' => $request->validated('rejection_reason'),
            ]);

            $this->notifyRequester($recruitment);
        });

        return redirect()
            ->route('recruitment.approval.index')
            ->with('success', __('Permintaan rekrutmen ditolak.'));
    }

    private function notifyRequester(Recruitment $recruitment): void
    {
        $recruitment->requester?->notify(new RecruitmentRequestDecided($recruitment));
    }

    /**
     * Determine whether the user may decide on the given recruitment request.
     */
    private function canApprove(User $user, Recruitment $recruitment): bool
    {
        if ($user->hasRole(['super-admin', 'hr'])) {
            return true;
        }

        if (! $user->hasRole('manager')) {
            return false;
        }

        return $recruitment->requested_by !== $user->id;
    }
}
