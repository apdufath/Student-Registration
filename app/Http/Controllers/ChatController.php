<?php

namespace App\Http\Controllers;

use App\Http\Requests\Chat\StoreChatMessageRequest;
use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Services\Chatbot\ChatbotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class ChatController extends Controller
{
    public function __construct(private ChatbotService $chatbot) {}

    public function index(Request $request): View
    {
        $conversations = ChatConversation::query()
            ->where('user_id', $request->user()->id)
            ->latest('updated_at')
            ->get();

        $activeConversation = null;

        if ($request->filled('conversation')) {
            $activeConversation = $conversations->firstWhere('id', (int) $request->get('conversation'));
        }

        $activeConversation ??= $conversations->first();

        if (! $activeConversation) {
            $activeConversation = ChatConversation::query()->create([
                'user_id' => $request->user()->id,
                'title' => 'New conversation',
            ]);
            $conversations->prepend($activeConversation);
        }

        $activeConversation->load('messages');

        return view('chat.index', compact('conversations', 'activeConversation'));
    }

    public function store(StoreChatMessageRequest $request): JsonResponse
    {
        $user = $request->user();
        $message = trim($request->validated('message'));

        $conversationId = $request->validated('conversation_id');

        if ($conversationId) {
            $conversation = ChatConversation::query()
                ->where('user_id', $user->id)
                ->whereKey($conversationId)
                ->firstOrFail();
        } else {
            $conversation = ChatConversation::query()->create([
                'user_id' => $user->id,
                'title' => $this->chatbot->generateTitle($message),
            ]);
        }

        $userChatMessage = ChatMessage::query()->create([
            'chat_conversation_id' => $conversation->id,
            'role' => ChatMessage::ROLE_USER,
            'content' => $message,
        ]);

        if ($conversation->messages()->count() === 1) {
            $conversation->update(['title' => $this->chatbot->generateTitle($message)]);
        }

        try {
            $assistantContent = $this->chatbot->reply($conversation, $message, $user);
        } catch (Throwable $exception) {
            report($exception);

            $errorMessage = $exception instanceof \RuntimeException && $exception->getMessage() !== ''
                ? $exception->getMessage()
                : 'Sorry, I could not generate a response right now. Please check your connection and try again.';

            return response()->json([
                'error' => $errorMessage,
            ], 503);
        }

        $assistantMessage = ChatMessage::query()->create([
            'chat_conversation_id' => $conversation->id,
            'role' => ChatMessage::ROLE_ASSISTANT,
            'content' => $assistantContent,
        ]);

        $conversation->touch();

        return response()->json([
            'conversation_id' => $conversation->id,
            'conversation_title' => $conversation->title,
            'user_message' => [
                'id' => $userChatMessage->id,
                'role' => $userChatMessage->role,
                'content' => $userChatMessage->content,
                'created_at' => $userChatMessage->created_at->toIso8601String(),
            ],
            'assistant_message' => [
                'id' => $assistantMessage->id,
                'role' => $assistantMessage->role,
                'content' => $assistantMessage->content,
                'created_at' => $assistantMessage->created_at->toIso8601String(),
            ],
        ]);
    }

    public function createConversation(Request $request): JsonResponse
    {
        $conversation = ChatConversation::query()->create([
            'user_id' => $request->user()->id,
            'title' => 'New conversation',
        ]);

        return response()->json([
            'conversation_id' => $conversation->id,
            'title' => $conversation->title,
        ]);
    }
}
