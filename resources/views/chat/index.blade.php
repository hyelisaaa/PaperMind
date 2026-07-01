@extends('layouts.papermind')
@include('partials.navbar')
@include('partials.sidebar')

@section('content')

    <style>
        .container {
            max-width: 900px; margin: 40px auto; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { font-size: 56px; font-weight: 700; color: #111; margin-bottom: 10px; }
        .header p { max-width: 700px; margin: auto; color: #777; font-size: 13px; line-height: 1.8; }

        .chat-card {
            background: #fff;
            border: 1px solid #dfe7ea;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
            display: flex;
            flex-direction: column;
            min-height: 520px;
        }

        /* MESSAGES */
        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 28px 28px 10px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            min-height: 300px;
            max-height: 380px;
        }
        .bot-message {
            background: #f2f4f5;
            padding: 12px 16px;
            border-radius: 12px 12px 12px 4px;
            max-width: 75%;
            font-size: 13px;
            line-height: 1.7;
            color: #333;
            align-self: flex-start;
        }
        .user-message {
            background: #d9eef2;
            padding: 12px 16px;
            border-radius: 12px 12px 4px 12px;
            max-width: 75%;
            font-size: 13px;
            line-height: 1.7;
            color: #333;
            align-self: flex-end;
        }
        .typing-indicator {
            display: flex; align-items: center; gap: 5px;
            padding: 12px 16px; background: #f2f4f5;
            border-radius: 12px 12px 12px 4px;
            max-width: 70px; align-self: flex-start;
        }
        .typing-dot {
            width: 7px; height: 7px; border-radius: 50%;
            background: #9fc7cf; animation: bounce 1.2s infinite;
        }
        .typing-dot:nth-child(2) { animation-delay: 0.2s; }
        .typing-dot:nth-child(3) { animation-delay: 0.4s; }
        @keyframes bounce { 0%,60%,100%{transform:translateY(0)} 30%{transform:translateY(-6px)} }

        /* QUICK ACTIONS */
        .quick-actions {
            display: flex; gap: 8px; padding: 12px 28px;
            flex-wrap: wrap; border-top: 1px solid #f0f0f0;
        }
        .quick-btn {
            border: 1px solid #ddd; background: #fff;
            padding: 6px 14px; border-radius: 20px;
            cursor: pointer; font-size: 12px; color: #555;
            display: flex; align-items: center; gap: 6px;
            transition: border-color 0.2s;
        }
        .quick-btn:hover { border-color: #9fc7cf; color: #9fc7cf; }
        .quick-btn svg { flex-shrink: 0; }

        /* INPUT AREA */
        .chat-input-area {
            padding: 14px 28px 20px;
            border-top: 1px solid #f0f0f0;
        }
        .input-wrap {
            display: flex; align-items: center; gap: 10px;
            border: 1px solid #ddd; border-radius: 12px;
            padding: 10px 14px; background: #fafafa;
            transition: border-color 0.2s;
        }
        .input-wrap:focus-within { border-color: #9fc7cf; background: #fff; }
        .chat-textarea {
            flex: 1; border: none; background: transparent;
            resize: none; outline: none; font-size: 13px;
            color: #444; line-height: 1.6; max-height: 120px;
            font-family: inherit;
        }
        .chat-textarea::placeholder { color: #bdbdbd; }
        .send-btn {
            width: 34px; height: 34px; border: none; border-radius: 50%;
            background: #9fc7cf; color: #fff; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; transition: background 0.2s;
        }
        .send-btn:hover { background: #89bcc4; }
        .send-btn:disabled { background: #ccc; cursor: not-allowed; }

        /* BOTTOM BAR */
        .chat-bottom {
            display: flex; align-items: center; gap: 10px;
            padding: 0 28px 16px;
        }
        .upload-btn {
            height: 32px; padding: 0 14px; border: 1px solid #ddd;
            border-radius: 20px; background: #fff; font-size: 12px;
            cursor: pointer; display: flex; align-items: center; gap: 6px; color: #555;
        }
        .upload-btn:hover { border-color: #9fc7cf; }
        .char-count { margin-left: auto; font-size: 11px; color: #bbb; }
    </style>

    <div class="container">
        <div class="header">
            <h1>AI Chat</h1>
            <p>Chat with AI, ask questions, summarize documents, and get instant assistance.</p>
        </div>

        <div class="chat-card">

            {{-- MESSAGES --}}
            <div id="chatMessages" class="chat-messages">
                <div class="bot-message">
                    Hi! I'm PaperMind AI Assistant. I can help you write, edit, brainstorm,
                    search the web, or generate images. Try one of the options below, or just
                    type what you need.
                </div>
            </div>

            {{-- QUICK ACTIONS --}}
            <div class="quick-actions">
                <button class="quick-btn" onclick="setPrompt('Improve my writing')">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                    Improve my writing
                </button>
                <button class="quick-btn" onclick="setPrompt('Summarize this text: ')">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                    Summarize
                </button>
                <button class="quick-btn" onclick="setPrompt('Improve this: ')">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
                    Improve
                </button>
                <button class="quick-btn" onclick="setPrompt('Search the web for: ')">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    Web Search
                </button>
            </div>

            {{-- INPUT --}}
            <div class="chat-input-area">
                <div class="input-wrap">
                    <textarea
                        id="messageInput"
                        class="chat-textarea"
                        placeholder="Type your message..."
                        rows="1"
                        onkeydown="handleKey(event)"
                        oninput="autoResize(this); updateCharCount(this);"
                    ></textarea>
                    <button id="sendBtn" class="send-btn" onclick="sendMessage()">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    </button>
                </div>
            </div>

            {{-- BOTTOM BAR --}}
            <div class="chat-bottom">
                <input type="file" id="fileUpload" accept=".txt,.doc,.docx,.pdf" hidden>
                <button class="upload-btn" onclick="document.getElementById('fileUpload').click()">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    Upload file
                </button>
                <span id="charCount" class="char-count"></span>
            </div>

        </div>
    </div>

    <script>
        function setPrompt(text) {
            const input = document.getElementById('messageInput');
            input.value = text;
            input.focus();
            autoResize(input);
            updateCharCount(input);
        }

        function autoResize(el) {
            el.style.height = 'auto';
            el.style.height = Math.min(el.scrollHeight, 120) + 'px';
        }

        function updateCharCount(el) {
            const len = el.value.length;
            document.getElementById('charCount').innerText = len > 0 ? `${len} chars` : '';
        }

        function handleKey(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        }

        function showTyping() {
            const chat = document.getElementById('chatMessages');
            const div = document.createElement('div');
            div.className = 'typing-indicator';
            div.id = 'typingIndicator';
            div.innerHTML = `
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
            `;
            chat.appendChild(div);
            chat.scrollTop = chat.scrollHeight;
        }

        function removeTyping() {
            const el = document.getElementById('typingIndicator');
            if (el) el.remove();
        }

        function appendMessage(text, type) {
            const chat = document.getElementById('chatMessages');
            const div = document.createElement('div');
            div.className = type === 'user' ? 'user-message' : 'bot-message';
            div.innerText = text;
            chat.appendChild(div);
            chat.scrollTop = chat.scrollHeight;
        }

        async function sendMessage() {
            const input = document.getElementById('messageInput');
            const message = input.value.trim();
            if (!message) return;

            appendMessage(message, 'user');
            input.value = '';
            autoResize(input);
            updateCharCount(input);

            const btn = document.getElementById('sendBtn');
            btn.disabled = true;
            showTyping();

            try {
                const response = await fetch('/chat/send', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ message })
                });

                removeTyping();

                if (response.ok) {
                    const data = await response.json();
                    appendMessage(data.reply, 'bot');
                } else {
                    appendMessage('Something went wrong. Please try again.', 'bot');
                }

            } catch (e) {
                removeTyping();
                appendMessage('Failed to connect to server.', 'bot');
                console.error(e);
            } finally {
                btn.disabled = false;
            }
        }

        // Upload file
        document.getElementById('fileUpload').addEventListener('change', async function(e) {
            const file = e.target.files[0];
            if (!file) return;

            const formData = new FormData();
            formData.append('file', file);

            try {
                const response = await fetch('/extract-text', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: formData
                });
                const data = await response.json();
                if (data.success) {
                    document.getElementById('messageInput').value =
                        `Analyze this document:\n\n${data.text}`;
                    autoResize(document.getElementById('messageInput'));
                } else {
                    alert(data.message ?? 'Failed to read file');
                }
            } catch (err) {
                alert('Failed to read file');
            }
        });
    </script>
@endsection