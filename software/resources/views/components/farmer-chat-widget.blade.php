{{-- FEEDSENSE FLOATING FARMER MESSENGER --}}

<script>
    window.feedsenseMessenger = function (config) {
        return {
            config: config,

            isOpen: false,
            view: 'list',

            loading: false,
            sending: false,

            conversations: [],
            messages: [],

            activeConversationId: null,
            activeConversation: null,

            draft: '',
            error: '',
            unreadCount: Number(config.unreadCount || 0),

            timer: null,

            init() {
                this.loadConversations();

                this.timer = window.setInterval(() => {
                    this.refresh();
                }, 10000);
            },

            async request(url, options = {}) {
                const response = await fetch(url, {
                    credentials: 'same-origin',

                    ...options,

                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        ...(options.headers || {})
                    }
                });

                let data = {};

                try {
                    data = await response.json();
                } catch (error) {
                    throw new Error('Unable to read the server response.');
                }

                if (!response.ok) {
                    if (response.status === 422 && data.errors) {
                        const firstError = Object.values(data.errors)[0];
                        throw new Error(
                            Array.isArray(firstError)
                                ? firstError[0]
                                : 'Please check your message.'
                        );
                    }

                    throw new Error(
                        data.message || 'Something went wrong. Please try again.'
                    );
                }

                return data;
            },

            async togglePanel() {
                this.isOpen = !this.isOpen;
                this.error = '';

                if (this.isOpen) {
                    if (this.activeConversationId && this.view === 'thread') {
                        await this.loadThread(true);
                    } else {
                        this.view = 'list';
                        await this.loadConversations();
                    }
                }
            },

            closePanel() {
                this.isOpen = false;
                this.error = '';
            },

            async loadConversations(silent = false) {
                if (!silent) {
                    this.loading = true;
                }

                try {
                    const data = await this.request(this.config.listUrl);

                    this.conversations = data.conversations || [];
                    this.unreadCount = Number(data.unread_count || 0);
                } catch (error) {
                    if (this.isOpen) {
                        this.error = error.message;
                    }
                } finally {
                    if (!silent) {
                        this.loading = false;
                    }
                }
            },

            async openFarmer(farmerId) {
                this.isOpen = true;
                this.view = 'thread';
                this.activeConversationId = null;
                this.activeConversation = null;
                this.messages = [];
                this.draft = '';
                this.error = '';
                this.loading = true;

                try {
                    const url = this.config.startUrlTemplate.replace(
                        '__FARMER__',
                        encodeURIComponent(farmerId)
                    );

                    const data = await this.request(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': this.config.csrf
                        }
                    });

                    await this.openConversation(data.conversation_id);
                } catch (error) {
                    this.error = error.message;
                    this.view = 'list';
                } finally {
                    this.loading = false;
                }
            },

            async openConversation(conversationId) {
                this.activeConversationId = conversationId;
                this.activeConversation = null;
                this.messages = [];
                this.draft = '';
                this.error = '';
                this.view = 'thread';

                await this.loadThread();
            },

            async loadThread(silent = false) {
                if (!this.activeConversationId) {
                    return;
                }

                if (!silent) {
                    this.loading = true;
                }

                try {
                    const url = this.config.showUrlTemplate.replace(
                        '__CONVERSATION__',
                        encodeURIComponent(this.activeConversationId)
                    );

                    const data = await this.request(url);

                    if (this.activeConversationId !== data.conversation.id) {
                        return;
                    }

                    this.activeConversation = data.conversation;
                    this.messages = data.messages || [];
                    this.unreadCount = Number(data.unread_count || 0);

                    this.scrollToBottom();

                } catch (error) {
                    if (!silent) {
                        this.error = error.message;
                    }
                } finally {
                    if (!silent) {
                        this.loading = false;
                    }
                }
            },

            async backToList() {
                this.view = 'list';
                this.activeConversationId = null;
                this.activeConversation = null;
                this.messages = [];
                this.error = '';

                await this.loadConversations();
            },

            async sendMessage() {
                const body = this.draft.trim();

                if (!body || !this.activeConversationId || this.sending) {
                    return;
                }

                this.sending = true;
                this.error = '';

                try {
                    const url = this.config.sendUrlTemplate.replace(
                        '__CONVERSATION__',
                        encodeURIComponent(this.activeConversationId)
                    );

                    const data = await this.request(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': this.config.csrf
                        },
                        body: JSON.stringify({ body })
                    });

                    this.messages.push(data.message);
                    this.draft = '';

                    this.scrollToBottom();
                    await this.loadConversations(true);

                } catch (error) {
                    this.error = error.message;
                } finally {
                    this.sending = false;
                }
            },

            async refresh() {
                await this.loadConversations(true);

                if (
                    this.isOpen &&
                    this.view === 'thread' &&
                    this.activeConversationId
                ) {
                    await this.loadThread(true);
                }
            },

            scrollToBottom() {
                this.$nextTick(() => {
                    const element = this.$refs.messageScroll;

                    if (element) {
                        element.scrollTop = element.scrollHeight;
                    }
                });
            },

            formatCount(value) {
                return value > 99 ? '99+' : value;
            }
        };
    };
