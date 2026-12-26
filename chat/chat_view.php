<h3><?= htmlspecialchars($chat['title']) ?></h3>
<ul id="messages"></ul>

<form id="chat-form" method="post" action="<?= BASE_URL ?>/send_message.php">
  <input type="hidden" name="chatId" value="<?= htmlspecialchars($chatId) ?>">
  <input id="text" name="text" maxlength="2000" autocomplete="off" required>
  <button type="submit">Send</button>
</form>

<script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>
<script>
  document.getElementById("chat-form").addEventListener("submit", async (e) => {
    e.preventDefault();
    const input = document.getElementById("text");
    const res = await fetch(e.target.action, { method: "POST", body: new FormData(e.target) });
    if (res.ok) {
      input.value = "";
    } else {
      alert("Message not sent");   // later: show the error in the page instead
    }
  });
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

  // function send() {
  //   const input = document.getElementById("text");
  //   client.publish(topic, JSON.stringify({ user, text: input.value, ts: Date.now() }));
  //   input.value = "";
  // }
</script>