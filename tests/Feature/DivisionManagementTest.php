<?php

namespace Tests\Feature;

use App\Models\Division;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DivisionManagementTest extends TestCase
{
    use RefreshDatabase;

    protected Division $division;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
        $this->actingAs(User::factory()->withRole('hr')->create());
    }

    public function test_hr_can_view_division_index(): void
    {
        Division::factory()->count(3)->create();

        $this->get(route('master.divisions.index'))->assertOk();
    }

    public function test_hr_can_create_division_and_it_is_audited(): void
    {
        $this->post(route('master.divisions.store'), [
            'code' => 'DOP',
            'name' => 'Divisi Operasional',
            'description' => 'Divisi pertama',
        ])->assertRedirect(route('master.divisions.index'));

        $this->assertDatabaseHas('divisions', [
            'code' => 'DOP',
            'name' => 'Divisi Operasional',
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'table_name' => 'divisions',
            'action' => 'created',
            'record_id' => Division::where('code', 'DOP')->value('id'),
        ]);
    }

    public function test_code_must_be_unique_when_creating(): void
    {
        Division::factory()->create(['code' => 'DUP']);

        $this->post(route('master.divisions.store'), [
            'code' => 'DUP',
            'name' => 'Divisi Duplikat',
        ])->assertSessionHasErrors('code');
    }

    public function test_hr_can_update_division_and_it_is_audited(): void
    {
        $division = Division::factory()->create(['name' => 'Nama Lama']);

        $this->put(route('master.divisions.update', $division), [
            'code' => $division->code,
            'name' => 'Nama Baru',
        ])->assertRedirect(route('master.divisions.index'));

        $this->assertDatabaseHas('divisions', [
            'id' => $division->id,
            'name' => 'Nama Baru',
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'table_name' => 'divisions',
            'action' => 'updated',
            'record_id' => $division->id,
        ]);
    }

    public function test_hr_can_delete_division_and_it_is_audited(): void
    {
        $division = Division::factory()->create();

        $this->delete(route('master.divisions.destroy', $division))
            ->assertRedirect(route('master.divisions.index'));

        $this->assertDatabaseMissing('divisions', ['id' => $division->id]);

        $this->assertDatabaseHas('activity_logs', [
            'table_name' => 'divisions',
            'action' => 'deleted',
            'record_id' => $division->id,
        ]);
    }
}
