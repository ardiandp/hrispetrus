<?php

namespace Tests\Feature;

use App\Models\Division;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Shift;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
        $this->actingAs(User::factory()->withRole('hr')->create());
    }

    public function test_hr_can_create_employee_with_user_account(): void
    {
        $division = Division::factory()->create();
        $position = Position::factory()->create();
        $shift = Shift::factory()->create();

        $this->post(route('master.employees.store'), [
            'nik' => 'KRY-TEST-01',
            'full_name' => 'Karyawan Test',
            'gender' => 'Perempuan',
            'birth_date' => '1990-05-05',
            'mobile_phone' => '081234567890',
            'division_id' => $division->id,
            'position_id' => $position->id,
            'shift_id' => $shift->id,
            'join_date' => '2025-01-01',
            'is_active' => 1,
            'email' => 'karyawan-test@interskala.id',
            'password' => 'password123',
        ])->assertRedirect(route('master.employees.index'));

        $this->assertDatabaseHas('employees', [
            'nik' => 'KRY-TEST-01',
            'full_name' => 'Karyawan Test',
            'division_id' => $division->id,
        ]);

        $this->assertDatabaseHas('users', ['email' => 'karyawan-test@interskala.id']);

        $this->assertDatabaseHas('activity_logs', [
            'table_name' => 'employees',
            'action' => 'created',
        ]);
    }

    public function test_email_requires_password_when_creating_user_account(): void
    {
        $this->post(route('master.employees.store'), [
            'nik' => 'KRY-TEST-02',
            'full_name' => 'Tanpa Password',
            'email' => 'tanpa-password@interskala.id',
        ])->assertSessionHasErrors('password');

        $this->assertDatabaseMissing('users', ['email' => 'tanpa-password@interskala.id']);
    }

    public function test_hr_can_update_employee_division_and_it_is_audited(): void
    {
        $oldDivision = Division::factory()->create();
        $newDivision = Division::factory()->create();

        $employee = Employee::factory()->create([
            'division_id' => $oldDivision->id,
            'user_id' => null,
        ]);

        $this->put(route('master.employees.update', $employee), [
            'nik' => $employee->nik,
            'full_name' => $employee->full_name,
            'division_id' => $newDivision->id,
            'is_active' => 1,
        ])->assertRedirect(route('master.employees.index'));

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'division_id' => $newDivision->id,
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'table_name' => 'employees',
            'action' => 'updated',
            'record_id' => $employee->id,
        ]);
    }

    public function test_nik_must_be_unique_when_creating(): void
    {
        $employee = Employee::factory()->create();

        $this->post(route('master.employees.store'), [
            'nik' => $employee->nik,
            'full_name' => 'NIK Duplikat',
        ])->assertSessionHasErrors('nik');
    }
}
