<?php

namespace App\Services\Chatbot;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class OpenAiChatbotClient
{
    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     */
    public function chat(array $messages): string
    {
        $apiKey = config('services.openai.key');
        $model = config('services.openai.model', 'gpt-4o-mini');

        if (empty($apiKey)) {
            throw new RuntimeException('OpenAI API key is not configured.');
        }

        try {
            $response = Http::withToken($apiKey)
                ->timeout((int) config('services.openai.timeout', 30))
                ->acceptJson()
                ->post(rtrim(config('services.openai.url', 'https://api.openai.com/v1'), '/').'/chat/completions', [
                    'model' => $model,
                    'messages' => $messages,
                    'temperature' => 0.4,
                    'max_tokens' => 800,
                ])
                ->throw();
        } catch (RequestException $exception) {
            throw new RuntimeException(
                'AI service request failed: '.$exception->getMessage(),
                previous: $exception
            );
        }

        $content = data_get($response->json(), 'choices.0.message.content');

        if (! is_string($content) || trim($content) === '') {
            throw new RuntimeException('AI service returned an empty or invalid response.');
        }

        return trim($content);
    }

    public function isConfigured(): bool
    {
        return filled(config('services.openai.key'));
    }
}
