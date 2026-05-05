<!-- Chatbot Widget -->
<div id="chatbot-container" class="fixed bottom-6 right-6 z-[90]">
    <!-- Chat Button -->
    <button id="chatbot-toggle" 
            class="bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-full p-4 shadow-2xl hover:shadow-3xl transition-all duration-300 hover:scale-110 focus:outline-none focus:ring-4 focus:ring-blue-300">
        <svg id="chat-icon" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
        </svg>
        <svg id="close-icon" class="w-7 h-7 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>

    <!-- Chat Window -->
    <div id="chatbot-window" 
         class="hidden absolute bottom-20 right-0 w-96 h-[600px] bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col border border-gray-200">
        
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white p-5 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-lg">NextTech AI</h3>
                    <p class="text-xs text-blue-100">Trợ lý ảo của bạn</p>
                </div>
            </div>
            <button id="clear-chat" class="hover:bg-white/20 rounded-full p-2 transition-colors" title="Xóa lịch sử chat">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </button>
        </div>

        <!-- Messages Container -->
        <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50">
            <!-- Welcome Message -->
            <div class="flex items-start space-x-2">
                <div class="w-8 h-8 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                </div>
                <div class="bg-white rounded-2xl rounded-tl-none p-4 shadow-sm max-w-[80%]">
                    <p class="text-gray-800 text-sm leading-relaxed">
                        Xin chào! 👋 Tôi là trợ lý ảo của NextTech. Tôi có thể giúp bạn:
                    </p>
                    <ul class="mt-2 text-sm text-gray-600 space-y-1">
                        <li>💻 Tư vấn laptop và phụ kiện</li>
                        <li>💰 Tra cứu giá cả và cấu hình</li>
                        <li>📦 Kiểm tra tình trạng đơn hàng</li>
                        <li>🖼️ Tìm kiếm sản phẩm bằng hình ảnh</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Input Area -->
        <div class="border-t border-gray-200 p-4 bg-white">
            <!-- Image Preview -->
            <div id="image-preview-container" class="hidden mb-3 flex flex-wrap gap-2"></div>
            
            <div class="flex items-end space-x-2">
                <!-- Image Upload Button -->
                <label for="image-upload" class="cursor-pointer bg-gray-100 hover:bg-gray-200 rounded-full p-2.5 transition-colors flex-shrink-0">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </label>
                <input type="file" id="image-upload" accept="image/*" multiple class="hidden">
                
                <!-- Text Input -->
                <textarea id="chat-input" 
                          rows="1"
                          placeholder="Nhập câu hỏi của bạn..." 
                          class="flex-1 resize-none border border-gray-300 rounded-2xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm max-h-32"
                          style="min-height: 42px;"></textarea>
                
                <!-- Send Button -->
                <button id="send-message" 
                        class="bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-full p-2.5 hover:shadow-lg transition-all duration-300 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-500 flex-shrink-0 disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                </button>
            </div>
            
            <!-- Typing Indicator -->
            <div id="typing-indicator" class="hidden mt-2 flex items-center space-x-2 text-gray-500 text-xs">
                <div class="flex space-x-1">
                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0ms"></div>
                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 150ms"></div>
                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 300ms"></div>
                </div>
                <span>Đang trả lời...</span>
            </div>
        </div>
    </div>
</div>

<style>
    /* Custom scrollbar for chat messages */
    #chat-messages::-webkit-scrollbar {
        width: 6px;
    }
    
    #chat-messages::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    #chat-messages::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
    
    #chat-messages::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* Auto-resize textarea */
    #chat-input {
        overflow-y: hidden;
    }

    /* Smooth animations */
    #chatbot-window {
        animation: slideUp 0.3s ease-out;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Image preview styles */
    .image-preview-item {
        position: relative;
        width: 80px;
        height: 80px;
        border-radius: 8px;
        overflow: hidden;
        border: 2px solid #e5e7eb;
    }

    .image-preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .image-preview-remove {
        position: absolute;
        top: -8px;
        right: -8px;
        background: #ef4444;
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 12px;
        font-weight: bold;
    }
</style>

