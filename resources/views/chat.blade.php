<!DOCTYPE html>
<html>
<head>
    <title>AI WhatsApp Chatbot</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #e5ddd5; }

        .chat-container {
            width: 420px;
            margin: auto;
            margin-top: 40px;
            border-radius: 10px;
            background: #fff;
            height: 550px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 0px 0px 12px rgba(0,0,0,0.2);
        }

        .messages {
            flex: 1;
            padding: 15px;
            overflow-y: auto;
            background: #efeae2;
        }

        .msg-user {
            background: #dcf8c6;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 10px;
            text-align: right;
            max-width: 75%;
            margin-left: auto;
        }

        .msg-bot {
            background: white;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 10px;
            max-width: 75%;
        }

        .chat-input {
            display: flex;
            border-top: 1px solid #ddd;
        }

        .chat-input input {
            border: none;
            padding: 12px;
            flex: 1;
            outline: none;
        }

        .chat-input button {
            border: none;
            padding: 12px 20px;
            background: #0d6efd;
            color: #fff;
        }
    </style>

</head>
<body>

<div class="chat-container">
    <div class="messages" id="messages"></div>

    <div class="chat-input">
        <input type="text" id="message" placeholder="Type a message...">
        <button onclick="sendMessage()">Send</button>
    </div>
</div>

<script>
function sendMessage() {
    let msg = document.getElementById("message").value;

    if (msg.trim() === "") return;

    document.getElementById("messages").innerHTML +=
        `<div class="msg-user">${msg}</div>`;

    scrollBottom();

    // BOT typing effect
    let typingDiv = document.createElement("div");
    typingDiv.className = "msg-bot";
    typingDiv.id = "typing";
    typingDiv.innerHTML = "Typing...";
    document.getElementById("messages").appendChild(typingDiv);
    scrollBottom();

    fetch("/ai-chat", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "X-CSRF-TOKEN": '{{ csrf_token() }}'
        },
        body: JSON.stringify({ message: msg })
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById("typing").remove();
      
        document.getElementById("messages").innerHTML +=
            `<div class="msg-bot">${data.reply}</div>`;

        scrollBottom();
    });

    document.getElementById("message").value = "";
}

function scrollBottom() {
    let m = document.getElementById("messages");
    m.scrollTop = m.scrollHeight;
}
</script>

</body>
</html>
