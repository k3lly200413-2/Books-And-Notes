<h2>Le mie chat</h2>
<ul>
<?php foreach ($chats as $c): ?>
  <li><a href="<?= BASE_URL ?>chat/chat.php?id=<?= $c['id'] ?>">
    <?= htmlspecialchars($c['title']) ?> – <?= htmlspecialchars($c['other_user']) ?>
  </a></li>
<?php endforeach; ?>
<?php if (!$chats): ?><li>Nessuna chat</li><?php endif; ?>
</ul>