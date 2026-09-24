<?php

namespace Tests\Feature;

use App\Enums\TrainingRegistrationStatus;
use App\Models\Employee;
use App\Models\Training;
use App\Models\TrainingRegistration;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TrainingFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    private function createEmployeeUser(): User
    {
        $employee = Employee::factory()->create();
        $user = User::factory()->withRole('employee')->create();
        $employee->update(['user_id' => $user->id]);

        return $user;
    }

    private function createHr(): User
    {
        return User::factory()->withRole('hr')->create();
    }

    public function test_employee_can_view_training_list(): void
    {
        $training = Training::factory()->create();

        $this->actingAs($this->createEmployeeUser())
            ->get(route('training.index'))
            ->assertOk()
            ->assertSee($training->title);
    }

    public function test_employee_can_register_for_training(): void
    {
        $user = $this->createEmployeeUser();
        $training = Training::factory()->create();

        $this->actingAs($user)
            ->post(route('training.register', $training))
            ->assertRedirect();

        $this->assertDatabaseHas('training_registrations', [
            'training_id' => $training->id,
            'employee_id' => $user->employee->id,
            'status' => TrainingRegistrationStatus::Registered->value,
        ]);
    }

    public function test_employee_cannot_register_twice(): void
    {
        $user = $this->createEmployeeUser();
        $training = Training::factory()->create();

        $this->actingAs($user)
            ->post(route('training.register', $training))
            ->assertRedirect();

        $this->actingAs($user)
            ->post(route('training.register', $training))
            ->assertSessionHasErrors('training');

        $this->assertDatabaseCount('training_registrations', 1);
    }

    public function test_employee_can_unregister_own_registration(): void
    {
        $user = $this->createEmployeeUser();
        $registration = TrainingRegistration::factory()->create([
            'employee_id' => $user->employee->id,
            'status' => TrainingRegistrationStatus::Registered,
        ]);

        $this->actingAs($user)
            ->post(route('training.unregister', [$registration->training, $registration]))
            ->assertRedirect();

        $this->assertDatabaseMissing('training_registrations', ['id' => $registration->id]);
    }

    public function test_employee_cannot_unregister_others_registration(): void
    {
        $user = $this->createEmployeeUser();
        $other = $this->createEmployeeUser();
        $registration = TrainingRegistration::factory()->create([
            'employee_id' => $other->employee->id,
            'status' => TrainingRegistrationStatus::Registered,
        ]);

        $this->actingAs($user)
            ->post(route('training.unregister', [$registration->training, $registration]))
            ->assertForbidden();

        $this->assertDatabaseHas('training_registrations', ['id' => $registration->id]);
    }

    public function test_employee_cannot_access_training_management(): void
    {
        $this->actingAs($this->createEmployeeUser())
            ->get(route('training.admin.index'))
            ->assertForbidden();
    }

    public function test_hr_can_create_training(): void
    {
        Storage::fake('local');

        $this->actingAs($this->createHr())
            ->post(route('training.admin.store'), [
                'title' => 'Public Speaking',
                'provider' => 'Eksternal',
                'start_date' => '2026-10-01',
                'end_date' => '2026-10-03',
                'description' => 'Meningkatkan kemampuan presentasi.',
                'material' => UploadedFile::fake()->create('modul.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('trainings', [
            'title' => 'Public Speaking',
            'provider' => 'Eksternal',
        ]);

        $training = Training::query()->where('title', 'Public Speaking')->firstOrFail();
        Storage::disk('local')->assertExists($training->material_path);
    }

    public function test_hr_can_mark_registration_completed_with_certificate(): void
    {
        Storage::fake('local');

        $hr = $this->createHr();
        $registration = TrainingRegistration::factory()->create([
            'status' => TrainingRegistrationStatus::Attended,
        ]);

        $this->actingAs($hr)
            ->patch(route('training.admin.registrations.update', [$registration->training, $registration]), [
                'status' => TrainingRegistrationStatus::Completed->value,
                'certificate' => UploadedFile::fake()->create('sertifikat.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect();

        $registration->refresh();
        $this->assertSame(TrainingRegistrationStatus::Completed, $registration->status);
        Storage::disk('local')->assertExists($registration->certificate_path);
    }

    public function test_registration_update_rejects_invalid_status(): void
    {
        $hr = $this->createHr();
        $registration = TrainingRegistration::factory()->create();

        $this->actingAs($hr)
            ->patch(route('training.admin.registrations.update', [$registration->training, $registration]), [
                'status' => 'tidak-valid',
            ])
            ->assertSessionHasErrors('status');
    }

    public function test_certificate_must_be_pdf(): void
    {
        Storage::fake('local');

        $hr = $this->createHr();
        $registration = TrainingRegistration::factory()->create();

        $this->actingAs($hr)
            ->patch(route('training.admin.registrations.update', [$registration->training, $registration]), [
                'status' => TrainingRegistrationStatus::Completed->value,
                'certificate' => UploadedFile::fake()->create('sertifikat.exe', 100),
            ])
            ->assertSessionHasErrors('certificate');
    }

    public function test_certificate_downloadable_by_owner(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('certificates/sertifikat.pdf', 'konten');

        $owner = $this->createEmployeeUser();
        $registration = TrainingRegistration::factory()->create([
            'employee_id' => $owner->employee->id,
            'status' => TrainingRegistrationStatus::Completed,
            'certificate_path' => 'certificates/sertifikat.pdf',
        ]);

        $this->actingAs($owner)
            ->get(route('training.certificate.download', [$registration->training, $registration]))
            ->assertOk();
    }

    public function test_certificate_downloadable_by_hr(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('certificates/sertifikat.pdf', 'konten');

        $owner = $this->createEmployeeUser();
        $registration = TrainingRegistration::factory()->create([
            'employee_id' => $owner->employee->id,
            'status' => TrainingRegistrationStatus::Completed,
            'certificate_path' => 'certificates/sertifikat.pdf',
        ]);

        $this->actingAs($this->createHr())
            ->get(route('training.certificate.download', [$registration->training, $registration]))
            ->assertOk();
    }

    public function test_certificate_not_downloadable_by_other_employee(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('certificates/sertifikat.pdf', 'konten');

        $owner = $this->createEmployeeUser();
        $registration = TrainingRegistration::factory()->create([
            'employee_id' => $owner->employee->id,
            'status' => TrainingRegistrationStatus::Completed,
            'certificate_path' => 'certificates/sertifikat.pdf',
        ]);

        $this->actingAs($this->createEmployeeUser())
            ->get(route('training.certificate.download', [$registration->training, $registration]))
            ->assertForbidden();
    }

    public function test_hr_can_delete_registration(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('certificates/sertifikat.pdf', 'konten');

        $hr = $this->createHr();
        $registration = TrainingRegistration::factory()->create([
            'status' => TrainingRegistrationStatus::Completed,
            'certificate_path' => 'certificates/sertifikat.pdf',
        ]);

        $this->actingAs($hr)
            ->delete(route('training.admin.registrations.destroy', [$registration->training, $registration]))
            ->assertRedirect();

        $this->assertDatabaseMissing('training_registrations', ['id' => $registration->id]);
        Storage::disk('local')->assertMissing('certificates/sertifikat.pdf');
    }
}
