<?php

namespace App\Http\Controllers\Recruitment;

use App\Enums\RecruitmentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRecruitmentRequest;
use App\Models\Department;
use App\Models\Position;
use App\Models\Recruitment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RecruitmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Recruitment::with(['requester', 'position', 'department'])
            ->withCount('candidates');

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($keyword = $request->query('q')) {
            $query->where('job_title', 'like', "%{$keyword}%");
        }

        return view('recruitment.index', [
            'recruitments' => $query->orderByDesc('updated_at')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('recruitment.create', [
            'positions' => Position::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function store(StoreRecruitmentRequest $request): RedirectResponse
    {
        $recruitment = Recruitment::create([
            ...$request->validated(),
            'status' => RecruitmentStatus::Pending,
            'requested_by' => $request->user()->id,
        ]);

        return redirect()->route('recruitment.show', $recruitment)->with('success', __('Permintaan rekrutmen dibuat.'));
    }

    public function show(Request $request, Recruitment $recruitment): View
    {
        $recruitment->load(['requester', 'approver', 'position', 'department', 'candidates' => fn ($query) => $query->orderByDesc('id')]);

        return view('recruitment.show', [
            'recruitment' => $recruitment,
            'statuses' => RecruitmentStatus::cases(),
        ]);
    }

    public function close(Request $request, Recruitment $recruitment): RedirectResponse
    {
        abort_unless($recruitment->status === RecruitmentStatus::Approved, 422);

        $recruitment->update(['status' => RecruitmentStatus::Closed]);

        return redirect()->route('recruitment.show', $recruitment)->with('success', __('Rekrutmen ditutup.'));
    }

    public function destroy(Request $request, Recruitment $recruitment): RedirectResponse
    {
        $recruitment->delete();

        return redirect()->route('recruitment.index')->with('success', __('Permintaan rekrutmen dihapus.'));
    }
}
