<ul id="messages"></ul>
<input id="text"> <button onclick="send()">Send</button>

<script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>
<script>
  const user = "Kelly";
  const client = mqtt.connect("ws://localhost:9001");

  client.on("connect", () => client.subscribe("chat/room1"));

  client.on("message", (topic, payload) => {
    const msg = JSON.parse(payload.toString());
    const li = document.createElement("li");
    li.textContent = `${msg.user}: ${msg.text}`; // textContent avoids XSS
    document.getElementById("messages").appendChild(li);
  });

  function send() {
    const input = document.getElementById("text");
    client.publish("chat/room1", JSON.stringify({ user, text: input.value, ts: Date.now() }));
    input.value = "";
  }
</script>