<?php

namespace Tests\Feature;

use App\Models\Candidate;
use App\Models\Recruitment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecruitmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    /** @test */
    public function hr_can_create_recruitment()
    {
        $hr = User::factory()->create(['role_id' => 2]); // HR
        $this->actingAs($hr);

        $response = $this->post(route('recruitment.store'), [
            'title' => 'Software Engineer',
            'description' => 'Position for backend development',
            'location' => 'Jakarta',
        ]);

        $this->assertDatabaseHas('recruitments', [
            'title' => 'Software Engineer',
            'created_by' => $hr->id,
        ]);

        $response->assertSessionHas('success');
    }

    /** @test */
    public function hr_can_update_recruitment_status()
    {
        $hr = User::factory()->create(['role_id' => 2]); // HR
        $this->actingAs($hr);

        $recruitment = Recruitment::factory()->create(['status' => 'request']);

        $response = $this->patch(route('recruitment.close', $recruitment), [
            'status' => 'closed',
        ]);

        $recruitment->refresh();
        $recruitment->status->shouldBe('closed');

        $response->assertSessionHas('success');
    }

    /** @test */
    public function hr_can_add_candidate_to_recruitment()
    {
        $hr = User::factory()->create(['role_id' => 2]); // HR
        $this->actingAs($hr);

        $recruitment = Recruitment::factory()->create();

        $response = $this->post(route('candidates.store', [
            'recruitment_id' => $recruitment->id,
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'position' => 'Software Engineer',
        ]));

        $this->assertDatabaseHas('candidates', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'recruitment_id' => $recruitment->id,
        ]);

        $response->assertSessionHas('success');
    }

    /** @test */
    public function hr_can_update_candidate_status()
    {
        $hr = User::factory()->create(['role_id' => 2]); // HR
        $this->actingAs($hr);

        $recruitment = Recruitment::factory()->create();
        $candidate = Candidate::factory()->create([
            'recruitment_id' => $recruitment->id,
            'name' => 'Jane Doe',
        ]);

        $response = $this->patch(route('candidates.update', [$recruitment->id, $candidate->id]), [
            'status' => 'selected',
        ]);

        $candidate->refresh();
        $candidate->status->shouldBe('selected');

        $response->assertSessionHas('success');
    }

    /** @test */
    public function manager_can_view_recruitment_their_department()
    {
        $manager = User::factory()->create(['role_id' => 3]); // Manager
        $this->actingAs($manager);

        $recruitment = Recruitment::factory()->create();

        $response = $this->get(route('recruitment.show', $recruitment));

        $response->assertStatus(200);
    }
}