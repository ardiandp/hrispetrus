<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTrainingRequest;
use App\Models\Training;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TrainingController extends Controller
{
    /**
     * Show the training list page for employees.
     */
    public function index(): View
    {
        $user = auth()->user();

        $employee = $user->employee;

        $trainings = Training::query()
            ->with(['registrations' => fn ($query) => $query->where('employee_id', $employee?->id ?? 0)])
            ->latest()
            ->get();

        return view('training.index', compact('trainings', 'employee'));
    }

    /**
     * Show the training management list for HR.
     */
    public function adminIndex(): View
    {
        $trainings = Training::query()
            ->withCount('registrations')
            ->with(['registrations.employee', 'registrations.employee.user'])
            ->latest()
            ->get();

        return view('training.admin_index', compact('trainings'));
    }

    /**
     * Show the training creation form for HR.
     */
    public function create(): View
    {
        return view('training.create');
    }

    /**
     * Store a newly created training.
     */
    public function store(StoreTrainingRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('material');
        $data['created_by'] = $request->user()->id;

        if ($request->hasFile('material')) {
            $data['material_path'] = $request->file('material')->store('training-materials', 'local');
        }

        Training::query()->create($data);

        return redirect()->route('training.admin.index')->with('success', 'Pelatihan berhasil dibuat.');
    }

    /**
     * Show registrations for a single training.
     */
    public function show(Training $training): View
    {
        $training->load(['registrations.employee.user', 'registrations.employee.position', 'registrations.employee.department']);

        return view('training.admin_show', compact('training'));
    }

    /**
     * Delete a training.
     */
    public function destroy(Training $training): RedirectResponse
    {
        if ($training->material_path) {
            Storage::disk('local')->delete($training->material_path);
        }

        $training->delete();

        return redirect()->route('training.admin.index')->with('success', 'Pelatihan dihapus.');
    }

    /**
     * Download a training certificate.
     */
    public function downloadCertificate(Training $training, int $registrationId): StreamedResponse|RedirectResponse
    {
        $registration = $training->registrations()->findOrFail($registrationId);

        if (! $registration->certificate_path) {
            return back()->with('error', 'Sertifikat belum tersedia.');
        }

        $user = auth()->user();
        $isAdmin = $user->hasRole(['super-admin', 'hr']);
        $isOwner = $registration->employee?->user_id === $user->id;

        abort_unless($isAdmin || $isOwner, 403);

        $name = 'sertifikat_'.$registration->employee?->name.'.pdf';

        return Storage::disk('local')->download($registration->certificate_path, $name);
    }
}
