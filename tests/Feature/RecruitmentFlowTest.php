<?php

namespace Tests\Feature;

use App\Enums\CandidateStatus;
use App\Enums\RecruitmentStatus;
use App\Models\Candidate;
use App\Models\Department;
use App\Models\Position;
use App\Models\Recruitment;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RecruitmentFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    private function createHr(): User
    {
        return User::factory()->withRole('hr')->create();
    }

    private function createManager(): User
    {
        return User::factory()->withRole('manager')->create();
    }

    private function createEmployee(): User
    {
        return User::factory()->withRole('employee')->create();
    }

    public function test_hr_can_create_recruitment_request(): void
    {
        $department = Department::factory()->create();

        $this->actingAs($this->createHr())
            ->post(route('recruitment.store'), [
                'job_title' => 'Software Engineer',
                'department_id' => $department->id,
                'quota' => 2,
                'description' => 'Menangani pengembangan sistem.',
                'requirements' => 'Pengalaman minimal 2 tahun.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('recruitments', [
            'job_title' => 'Software Engineer',
            'department_id' => $department->id,
            'quota' => 2,
            'status' => RecruitmentStatus::Pending->value,
        ]);
    }

    public function test_employee_cannot_access_recruitment(): void
    {
        $employee = $this->createEmployee();

        $this->actingAs($employee)
            ->get(route('recruitment.index'))
            ->assertForbidden();

        $this->actingAs($employee)
            ->post(route('recruitment.store'), [
                'job_title' => 'Hacker',
                'quota' => 1,
            ])
            ->assertForbidden();
    }

    public function test_hr_can_add_candidate_to_approved_request(): void
    {
        Storage::fake('local');

        $recruitment = Recruitment::factory()->create(['status' => RecruitmentStatus::Approved]);

        $this->actingAs($this->createHr())
            ->post(route('recruitment.candidates.store', $recruitment), [
                'name' => 'Siti Aminah',
                'email' => 'siti@example.com',
                'phone' => '0812000000',
                'resume' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('candidates', [
            'recruitment_id' => $recruitment->id,
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'status' => CandidateStatus::Applied->value,
        ]);

        $candidate = $recruitment->candidates()->firstOrFail();
        Storage::disk('local')->assertExists($candidate->resume_path);
    }

    public function test_cannot_add_candidate_to_pending_request(): void
    {
        $recruitment = Recruitment::factory()->create(['status' => RecruitmentStatus::Pending]);

        $this->actingAs($this->createHr())
            ->post(route('recruitment.candidates.store', $recruitment), [
                'name' => 'Budi',
            ])
            ->assertStatus(422);

        $this->assertDatabaseCount('candidates', 0);
    }

    public function test_candidate_resume_must_be_pdf(): void
    {
        $recruitment = Recruitment::factory()->create(['status' => RecruitmentStatus::Approved]);

        $this->actingAs($this->createHr())
            ->post(route('recruitment.candidates.store', $recruitment), [
                'name' => 'Budi',
                'resume' => UploadedFile::fake()->create('cv.exe', 100),
            ])
            ->assertSessionHasErrors('resume');
    }

    public function test_hr_can_update_candidate_status_via_dropdown(): void
    {
        $hr = $this->createHr();
        $candidate = Candidate::factory()->create([
            'status' => CandidateStatus::Applied,
            'created_by' => $hr->id,
        ]);

        $this->actingAs($hr)
            ->patch(route('recruitment.candidates.update', [$candidate->recruitment_id, $candidate]), [
                'status' => CandidateStatus::Hired->value,
                'notes' => 'Performa interview bagus.',
            ])
            ->assertRedirect();

        $candidate->refresh();
        $this->assertSame(CandidateStatus::Hired, $candidate->status);
        $this->assertSame('Performa interview bagus.', $candidate->notes);
        $this->assertNotNull($candidate->hired_at);
    }

    public function test_candidate_status_update_rejects_invalid_value(): void
    {
        $candidate = Candidate::factory()->create();

        $this->actingAs($this->createHr())
            ->patch(route('recruitment.candidates.update', [$candidate->recruitment_id, $candidate]), [
                'status' => 'tidak-valid',
            ])
            ->assertSessionHasErrors('status');
    }

    public function test_hr_can_delete_candidate(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('resumes/cv.pdf', 'cv');

        $hr = $this->createHr();
        $candidate = Candidate::factory()->create([
            'resume_path' => 'resumes/cv.pdf',
            'created_by' => $hr->id,
        ]);

        $this->actingAs($hr)
            ->delete(route('recruitment.candidates.destroy', [$candidate->recruitment_id, $candidate]))
            ->assertRedirect();

        $this->assertDatabaseMissing('candidates', ['id' => $candidate->id]);
        Storage::disk('local')->assertMissing('resumes/cv.pdf');
    }

    public function test_manager_can_approve_pending_recruitment(): void
    {
        $hr = $this->createHr();
        $recruitment = Recruitment::factory()->create([
            'status' => RecruitmentStatus::Pending,
            'requested_by' => $hr->id,
        ]);

        $this->actingAs($this->createManager())
            ->patch(route('recruitment.approval.approve', $recruitment))
            ->assertRedirect()
            ->assertSessionHas('success');

        $recruitment->refresh();
        $this->assertSame(RecruitmentStatus::Approved, $recruitment->status);
        $this->assertNotNull($recruitment->approved_at);

        $this->assertDatabaseHas('notifications', [
            'type' => 'recruitment_request_decided',
        ]);
    }

    public function test_requester_cannot_approve_own_recruitment(): void
    {
        $manager = $this->createManager();
        $recruitment = Recruitment::factory()->create([
            'status' => RecruitmentStatus::Pending,
            'requested_by' => $manager->id,
        ]);

        $this->actingAs($manager)
            ->patch(route('recruitment.approval.approve', $recruitment))
            ->assertForbidden();
    }

    public function test_manager_can_reject_with_reason(): void
    {
        $hr = $this->createHr();
        $recruitment = Recruitment::factory()->create([
            'status' => RecruitmentStatus::Pending,
            'requested_by' => $hr->id,
        ]);

        $this->actingAs($this->createManager())
            ->patch(route('recruitment.approval.reject', $recruitment), [
                'rejection_reason' => 'Kebutuhan tidak mendesak.',
            ])
            ->assertRedirect();

        $recruitment->refresh();
        $this->assertSame(RecruitmentStatus::Rejected, $recruitment->status);
        $this->assertSame('Kebutuhan tidak mendesak.', $recruitment->rejection_reason);
    }

    public function test_rejection_requires_reason(): void
    {
        $hr = $this->createHr();
        $recruitment = Recruitment::factory()->create([
            'status' => RecruitmentStatus::Pending,
            'requested_by' => $hr->id,
        ]);

        $this->actingAs($this->createManager())
            ->patch(route('recruitment.approval.reject', $recruitment), [
                'rejection_reason' => '',
            ])
            ->assertSessionHasErrors('rejection_reason');
    }

    public function test_employee_cannot_approve_recruitment(): void
    {
        $hr = $this->createHr();
        $recruitment = Recruitment::factory()->create([
            'status' => RecruitmentStatus::Pending,
            'requested_by' => $hr->id,
        ]);

        $this->actingAs($this->createEmployee())
            ->patch(route('recruitment.approval.approve', $recruitment))
            ->assertForbidden();
    }

    public function test_cannot_approve_already_decided_recruitment(): void
    {
        $hr = $this->createHr();
        $recruitment = Recruitment::factory()->create([
            'status' => RecruitmentStatus::Approved,
            'requested_by' => $hr->id,
        ]);

        $this->actingAs($this->createManager())
            ->patch(route('recruitment.approval.approve', $recruitment))
            ->assertStatus(422);
    }

    public function test_hr_can_close_approved_recruitment(): void
    {
        $recruitment = Recruitment::factory()->create(['status' => RecruitmentStatus::Approved]);

        $this->actingAs($this->createHr())
            ->patch(route('recruitment.close', $recruitment))
            ->assertRedirect();

        $recruitment->refresh();
        $this->assertSame(RecruitmentStatus::Closed, $recruitment->status);
    }

    public function test_hr_can_create_request_with_position(): void
    {
        $position = Position::factory()->create();

        $this->actingAs($this->createHr())
            ->post(route('recruitment.store'), [
                'job_title' => 'Admin Finance',
                'position_id' => $position->id,
                'quota' => 1,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('recruitments', [
            'job_title' => 'Admin Finance',
            'position_id' => $position->id,
        ]);
    }
}
