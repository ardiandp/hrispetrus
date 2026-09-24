<?php

namespace Tests\Unit;

use App\Services\OllamaService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class OllamaServiceTest extends TestCase
{
    #[Test]
    public function chat_sends_system_and_messages_with_expected_payload(): void
    {
        config([
            'services.ollama.model' => 'qwen2.5:7b',
            'services.ollama.num_ctx' => 8192,
        ]);

        Http::fake([
            'http://127.0.0.1:11434/*' => Http::response([
                'message' => ['role' => 'assistant', 'content' => 'Halo'],
                'prompt_eval_count' => 12,
                'eval_count' => 6,
            ]),
        ]);

        $service = app(OllamaService::class);
        $result = $service->chat('Sistem', [['role' => 'user', 'content' => 'Halo']]);

        $this->assertSame('Halo', $result['reply']);
        $this->assertSame(18, $result['tokens']);
        $this->assertFalse($result['failed']);

        Http::assertSent(function ($request) {
            return $request->data()['model'] === 'qwen2.5:7b'
                && $request->data()['stream'] === false
                && $request->data()['options']['num_ctx'] === 8192
                && $request->data()['messages'][0]['role'] === 'system'
                && $request->data()['messages'][1]['content'] === 'Halo';
        });
    }

    #[Test]
    public function chat_falls_back_when_ollama_is_unreachable(): void
    {
        Http::fake(function () {
            throw new ConnectionException('Connection refused');
        });

        $service = app(OllamaService::class);
        $result = $service->chat('Sistem', []);

        $this->assertTrue($result['failed']);
        $this->assertSame(0, $result['tokens']);
        $this->assertStringContainsString('dalam perawatan', $result['reply']);
    }

    #[Test]
    public function chat_falls_back_when_ollama_returns_error_status(): void
    {
        Http::fake([
            'http://127.0.0.1:11434/*' => Http::response('oops', 500),
        ]);

        $service = app(OllamaService::class);
        $result = $service->chat('Sistem', []);

        $this->assertTrue($result['failed']);
    }
}