</script>


<style>
    .fs-messenger-launcher {
        position: fixed;
        right: 25px;
        bottom: 25px;
        z-index: 120;
        display: flex;
        width: 58px;
        height: 58px;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 50%;
        background: linear-gradient(145deg, #2585C7, #142D4A);
        color: #fff;
        box-shadow: 0 7px 22px rgba(20,45,74,.28);
        cursor: pointer;
        transition: transform .18s ease, box-shadow .18s ease;
    }

    .fs-messenger-launcher:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 26px rgba(20,45,74,.32);
    }

    .fs-messenger-launcher svg {
        width: 26px;
        height: 26px;
    }

    .fs-messenger-launcher-badge {
        position: absolute;
        top: -3px;
        right: -3px;
        display: flex;
        min-width: 20px;
        height: 20px;
        align-items: center;
        justify-content: center;
        padding: 0 5px;
        border: 2px solid #fff;
        border-radius: 999px;
        background: #E05252;
        color: #fff;
        font-size: 9px;
        font-weight: 800;
    }

    .fs-messenger-window {
        position: fixed;
        right: 25px;
        bottom: 96px;
        z-index: 120;
        display: flex;
        width: 365px;
        height: min(540px, calc(100dvh - 125px));
        min-height: 350px;
        flex-direction: column;
        overflow: hidden;
        border: 1px solid #DDE7F0;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 16px 50px rgba(20,45,74,.22);
    }

    .fs-messenger-header {
        display: flex;
        min-height: 64px;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 12px 15px;
        background: #142D4A;
        color: #fff;
    }

    .fs-messenger-header-left {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 10px;
    }

    .fs-messenger-heading {
        min-width: 0;
    }

    .fs-messenger-heading h3 {
        overflow: hidden;
        color: #fff;
        font-size: 13px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .fs-messenger-heading p {
        margin-top: 3px;
        color: #BBD2E5;
        font-size: 10px;
    }

    .fs-messenger-header-actions {
        display: flex;
        flex-shrink: 0;
        align-items: center;
        gap: 5px;
    }

    .fs-messenger-header-button {
        display: inline-flex;
        width: 31px;
        height: 31px;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 8px;
        background: transparent;
        color: #E7F2FA;
        cursor: pointer;
        transition: background .15s ease;
    }

    .fs-messenger-header-button:hover {
        background: rgba(255,255,255,.13);
    }

    .fs-messenger-header-button svg {
        width: 17px;
        height: 17px;
    }

    .fs-messenger-avatar {
        display: flex;
        width: 39px;
        height: 39px;
        flex: 0 0 39px;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 2px solid rgba(255,255,255,.4);
        border-radius: 50%;
        background: #DCEFFA;
        color: #142D4A;
        font-size: 12px;
        font-weight: 800;
    }

    .fs-messenger-avatar img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .fs-messenger-list {
        min-height: 0;
        flex: 1;
        overflow-y: auto;
        background: #fff;
    }

    .fs-messenger-list-heading {
        padding: 14px 16px 10px;
        border-bottom: 1px solid #EDF2F7;
        color: #718399;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .10em;
        text-transform: uppercase;
    }

    .fs-messenger-conversation {
        display: flex;
        width: 100%;
        align-items: center;
        gap: 11px;
        padding: 12px 15px;
        border: 0;
        border-bottom: 1px solid #F0F3F7;
        background: #fff;
        text-align: left;
        cursor: pointer;
        transition: background .15s ease;
    }

    .fs-messenger-conversation:hover {
        background: #F5F9FD;
    }

    .fs-messenger-conversation-content {
        min-width: 0;
        flex: 1;
    }

    .fs-messenger-conversation-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .fs-messenger-conversation-name {
        overflow: hidden;
        color: #142D4A;
        font-size: 11px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .fs-messenger-time {
        flex-shrink: 0;
        color: #9AA8B6;
        font-size: 9px;
    }

    .fs-messenger-preview {
        overflow: hidden;
        margin-top: 5px;
        color: #718399;
        font-size: 10px;
        line-height: 1.5;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .fs-messenger-unread {
        display: flex;
        min-width: 19px;
        height: 19px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        padding: 0 5px;
        border-radius: 999px;
        background: #2585C7;
        color: #fff;
        font-size: 9px;
        font-weight: 800;
    }

    .fs-messenger-empty {
        display: flex;
        min-height: 240px;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 24px;
        text-align: center;
    }

    .fs-messenger-empty-icon {
        display: flex;
        width: 45px;
        height: 45px;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #EAF4FC;
        color: #2585C7;
    }

    .fs-messenger-empty h4 {
        margin-top: 13px;
        color: #142D4A;
        font-size: 12px;
        font-weight: 800;
    }

    .fs-messenger-empty p {
        max-width: 240px;
        margin-top: 6px;
        color: #718399;
        font-size: 10px;
        line-height: 1.7;
    }

    .fs-messenger-view-all {
        display: block;
        padding: 12px;
        border-top: 1px solid #EDF2F7;
        color: #2585C7;
        font-size: 10px;
        font-weight: 800;
        text-align: center;
        text-decoration: none;
    }

    .fs-messenger-view-all:hover {
        background: #F5F9FD;
    }

    .fs-messenger-chat {
        display: flex;
        min-height: 0;
        flex: 1;
        flex-direction: column;
        background: #F7FAFD;
    }

    .fs-messenger-message-list {
        display: flex;
        min-height: 0;
        flex: 1;
        flex-direction: column;
        gap: 11px;
        overflow-y: auto;
        padding: 15px 12px;
    }

    .fs-messenger-message-row {
        display: flex;
        width: 100%;
    }

    .fs-messenger-message-row.mine {
        justify-content: flex-end;
    }

    .fs-messenger-message-row.theirs {
        justify-content: flex-start;
    }

    .fs-messenger-message {
        max-width: 83%;
        padding: 9px 12px;
        border-radius: 14px;
        font-size: 11px;
        line-height: 1.65;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .fs-messenger-message.mine {
        border-bottom-right-radius: 4px;
        background: #2585C7;
        color: #fff;
    }

    .fs-messenger-message.theirs {
        border: 1px solid #E3EBF3;
        border-bottom-left-radius: 4px;
        background: #fff;
        color: #26384A;
    }

    .fs-messenger-message-time {
        margin-top: 4px;
        color: #9AA8B6;
        font-size: 8px;
    }

    .fs-messenger-message-row.mine .fs-messenger-message-time {
        text-align: right;
    }

    .fs-messenger-compose {
        padding: 11px;
        border-top: 1px solid #E8EEF4;
        background: #fff;
    }

    .fs-messenger-compose-inner {
        display: flex;
        align-items: flex-end;
        gap: 8px;
    }

    .fs-messenger-compose textarea {
        display: block;
        min-width: 0;
        min-height: 40px;
        max-height: 95px;
        flex: 1;
        resize: vertical;
        padding: 10px 12px;
        border: 1px solid #E3EBF3;
        border-radius: 12px;
        outline: none;
        background: #F8FAFC;
        color: #142D4A;
        font-size: 11px;
        line-height: 1.5;
    }

    .fs-messenger-compose textarea:focus {
        border-color: #2585C7;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(37,133,199,.09);
    }

    .fs-messenger-send {
        display: flex;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 11px;
        background: #2585C7;
        color: #fff;
        cursor: pointer;
        transition: background .15s ease;
    }

    .fs-messenger-send:hover {
        background: #1D6FA8;
    }

    .fs-messenger-send:disabled {
        opacity: .5;
        cursor: not-allowed;
    }

    .fs-messenger-send svg {
        width: 17px;
        height: 17px;
    }

    .fs-messenger-error {
        margin: 9px 11px 0;
        padding: 8px 10px;
        border: 1px solid #F2D2D5;
        border-radius: 8px;
        background: #FFF4F4;
        color: #B93845;
        font-size: 10px;
        line-height: 1.5;
    }

    .fs-messenger-loading {
        padding: 25px 15px;
        color: #718399;
        font-size: 10px;
        text-align: center;
    }

    @media (max-width: 767px) {
        .fs-messenger-launcher {
            right: 16px;
            bottom: 17px;
            width: 55px;
            height: 55px;
        }

        .fs-messenger-window {
            right: 12px;
            bottom: 84px;
            width: calc(100vw - 24px);
            height: min(570px, calc(100dvh - 105px));
            min-height: 330px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .fs-messenger-launcher,
        .fs-messenger-conversation,
        .fs-messenger-send {
            transition: none;
        }
    }
</style>


<div
    class="fs-messenger-root"
    x-data="feedsenseMessenger({
        listUrl: @js(route('messages.widget.index')),
        startUrlTemplate: @js(route('farmers.message', ['farmer' => '__FARMER__'])),
        showUrlTemplate: @js(route('messages.widget.show', ['conversation' => '__CONVERSATION__'])),
        sendUrlTemplate: @js(route('messages.store', ['conversation' => '__CONVERSATION__'])),
        csrf: @js(csrf_token()),
        unreadCount: {{ (int) ($unreadMessages ?? 0) }}
    })"
    x-init="init()"
    @feedsense:open-chat.window="openFarmer($event.detail.farmerId)"
    @keydown.escape.window="closePanel()"
>

    {{-- FLOATING MESSENGER BUTTON --}}
    <button
        type="button"
        class="fs-messenger-launcher"
        @click="togglePanel()"
        aria-label="Open FeedSense messages"
        :aria-expanded="isOpen.toString()"
    >
        <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >
            <path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5 8.5 8.5 0 0 1-4-.99L3 21l1.99-5.5A8.5 8.5 0 1 1 21 11.5Z"/>
            <path d="M8 12h.01M12 12h.01M16 12h.01"/>
        </svg>

        <span
            x-show="unreadCount > 0"
            x-cloak
            class="fs-messenger-launcher-badge"
            x-text="formatCount(unreadCount)"
        ></span>
    </button>


    {{-- FLOATING MESSENGER WINDOW --}}
    <section
        x-show="isOpen"
        x-cloak
        x-transition.origin.bottom.right
        class="fs-messenger-window"
        aria-label="FeedSense Messenger"
    >

        {{-- PANEL HEADER --}}
        <header class="fs-messenger-header">

            <div class="fs-messenger-header-left">

                <button
                    x-show="view === 'thread'"
                    type="button"
                    class="fs-messenger-header-button"
                    @click="backToList()"
                    aria-label="Back to conversations"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <path d="m15 18-6-6 6-6M9 12h12"/>
                    </svg>
                </button>

                <template x-if="view === 'thread' && activeConversation">
                    <div class="fs-messenger-avatar">
                        <template x-if="activeConversation.avatar_url">
                            <img :src="activeConversation.avatar_url" alt="">
                        </template>
                        <template x-if="!activeConversation.avatar_url">
                            <span x-text="activeConversation.initial"></span>
                        </template>
                    </div>
                </template>

                <template x-if="view === 'list'">
                    <div class="fs-messenger-avatar">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5 8.5 8.5 0 0 1-4-.99L3 21l1.99-5.5A8.5 8.5 0 1 1 21 11.5Z"/>
                        </svg>
                    </div>
                </template>

                <div class="fs-messenger-heading">
                    <h3 x-text="view === 'thread' && activeConversation ? activeConversation.name : 'Messages'"></h3>
                    <p x-text="view === 'thread' && activeConversation ? activeConversation.farm_name : 'Your farmer conversations'"></p>
                </div>
            </div>

            <div class="fs-messenger-header-actions">

                <a
                    x-show="view === 'thread' && activeConversation && activeConversation.profile_url"
                    :href="activeConversation ? activeConversation.profile_url : '#'"
                    class="fs-messenger-header-button"
                    title="View farmer profile"
                    aria-label="View farmer profile"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21a8 8 0 0 1 16 0"/>
                    </svg>
                </a>

                <a
                    href="{{ route('messages.index') }}"
                    class="fs-messenger-header-button"
                    title="Open full inbox"
                    aria-label="Open full inbox"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 5h16v14H4z"/>
                        <path d="m4 7 8 6 8-6"/>
                    </svg>
                </a>

                <button
                    type="button"
                    class="fs-messenger-header-button"
                    @click="closePanel()"
                    aria-label="Close Messenger"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <path d="m18 6-12 12M6 6l12 12"/>
                    </svg>
                </button>

            </div>
        </header>


        {{-- ERROR --}}
        <div
            x-show="error"
            x-cloak
            class="fs-messenger-error"
            role="alert"
            x-text="error"
        ></div>


        {{-- CONVERSATION LIST --}}
        <div
            x-show="view === 'list'"
            class="fs-messenger-list"
        >

            <div class="fs-messenger-list-heading">
                Recent conversations
            </div>

            <div x-show="loading" class="fs-messenger-loading">
                Loading conversations...
            </div>

            <template x-for="conversation in conversations" :key="conversation.id">
                <button
                    type="button"
                    class="fs-messenger-conversation"
                    @click="openConversation(conversation.id)"
                >
                    <div class="fs-messenger-avatar" style="border:0;background:#EAF4FC;">
                        <template x-if="conversation.avatar_url">
                            <img :src="conversation.avatar_url" alt="">
                        </template>
                        <template x-if="!conversation.avatar_url">
                            <span x-text="conversation.initial"></span>
                        </template>
                    </div>

                    <div class="fs-messenger-conversation-content">
                        <div class="fs-messenger-conversation-top">
                            <span class="fs-messenger-conversation-name" x-text="conversation.name"></span>
                            <span class="fs-messenger-time" x-text="conversation.last_message_at || ''"></span>
                        </div>

                        <p class="fs-messenger-preview">
                            <span x-show="conversation.last_message_by_me">You: </span>
                            <span x-text="conversation.last_message || 'Start a conversation'"></span>
                        </p>
                    </div>

                    <span
                        x-show="conversation.unread_count > 0"
                        class="fs-messenger-unread"
                        x-text="formatCount(conversation.unread_count)"
                    ></span>
                </button>
            </template>

            <div
                x-show="!loading && conversations.length === 0"
                class="fs-messenger-empty"
            >
                <div class="fs-messenger-empty-icon">
                    <svg viewBox="0 0 24 24" width="23" height="23" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5 8.5 8.5 0 0 1-4-.99L3 21l1.99-5.5A8.5 8.5 0 1 1 21 11.5Z"/>
                    </svg>
                </div>

                <h4>No conversations yet</h4>

                <p>
                    Visit a farmer's public profile and select Message Farmer to start chatting.
                </p>
            </div>

        </div>


        {{-- ACTIVE CHAT --}}
        <div
            x-show="view === 'thread'"
            x-cloak
            class="fs-messenger-chat"
        >

            <div
                x-ref="messageScroll"
                class="fs-messenger-message-list"
            >

                <div x-show="loading" class="fs-messenger-loading">
                    Loading messages...
                </div>

                <template x-for="message in messages" :key="message.id">
                    <div
                        class="fs-messenger-message-row"
                        :class="message.is_mine ? 'mine' : 'theirs'"
                    >
                        <div>
                            <div
                                class="fs-messenger-message"
                                :class="message.is_mine ? 'mine' : 'theirs'"
                                x-text="message.body"
                            ></div>

                            <p
                                class="fs-messenger-message-time"
                                x-text="message.created_at_label"
                            ></p>
                        </div>
                    </div>
                </template>

                <div
                    x-show="!loading && messages.length === 0"
                    class="fs-messenger-empty"
                >
                    <h4>Start the conversation</h4>
                    <p>Send a question or share your aquaculture experience.</p>
                </div>

            </div>


            {{-- COMPOSER --}}
            <form
                class="fs-messenger-compose"
                @submit.prevent="sendMessage()"
            >
                <div class="fs-messenger-compose-inner">

                    <textarea
                        x-model="draft"
                        rows="1"
                        maxlength="5000"
                        placeholder="Write a message..."
                        aria-label="Write a message"
                        required
                    ></textarea>

                    <button
                        type="submit"
                        class="fs-messenger-send"
                        :disabled="sending || !draft.trim() || !activeConversationId"
                        aria-label="Send message"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m22 2-7 20-4-9-9-4Z"/>
                            <path d="M22 2 11 13"/>
                        </svg>
                    </button>

                </div>
            </form>

        </div>

    </section>

</div>