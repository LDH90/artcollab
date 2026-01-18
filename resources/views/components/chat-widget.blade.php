<!-- Chat Widget -->
<div id="chatbot-widget" class="fixed bottom-0 right-0 z-40 m-4">
    <!-- Chat Button (when closed) -->
    <button 
        id="chat-toggle-btn" 
        class="w-16 h-16 rounded-full bg-gradient-to-br from-blue-500 via-blue-600 to-blue-800 hover:from-blue-600 hover:via-blue-700 hover:to-blue-900 text-white shadow-2xl flex items-center justify-center cursor-pointer transition transform hover:scale-110 hover:shadow-blue-500/50"
        style="display: flex !important;"
        title="Chat with our AI Assistant"
    >
        <!-- Premium Handsome Robot Icon -->
        <svg class="w-9 h-9" viewBox="0 0 100 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <!-- Robot Head - Modern Design -->
            <path d="M20 30 Q20 20 30 20 L70 20 Q80 20 80 30 L80 50 Q80 60 70 60 L30 60 Q20 60 20 50 Z" fill="currentColor" stroke="white" stroke-width="1.5"/>
            
            <!-- Left Eye Outer -->
            <circle cx="35" cy="35" r="7" fill="#FFC700" filter="drop-shadow(0 2px 4px rgba(0,0,0,0.2))"/>
            <!-- Left Eye Shine -->
            <circle cx="33" cy="33" r="2.5" fill="white" opacity="0.8"/>
            
            <!-- Right Eye Outer -->
            <circle cx="65" cy="35" r="7" fill="#FFC700" filter="drop-shadow(0 2px 4px rgba(0,0,0,0.2))"/>
            <!-- Right Eye Shine -->
            <circle cx="67" cy="33" r="2.5" fill="white" opacity="0.8"/>
            
            <!-- Left Eyebrow -->
            <path d="M28 25 Q35 22 42 25" stroke="white" stroke-width="1.5" fill="none" stroke-linecap="round"/>
            
            <!-- Right Eyebrow -->
            <path d="M58 25 Q65 22 72 25" stroke="white" stroke-width="1.5" fill="none" stroke-linecap="round"/>
            
            <!-- Friendly Smile -->
            <path d="M35 48 Q50 55 65 48" stroke="white" stroke-width="2" fill="none" stroke-linecap="round"/>
            
            <!-- Robot Body - Sleek Design -->
            <rect x="25" y="60" width="50" height="35" rx="6" fill="currentColor" stroke="white" stroke-width="1.5"/>
            
            <!-- Body Details - Tech Look -->
            <rect x="30" y="65" width="40" height="25" rx="4" fill="rgba(255,255,255,0.1)"/>
            
            <!-- Left Antenna - Dynamic -->
            <line x1="32" y1="20" x2="20" y2="5" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
            <circle cx="20" cy="5" r="3" fill="currentColor"/>
            
            <!-- Right Antenna - Dynamic -->
            <line x1="68" y1="20" x2="80" y2="5" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
            <circle cx="80" cy="5" r="3" fill="currentColor"/>
            
            <!-- Left Arm - Modern -->
            <rect x="10" y="73" width="16" height="7" rx="3.5" fill="currentColor" stroke="white" stroke-width="1"/>
            
            <!-- Right Arm - Modern -->
            <rect x="74" y="73" width="16" height="7" rx="3.5" fill="currentColor" stroke="white" stroke-width="1"/>
            
            <!-- Central LED Light -->
            <circle cx="50" cy="75" r="2.5" fill="#FF6B6B" filter="drop-shadow(0 0 3px #FF6B6B)"/>
        </svg>
    </button>

    <!-- Chat Window -->
    <div 
        id="chat-window" 
        class="absolute bottom-20 right-0 w-[28rem] h-[28rem] bg-white rounded-lg shadow-2xl flex flex-col overflow-hidden"
        style="display: none !important; max-width: calc(100vw - 2rem);"
    >
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white p-4 flex justify-between items-center">
            <h3 class="font-bold">Seawear Studio Support</h3>
            <button 
                id="chat-close-btn" 
                class="text-white hover:text-gray-200 transition"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Messages Container -->
        <div 
            id="chat-messages" 
            class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50"
        >
            <!-- Initial greeting will be inserted here -->
        </div>

        <!-- Quick Replies -->
        <div 
            id="quick-replies-container" 
            class="px-4 py-2 space-y-2 overflow-y-auto max-h-24"
        >
            <!-- Quick replies will be inserted here -->
        </div>

        <!-- Input Area -->
        <div class="border-t border-gray-200 p-4 bg-white">
            <form id="chat-form" class="flex gap-2">
                <input 
                    type="text" 
                    id="chat-input" 
                    placeholder="Type your message..." 
                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600"
                    maxlength="1000"
                >
                <button 
                    type="submit" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Chat widget initializing...');
    
    const chatToggleBtn = document.getElementById('chat-toggle-btn');
    const chatWindow = document.getElementById('chat-window');
    const chatCloseBtn = document.getElementById('chat-close-btn');
    const chatForm = document.getElementById('chat-form');
    const chatInput = document.getElementById('chat-input');
    const messagesContainer = document.getElementById('chat-messages');
    const quickRepliesContainer = document.getElementById('quick-replies-container');

    if (!chatToggleBtn || !chatWindow) {
        console.error('Chat elements not found!');
        return;
    }

    // Generate unique session ID
    const sessionId = 'session_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
    const language = document.documentElement.lang || 'en';

    let isOpen = false;

    // Toggle chat window
    chatToggleBtn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        console.log('Chat button clicked. Current state:', isOpen);
        
        isOpen = !isOpen;
        
        if (isOpen) {
            console.log('Opening chat window');
            chatWindow.style.display = 'flex';
            chatToggleBtn.style.display = 'none';
            initializeChat();
        } else {
            console.log('Closing chat window');
            chatWindow.style.display = 'none';
            chatToggleBtn.style.display = 'flex';
        }
    });

    if (chatCloseBtn) {
        chatCloseBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            console.log('Close button clicked');
            isOpen = false;
            chatWindow.style.display = 'none';
            chatToggleBtn.style.display = 'flex';
        });
    }

    // Initialize chat
    async function initializeChat() {
        if (messagesContainer.children.length > 0) {
            console.log('Chat already initialized');
            return;
        }

        console.log('Initializing chat with language:', language);
        const greeting = getGreeting(language);
        addMessage(greeting, 'assistant');

        // Load quick replies
        await loadQuickReplies();
    }

    // Get greeting message based on language
    function getGreeting(lang) {
        const greetings = {
            en: 'Hello! 👋 How can I help you today? Ask me about our products, pricing, or design services!',
            fr: 'Bonjour! 👋 Comment puis-je vous aider? Posez-moi des questions sur nos produits, tarifs ou services!',
            es: '¡Hola! 👋 ¿Cómo puedo ayudarte? ¡Pregúntame sobre nuestros productos, precios o servicios!',
        };
        return greetings[lang] || greetings['en'];
    }

    // Load quick replies
    async function loadQuickReplies() {
        try {
            console.log('Loading quick replies for language:', language);
            const response = await fetch(`/api/chat/quick-replies?language=${language}`);
            const data = await response.json();

            if (!data.success) {
                console.error('Failed to load quick replies');
                return;
            }

            quickRepliesContainer.innerHTML = '';
            for (const [text, action] of Object.entries(data.quickReplies)) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'w-full text-left px-3 py-2 text-sm bg-blue-50 hover:bg-blue-100 text-blue-800 rounded border border-blue-200 transition';
                btn.textContent = text;
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    sendQuickReply(text);
                });
                quickRepliesContainer.appendChild(btn);
            }
            console.log('Quick replies loaded:', Object.keys(data.quickReplies).length);
        } catch (error) {
            console.error('Error loading quick replies:', error);
        }
    }

    // Send quick reply
    async function sendQuickReply(message) {
        addMessage(message, 'user');
        chatInput.value = '';

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (!csrfToken) {
                console.error('CSRF token not found');
                addMessage('Error: Security token missing. Please refresh the page.', 'assistant');
                return;
            }

            const response = await fetch('/api/chat/message', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': csrfToken.content,
                },
                body: JSON.stringify({
                    message: message,
                    session_id: sessionId,
                    language: language,
                }),
            });

            const data = await response.json();
            if (data.success) {
                addMessage(data.message, 'assistant');
            } else {
                console.error('API error:', data);
                addMessage('Sorry, I encountered an error. Please try again.', 'assistant');
            }
        } catch (error) {
            console.error('Error sending quick reply:', error);
            addMessage('Sorry, I encountered an error. Please try again.', 'assistant');
        }
    }

    // Handle form submission
    if (chatForm) {
        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const message = chatInput.value.trim();

            if (!message) return;

            addMessage(message, 'user');
            chatInput.value = '';

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                if (!csrfToken) {
                    console.error('CSRF token not found');
                    addMessage('Error: Security token missing. Please refresh the page.', 'assistant');
                    return;
                }

                const response = await fetch('/api/chat/message', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-Token': csrfToken.content,
                    },
                    body: JSON.stringify({
                        message: message,
                        session_id: sessionId,
                        language: language,
                    }),
                });

                const data = await response.json();
                if (data.success) {
                    addMessage(data.message, 'assistant');
                } else {
                    console.error('API error:', data);
                    addMessage('Sorry, I encountered an error. Please try again.', 'assistant');
                }
            } catch (error) {
                console.error('Error:', error);
                addMessage('Sorry, I encountered an error. Please try again.', 'assistant');
            }
        });
    }

    // Add message to chat
    function addMessage(text, role) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `flex ${role === 'user' ? 'justify-end' : 'justify-start'}`;

        const messageBubble = document.createElement('div');
        messageBubble.className = `max-w-xs px-4 py-2 rounded-lg ${
            role === 'user'
                ? 'bg-blue-600 text-white rounded-br-none'
                : 'bg-gray-200 text-gray-800 rounded-bl-none'
        }`;
        messageBubble.textContent = text;
        messageBubble.style.wordBreak = 'break-word';

        messageDiv.appendChild(messageBubble);
        messagesContainer.appendChild(messageDiv);

        // Scroll to bottom
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }
    
    console.log('Chat widget initialized successfully');
});
</script>

<style>
#chatbot-widget {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
}

#chat-messages {
    scroll-behavior: smooth;
}
</style>
