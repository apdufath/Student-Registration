<?php

namespace App\Services\Chatbot;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Support\Str;
use Throwable;

class ChatbotService
{
    public function __construct(
        private ChatContextBuilder $contextBuilder,
        private LocalChatbotResponder $localResponder,
        private GeminiService $gemini,
    ) {}

    public function reply(ChatConversation $conversation, string $userMessage, User $user): string
    {
        try {
            if ($this->gemini->isConfigured()) {
                return $this->replyWithGemini($conversation, $user);
            }
        } catch (Throwable $exception) {
            report($exception);

            return $this->localResponder->respond($userMessage, $user).
                "\n\n*(Note: Gemini AI is temporarily unavailable. Showing a local assistant response.)*";
        }

        return $this->localResponder->respond($userMessage, $user);
    }

    private function replyWithGemini(ChatConversation $conversation, User $user): string
    {
        $systemPrompt = "You are a helpful AI assistant for the Student Registration Management System at a university in Hargeisa, Somaliland. ".
            "Answer clearly and concisely using the system context below. Use markdown sparingly. ".
            "Help users navigate the system, understand attendance data, student records, and registration workflows. ".
            "If you don't know something from the context, say so and suggest where in the app the user can look.\n\n".
            $this->contextBuilder->build($user);

        $history = $conversation->messages()
            ->latest('id')
            ->take(10)
            ->get()
            ->reverse()
            ->map(fn (ChatMessage $message) => [
                'role' => $message->role === ChatMessage::ROLE_ASSISTANT ? 'assistant' : 'user',
                'content' => $message->content,
            ])
            ->values()
            ->all();

        $messages = array_merge(
            [['role' => 'system', 'content' => $systemPrompt]],
            $history,
        );

        return $this->gemini->chat($messages);
    }

    public function generateTitle(string $firstMessage): string
    {
        $title = Str::limit(trim($firstMessage), 48, '...');

        return $title !== '' ? $title : 'New conversation';
    }
}
