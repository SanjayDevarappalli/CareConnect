// Basic client-side chatbot logic for demonstration

document.addEventListener("DOMContentLoaded", function() {
    const chatForm = document.getElementById("chat-form");
    const userInput = document.getElementById("user-input");
    const chatMessages = document.getElementById("chat-messages");

    function appendMessage(text, sender) {
        const messageDiv = document.createElement("div");
        messageDiv.classList.add("message", sender);
        messageDiv.textContent = text;
        chatMessages.appendChild(messageDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    chatForm.addEventListener("submit", function(e) {
        e.preventDefault();
        const message = userInput.value.trim();
        if (message === "") return;

        appendMessage(message, "user");
        userInput.value = "";

        // Simulate bot response (echo message for now)
        setTimeout(() => {
            appendMessage("You said: " + message, "bot");
        }, 1000);
    });
});
