<div class="container py-3" style="max-width: 720px;">
  <div class="card shadow-sm">
    <div class="card-header fw-semibold"><?= htmlspecialchars($chat['title']) ?></div>

    <div id="messages" class="card-body d-flex flex-column gap-2 overflow-auto" style="height: 60vh;"></div>

    <div class="card-footer">
      <div id="chat-error" class="alert alert-danger py-2 d-none" role="alert"></div>
      <form id="chat-form" class="input-group" method="post" action="<?= BASE_URL ?>/send_message.php">
        <input type="hidden" name="chatId" value="<?= htmlspecialchars($chatId) ?>">
        <input id="text" name="text" class="form-control" maxlength="2000" autocomplete="off" placeholder="Scrivi un messaggio…" required>
        <button class="btn btn-primary" type="submit">Invia</button>
      </form>
    </div>
  </div>
</div>

<script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>
<script>
  const topic = <?= json_encode("chat/chat_" . $chatId) ?>;
  const history = <?= json_encode($messages, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
  const seen = new Set();

  function show(msg) {
    const id = String(msg.id);
    if (seen.has(id)) return;
    seen.add(id);
    const li = document.createElement("li");
    li.textContent = `${msg.user}: ${msg.text}`;
    document.getElementById("messages").appendChild(li);
  }

  history.forEach(show);

  const client = mqtt.connect("wss://" + location.host + "/mqtt", {
    username: <?= json_encode($_SESSION['id_mqtt']) ?>,
    password: <?= json_encode($_SESSION['pwd_mqtt']) ?>,
    reconnectPeriod: 3000
});

client.on("connect", () => {
    console.log("MQTT connected");
    console.log("MQTT username:", <?= json_encode($_SESSION['id_mqtt']) ?>);
    console.log("Subscription topic:", topic);
    client.subscribe(topic, (err) => {
        if (err) {
            console.error("Subscription error:", err);
        } else {
            console.log("Subscribed to:", topic);
        }
    });
});

client.on("message", (receivedTopic, payload) => {
    console.log("MQTT message received:", receivedTopic);
    console.log("Payload:", payload.toString());

    try {
        show(JSON.parse(payload.toString()));
    } catch (err) {
        console.error("Invalid MQTT message:", err);
    }
});

client.on("error", (err) => {
    console.error("MQTT error:", err);
});

client.on("reconnect", () => {
    console.log("MQTT reconnecting...");
});

client.on("offline", () => {
    console.log("MQTT offline");
});

client.on("close", () => {
    console.log("MQTT connection closed");
});

  document.getElementById("chat-form").addEventListener("submit", async (e) => {
    e.preventDefault();
    const input = document.getElementById("text");
    const res = await fetch(e.target.action, { method: "POST", body: new FormData(e.target) });
    if (res.ok) input.value = "";
    else if (res.status === 422) alert("Message blocked: it breaks the chat rules.");
    else alert("Message not sent (" + res.status + ")");
  });
</script>
