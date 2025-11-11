// assets/js/main.js

// --- 1. Theme Switching Logic ---

function setInitialTheme() {
    // Check for stored preference in Local Storage
    const storedTheme = localStorage.getItem('theme');
    const toggleButton = document.getElementById('theme-toggle');

    // If preference is 'dark', apply the class immediately on load
    if (storedTheme === 'dark') {
        document.body.classList.add('dark-mode');
        if (toggleButton) {
            toggleButton.textContent = '☀️'; // Change button icon to sun
        }
    }
}

function toggleTheme() {
    // Toggle the 'dark-mode' class on the body
    document.body.classList.toggle('dark-mode');
    
    const isDarkMode = document.body.classList.contains('dark-mode');
    const toggleButton = document.getElementById('theme-toggle');
    
    // Save the preference to Local Storage and update button icon
    if (isDarkMode) {
        localStorage.setItem('theme', 'dark');
        if (toggleButton) toggleButton.textContent = '☀️';
    } else {
        localStorage.setItem('theme', 'light');
        if (toggleButton) toggleButton.textContent = '🌙';
    }
}

// 2. Set the theme when the script first loads (before DOMContentLoaded)
setInitialTheme(); 

// --- 3. Chatbot Core Functions ---

// Helper function modified to return the message element for loading state management
function displayMessage(text, isUser) {
    const chatMessages = document.getElementById('chat-messages');
    if (!chatMessages) return;

    const msg = document.createElement('p');
    msg.className = isUser ? 'user-message' : 'bot-message';
    msg.innerHTML = text; 
    chatMessages.appendChild(msg);
    chatMessages.scrollTop = chatMessages.scrollHeight; 
    
    return msg; // Return the element for removal/modification
}


function sendMessage() {
    const chatInput = document.getElementById('chat-input');
    const userText = chatInput.value.trim();
    if (userText === '') return;

    // Display user's message and clear input
    displayMessage(userText, true); 
    chatInput.value = ''; 

    // Show a loading message
    const loadingMsg = displayMessage("Thinking...", false);
    
    // --- NEW: Send message to PHP backend API ---
    fetch('api/chatbot_api.php', { 
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ message: userText })
    })
    .then(response => {
        // Remove the "Thinking..." message once the response arrives
        if (loadingMsg && loadingMsg.parentNode) {
            loadingMsg.parentNode.removeChild(loadingMsg);
        }
        return response.json();
    })
    .then(data => {
        // Display the suggested course from the PHP backend
        displayMessage(data.suggestion, false);
    })
    .catch(error => {
        console.error('Chatbot API error:', error);
        // Handle errors gracefully
        if (loadingMsg && loadingMsg.parentNode) {
            loadingMsg.parentNode.removeChild(loadingMsg);
        }
        displayMessage('Sorry, the recommendation service is currently offline.', false);
    });
}


// --- 4. Initialization on DOM Load ---

document.addEventListener('DOMContentLoaded', () => {
    
    // Theme Toggle Initialization
    const themeToggleButton = document.getElementById('theme-toggle');
    if (themeToggleButton) {
        themeToggleButton.addEventListener('click', toggleTheme);
    }
    
    // Chatbot Initialization
    const toggleButton = document.getElementById('chatbot-toggle');
    const chatWindow = document.getElementById('chatbot-window');
    const chatInput = document.getElementById('chat-input');
    const chatSend = document.getElementById('chat-send');

    if (toggleButton) { // Check if chatbot elements exist on the page
        
        // Chatbot UI Toggling
        toggleButton.addEventListener('click', () => {
            chatWindow.classList.toggle('hidden');
            if (!chatWindow.classList.contains('hidden')) {
                chatInput.focus();
                const chatMessages = document.getElementById('chat-messages');
                if(chatMessages) chatMessages.scrollTop = chatMessages.scrollHeight;
            }
        });

        // Message Sending Handlers
        chatSend.addEventListener('click', sendMessage);
        chatInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                sendMessage();
                e.preventDefault(); 
            }
        });
    }
});