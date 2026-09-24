<?php

namespace Tests\Feature;

use App\Enums\GaDocumentType;
use App\Models\GaLogEntry;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GaLogBookFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    private function createGa(): User
    {
        return User::factory()->withRole('ga')->create();
    }

    private function createEmployee(): User
    {
        return User::factory()->withRole('employee')->create();
    }

    private function basePayload(): array
    {
        return [
            'document_type' => GaDocumentType::SuratKeluar->value,
            'subject' => 'Pengajuan pengadaan ATK',
            'related_party' => 'PT Vendor Sejahtera',
            'entry_date' => '2026-10-05',
            'notes' => 'Ditandatangani direktur.',
        ];
    }

    public function test_ga_can_view_log_book(): void
    {
        $entry = GaLogEntry::factory()->create();

        $this->actingAs($this->createGa())
            ->get(route('ga-log-book.index'))
            ->assertOk()
            ->assertSee($entry->subject);
    }

    public function test_surat_keluar_gets_auto_generated_number(): void
    {
        Storage::fake('local');

        $this->actingAs($this->createGa())
            ->post(route('ga-log-book.store'), $this->basePayload())
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('ga_log_entries', [
            'subject' => 'Pengajuan pengadaan ATK',
            'document_number' => 'GA/0001/X/2026',
            'document_type' => GaDocumentType::SuratKeluar->value,
        ]);
    }

    public function test_letter_sequence_increments_per_year(): void
    {
        GaLogEntry::factory()->create([
            'document_type' => GaDocumentType::SuratMasuk,
            'document_number' => 'GA/0001/X/2026',
            'entry_date' => '2026-10-01',
        ]);
        GaLogEntry::factory()->create([
            'document_type' => GaDocumentType::SuratKeluar,
            'document_number' => 'GA/0001/I/2027',
            'entry_date' => '2027-01-03',
        ]);

        $payload = $this->basePayload();

        $this->actingAs($this->createGa())
            ->post(route('ga-log-book.store'), $payload)
            ->assertRedirect();

        $this->assertDatabaseHas('ga_log_entries', [
            'subject' => $payload['subject'],
            'document_number' => 'GA/0002/X/2026',
        ]);
    }

    public function test_sequence_resets_in_new_year(): void
    {
        GaLogEntry::factory()->create([
            'document_type' => GaDocumentType::SuratMasuk,
            'document_number' => 'GA/0001/X/2026',
            'entry_date' => '2026-10-01',
        ]);

        $this->actingAs($this->createGa())
            ->post(route('ga-log-book.store'), [...$this->basePayload(), 'entry_date' => '2027-03-01'])
            ->assertRedirect();

        $this->assertDatabaseHas('ga_log_entries', [
            'subject' => $this->basePayload()['subject'],
            'document_number' => 'GA/0001/III/2027',
        ]);
    }

    public function test_paket_does_not_get_letter_number(): void
    {
        Storage::fake('local');

        $this->actingAs($this->createGa())
            ->post(route('ga-log-book.store'), [
                'document_type' => GaDocumentType::PaketMasuk->value,
                'subject' => 'Paket dokumen tender',
                'related_party' => 'Kurir JNE',
                'entry_date' => '2026-10-05',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('ga_log_entries', [
            'subject' => 'Paket dokumen tender',
            'document_number' => null,
        ]);
    }

    public function test_employee_cannot_access_log_book(): void
    {
        $this->actingAs($this->createEmployee())
            ->get(route('ga-log-book.index'))
            ->assertForbidden();
    }

    public function test_super_admin_can_create_entry(): void
    {
        $this->actingAs(User::factory()->withRole('super-admin')->create())
            ->post(route('ga-log-book.store'), $this->basePayload())
            ->assertRedirect();

        $this->assertDatabaseHas('ga_log_entries', ['document_number' => 'GA/0001/X/2026']);
    }

    public function test_invalid_document_type_is_rejected(): void
    {
        $this->actingAs($this->createGa())
            ->post(route('ga-log-book.store'), ['document_type' => 'tidak-valid'])
            ->assertSessionHasErrors('document_type');
    }

    public function test_ga_can_delete_entry(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('ga-log-entry/lampiran.pdf', 'lampiran');

        $entry = GaLogEntry::factory()->create(['attachment_path' => 'ga-log-entry/lampiran.pdf']);

        $this->actingAs($this->createGa())
            ->delete(route('ga-log-book.destroy', $entry))
            ->assertRedirect();

        $this->assertDatabaseMissing('ga_log_entries', ['id' => $entry->id]);
        Storage::disk('local')->assertMissing('ga-log-entry/lampiran.pdf');
    }

    public function test_attachment_is_stored_and_downloadable(): void
    {
        Storage::fake('local');

        $this->actingAs($this->createGa())
            ->post(route('ga-log-book.store'), [
                ...$this->basePayload(),
                'attachment' => UploadedFile::fake()->create('salinan.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect();

        $entry = GaLogEntry::query()->where('subject', $this->basePayload()['subject'])->firstOrFail();
        Storage::disk('local')->assertExists($entry->attachment_path);

        $this->actingAs($this->createGa())
            ->get(route('ga-log-book.download', $entry))
            ->assertOk();
    }
}
