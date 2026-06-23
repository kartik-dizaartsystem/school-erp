<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div class="chatbot-wrapper">
    <div class="chatbot-container" id="chatbot-container">
        <header class="chatbot-header">
            <div class="chatbot-avatar">
                <img src="<?php echo base_url('assets/images/chatbot-avatar.jpg'); ?>" alt="Chatbot" onerror="this.src='https://ui-avatars.com/api/?name=Bot&background=4f46e5&color=fff'">
            </div>
            <div class="chatbot-info">
                <h1>School Assistant</h1>
                <p>How can I help you today?</p>
            </div>
            <div class="chatbot-actions">
                <button class="minimize-btn" id="minimize-btn" aria-label="Minimize"><i class="fas fa-minus"></i></button>
                <button class="close-btn" id="close-btn" aria-label="Close"><i class="fas fa-times"></i></button>
            </div>
        </header>

        <div class="chatbot-body" id="chatbot-body">
            <div class="chatbot-messages" id="chatbot-messages">
                <!-- Messages will appear here -->
            </div>

            <div class="chatbot-input">
                <input type="hidden" id="student-id" value="<?php echo $this->session->userdata('student_id'); ?>" />
                <button id="send-button" aria-label="Send"><i class="fas fa-paper-plane"></i></button>
            </div>
        </div>
    </div>

    <button class="chatbot-toggle" id="chatbot-toggle" aria-label="Open Chat">
        <i class="fas fa-comment-dots" style="font-size: 24px;"></i>
        <span class="notification-badge" id="notification-badge" style="display:none;">0</span>
    </button>
</div>

<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
    :root {
        --primary-color: #4f46e5;
        --secondary-color: #6366f1;
        --dark-color: #1e293b;
        --light-color: #f8fafc;
        --success-color: #10b981;
    }

    .chatbot-wrapper {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 9999;
        font-family: 'Poppins', sans-serif;
    }

    .chatbot-container {
        width: 350px;
        height: 500px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        display: none;
        flex-direction: column;
        overflow: hidden;
        transition: height 0.3s ease;
    }

    .chatbot-container.active {
        display: flex;
    }

    .chatbot-header {
        background: var(--primary-color);
        color: white;
        padding: 15px;
        display: flex;
        align-items: center;
    }

    .chatbot-avatar img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        margin-right: 12px;
        border: 2px solid white;
    }

    .chatbot-info h1 {
        font-size: 16px;
        margin: 0;
        font-weight: 600;
    }
    
    .chatbot-info p {
        font-size: 12px;
        margin: 0;
        opacity: 0.8;
    }

    .chatbot-info {
        flex: 1;
    }

    .chatbot-actions button {
        background: transparent;
        border: none;
        color: white;
        font-size: 16px;
        cursor: pointer;
        margin-left: 10px;
        opacity: 0.8;
        transition: opacity 0.2s;
    }
    
    .chatbot-actions button:hover {
        opacity: 1;
    }

    .chatbot-body {
        display: flex;
        flex-direction: column;
        flex: 1;
        height: 100%;
        background: #f8fafc;
    }

    .chatbot-messages {
        flex: 1;
        padding: 15px;
        overflow-y: auto;
    }

    .user-message,
    .bot-message {
        margin-bottom: 15px;
        display: flex;
        flex-direction: column;
    }

    .user-message {
        align-items: flex-end;
    }
    
    .bot-message {
        align-items: flex-start;
    }

    .message-content {
        max-width: 80%;
        padding: 10px 15px;
        border-radius: 15px;
        font-size: 14px;
        line-height: 1.4;
        word-wrap: break-word;
    }

    .user-message .message-content {
        background: var(--primary-color);
        color: white;
        border-bottom-right-radius: 5px;
    }

    .bot-message .message-content {
        background: white;
        color: var(--dark-color);
        border: 1px solid #e2e8f0;
        border-bottom-left-radius: 5px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }
    
    .message-time {
        font-size: 10px;
        color: #94a3b8;
        margin-top: 5px;
    }

    .chatbot-input {
        display: flex;
        padding: 15px;
        background: white;
        border-top: 1px solid #e2e8f0;
    }

    .chatbot-input input {
        flex: 1;
        padding: 10px 15px;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        outline: none;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        transition: border-color 0.2s;
    }
    
    .chatbot-input input:focus {
        border-color: var(--primary-color);
    }

    .chatbot-input button {
        margin-left: 10px;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--primary-color);
        color: white;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s;
    }
    
    .chatbot-input button:hover {
        background: var(--secondary-color);
    }
    
    .chatbot-input button:disabled {
        background: #cbd5e1;
        cursor: not-allowed;
    }

    .chatbot-toggle {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        border: none;
        background: var(--primary-color);
        color: white;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(79, 70, 229, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        transition: transform 0.2s;
    }
    
    .chatbot-toggle:hover {
        transform: scale(1.05);
    }
    
    .notification-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: var(--success-color);
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        font-size: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        border: 2px solid white;
    }
    
    /* Typing Indicator */
    .typing-indicator .message-content {
        padding: 12px 15px;
    }
    
    .typing-dots {
        display: flex;
        gap: 4px;
    }
    
    .typing-dots span {
        width: 6px;
        height: 6px;
        background-color: #94a3b8;
        border-radius: 50%;
        animation: typing 1.4s infinite both;
    }
    
    .typing-dots span:nth-child(1) { animation-delay: 0s; }
    .typing-dots span:nth-child(2) { animation-delay: 0.2s; }
    .typing-dots span:nth-child(3) { animation-delay: 0.4s; }
    
    @keyframes typing {
        0%, 80%, 100% { transform: translateY(0); }
        40% { transform: translateY(-5px); }
    }
