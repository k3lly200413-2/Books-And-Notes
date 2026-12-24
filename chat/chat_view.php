<h3><?= htmlspecialchars($chat['title']) ?></h3>
<ul id="messages"></ul>
<input id="text"> <button onclick="send()">Send</button>

<script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>
<script>
  const user = <?= json_encode($username) ?>;
  const topic = "chat/<?= $chatId ?>";
  const client = mqtt.connect("ws://localhost:9001");

  client.on("connect", () => client.subscribe(topic));
  client.on("message", (t, payload) => {
    const msg = JSON.parse(payload.toString());
    const li = document.createElement("li");
    li.textContent = `${msg.user}: ${msg.text}`;
    document.getElementById("messages").appendChild(li);
  });

  function send() {
    const input = document.getElementById("text");
    client.publish(topic, JSON.stringify({ user, text: input.value, ts: Date.now() }));
    input.value = "";
  }
</script>