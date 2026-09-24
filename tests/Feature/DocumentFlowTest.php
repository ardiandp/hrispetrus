<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentFlowTest extends TestCase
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

    private function createEmployee(): User
    {
        return User::factory()->withRole('employee')->create();
    }

    public function test_hr_can_upload_txt_document_with_extracted_content(): void
    {
        Storage::fake('local');

        $this->actingAs($this->createHr())
            ->post(route('hr-documents.store'), [
                'title' => 'SOP Cuti',
                'category' => 'SOP',
                'file' => UploadedFile::fake()->createWithContent('sop-cuti.txt', 'Karyawan mengajukan cuti minimal 3 hari sebelumnya.', 'text/plain'),
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $document = Document::query()->where('title', 'SOP Cuti')->firstOrFail();

        $this->assertSame('SOP', $document->category);
        $this->assertSame('Karyawan mengajukan cuti minimal 3 hari sebelumnya.', $document->content_text);
        Storage::disk('local')->assertExists($document->file_path);
    }

    public function test_hr_can_upload_pdf_without_text_extraction(): void
    {
        Storage::fake('local');

        $this->actingAs($this->createHr())
            ->post(route('hr-documents.store'), [
                'title' => 'Surat Keputusan',
                'category' => 'SK',
                'file' => UploadedFile::fake()->create('sk.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('documents', [
            'title' => 'Surat Keputusan',
            'content_text' => null,
        ]);
    }

    public function test_upload_requires_valid_file(): void
    {
        $this->actingAs($this->createHr())
            ->post(route('hr-documents.store'), [
                'title' => 'Tanpa File',
            ])
            ->assertSessionHasErrors('file');
    }

    public function test_employee_cannot_access_documents(): void
    {
        Storage::fake('local');

        $employee = $this->createEmployee();

        $this->actingAs($employee)
            ->get(route('hr-documents.index'))
            ->assertForbidden();

        $this->actingAs($employee)
            ->post(route('hr-documents.store'), [
                'title' => 'Rahasia',
                'file' => UploadedFile::fake()->createWithContent('x.txt', 'rahasia', 'text/plain'),
            ])
            ->assertForbidden();
    }

    public function test_hr_can_delete_document(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('documents/hapus.txt', 'isi');

        $document = Document::factory()->create([
            'title' => 'Akan Dihapus',
            'file_path' => 'documents/hapus.txt',
            'content_text' => 'isi',
            'uploaded_by' => $this->createHr()->id,
        ]);

        $this->actingAs($this->createHr())
            ->delete(route('hr-documents.destroy', $document))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('documents', ['id' => $document->id]);
        Storage::disk('local')->assertMissing('documents/hapus.txt');
    }
}
