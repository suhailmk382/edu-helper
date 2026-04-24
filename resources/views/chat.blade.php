<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>EduHelper - Simple AI Tutor</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f9fafb;
            color: #111827;
            margin: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            width: 100%;
            display: flex;
            flex-direction: column;
            flex: 1;
            background: white;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
        }

        .header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #ffffff;
        }

        .header h1 {
            font-size: 1.25rem;
            font-weight: 600;
            margin: 0;
            color: #2563eb;
        }

        .status {
            display: flex;
            align-items: center;
            font-size: 0.875rem;
            color: #059669;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background-color: #10b981;
            border-radius: 50%;
            margin-right: 6px;
        }

        .chat-area {
            flex: 1;
            overflow-y: auto;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            background-color: #f3f4f6;
        }

        .message {
            max-width: 85%;
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            font-size: 0.9375rem;
            line-height: 1.5;
        }

        .message-user {
            align-self: flex-end;
            background-color: #2563eb;
            color: white;
            border-bottom-right-radius: 0.125rem;
        }

        .message-agent {
            align-self: flex-start;
            background-color: white;
            color: #1f2937;
            border: 1px solid #e5e7eb;
            border-bottom-left-radius: 0.125rem;
        }

        .footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid #e5e7eb;
            background-color: white;
        }

        .form-container {
            display: flex;
            gap: 0.75rem;
        }

        input {
            flex: 1;
            padding: 0.625rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            outline: none;
            transition: border-color 0.2s;
        }

        input:focus {
            border-color: #2563eb;
            ring: 2px solid #2563eb;
        }

        button {
            padding: 0.625rem 1.25rem;
            background-color: #2563eb;
            color: white;
            border: none;
            border-radius: 0.5rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        button:hover {
            background-color: #1d4ed8;
        }

        button:disabled {
            background-color: #93c5fd;
            cursor: not-allowed;
        }

        .typing {
            display: none;
            font-size: 0.8125rem;
            color: #6b7280;
            margin-top: 0.25rem;
        }

        strong {
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>EduHelper AI</h1>
            <div class="status">
                <span class="status-dot"></span>
                Ready to Help
            </div>
        </div>

        <div class="chat-area" id="chat-messages">
            <div class="message message-agent">
                Hello! I'm EduHelper. I can assist you with your studies on the Solar System, Fractions, and the Water Cycle. How can I help you today?
            </div>
        </div>

        <div id="typing-indicator" class="typing px-6">
            EduHelper is typing...
        </div>

        <div class="footer">
            <form id="chat-form" class="form-container">
                <input type="text" id="user-input" placeholder="Enter your question here..." autocomplete="off">
                <button type="submit" id="send-btn">Send</button>
            </form>
        </div>
    </div>

    <script>
        const chatForm = document.getElementById('chat-form');
        const userInput = document.getElementById('user-input');
        const chatMessages = document.getElementById('chat-messages');
        const typingIndicator = document.getElementById('typing-indicator');
        const sendBtn = document.getElementById('send-btn');

        function addMessage(content, role) {
            const messageDiv = document.createElement('div');
            messageDiv.classList.add('message');
            messageDiv.classList.add(role === 'user' ? 'message-user' : 'message-agent');
            // Basic markdown-like bold parsing
            messageDiv.innerHTML = content.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
            chatMessages.appendChild(messageDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const message = userInput.value.trim();
            if (!message) return;

            userInput.value = '';
            addMessage(message, 'user');
            
            // UI state
            typingIndicator.style.display = 'block';
            sendBtn.disabled = true;
            chatMessages.scrollTop = chatMessages.scrollHeight;

            try {
                const response = await fetch('{{ route("chat.send") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ message })
                });

                const data = await response.json();
                typingIndicator.style.display = 'none';
                sendBtn.disabled = false;

                if (data.response) {
                    addMessage(data.response, 'agent');
                } else if (data.error) {
                    addMessage('Error: ' + data.error, 'agent');
                }
            } catch (error) {
                typingIndicator.style.display = 'none';
                sendBtn.disabled = false;
                addMessage('Something went wrong. Please check your connection.', 'agent');
            }
        });
    </script>
</body>
</html>
