<?php

namespace Tests\Feature;

use App\Enums\ChatMessageRole;
use App\Models\AiChatMessage;
use App\Models\AiChatSession;
use App\Models\Document;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AiChatFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    private function createEmployee(): User
    {
        return User::factory()->withRole('employee')->create();
    }

    private function fakeOllama(string $content): void
    {
        Http::fake([
            'http://127.0.0.1:11434/*' => Http::response([
                'message' => ['role' => 'assistant', 'content' => $content],
                'prompt_eval_count' => 10,
                'eval_count' => 5,
            ]),
        ]);
    }

    public function test_user_can_start_new_chat_and_receive_reply(): void
    {
        $this->fakeOllama('Sesuai SOP perusahaan, cuti diajukan minimal 3 hari sebelumnya.');

        $user = $this->createEmployee();

        $this->actingAs($user)
            ->post(route('ai-chat.store'), ['content' => 'Berapa hari minimal pengajuan cuti?'])
            ->assertRedirect();

        $this->assertDatabaseHas('ai_chat_sessions', [
            'user_id' => $user->id,
            'title' => 'Berapa hari minimal pengajuan cuti?',
        ]);

        $this->assertDatabaseHas('ai_chat_messages', [
            'role' => ChatMessageRole::User->value,
            'content' => 'Berapa hari minimal pengajuan cuti?',
        ]);

        $this->assertDatabaseHas('ai_chat_messages', [
            'role' => ChatMessageRole::Assistant->value,
            'content' => 'Sesuai SOP perusahaan, cuti diajukan minimal 3 hari sebelumnya.',
            'token_usage' => 15,
        ]);
    }

    public function test_user_can_continue_existing_session_with_history(): void
    {
        $this->fakeOllama('Ya, itu benar.');

        $user = $this->createEmployee();
        $session = AiChatSession::factory()->create(['user_id' => $user->id]);
        AiChatMessage::factory()->create([
            'session_id' => $session->id,
            'role' => ChatMessageRole::User,
            'content' => 'Apakah tunjangan tetap dibayar saat cuti?',
        ]);

        $this->actingAs($user)
            ->post(route('ai-chat.message', $session), ['content' => 'Dan untuk lembur?'])
            ->assertRedirect();

        Http::assertSent(function ($request) {
            return str_contains($request->data()['messages'][1]['content'] ?? '', 'Apakah tunjangan tetap dibayar saat cuti?')
                && str_contains($request->data()['messages'][2]['content'] ?? '', 'Dan untuk lembur?');
        });

        $this->assertSame(3, $session->messages()->count());
    }

    public function test_matching_document_context_is_included_in_prompt(): void
    {
        $this->fakeOllama('Tunjangan asuransi diatur pada BAB IV.');

        Document::factory()->create([
            'title' => 'Kebijakan Asuransi Kesehatan',
            'category' => 'Kebijakan',
            'content_text' => 'Semua karyawan tetap menerima asuransi kesehatan yang dibiayai perusahaan.',
        ]);

        $user = $this->createEmployee();

        $this->actingAs($user)
            ->post(route('ai-chat.store'), ['content' => 'Apakah asuransi kesehatan ditanggung perusahaan?'])
            ->assertRedirect();

        Http::assertSent(function ($request) {
            return str_contains($request->data()['messages'][1]['content'] ?? '', 'KONTEKS DOKUMEN')
                && str_contains($request->data()['messages'][1]['content'] ?? '', 'Kebijakan Asuransi Kesehatan');
        });
    }

    public function test_restricted_document_is_excluded_from_context_by_role(): void
    {
        $this->fakeOllama('Saya tidak memiliki akses ke dokumen tersebut.');

        $user = $this->createEmployee();
        $restrictedRole = Role::where('slug', 'hr')->firstOrFail();

        Document::factory()->create([
            'title' => 'Kebijakan Rahasia Gaji',
            'category' => 'Rahasia',
            'content_text' => 'Struktur gaji direksi bersifat rahasia dan hanya untuk HR.',
            'access_role_id' => $restrictedRole->id,
        ]);

        $this->actingAs($user)
            ->post(route('ai-chat.store'), ['content' => 'Apa struktur gaji direksi?'])
            ->assertRedirect();

        Http::assertSent(function ($request) {
            return ! str_contains($request->data()['messages'][1]['content'] ?? '', 'Kebijakan Rahasia Gaji');
        });
    }

    public function test_ollama_outage_stores_friendly_fallback_message(): void
    {
        Http::fake(function () {
            throw new ConnectionException('Connection refused');
        });

        $user = $this->createEmployee();

        $this->actingAs($user)
            ->post(route('ai-chat.store'), ['content' => 'Pertanyaan apa saja.'])
            ->assertRedirect();

        $this->assertDatabaseHas('ai_chat_messages', [
            'role' => ChatMessageRole::Assistant->value,
            'token_usage' => 0,
        ]);

        $fallback = AiChatMessage::query()
            ->where('role', ChatMessageRole::Assistant)
            ->latest('id')
            ->first();

        $this->assertStringContainsString('dalam perawatan', $fallback->content);
    }

    public function test_session_ownership_is_enforced(): void
    {
        $owner = $this->createEmployee();
        $other = $this->createEmployee();
        $session = AiChatSession::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($other)
            ->get(route('ai-chat.show', $session))
            ->assertForbidden();

        $this->actingAs($other)
            ->post(route('ai-chat.message', $session), ['content' => 'Hei'])
            ->assertForbidden();
    }

    public function test_rate_limit_blocks_after_20_requests_per_hour(): void
    {
        $user = $this->createEmployee();

        for ($i = 0; $i < 20; $i++) {
            RateLimiter::hit("ai-chat-user:{$user->id}", 3600);
        }

        $this->actingAs($user)
            ->post(route('ai-chat.store'), ['content' => 'Satu lagi.'])
            ->assertRedirect(route('ai-chat.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('ai_chat_sessions', 0);
        $this->assertDatabaseCount('ai_chat_messages', 0);
    }

    public function test_employee_can_open_chat_page(): void
    {
        $user = $this->createEmployee();

        $this->actingAs($user)
            ->get(route('ai-chat.index'))
            ->assertOk()
            ->assertSee('Asisten AI');
    }
}