</style>

<script>
    // DOM Elements
    const chatbotContainer = document.getElementById('chatbot-container');
    const chatbotBody = document.getElementById('chatbot-body');
    const minimizeBtn = document.getElementById('minimize-btn');
    const closeBtn = document.getElementById('close-btn');
    const chatbotToggle = document.getElementById('chatbot-toggle');
    const notificationBadge = document.getElementById('notification-badge');
    const userInput = document.getElementById('user-input');
    const sendButton = document.getElementById('send-button');
    const chatbotMessages = document.getElementById('chatbot-messages');

    // State variables
    let isMinimized = false;
    let unreadMessages = 0;
    let isWaitingForResponse = false;
    let hasGreeted = false;

    // Initialize UI state
    function initializeUI() {
        chatbotToggle.style.display = 'flex';
    }

    // Initialize chatbot
    function initializeChatbot() {
        chatbotContainer.classList.add('active');
        chatbotToggle.style.display = 'none';
        
        if (!hasGreeted) {
            hasGreeted = true;
            generateGreeting();
        } else {
            scrollToBottom();
            markMessagesAsRead();
        }
    }

<?php 
    $user_name = 'User';
    $CI =& get_instance();
    if ($CI->session->userdata('student')) {
        $user_name = $CI->customlib->getStudentSessionUserName();
    } else if ($CI->session->userdata('admin')) {
        $admin_data = $CI->session->userdata('admin');
        $user_name = isset($admin_data['username']) ? $admin_data['username'] : 'Admin';
    }
