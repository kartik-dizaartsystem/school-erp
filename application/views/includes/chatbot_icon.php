<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Assistant Chatbot</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary-color: #4881f0;
            --secondary-color: #4881f0;
            --accent-color: #4881f0;
            --text-color: #1e293b;
            --bg-color: #f8fafc;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
        }

        .chatbot-wrapper {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
        }

        .chatbot-container {
            width: 350px;
            height: 500px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            transform: translateY(20px);
            opacity: 0;
            visibility: hidden;
            position: fixed;
            right: 20px;
            bottom: 80px;
        }

        .chatbot-container.active {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
        }

        .chatbot-container.fullscreen {
            width: 100%;
            height: 100%;
            border-radius: 0;
            right: 0;
            bottom: 0;
        }

        .chatbot-header {
            padding: 12px 16px;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: white;
            display: flex;
            align-items: center;
            cursor: default;
            flex-shrink: 0;
        }

        .chatbot-avatar, .toggle-avatar {
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 50%;
            margin-right: 12px;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .avatar-face {
            width: 30px;
            height: 30px;
            position: relative;
        }

        .avatar-eye {
            width: 6px;
            height: 6px;
            background: var(--primary-color);
            border-radius: 50%;
            position: absolute;
            top: 10px;
            animation: blink 4s infinite;
        }

        .left-eye {
            left: 5px;
        }

        .right-eye {
            right: 5px;
        }

        .avatar-mouth {
            width: 12px;
            height: 2px;
            background: var(--primary-color);
            border-radius: 1px;
            position: absolute;
            bottom: 6px;
            left: 9px;
            transition: all 0.3s;
        }

        .chatbot-container:hover .avatar-mouth,
        .toggle-avatar:hover .avatar-mouth {
            height: 6px;
            border-radius: 0 0 6px 6px;
            bottom: 5px;
        }

        @keyframes blink {
            0%, 45%, 55%, 100% { transform: scaleY(1); }
            50% { transform: scaleY(0.1); }
        }

        .toggle-avatar {
            width: 36px;
            height: 36px;
            margin: 0;
        }

        .chatbot-info {
            flex: 1;
        }

        .chatbot-info h1 {
            font-size: 16px;
            margin: 0;
            font-weight: 600;
        }

        .chatbot-info p {
            font-size: 12px;
            margin: 0;
            opacity: 0.9;
        }

        .chatbot-actions {
            display: flex;
            gap: 8px;
        }

        .chatbot-actions button {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            color: white;
            cursor: pointer;
            transition: all 0.2s;
        }

        .chatbot-actions button:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .chatbot-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: var(--bg-color);
            overflow: hidden;
        }

        .chatbot-messages {
            flex: 1;
            padding: 16px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
            scroll-behavior: smooth;
        }

        .bot-message, .user-message {
            max-width: 85%;
            display: flex;
            flex-direction: column;
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .bot-message {
            align-self: flex-start;
        }

        .user-message {
            align-self: flex-end;
        }

        .message-content {
            padding: 12px 16px;
            border-radius: 18px;
            line-height: 1.4;
            font-size: 14px;
            word-wrap: break-word;
        }

        .bot-message .message-content {
            background: white;
            border-bottom-left-radius: 4px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            color: var(--text-color);
        }

        .user-message .message-content {
            background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
            color: white;
            border-bottom-right-radius: 4px;
        }

        .message-time {
            font-size: 11px;
            color: #64748b;
            padding: 0 8px;
            margin-top: 4px;
        }

        .user-message .message-time {
            text-align: right;
        }

        .chatbot-input {
            padding: 12px 16px;
            border-top: 1px solid #e2e8f0;
            background: white;
            display: flex;
            position: relative;
            flex-shrink: 0;
        }

        .chatbot-input input {
            flex: 1;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            padding: 12px 16px;
            padding-right: 50px;
            outline: none;
            font-size: 14px;
            transition: border-color 0.2s;
        }

        .chatbot-input input:focus {
            border-color: var(--primary-color);
        }

        .chatbot-input button {
            position: absolute;
            right: 24px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
            color: white;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .chatbot-input button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(99, 102, 241, 0.3);
        }

        .chatbot-input button:disabled {
            background: #cbd5e1;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .chatbot-toggle {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 9999;
            transition: all 0.3s ease;
        }

        .chatbot-toggle:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ef4444;
            color: white;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
            display: none;
        }

        .typing-indicator {
            opacity: 0.7;
        }

        .typing-dots {
            display: flex;
            gap: 6px;
        }

        .typing-dots span {
            width: 8px;
            height: 8px;
            background: #94a3b8;
            border-radius: 50%;
            display: inline-block;
            animation: bounce 1.4s infinite ease-in-out;
        }

        .typing-dots span:nth-child(1) { animation-delay: 0s; }
        .typing-dots span:nth-child(2) { animation-delay: 0.2s; }
        .typing-dots span:nth-child(3) { animation-delay: 0.4s; }

        @keyframes bounce {
            0%, 60%, 100% { transform: translateY(0); }
            30% { transform: translateY(-5px); }
        }

        .chatbot-footer {
            padding: 8px 16px;
            font-size: 10px;
            text-align: center;
            color: #64748b;
            background: white;
            border-top: 1px solid #e2e8f0;
            flex-shrink: 0;
        }

        @media (max-width: 480px) {
            .chatbot-container {
                width: 100%;
                right: 0;
                bottom: 70px;
                border-radius: 0;
            }
            
            .chatbot-container.fullscreen {
                height: calc(100% - 70px);
            }
            
            .chatbot-toggle {
                width: 50px;
                height: 50px;
            }
            
            .toggle-avatar {
                width: 30px;
                height: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="chatbot-wrapper">
        <div class="chatbot-container" id="chatbot-container">
            <header class="chatbot-header">
                <div class="chatbot-avatar">
                    <div class="avatar-face">
                        <div class="avatar-eye left-eye"></div>
                        <div class="avatar-eye right-eye"></div>
                        <div class="avatar-mouth"></div>
                    </div>
                </div>
                <div class="chatbot-info">
                    <h1>School Assistant</h1>
                    <p>I can help with school and studies!</p>
                </div>
                <div class="chatbot-actions">
                    <button class="fullscreen-btn" id="fullscreen-btn" title="Fullscreen"><i class="fas fa-expand"></i></button>
                    <button class="close-btn" id="close-btn" title="Close"><i class="fas fa-times"></i></button>
                </div>
            </header>

            <div class="chatbot-body" id="chatbot-body">
                <div class="chatbot-messages" id="chatbot-messages">
                    <!-- Messages will appear here -->
                </div>

                <div class="chatbot-input">
                    <input type="text" id="user-input" placeholder="Type your question..." autocomplete="off">
                    <button id="send-button"><i class="fas fa-paper-plane"></i></button>
                </div>
            </div>
            
            <footer class="chatbot-footer">
                © 2025 Dizaart Systems. All rights reserved.
            </footer>
        </div>

        <button class="chatbot-toggle" id="chatbot-toggle" title="School Assistant">
            <div class="toggle-avatar">
                <div class="avatar-face">
                    <div class="avatar-eye left-eye"></div>
                    <div class="avatar-eye right-eye"></div>
                    <div class="avatar-mouth"></div>
                </div>
            </div>
            <span class="notification-badge" id="notification-badge"></span>
        </button>
    </div>

    <script>
        // DOM Elements
        const chatbotContainer = document.getElementById('chatbot-container');
        const chatbotMessages = document.getElementById('chatbot-messages');
        const userInput = document.getElementById('user-input');
        const sendButton = document.getElementById('send-button');
        const chatbotToggle = document.getElementById('chatbot-toggle');
        const closeBtn = document.getElementById('close-btn');
        const fullscreenBtn = document.getElementById('fullscreen-btn');
        const notificationBadge = document.getElementById('notification-badge');
        const chatbotBody = document.getElementById('chatbot-body');

        // State
        let isFullscreen = false;
        let unreadMessages = 0;
        let isWaitingForResponse = false;

        // Initialize
        function initializeChatbot() {
            chatbotMessages.innerHTML = '';
            setTimeout(() => {
                chatbotContainer.classList.add('active');
                chatbotToggle.style.display = 'none';
                generateGreeting();
            }, 300);
        }

        // Generate greeting
        function generateGreeting() {
            showTypingIndicator();
            setTimeout(() => {
                hideTypingIndicator();
                displayMessage("Hello! I'm your School Assistant. I can help with all your study questions across subjects like Math, Science, History, and more. How can I assist you today?", 'bot');
            }, 1500);
        }

        // Toggle fullscreen
        function toggleFullscreen() {
            isFullscreen = !isFullscreen;
            
            if (isFullscreen) {
                chatbotContainer.classList.add('fullscreen');
                fullscreenBtn.innerHTML = '<i class="fas fa-compress"></i>';
            } else {
                chatbotContainer.classList.remove('fullscreen');
                fullscreenBtn.innerHTML = '<i class="fas fa-expand"></i>';
            }
            
            scrollToBottom(true);
        }

        // Close chatbot
        function closeChatbot() {
            chatbotContainer.classList.remove('active');
            chatbotToggle.style.display = 'flex';
            unreadMessages = 0;
            updateNotificationBadge();
        }

        // Event listeners
        chatbotToggle.addEventListener('click', initializeChatbot);
        closeBtn.addEventListener('click', closeChatbot);
        fullscreenBtn.addEventListener('click', toggleFullscreen);
        sendButton.addEventListener('click', sendMessage);
        userInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter' && !isWaitingForResponse) sendMessage();
        });

        // Send message
        async function sendMessage() {
            const message = userInput.value.trim();
            if (!message || isWaitingForResponse) return;

            displayMessage(message, 'user');
            userInput.value = '';
            isWaitingForResponse = true;
            sendButton.disabled = true;
            showTypingIndicator();

            try {
                const response = await getAssistantResponse(message);
                hideTypingIndicator();
                displayMessage(response, 'bot');
                
                if (!chatbotContainer.classList.contains('active')) {
                    unreadMessages++;
                    updateNotificationBadge();
                }
            } catch (error) {
                hideTypingIndicator();
                displayMessage("I'm having trouble connecting right now. Please try again later.", 'bot');
                console.error("Error:", error);
            } finally {
                isWaitingForResponse = false;
                sendButton.disabled = false;
            }
        }

        // Get assistant response using Gemini API
        async function getAssistantResponse(message) {
            // First check for common formulas and quick answers
            const quickResponses = {
                "formula of speed": "The formula for speed is: <strong>Speed = Distance ÷ Time</strong><br><br>Where:<br>- Speed is measured in meters per second (m/s)<br>- Distance is measured in meters (m)<br>- Time is measured in seconds (s)",
                "speed formula": "The formula for speed is: <strong>Speed = Distance ÷ Time</strong> or <strong>v = d/t</strong>",
                "formula of acceleration": "The formula for acceleration is: <strong>Acceleration = (Final Velocity - Initial Velocity) ÷ Time</strong> or <strong>a = (v - u)/t</strong>",
                "formula of force": "The formula for force (Newton's Second Law) is: <strong>Force = Mass × Acceleration</strong> or <strong>F = m × a</strong>",
                "formula of density": "The formula for density is: <strong>Density = Mass ÷ Volume</strong> or <strong>ρ = m/V</strong>",
                "pythagoras theorem": "The Pythagorean theorem states that in a right-angled triangle: <strong>a² + b² = c²</strong> where c is the hypotenuse",
                "quadratic formula": "The quadratic formula for solving ax² + bx + c = 0 is: <strong>x = [-b ± √(b² - 4ac)] ÷ 2a</strong>",
                "hello": "Hello! How can I help you with your studies today?",
                "hi": "Hi there! What subject or topic would you like help with?",
                "help": "I can help with:\n- Math formulas and problem solving\n- Science concepts (Physics, Chemistry, Biology)\n- History facts and explanations\n- Literature analysis\n- Language questions\n\nWhat specific help do you need?"
            };
            
            const lowerMessage = message.toLowerCase().trim();
            if (quickResponses[lowerMessage]) {
                return quickResponses[lowerMessage];
            }
            
            
            // For other questions, use Gemini API (replace with your actual API key)
            const apiKey = "AIzaSyA90MNxC9K8aOh9u9sRHpHba55pfDK2QoM"; // Replace with your Gemini API key
            const apiUrl = `https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key=${apiKey}`;
            
            try {
                const response = await fetch(apiUrl, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        contents: [{
                            parts: [{
                                text: `You are a helpful school assistant that provides clear, accurate explanations for all academic subjects. 
                                For math and science questions, include relevant formulas when applicable. For literature questions, provide analysis and context. 
                                For history questions, give accurate dates and explanations. Always format your responses with proper spacing and clarity.
                                
                                User question: ${message}`
                            }]
                        }],
                        generationConfig: {
                            temperature: 0.7,
                            maxOutputTokens: 1000,
                            topP: 0.8,
                            topK: 40
                        }
                    })
                });

                if (!response.ok) {
                    const errorData = await response.json();
                    throw new Error(errorData.error?.message || "API request failed");
                }
                
                const data = await response.json();
                return data.candidates[0].content.parts[0].text;
            } catch (error) {
                console.error("Gemini API Error:", error);
                // Fallback to a simple response if API fails
                return "I can help with that! Here's what I know:\n\n" + 
                       "For math questions, I can explain concepts like algebra, geometry, calculus, and provide formulas.\n" +
                       "For science, I can cover physics, chemistry, biology topics with relevant laws and principles.\n" +
                       "For literature, I can analyze texts, explain themes, and discuss authors.\n" +
                       "For history, I can provide historical context, dates, and significance of events.\n\n" +
                       "Could you please ask your question in a bit more detail?";
            }
        }

        // Helper functions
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
            scrollToBottom(true);
        }

        function hideTypingIndicator() {
            const indicator = document.getElementById('typing-indicator');
            if (indicator) indicator.remove();
            scrollToBottom(true);
        }

        function displayMessage(content, sender) {
            const messageDiv = document.createElement('div');
            messageDiv.className = `${sender}-message`;
            
            // Format content with proper line breaks and paragraphs
            const formattedContent = content
                .replace(/\n\n+/g, '</p><p>')
                .replace(/\n/g, '<br>');
                
            messageDiv.innerHTML = `
                <div class="message-content">
                    <p>${formattedContent}</p>
                </div>
                <div class="message-time">
                    ${getCurrentTime()}
                </div>
            `;
            chatbotMessages.appendChild(messageDiv);
            scrollToBottom(true);
        }

        function scrollToBottom(force = false) {
            setTimeout(() => {
                chatbotMessages.scrollTo({
                    top: chatbotMessages.scrollHeight,
                    behavior: 'smooth'
                });
                
                // Fallback methods
                chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
                
                requestAnimationFrame(() => {
                    chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
                });
            }, 50);
        }

        function getCurrentTime() {
            return new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        }

        function updateNotificationBadge() {
            notificationBadge.textContent = unreadMessages;
            notificationBadge.style.display = unreadMessages > 0 ? 'flex' : 'none';
        }

        // Initialize
        window.addEventListener('DOMContentLoaded', () => {
            chatbotToggle.style.display = 'flex';
        });
    </script>
</body>
</html>