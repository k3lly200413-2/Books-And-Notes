<h2>Le mie chat</h2>
<ul>
<?php foreach ($chats as $c): ?>
  <li><a href="/chat.php?id=<?= urlencode($c['id']) ?>">
    <?= htmlspecialchars($c['title']) ?> – <?= htmlspecialchars($c['other_user']) ?>
  </a></li>
<?php endforeach; ?>
<?php if (!$chats): ?><li>Nessuna chat</li><?php endif; ?>
</ul>