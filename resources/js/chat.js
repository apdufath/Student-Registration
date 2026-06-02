import { showToast } from './toast';

export function initChat() {
    const app = document.getElementById('chat-app');
    if (!app) {
        return;
    }

    const messagesEl = document.getElementById('chat-messages');
    const form = document.getElementById('chat-form');
    const input = document.getElementById('chat-input');
    const sendBtn = document.getElementById('chat-send');
    const errorEl = document.getElementById('chat-error');
    const titleEl = document.getElementById('chat-active-title');
    const historyPanel = document.getElementById('chat-history-panel');
    const historyOverlay = document.getElementById('chat-history-overlay');
    const historyToggle = document.getElementById('chat-history-toggle');
    const newConversationBtn = document.getElementById('chat-new-conversation');
    const conversationList = document.getElementById('chat-conversation-list');

    let conversationId = app.dataset.conversationId;
    let isSending = false;

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    const openHistory = () => {
        historyPanel?.classList.add('is-open');
        historyOverlay?.classList.remove('hidden');
    };

    const closeHistory = () => {
        historyPanel?.classList.remove('is-open');
        historyOverlay?.classList.add('hidden');
    };

    historyToggle?.addEventListener('click', openHistory);
    historyOverlay?.addEventListener('click', closeHistory);

    input?.addEventListener('input', () => {
        input.style.height = 'auto';
        input.style.height = `${Math.min(input.scrollHeight, 120)}px`;
    });

    input?.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            form?.requestSubmit();
        }
    });

    document.querySelectorAll('.chat-suggestion').forEach((button) => {
        button.addEventListener('click', () => {
            const text = button.dataset.suggestion;
            if (text && input) {
                input.value = text;
                form?.requestSubmit();
            }
        });
    });

    newConversationBtn?.addEventListener('click', async () => {
        if (isSending) {
            return;
        }

        try {
            const response = await fetch(app.dataset.conversationUrl, {
                method: 'POST',
                headers: jsonHeaders(),
            });

            if (!response.ok) {
                throw new Error('Could not start a new conversation.');
            }

            const data = await response.json();
            window.location.href = `${app.dataset.assistantIndexUrl}?conversation=${data.conversation_id}`;
        } catch (error) {
            showChatError(error.message || 'Failed to create a new conversation.');
            showToast('error', 'Could not start a new conversation.');
        }
    });

    form?.addEventListener('submit', async (event) => {
        event.preventDefault();

        const message = input?.value.trim();
        if (!message || isSending) {
            return;
        }

        hideChatError();
        setSending(true);

        const welcome = document.getElementById('chat-welcome');
        welcome?.remove();

        appendMessage('user', message, new Date().toISOString());
        input.value = '';
        input.style.height = 'auto';

        const typingEl = appendTypingIndicator();

        try {
            const response = await fetch(app.dataset.messageUrl, {
                method: 'POST',
                headers: jsonHeaders(),
                body: JSON.stringify({
                    message,
                    conversation_id: conversationId ? Number(conversationId) : null,
                }),
            });

            typingEl.remove();

            const data = await response.json().catch(() => ({}));

            if (response.status === 422) {
                const validationMessage = data.errors?.message?.[0] || 'Please enter a valid message.';
                throw new Error(validationMessage);
            }

            if (!response.ok) {
                throw new Error(data.error || data.message || 'The assistant could not respond. Please try again.');
            }

            conversationId = String(data.conversation_id);
            app.dataset.conversationId = conversationId;

            if (titleEl && data.conversation_title) {
                titleEl.textContent = data.conversation_title;
            }

            appendMessage('assistant', data.assistant_message.content, data.assistant_message.created_at);
            updateConversationList(conversationId, data.conversation_title);
        } catch (error) {
            typingEl.remove();

            if (error.name === 'TypeError') {
                showChatError('Network error. Please check your connection and try again.');
                showToast('error', 'Network error. Please try again.');
            } else {
                showChatError(error.message);
                showToast('error', error.message);
            }
        } finally {
            setSending(false);
            input?.focus();
        }
    });

    function jsonHeaders() {
        return {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        };
    }

    function setSending(sending) {
        isSending = sending;
        if (sendBtn) {
            sendBtn.disabled = sending;
            sendBtn.innerHTML = sending
                ? '<span class="loading-spinner"></span>'
                : `<span class="chat-send-label">Send</span>
                   <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>`;
        }
        if (input) {
            input.disabled = sending;
        }
    }

    function appendMessage(role, content, createdAt) {
        const wrapper = document.createElement('div');
        wrapper.className = `chat-message chat-message--${role}`;

        const time = formatTime(createdAt);
        const avatarHtml =
            role === 'user'
                ? `<img src="${escapeAttr(document.body.dataset.userAvatar || '')}" alt="" class="h-8 w-8 rounded-full object-cover">`
                : `<div class="chat-bot-avatar"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg></div>`;

        wrapper.innerHTML = `
            <div class="chat-message-avatar">${avatarHtml}</div>
            <div class="chat-message-body">
                <div class="chat-bubble chat-bubble--${role}">
                    <div class="chat-bubble-content">${formatContent(content)}</div>
                </div>
                <time class="chat-message-time">${escapeHtml(time)}</time>
            </div>
        `;

        messagesEl?.appendChild(wrapper);
        scrollToBottom();
    }

    function appendTypingIndicator() {
        const wrapper = document.createElement('div');
        wrapper.className = 'chat-message chat-message--assistant chat-message--typing';
        wrapper.innerHTML = `
            <div class="chat-message-avatar">
                <div class="chat-bot-avatar">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
            </div>
            <div class="chat-message-body">
                <div class="chat-bubble chat-bubble--assistant">
                    <div class="chat-typing">
                        <span></span><span></span><span></span>
                    </div>
                </div>
            </div>
        `;
        messagesEl?.appendChild(wrapper);
        scrollToBottom();
        return wrapper;
    }

    function updateConversationList(id, title) {
        if (!conversationList) {
            return;
        }

        const existing = conversationList.querySelector(`[data-conversation-id="${id}"]`);
        if (existing) {
            existing.querySelector('span')?.replaceChildren(document.createTextNode(title));
            existing.classList.add('is-active');
            conversationList.prepend(existing.closest('li') || existing);
            return;
        }

        const li = document.createElement('li');
        li.innerHTML = `
            <a href="${escapeAttr(app.dataset.assistantIndexUrl)}?conversation=${escapeAttr(id)}"
               class="chat-conversation-item is-active"
               data-conversation-id="${escapeAttr(id)}">
                <span class="truncate">${escapeHtml(title)}</span>
                <span class="chat-conversation-date">Just now</span>
            </a>
        `;
        conversationList.prepend(li);

        conversationList.querySelectorAll('.chat-conversation-item').forEach((item) => {
            if (item.dataset.conversationId !== id) {
                item.classList.remove('is-active');
            }
        });
    }

    function scrollToBottom() {
        if (messagesEl) {
            messagesEl.scrollTop = messagesEl.scrollHeight;
        }
    }

    function showChatError(message) {
        if (!errorEl) {
            return;
        }
        errorEl.textContent = message;
        errorEl.classList.remove('hidden');
    }

    function hideChatError() {
        errorEl?.classList.add('hidden');
        if (errorEl) {
            errorEl.textContent = '';
        }
    }

    function formatTime(iso) {
        try {
            return new Date(iso).toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' });
        } catch {
            return '';
        }
    }

    function formatContent(text) {
        const escaped = escapeHtml(text);
        return escaped
            .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
            .replace(/\*(.+?)\*/g, '<em>$1</em>')
            .replace(/\n/g, '<br>');
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function escapeAttr(text) {
        return escapeHtml(text).replace(/"/g, '&quot;');
    }

    scrollToBottom();
    input?.focus();
}
