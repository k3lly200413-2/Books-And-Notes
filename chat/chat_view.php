<h3><?= htmlspecialchars($chat['title']) ?></h3>
<ul id="messages"></ul>
<p><?= $_SESSION['pwd_mqtt'] ?></p>
<form id="chat-form" method="post" action="<?= BASE_URL ?>/send_message.php">
  <input type="hidden" name="chatId" value="<?= htmlspecialchars($chatId) ?>">
  <input id="text" name="text" maxlength="2000" autocomplete="off" required>
  <button type="submit">Send</button>
</form>

<script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>
<script>
  const topic = <?= json_encode("chat/" . $chatId) ?>;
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

  const client = mqtt.connect("ws://<?= $_SERVER['SERVER_NAME'] ?>:9001", { username: <?= json_encode($_SESSION['id_mqtt']) ?>, password: <?= json_encode($_SESSION['pwd_mqtt']) ?> });

  client.on("connect", () => client.subscribe(topic));
  client.on("message", (t, payload) => show(JSON.parse(payload.toString())));

  document.getElementById("chat-form").addEventListener("submit", async (e) => {
    e.preventDefault();
    const input = document.getElementById("text");
    const res = await fetch(e.target.action, { method: "POST", body: new FormData(e.target) });
    if (res.ok) input.value = "";
    else alert("Message not sent (" + res.status + ")");
  });
</script>
