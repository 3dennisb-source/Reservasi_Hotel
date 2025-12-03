@extends('layouts.app')

@section('title', 'AI Chatbot')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="bi bi-robot"></i> AI Virtual Assistant</h4>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div id="chatContainer" style="height: 500px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; background: #f8fafc;">
                    <div class="mb-3">
                        <div class="d-flex align-items-start">
                            <div class="bg-primary text-white rounded-circle p-2 me-2">
                                <i class="bi bi-robot"></i>
                            </div>
                            <div class="bg-white rounded p-3 shadow-sm" style="max-width: 70%;">
                                <p class="mb-0">Hello! I'm your virtual assistant for Hotel XYZ. How can I help you today? I can assist with room reservations, room information, hotel policies, and more.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <form id="chatForm">
                        @csrf
                        <div class="input-group">
                            <input type="text" class="form-control" id="messageInput" 
                                   placeholder="Type your message here..." autocomplete="off">
                            <button type="submit" class="btn btn-primary" id="sendBtn">
                                <i class="bi bi-send"></i> Send
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .message-user {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 15px;
    }
    
    .message-bot {
        display: flex;
        justify-content: flex-start;
        margin-bottom: 15px;
    }
    
    .message-content {
        max-width: 70%;
        padding: 12px 16px;
        border-radius: 12px;
    }
    
    .message-user .message-content {
        background: var(--primary-color);
        color: white;
    }
    
    .message-bot .message-content {
        background: white;
        color: #1e293b;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
</style>
@endpush

@push('scripts')
<script>
    let sessionId = 'session_' + Date.now();
    const chatContainer = document.getElementById('chatContainer');
    const chatForm = document.getElementById('chatForm');
    const messageInput = document.getElementById('messageInput');
    const sendBtn = document.getElementById('sendBtn');

    function addMessage(message, isUser = false) {
        const messageDiv = document.createElement('div');
        messageDiv.className = isUser ? 'message-user' : 'message-bot';
        
        const icon = isUser ? '<i class="bi bi-person-circle"></i>' : '<i class="bi bi-robot"></i>';
        const iconClass = isUser ? 'bg-secondary' : 'bg-primary text-white';
        
        messageDiv.innerHTML = `
            <div class="d-flex align-items-start">
                <div class="${iconClass} rounded-circle p-2 me-2">${icon}</div>
                <div class="message-content">
                    <p class="mb-0">${message}</p>
                </div>
            </div>
        `;
        
        chatContainer.appendChild(messageDiv);
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }

    chatForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const message = messageInput.value.trim();
        if (!message) return;
        
        addMessage(message, true);
        messageInput.value = '';
        sendBtn.disabled = true;
        sendBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Sending...';
        
        try {
            const response = await fetch('{{ route("chatbot.chat") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    message: message,
                    session_id: sessionId
                })
            });
            
            const data = await response.json();
            sessionId = data.session_id;
            addMessage(data.response, false);
        } catch (error) {
            addMessage('Sorry, I encountered an error. Please try again later.', false);
            console.error('Error:', error);
        } finally {
            sendBtn.disabled = false;
            sendBtn.innerHTML = '<i class="bi bi-send"></i> Send';
            messageInput.focus();
        }
    });
</script>
@endpush
@endsection

