function toggleChat() {
    const chatBox = document.getElementById("royalChatBox");

    if (chatBox.style.display === "flex") {
        chatBox.style.display = "none";
    } else {
        chatBox.style.display = "flex";
    }
}

function sendMessage() {
    const input = document.getElementById("chatInput");
    const message = input.value.trim();

    if (message === "") {
        return;
    }

    const chatMessages = document.getElementById("chatMessages");

    // User message
    const userMessage = document.createElement("div");
    userMessage.className = "chat-user";
    userMessage.innerHTML = message;
    chatMessages.appendChild(userMessage);

    input.value = "";

    // AI response
    setTimeout(function () {
        const aiMessage = document.createElement("div");
        aiMessage.className = "chat-ai";
        aiMessage.innerHTML = getAIResponse(message);

        chatMessages.appendChild(aiMessage);

        chatMessages.scrollTop = chatMessages.scrollHeight;
    }, 500);
}

function getAIResponse(message) {

    message = message.toLowerCase();

    if (
        message.includes("hello") ||
        message.includes("hi") ||
        message.includes("hii") ||
        message.includes("hey")
    ) {
        return "Hello! 👋 Welcome to The Royal Hotel. How can I help you?";
    }

    if (
        message.includes("room") &&
        (message.includes("available") ||
         message.includes("availability"))
    ) {
        return "You can check our available rooms from the <b>Rooms</b> section. 🏨";
    }

    if (
        message.includes("booking") ||
        message.includes("book")
    ) {
        return "You can make your reservation from our <b>Booking</b> page. 🛎️";
    }

    if (
        message.includes("price") ||
        message.includes("cost") ||
        message.includes("rate")
    ) {
        return "Room prices depend on the room type and selected dates. Please visit our Rooms page for details. 💰";
    }

    if (
        message.includes("contact") ||
        message.includes("phone") ||
        message.includes("number")
    ) {
        return "You can find our contact information on the <b>Contact</b> page. 📞";
    }

    if (
        message.includes("location") ||
        message.includes("address")
    ) {
        return "Our hotel location and contact details are available on the Contact page. 📍";
    }

    if (
        message.includes("login") ||
        message.includes("account")
    ) {
        return "You can login using the <b>Login</b> option in the top navigation. 👤";
    }

    if (
        message.includes("thank") ||
        message.includes("thanks")
    ) {
        return "You're welcome! 😊 Enjoy your stay at The Royal Hotel.";
    }

    if (
        message.includes("about") ||
        message.includes("information")
    ) {
        return "The Royal Hotel is one of India's finest luxury hotels, offering world -class hospitality, elegant rooms, premium dining, modern facilities, and unforgettable guest experiences.";
    }

    if (
        message.includes("bye") ||
        message.includes("goodbye")
    ) {
        return "Goodbye! 👋 We hope to see you at The Royal Hotel soon.";
    }

    return "I'm here to help! 😊 You can ask me about <b>rooms, booking, prices, login or contact details</b>.";
}

function chatEnter(event) {
    if (event.key === "Enter") {
        sendMessage();
    }
}