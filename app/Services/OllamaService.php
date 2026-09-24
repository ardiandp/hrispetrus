<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OllamaService
{
    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     * @return array{reply: string, tokens: int, failed: bool}
     */
    public function chat(string $system, array $messages): array
    {
        $payload = [
            'model' => config('services.ollama.model', 'qwen2.5:7b'),
            'stream' => false,
            'options' => [
                'num_ctx' => config('services.ollama.num_ctx', 8192),
            ],
            'messages' => [
                ['role' => 'system', 'content' => $system],
                ...$messages,
            ],
        ];

        try {
            $response = Http::timeout(config('services.ollama.timeout', 60))
                ->post(rtrim(config('services.ollama.host', 'http://127.0.0.1:11434'), '/').'/api/chat', $payload);

            if (! $response->successful()) {
                throw new \RuntimeException('Ollama returned a non-successful status.');
            }

            $data = $response->json();

            return [
                'reply' => (string) ($data['message']['content'] ?? ''),
                'tokens' => (int) ($data['prompt_eval_count'] ?? 0) + (int) ($data['eval_count'] ?? 0),
                'failed' => false,
            ];
        } catch (\Throwable) {
            return [
                'reply' => __('Asisten AI sedang dalam perawatan, silakan hubungi HR secara manual.'),
                'tokens' => 0,
                'failed' => true,
            ];
        }
    }
}