<script>
    // Chatbot Configuration
    const CHATBOT_API_URL = 'http://localhost:5000'; // URL của Flask chatbot server
    let sessionId = localStorage.getItem('chatbot_session_id') || null;
    let selectedImages = [];

    // DOM Elements
    const chatbotToggle = document.getElementById('chatbot-toggle');
    const chatbotWindow = document.getElementById('chatbot-window');
    const chatIcon = document.getElementById('chat-icon');
    const closeIcon = document.getElementById('close-icon');
    const chatMessages = document.getElementById('chat-messages');
    const chatInput = document.getElementById('chat-input');
    const sendButton = document.getElementById('send-message');
    const clearChatButton = document.getElementById('clear-chat');
    const typingIndicator = document.getElementById('typing-indicator');
    const imageUpload = document.getElementById('image-upload');
    const imagePreviewContainer = document.getElementById('image-preview-container');

    // Toggle chatbot window
    chatbotToggle.addEventListener('click', () => {
        const isHidden = chatbotWindow.classList.contains('hidden');
        
        if (isHidden) {
            chatbotWindow.classList.remove('hidden');
            chatIcon.classList.add('hidden');
            closeIcon.classList.remove('hidden');
            chatInput.focus();
        } else {
            chatbotWindow.classList.add('hidden');
            chatIcon.classList.remove('hidden');
            closeIcon.classList.add('hidden');
        }
    });

    // Auto-resize textarea
    chatInput.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = Math.min(this.scrollHeight, 128) + 'px';
    });

    // Handle Enter key
    chatInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });

    // Send button click
    sendButton.addEventListener('click', sendMessage);

    // Clear chat history
    clearChatButton.addEventListener('click', async () => {
        if (confirm('Bạn có chắc muốn xóa lịch sử chat?')) {
            if (sessionId) {
                try {
                    await fetch(`${CHATBOT_API_URL}/session/${sessionId}/clear`, {
                        method: 'POST'
                    });
                } catch (error) {
                    console.error('Error clearing session:', error);
                }
            }
            
            // Clear UI
            const welcomeMessage = chatMessages.querySelector('.flex.items-start');
            chatMessages.innerHTML = '';
            if (welcomeMessage) {
                chatMessages.appendChild(welcomeMessage.cloneNode(true));
            }
            
            // Reset session
            sessionId = null;
            localStorage.removeItem('chatbot_session_id');
        }
    });

    // Image upload handling
    imageUpload.addEventListener('change', (e) => {
        const files = Array.from(e.target.files);
        
        files.forEach(file => {
            if (file.type.startsWith('image/')) {
                selectedImages.push(file);
                displayImagePreview(file);
            }
        });
        
        // Reset input
        e.target.value = '';
    });

    function displayImagePreview(file) {
        const reader = new FileReader();
        
        reader.onload = (e) => {
            const previewItem = document.createElement('div');
            previewItem.className = 'image-preview-item';
            previewItem.innerHTML = `
                <img src="${e.target.result}" alt="Preview">
                <div class="image-preview-remove" data-filename="${file.name}">×</div>
            `;
            
            imagePreviewContainer.appendChild(previewItem);
            imagePreviewContainer.classList.remove('hidden');
            
            // Remove image handler
            previewItem.querySelector('.image-preview-remove').addEventListener('click', () => {
                selectedImages = selectedImages.filter(img => img.name !== file.name);
                previewItem.remove();
                
                if (selectedImages.length === 0) {
                    imagePreviewContainer.classList.add('hidden');
                }
            });
        };
        
        reader.readAsDataURL(file);
    }

    async function sendMessage() {
        const message = chatInput.value.trim();
        
        if (!message && selectedImages.length === 0) return;
        
        // Disable input while sending
        chatInput.disabled = true;
        sendButton.disabled = true;
        
        // Add user message to chat
        if (message) {
            addMessage(message, 'user');
        }
        
        // Show image thumbnails in user message if any
        if (selectedImages.length > 0) {
            addImageMessage(selectedImages);
        }
        
        // Clear input
        chatInput.value = '';
        chatInput.style.height = 'auto';
        
        // Show typing indicator
        typingIndicator.classList.remove('hidden');
        
        try {
            // Determine endpoint based on whether images are included
            const endpoint = selectedImages.length > 0 ? '/askimg' : '/ask';
            
            let response;
            
            if (selectedImages.length > 0) {
                // Send with images using FormData
                const formData = new FormData();
                formData.append('query', message || 'Tư vấn sản phẩm dựa trên hình ảnh');
                if (sessionId) formData.append('session_id', sessionId);
                
                selectedImages.forEach(image => {
                    formData.append('images', image);
                });
                
                response = await fetch(`${CHATBOT_API_URL}${endpoint}`, {
                    method: 'POST',
                    body: formData
                });
            } else {
                // Send text only
                response = await fetch(`${CHATBOT_API_URL}${endpoint}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        query: message,
                        session_id: sessionId
                    })
                });
            }
            
            // Clear selected images
            selectedImages = [];
            imagePreviewContainer.innerHTML = '';
            imagePreviewContainer.classList.add('hidden');
            
            // Handle streaming response
            await handleStreamingResponse(response);
            
        } catch (error) {
            console.error('Error sending message:', error);
            addMessage('Xin lỗi, đã có lỗi xảy ra. Vui lòng thử lại sau.', 'bot');
        } finally {
            typingIndicator.classList.add('hidden');
            chatInput.disabled = false;
            sendButton.disabled = false;
            chatInput.focus();
        }
    }

    async function handleStreamingResponse(response) {
        const reader = response.body.getReader();
        const decoder = new TextDecoder();
        let botMessageElement = null;
        let fullMessage = '';
        
        while (true) {
            const { done, value } = await reader.read();
            
            if (done) break;
            
            const chunk = decoder.decode(value);
            const lines = chunk.split('\n');
            
            for (const line of lines) {
                if (line.startsWith('data: ')) {
                    const data = line.slice(6);
                    
                    if (data === '[DONE]') {
                        break;
                    }
                    
                    try {
                        const parsed = JSON.parse(data);
                        
                        if (parsed.session_id && !sessionId) {
                            sessionId = parsed.session_id;
                            localStorage.setItem('chatbot_session_id', sessionId);
                        }
                        
                        if (parsed.chunk) {
                            fullMessage += parsed.chunk;
                            
                            if (!botMessageElement) {
                                botMessageElement = addMessage('', 'bot');
                            }
                            
                            // Update message with HTML rendering
                            const messageContent = botMessageElement.querySelector('.message-content');
                            messageContent.innerHTML = formatMessage(fullMessage);
                        }
                        
                        if (parsed.error) {
                            addMessage(`Lỗi: ${parsed.error}`, 'bot');
                        }
                    } catch (e) {
                        console.error('Error parsing SSE data:', e);
                    }
                }
            }
        }
    }

    function formatMessage(text) {
        // Convert markdown-style links and HTML to proper format
        let formatted = text
            .replace(/\n/g, '<br>')
            .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
            .replace(/\*(.*?)\*/g, '<em>$1</em>');
        
        return formatted;
    }

    function addMessage(text, sender) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `flex items-start space-x-2 ${sender === 'user' ? 'justify-end' : ''}`;
        
        if (sender === 'bot') {
            messageDiv.innerHTML = `
                <div class="w-8 h-8 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                </div>
                <div class="bg-white rounded-2xl rounded-tl-none p-4 shadow-sm max-w-[80%]">
                    <div class="message-content text-gray-800 text-sm leading-relaxed">${formatMessage(text)}</div>
                </div>
            `;
        } else {
            messageDiv.innerHTML = `
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-2xl rounded-tr-none p-4 shadow-sm max-w-[80%]">
                    <p class="text-sm leading-relaxed">${text}</p>
                </div>
            `;
        }
        
        chatMessages.appendChild(messageDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
        
        return messageDiv;
    }

    function addImageMessage(images) {
        const messageDiv = document.createElement('div');
        messageDiv.className = 'flex items-start space-x-2 justify-end';
        
        const imagesHtml = images.map(img => {
            const url = URL.createObjectURL(img);
            return `<img src="${url}" alt="Uploaded" class="w-20 h-20 object-cover rounded-lg border-2 border-white">`;
        }).join('');
        
        messageDiv.innerHTML = `
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 p-2 rounded-2xl rounded-tr-none shadow-sm">
                <div class="flex gap-2">
                    ${imagesHtml}
                </div>
            </div>
        `;
        
        chatMessages.appendChild(messageDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    // Initialize session on load
    window.addEventListener('load', async () => {
        if (!sessionId) {
            try {
                const response = await fetch(`${CHATBOT_API_URL}/session/new`, {
                    method: 'POST'
                });
                const data = await response.json();
                sessionId = data.session_id;
                localStorage.setItem('chatbot_session_id', sessionId);
            } catch (error) {
                console.error('Error creating session:', error);
            }
        }
    });
</script>
