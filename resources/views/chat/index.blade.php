<x-layouts.app title="AI Assistant" header="AI Assistant">
    <div
        id="chat-app"
        class="chat-shell"
        data-conversation-id="{{ $activeConversation->id }}"
        data-message-url="{{ route('chat.messages.store') }}"
        data-conversation-url="{{ route('chat.conversations.store') }}"
        data-assistant-index-url="{{ route('chat.index') }}"
    >
        <div class="chat-layout">
            {{-- Conversation history sidebar --}}
            <aside id="chat-history-panel" class="chat-history glass-panel">
                <div class="chat-history-header">
                    <h2 class="text-sm font-semibold text-gray-900 dark:text-white">Conversations</h2>
                    <button type="button" id="chat-new-conversation" class="btn-primary !px-3 !py-1.5 text-xs">
                        New chat
                    </button>
                </div>
                <ul id="chat-conversation-list" class="chat-conversation-list">
                    @foreach ($conversations as $conversation)
                        <li>
                            <a
                                href="{{ route('chat.index', ['conversation' => $conversation->id]) }}"
                                class="chat-conversation-item {{ $conversation->id === $activeConversation->id ? 'is-active' : '' }}"
                                data-conversation-id="{{ $conversation->id }}"
                            >
                                <span class="truncate">{{ $conversation->title }}</span>
                                <span class="chat-conversation-date">{{ $conversation->updated_at->diffForHumans() }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </aside>

            {{-- Main chat panel --}}
            <section class="chat-main glass-panel">
                <div class="chat-main-header">
                    <button type="button" id="chat-history-toggle" class="btn-ghost !p-2 lg:hidden" aria-label="Toggle conversation history">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div class="min-w-0 flex-1">
                        <h2 id="chat-active-title" class="truncate text-base font-semibold text-gray-900 dark:text-white">{{ $activeConversation->title }}</h2>
                        <p class="text-xs text-gray-500">Powered by Google Gemini — ask about students, attendance, and system help</p>
                    </div>
                    <div class="hidden sm:flex items-center gap-2 rounded-xl bg-brand-primary/10 px-3 py-1.5 text-xs font-medium text-brand-primary">
                        <span class="h-2 w-2 rounded-full bg-brand-primary animate-pulse"></span>
                        {{ filled(config('services.gemini.key')) ? 'Gemini' : 'Local mode' }}
                    </div>
                </div>

                <div id="chat-messages" class="chat-messages" aria-live="polite">
                    @forelse ($activeConversation->messages as $message)
                        <div class="chat-message chat-message--{{ $message->role }}" data-message-id="{{ $message->id }}">
                            <div class="chat-message-avatar">
                                @if ($message->role === 'user')
                                    <img src="{{ auth()->user()->avatarUrl() }}" alt="" class="h-8 w-8 rounded-full object-cover">
                                @else
                                    <div class="chat-bot-avatar">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    </div>
                                @endif
                            </div>
                            <div class="chat-message-body">
                                <div class="chat-bubble chat-bubble--{{ $message->role }}">
                                    <div class="chat-bubble-content">{!! nl2br(e($message->content)) !!}</div>
                                </div>
                                <time class="chat-message-time">{{ $message->created_at->format('g:i A') }}</time>
                            </div>
                        </div>
                    @empty
                        <div id="chat-welcome" class="chat-welcome">
                            <div class="chat-bot-avatar mx-auto mb-4 !h-12 !w-12">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Hello, {{ auth()->user()->name }}!</h3>
                            <p class="mt-2 max-w-md text-sm text-gray-500">I'm your AI Assistant. I can help with student lookups, attendance stats, registration guidance, and navigating the system.</p>
                            <div class="mt-6 grid gap-2 sm:grid-cols-2">
                                <button type="button" class="chat-suggestion" data-suggestion="How many students are registered?">How many students are registered?</button>
                                <button type="button" class="chat-suggestion" data-suggestion="What is today's attendance?">What is today's attendance?</button>
                                <button type="button" class="chat-suggestion" data-suggestion="Show recent student registrations">Show recent student registrations</button>
                                <button type="button" class="chat-suggestion" data-suggestion="How do I take attendance?">How do I take attendance?</button>
                            </div>
                        </div>
                    @endforelse
                </div>

                <div id="chat-error" class="chat-error hidden" role="alert"></div>

                <form id="chat-form" class="chat-composer">
                    <label for="chat-input" class="sr-only">Message</label>
                    <textarea
                        id="chat-input"
                        class="glass-input chat-input resize-none"
                        rows="1"
                        placeholder="Type your message..."
                        maxlength="2000"
                        required
                    ></textarea>
                    <button type="submit" id="chat-send" class="btn-primary chat-send" aria-label="Send message">
                        <span class="chat-send-label">Send</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    </button>
                </form>
            </section>
        </div>

        <div id="chat-history-overlay" class="chat-history-overlay hidden lg:hidden"></div>
    </div>
</x-layouts.app>