?>
    // Generate greeting
    function generateGreeting() {
        showTypingIndicator();
        
        setTimeout(() => {
            hideTypingIndicator();
            displayMessage("Hello <?php echo htmlspecialchars($user_name); ?>! I'm your School Assistant. I can help with attendance, grades, schedules, and other school management tasks. How can I assist you today?", 'bot');
        }, 1000);
    }

    // Toggle minimize/expand
    minimizeBtn.addEventListener('click', () => {
        isMinimized = !isMinimized;
        if (isMinimized) {
            chatbotBody.style.display = 'none';
            minimizeBtn.innerHTML = '<i class="fas fa-plus"></i>';
            chatbotContainer.style.height = '60px';
        } else {
            chatbotBody.style.display = 'flex';
            minimizeBtn.innerHTML = '<i class="fas fa-minus"></i>';
            chatbotContainer.style.height = '500px';
            markMessagesAsRead();
            scrollToBottom();
        }
    });

    // Close chatbot
    closeBtn.addEventListener('click', () => {
        chatbotContainer.classList.remove('active');
        chatbotToggle.style.display = 'flex';
        markMessagesAsRead();
    });

    // Reopen chatbot
    chatbotToggle.addEventListener('click', () => {
        initializeChatbot();
    });

    // Chat functionality
    sendButton.addEventListener('click', sendMessage);
    userInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && !isWaitingForResponse) {
            sendMessage();
        }
    });

    function markMessagesAsRead() {
        unreadMessages = 0;
        updateNotificationBadge();
    }

    function updateNotificationBadge() {
        notificationBadge.textContent = unreadMessages;
        notificationBadge.style.display = unreadMessages > 0 ? 'flex' : 'none';
    }

    async function sendMessage() {
        const message = userInput.value.trim();
        if (message === '' || isWaitingForResponse) return;

        displayMessage(message, 'user');
        userInput.value = '';
        isWaitingForResponse = true;
        sendButton.disabled = true;
        showTypingIndicator();

        try {
            // Check polite conversation
            const politeResponse = handlePoliteConversation(message);
            if (politeResponse) {
                setTimeout(() => {
                    hideTypingIndicator();
                    displayMessage(politeResponse, 'bot');
                    isWaitingForResponse = false;
                    sendButton.disabled = false;
                }, 800);
                return;
            }

            // Call API
            const studentId = document.getElementById('student-id').value;
            const response = await fetch('<?php echo site_url("chatbot/get_response"); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ question: message, student_id: studentId })
            });

            if (!response.ok) throw new Error('Request failed');

            const data = await response.json();
            hideTypingIndicator();
            displayMessage(data.response, 'bot');

            if (!chatbotContainer.classList.contains('active')) {
                unreadMessages++;
                updateNotificationBadge();
            }
        } catch (error) {
            hideTypingIndicator();
            displayMessage("I'm having some technical difficulties. Please try again later.", 'bot');
            console.error('Error:', error);
        } finally {
            isWaitingForResponse = false;
            sendButton.disabled = false;
            userInput.focus();
        }
    }

    function handlePoliteConversation(message) {
        const lowerMsg = message.toLowerCase();
        
        if (lowerMsg.includes('how are you')) return "I'm just a virtual assistant, but I'm functioning perfectly! How can I assist you with school matters today?";
        if (lowerMsg.includes('thank')) return "You're welcome! Is there anything else I can help you with?";
        if (lowerMsg.includes('hi') || lowerMsg.includes('hello') || lowerMsg === 'hey') return "Hello there! How can I assist you with school management today?";
        if (lowerMsg.includes('name')) return "I'm your School Assistant, here to help with all school-related queries!";
        
        return null;
    }

    function showTypingIndicator() {
        const typingDiv = document.createElement('div');
        typingDiv.className = 'bot-message typing-indicator';
        typingDiv.id = 'typing-indicator';

        typingDiv.innerHTML = `
            <div class="message-content">
                <div class="typing-dots">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        `;

        chatbotMessages.appendChild(typingDiv);
        scrollToBottom();
    }

    function hideTypingIndicator() {
        const typingIndicator = document.getElementById('typing-indicator');
        if (typingIndicator) typingIndicator.remove();
    }

    function displayMessage(content, sender) {
        hideTypingIndicator();

        const messageDiv = document.createElement('div');
        messageDiv.className = `${sender}-message`;

        const formattedContent = content
            .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
            .replace(/\*(.*?)\*/g, '<em>$1</em>')
            .replace(/\n/g, '<br>');

        messageDiv.innerHTML = `
            <div class="message-content">
                ${formattedContent}
            </div>
            <div class="message-time">
                <span class="time">${getCurrentTime()}</span>
            </div>
        `;

        chatbotMessages.appendChild(messageDiv);
        scrollToBottom();
    }

    function scrollToBottom() {
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    function getCurrentTime() {
        return new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

    // Initialize when page loads
    window.addEventListener('DOMContentLoaded', initializeUI);
</script>