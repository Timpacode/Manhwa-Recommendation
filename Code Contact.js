// Basic responses for exact matches
const responses = {
  "hello": "Hi there! How can I help?",
  "help": "What do you need help with?",
  "contact": "Reach us at jericdulay009@gmail.com or call 09771295540."
};

// Toggle chat window visibility
function toggleChat() {
  const chat = document.getElementById('chatContainer');
  chat.style.display = (!chat.style.display || chat.style.display === 'none') ? 'flex' : 'none';
}

// Message and Reply
function sendMessage() {
  const input = document.getElementById('messageInput');
  const msg = input.value.trim();
  if (msg) {
    addMessage(msg, 'user');
    input.value = '';
    setTimeout(() => {
      addMessage(getBotResponse(msg), 'bot');
    }, 600);
  }
}

// Input and Answer
function getBotResponse(userInput) {
  const text = userInput.toLowerCase();
  if (text.includes("hello") || text.includes("hi") || text.includes("hey")) {
    return "Hello! How can I assist you today?";
  } else if (text.includes("service")) {
    return "We offer web design, development, and more. Which service interests you?";
  } else if (text.includes("manhwa")) {
    return "Manhwa is great! Are you looking for recommendations or the latest releases?";
  } else if (text.includes("thank")) {
    return "You're welcome! Anything else I can help with?";
  } else if (text.includes("bye")) {
    return "Goodbye! Feel free to ask if you have more questions.";
  } else if (responses[text]) {
    return responses[text];
  } else {
    const fallback = [
      "That's interesting, tell me more.",
      "Can you elaborate?",
      "I see, what else?",
      "Hmm, I'm listening."
    ];
    return fallback[Math.floor(Math.random() * fallback.length)];
  }
}

// Add a message bubble to the chat window
function addMessage(text, sender) {
  const container = document.getElementById('chatMessages');
  const msgDiv = document.createElement('div');
  msgDiv.classList.add('message', sender);
  const label = sender === 'user' ? 'You:' : 'Chatbot:';
  msgDiv.innerHTML = `<strong>${label}</strong> ${text}`;
  container.appendChild(msgDiv);
  container.scrollTop = container.scrollHeight;
}
