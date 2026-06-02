<?php

namespace App\Services\Chatbot;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class GeminiService
{
    /**
     * Send a multi-turn conversation to Gemini and return the assistant text.
     *
     * @param  array<int, array{role: string, content: string}>  $messages
     */
    public function chat(array $messages): string
    {
        $apiKey = config('services.gemini.key');

        if (empty($apiKey)) {
            throw new RuntimeException('Gemini API key is not configured.');
        }

        $model = config('services.gemini.model', 'gemini-2.0-flash');
        $baseUrl = rtrim(config('services.gemini.url', 'https://generativelanguage.googleapis.com/v1beta'), '/');
        $url = "{$baseUrl}/models/{$model}:generateContent";

        [$systemInstruction, $contents] = $this->formatMessages($messages);

        $payload = [
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => (float) config('services.gemini.temperature', 0.4),
                'maxOutputTokens' => (int) config('services.gemini.max_output_tokens', 800),
            ],
        ];

        if ($systemInstruction !== null) {
            $payload['systemInstruction'] = [
                'parts' => [['text' => $systemInstruction]],
            ];
        }

        try {
            $response = Http::withHeaders([
                'x-goog-api-key' => $apiKey,
            ])
                ->timeout((int) config('services.gemini.timeout', 30))
                ->acceptJson()
                ->post($url, $payload)
                ->throw();
        } catch (RequestException $exception) {
            $status = $exception->response?->status();
            $apiMessage = data_get($exception->response?->json(), 'error.message');

            Log::warning('Gemini API request failed', [
                'status' => $status,
                'message' => $apiMessage ?? $exception->getMessage(),
            ]);

            if ($status === 429) {
                throw new RuntimeException(
                    'Gemini rate limit reached. Please wait a moment and try again.',
                    previous: $exception
                );
            }

            throw new RuntimeException(
                'Gemini API request failed. Please try again later.',
                previous: $exception
            );
        }

        $body = $response->json();
        $text = data_get($body, 'candidates.0.content.parts.0.text');
        $finishReason = data_get($body, 'candidates.0.finishReason');

        if (! is_string($text) || trim($text) === '') {
            Log::warning('Gemini API returned an empty or blocked response', [
                'finish_reason' => $finishReason,
                'body' => $body,
            ]);

            if ($finishReason === 'SAFETY') {
                throw new RuntimeException('The response was blocked by safety filters. Please rephrase your question.');
            }

            throw new RuntimeException('Gemini returned an empty or invalid response.');
        }

        return trim($text);
    }

    public function isConfigured(): bool
    {
        return filled(config('services.gemini.key'));
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     * @return array{0: ?string, 1: array<int, array{role: string, parts: array<int, array{text: string}>}>}
     */
    private function formatMessages(array $messages): array
    {
        $systemParts = [];
        $contents = [];

        foreach ($messages as $message) {
            $role = $message['role'] ?? '';
            $content = trim($message['content'] ?? '');

            if ($content === '') {
                continue;
            }

            if ($role === 'system') {
                $systemParts[] = $content;

                continue;
            }

            $geminiRole = $role === 'assistant' ? 'model' : 'user';

            $contents[] = [
                'role' => $geminiRole,
                'parts' => [['text' => $content]],
            ];
        }

        if ($contents === []) {
            throw new RuntimeException('No valid messages to send to Gemini.');
        }

        $systemInstruction = $systemParts !== [] ? implode("\n\n", $systemParts) : null;

        return [$systemInstruction, $contents];
    }
}
