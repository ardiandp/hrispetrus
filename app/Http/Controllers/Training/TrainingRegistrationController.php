<?php

namespace App\Http\Controllers\Training;

use App\Enums\TrainingRegistrationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateTrainingRegistrationRequest;
use App\Models\Training;
use App\Models\TrainingRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class TrainingRegistrationController extends Controller
{
    /**
     * Register the authenticated employee for a training.
     */
    public function register(Training $training): RedirectResponse
    {
        $employee = auth()->user()->employee;

        abort_unless($employee, 403, 'Profil karyawan belum tersedia.');

        if ($training->registrations()->where('employee_id', $employee->id)->exists()) {
            throw ValidationException::withMessages([
                'training' => 'Anda sudah terdaftar pada pelatihan ini.',
            ]);
        }

        $training->registrations()->create([
            'employee_id' => $employee->id,
            'status' => TrainingRegistrationStatus::Registered,
            'registered_by' => auth()->id(),
        ]);

        return redirect()->route('training.index')->with('success', 'Berhasil mendaftar pelatihan.');
    }

    /**
     * Cancel the authenticated employee's registration.
     */
    public function unregister(Training $training, TrainingRegistration $registration): RedirectResponse
    {
        abort_unless($registration->training_id === $training->id, 404);
        abort_unless($registration->employee_id === auth()->user()->employee?->id, 403);

        if (! in_array($registration->status, [TrainingRegistrationStatus::Registered, TrainingRegistrationStatus::Attended], true)) {
            throw ValidationException::withMessages([
                'registration' => 'Pendaftaran tidak dapat dibatalkan pada status saat ini.',
            ]);
        }

        if ($registration->certificate_path) {
            Storage::disk('local')->delete($registration->certificate_path);
        }

        $registration->delete();

        return redirect()->route('training.index')->with('success', 'Pendaftaran pelatihan dibatalkan.');
    }

    /**
     * Update registration status and certificate for HR.
     */
    public function update(UpdateTrainingRegistrationRequest $request, Training $training, TrainingRegistration $registration): RedirectResponse
    {
        abort_unless($registration->training_id === $training->id, 404);

        $data = $request->safe()->toArray();

        if ($registration->certificate_path && array_key_exists('certificate', $data)) {
            Storage::disk('local')->delete($registration->certificate_path);
        }

        if ($request->hasFile('certificate')) {
            $data['certificate_path'] = $request->file('certificate')->store('certificates', 'local');
            $data['status'] = TrainingRegistrationStatus::Completed->value;
        }

        unset($data['certificate']);

        $registration->update($data);

        return redirect()->route('training.admin.show', $training)->with('success', 'Status pendaftaran diperbarui.');
    }

    /**
     * Delete a registration.
     */
    public function destroy(Training $training, TrainingRegistration $registration): RedirectResponse
    {
        abort_unless($registration->training_id === $training->id, 404);

        if ($registration->certificate_path) {
            Storage::disk('local')->delete($registration->certificate_path);
        }

        $registration->delete();

        return redirect()->route('training.admin.show', $training)->with('success', 'Pendaftaran dihapus.');
    }
}
