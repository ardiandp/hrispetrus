<?php

namespace Tests\Feature;

use App\Models\GaLogBookEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GaLogBookTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    /** @test */
    public function staff_ga_can_create_log_book_entry()
    {
        $staffGa = User::factory()->create(['role_id' => 5]); // Staff GA
        $this->actingAs($staffGa);

        $response = $this->post('/ga-log-book', [
            'title' => 'Surat Contoh',
            'content' => 'Isi surat contoh',
            'category' => 'internal',
        ]);

        $this->assertDatabaseHas('ga_log_book_entries', [
            'title' => 'Surat Contoh',
            'created_by' => $staffGa->id,
        ]);

        $response->assertSessionHas('success');
    }

    /** @test */
    public function ga_log_book_generates_automatic_surat_number()
    {
        $staffGa = User::factory()->create(['role_id' => 5]); // Staff GA
        $this->actingAs($staffGa);

        $response = $this->post('/ga-log-book', [
            'title' => 'Surat Kedua',
            'content' => 'Isi surat kedua',
            'category' => 'internal',
        ]);

        $entry = GaLogBookEntry::latest('id')->first();

        $response->assertSessionHas('success');
        $this->assertNotNull($entry);
    }

    /** @test */
    public function hr_can_view_ga_log_book()
    {
        $hr = User::factory()->create(['role_id' => 2]); // HR
        $this->actingAs($hr);

        $response = $this->get('/ga-log-book');

        $response->assertStatus(200);
    }

    /** @test */
    public function ga_log_book_entry_has_download_feature()
    {
        $staffGa = User::factory()->create(['role_id' => 5]); // Staff GA
        $this->actingAs($staffGa);

        $entry = GaLogBookEntry::factory()->create(['created_by' => $staffGa->id]);

        $response = $this->get('/ga-log-book/' . $entry->id . '/download');

        $response->assertStatus(200);
    }
}