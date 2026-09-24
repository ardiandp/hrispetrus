<?php

namespace App\Http\Controllers\Recruitment;

use App\Enums\CandidateStatus;
use App\Enums\RecruitmentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCandidateRequest;
use App\Http\Requests\UpdateCandidateRequest;
use App\Models\Candidate;
use App\Models\Recruitment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CandidateController extends Controller
{
    public function store(StoreCandidateRequest $request, Recruitment $recruitment): RedirectResponse
    {
        abort_unless($recruitment->status === RecruitmentStatus::Approved, 422);

        $data = $request->validated();

        if ($request->hasFile('resume')) {
            $data['resume_path'] = $request->file('resume')->store('resumes', 'local');
        }

        $data['status'] = CandidateStatus::tryFrom($data['status'] ?? '') ?? CandidateStatus::Applied;
        $data['created_by'] = $request->user()->id;

        $recruitment->candidates()->create($data);

        return redirect()->route('recruitment.show', $recruitment)->with('success', __('Kandidat ditambahkan.'));
    }

    public function update(UpdateCandidateRequest $request, Recruitment $recruitment, Candidate $candidate): RedirectResponse
    {
        $status = CandidateStatus::tryFrom($request->validated('status'));

        $recruitment->candidates()->whereKey($candidate->id)->update([
            'status' => $status,
            'notes' => $request->validated('notes'),
            'interview_at' => $request->validated('interview_at'),
            'hired_at' => $status === CandidateStatus::Hired ? now() : null,
        ]);

        return redirect()->route('recruitment.show', $recruitment)->with('success', __('Status kandidat diperbarui.'));
    }

    public function destroy(Request $request, Recruitment $recruitment, Candidate $candidate): RedirectResponse
    {
        if ($candidate->resume_path) {
            Storage::disk('local')->delete($candidate->resume_path);
        }

        $candidate->delete();

        return redirect()->route('recruitment.show', $recruitment)->with('success', __('Kandidat dihapus.'));
    }
}
