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
  const myId = <?= (int)$userId ?>;
  const topic = <?= json_encode("chat/chat_" . $chatId) ?>;   // must match what send_message.php publishes to
  const history = <?= json_encode($messages, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
  const seen = new Set();
  const box = document.getElementById("messages");
  const errorBox = document.getElementById("chat-error");

  function show(msg) {
    const id = String(msg.id);
    if (seen.has(id)) return;
    seen.add(id);

    const mine = Number(msg.uid) === myId;

    const bubble = document.createElement("div");
    bubble.className = "px-3 py-2 rounded-3 " +
      (mine ? "align-self-end bg-primary text-white" : "align-self-start bg-body-secondary");
    bubble.style.maxWidth = "75%";

    if (!mine) {
      const name = document.createElement("div");
      name.className = "small fw-semibold";
      name.textContent = msg.user;
      bubble.appendChild(name);
    }

    const text = document.createElement("div");
    text.className = "text-break";
    text.textContent = msg.text;
    bubble.appendChild(text);

    const time = document.createElement("div");
    time.className = "small opacity-75 text-end";
    time.textContent = new Date(Number(msg.ts)).toLocaleTimeString([], { hour: "2-digit", minute: "2-digit" });
    bubble.appendChild(time);

    box.appendChild(bubble);
    box.scrollTop = box.scrollHeight;
  }

  history.forEach(show);

  const client = mqtt.connect("wss://" + location.host + "/mqtt", {
    username: <?= json_encode($_SESSION['id_mqtt']) ?>,
    password: <?= json_encode($_SESSION['pwd_mqtt']) ?>,
    reconnectPeriod: 3000
  });

  function subscribe(retry = true) {
    client.subscribe(topic, (err) => {
      if (err) {
        console.error("Subscription error:", err);
        if (retry) setTimeout(() => subscribe(false), 1500);   // the permission may be a moment late on the first visit
      } else {
        console.log("Subscribed to:", topic);
      }
    });
  }

  client.on("connect", () => { console.log("MQTT connected"); subscribe(); });

  client.on("message", (receivedTopic, payload) => {
    try {
      show(JSON.parse(payload.toString()));
    } catch (err) {
      console.error("Invalid MQTT message:", err);
    }
  });

  client.on("error", (err) => console.error("MQTT error:", err));
  client.on("reconnect", () => console.log("MQTT reconnecting..."));
  client.on("offline", () => console.log("MQTT offline"));
  client.on("close", () => console.log("MQTT connection closed"));

  document.getElementById("chat-form").addEventListener("submit", async (e) => {
    e.preventDefault();
    errorBox.classList.add("d-none");
    const input = document.getElementById("text");
    const res = await fetch(e.target.action, { method: "POST", body: new FormData(e.target) });
    if (res.ok) {
      input.value = "";
    } else {
      errorBox.textContent = res.status === 422
        ? "Messaggio bloccato: non rispetta le regole della chat."
        : "Messaggio non inviato (" + res.status + ").";
      errorBox.classList.remove("d-none");
    }
  });
</script>
