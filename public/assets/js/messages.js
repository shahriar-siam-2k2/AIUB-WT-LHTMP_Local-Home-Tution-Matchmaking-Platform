// Student and tutor: read and send messages as JSON

const chat = document.getElementById("chat");
const chatError = document.getElementById("chatError");
const messageBody = document.getElementById("body");
const contactId = document.getElementById("contact_id").value;

async function loadMessages() {
    const res = await fetch("index.php?action=messages_json&user_id=" + contactId);

    if (!res.ok) {
        chatError.textContent = "The messages could not be loaded.";
        return;
    }

    const messages = await res.json();
    chat.innerHTML = "";

    if (messages.length === 0) {
        addElement(chat, "p", "No message yet. Say hello!", "empty-state");
    }

    messages.forEach(function (message) {
        const bubble = addElement(chat, "div", "", message.mine ? "chat-bubble mine" : "chat-bubble");
        addElement(bubble, "p", message.body);
        addElement(bubble, "small", message.time);
    });
}

document.getElementById("send").addEventListener("click", async function () {
    if (messageBody.value.trim() === "") {
        chatError.textContent = "Write a message first.";
        return;
    }

    const res = await fetch("index.php?action=messages_json", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            csrf: document.getElementById("csrf").value,
            user_id: contactId,
            body: messageBody.value
        })
    });

    if (!res.ok) {
        chatError.textContent = "Write a message with 1 to 1000 characters.";
        return;
    }

    chatError.textContent = "";
    messageBody.value = "";
    loadMessages();
});

loadMessages();
