<?php

namespace Tests\Feature;

use App\Models\Training;
use App\Models\TrainingRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrainingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    /** @test */
    public function employee_can_register_training()
    {
        $employee = Employee::factory()->create();
        $training = Training::factory()->create();

        $this->actingAs($employee->user);

        $response = $this->post(route('training.register', $training));

        $this->assertDatabaseHas('training_registrations', [
            'employee_id' => $employee->id,
            'training_id' => $training->id,
            'status' => 'registered',
        ]);

        $response->assertSessionHas('success');
    }

    /** @test */
    public function employee_can_unregister_training()
    {
        $employee = Employee::factory()->create();
        $training = Training::factory()->create();

        $registration = TrainingRegistration::factory()->create([
            'employee_id' => $employee->id,
            'training_id' => $training->id,
            'status' => 'registered',
        ]);

        $this->actingAs($employee->user);

        $response = $this->post(route('training.unregister', [$training->id, $registration->id]));

        $registration->refresh();
        $registration->status->shouldBe('unregistered');

        $response->assertSessionHas('success');
    }

    /** @test */
    public function admin_can_download_certificate()
    {
        $admin = User::factory()->create(['role_id' => 1]); // Super admin
        $employee = Employee::factory()->create();
        $training = Training::factory()->create();

        $registration = TrainingRegistration::factory()->create([
            'employee_id' => $employee->id,
            'training_id' => $training->id,
            'status' => 'registered',
        ]);

        $this->actingAs($admin);

        $response = $this->get(route('training.downloadCertificate', [$training->id, $registration->id]));

        $response->assertStatus(200);
    }

    /** @test */
    public function manager_can_view_training_their_subordinates()
    {
        $manager = User::factory()->create(['role_id' => 3]); // Manager
        $employeeUnderManager = Employee::factory()->create(['manager_id' => $manager->employee?->id ?? 1]);
        $training = Training::factory()->create();

        $this->actingAs($manager);

        $response = $this->get(route('training.index'));

        $response->assertStatus(200);
    }
}